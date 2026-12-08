<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengumuman;
use App\Exports\RekapSiswaWaliKelasExport;
use App\Models\LogAktivitas;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    public function operator(Request $request): View
    {
        $totalSiswa = Siswa::query()->count();
        $totalPegawai = Pegawai::query()->count();
        $totalRombel = Rombel::query()->count();
        $totalPengguna = Pengguna::query()->count();
        $pengumumanAktifCount = Pengumuman::query()
            ->where('status', StatusPengumuman::Terbit->value)
            ->count();

        $kataKunci = trim((string) $request->query('search', ''));
        $modul = trim((string) $request->query('modul', ''));
        $periode = trim((string) $request->query('periode', ''));

        $queryLog = LogAktivitas::query()
            ->when($modul !== '', fn ($q) => $q->where('modul', $modul))
            ->when($kataKunci !== '', function ($q) use ($kataKunci): void {
                $q->where(function ($sub) use ($kataKunci): void {
                    $sub->where('ringkasan', 'like', '%'.$kataKunci.'%')
                        ->orWhere('aksi', 'like', '%'.$kataKunci.'%')
                        ->orWhere('modul', 'like', '%'.$kataKunci.'%');
                });
            });

        if ($periode !== '') {
            $kolomWaktu = 'waktu';
            if ($periode === 'hari_ini') {
                $queryLog->whereDate($kolomWaktu, now()->toDateString());
            } elseif ($periode === '7_hari') {
                $queryLog->where($kolomWaktu, '>=', now()->subDays(7));
            } elseif ($periode === '30_hari') {
                $queryLog->where($kolomWaktu, '>=', now()->subDays(30));
            }
        }

        $aktivitasTerbaru = $queryLog
            ->orderByDesc('waktu')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $pengumumanAktif = Pengumuman::query()
            ->where('status', StatusPengumuman::Terbit->value)
            ->orderByDesc('disematkan')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('operator.dashboard', [
            'statistik' => [
                'total_siswa' => $totalSiswa,
                'total_pegawai' => $totalPegawai,
                'total_gtk' => $totalPegawai.' GTK',
                'total_rombel' => $totalRombel,
                'total_kelas' => $totalRombel,
                'total_pengguna' => $totalPengguna,
                'pengumuman_aktif' => $pengumumanAktifCount,
            ],
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'pengumumanAktif' => $pengumumanAktif,
        ]);
    }

    public function guru(Request $request): View
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();
        $pegawai = $pengguna?->pegawai;

        return view('guru.dashboard', [
            'pegawai' => $pegawai,
            'statistik' => [
                'hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'persentase' => null,
            ],
        ]);
    }

    public function waliKelas(Request $request): View
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();
        $rombel = $pengguna
            ? Rombel::query()
                ->with(['tahunAjaran', 'waliKelas'])
                ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
                ->orderByDesc('id')
                ->first()
            : null;

        $rombelId = $rombel instanceof Rombel ? $rombel->getKey() : null;
        $tanggalHariIni = now()->toDateString();

        $hadirHariIni = 0;
        $izinHariIni = 0;
        $sakitHariIni = 0;
        $alpaHariIni = 0;

        if ($rombelId !== null) {
            $logsHariIni = PresensiSiswa::query()
                ->whereDate('tanggal', $tanggalHariIni)
                ->whereHas('siswa.keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelId))
                ->get();

            $hadirHariIni = $logsHariIni->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'hadir')->count();
            $izinHariIni = $logsHariIni->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'izin')->count();
            $sakitHariIni = $logsHariIni->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'sakit')->count();
            $alpaHariIni = $logsHariIni->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'alpa')->count();
        }

        $search = trim((string) $request->query('search', ''));
        $jk = trim((string) $request->query('jk', ''));

        $daftarSiswa = $rombelId !== null
            ? Siswa::query()
                ->with(['presensi', 'tagihan.pembayaran'])
                ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelId))
                ->when($search !== '', function ($q) use ($search): void {
                    $q->where(function ($sub) use ($search): void {
                        $sub->where('nama_lengkap', 'ilike', '%'.$search.'%')
                            ->orWhere('nisn', 'ilike', '%'.$search.'%');
                    });
                })
                ->when(in_array($jk, ['L', 'P'], true), fn ($q) => $q->where('jenis_kelamin', $jk))
                ->orderBy('nama_lengkap')
                ->get()
                ->map(function (Siswa $siswa): Siswa {
                    $logs = $siswa->presensi ?? collect();
                    $totalLog = $logs->count();
                    $totalHadir = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'hadir')->count();
                    $siswa->persentase_kehadiran = $totalLog > 0
                        ? round(($totalHadir / $totalLog) * 100, 1)
                        : null;

                    $tagihanKoleksi = $siswa->tagihan ?? collect();
                    $sudahLunas = $tagihanKoleksi->isEmpty() || $tagihanKoleksi->every(
                        fn ($t) => ($t->pembayaran ?? collect())->contains(
                            fn ($p) => ($p->status_verifikasi?->value ?? (string) $p->status_verifikasi) === 'disetujui'
                        )
                    );
                    $siswa->status_tagihan = $sudahLunas ? 'Lunas' : 'Belum Lunas';

                    return $siswa;
                })
            : collect();

        $tagihanFilter = trim((string) $request->query('tagihan', ''));
        if ($tagihanFilter === 'lunas') {
            $daftarSiswa = $daftarSiswa->filter(fn (Siswa $s) => $s->status_tagihan === 'Lunas')->values();
        } elseif ($tagihanFilter === 'belum_lunas') {
            $daftarSiswa = $daftarSiswa->filter(fn (Siswa $s) => $s->status_tagihan === 'Belum Lunas')->values();
        }

        $jumlahSiswa = $rombelId !== null
            ? Siswa::query()->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelId))->count()
            : 0;

        $daftarPengumuman = class_exists(Pengumuman::class)
            ? Pengumuman::query()
                ->when(method_exists(Pengumuman::class, 'scopeTerbit'), fn ($q) => $q->terbit())
                ->latest('tanggal_terbit')
                ->limit(5)
                ->get()
            : collect();

        return view('wali-kelas.dashboard', [
            'rombel' => $rombel,
            'tahunAjaran' => $rombel?->tahunAjaran,
            'daftarSiswa' => $daftarSiswa,
            'daftarPengumuman' => $daftarPengumuman,
            'statistik' => [
                'jumlah_siswa' => $jumlahSiswa,
                'total_siswa' => $jumlahSiswa,
                'hadir_hari_ini' => $hadirHariIni,
                'izin_sakit' => $izinHariIni + $sakitHariIni,
                'alpa' => $alpaHariIni,
            ],
        ]);
    }

    public function exportSiswaWaliKelas(Request $request, string $format): BinaryFileResponse|Response
    {
        $format = strtolower($format);
        $rombel = $this->ambilRombelWaliKelas($request);
        $daftarSiswa = $this->ambilDaftarSiswaWaliKelas($request, $rombel);
        $namaDasar = 'rekap-siswa-kelas-'.now()->format('Ymd-His');

        if ($format === 'xlsx') {
            return Excel::download(
                new RekapSiswaWaliKelasExport($daftarSiswa),
                $namaDasar.'.xlsx'
            );
        }

        $unduhLangsung = $request->boolean('download');
        $downloadUrl = $request->fullUrlWithQuery(['download' => 1]);

        $dataView = [
            'rombel' => $rombel,
            'daftarSiswa' => $daftarSiswa,
            'request' => $request,
            'downloadUrl' => $downloadUrl,
        ];

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('wali-kelas.rekap-siswa-pdf', $dataView)
                ->setPaper('a4', 'landscape');

            if ($unduhLangsung) {
                return $pdf->download($namaDasar.'.pdf');
            }

            // Tampilkan di tab baru browser terlebih dahulu (inline preview)
            return $pdf->stream($namaDasar.'.pdf', ['Attachment' => false]);
        }

        return response()->view('wali-kelas.rekap-siswa-pdf', array_merge($dataView, [
            'autoPrint' => $unduhLangsung,
        ]));
    }

    private function ambilRombelWaliKelas(Request $request): ?Rombel
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();

        if (! $pengguna) {
            return null;
        }

        return Rombel::query()
            ->with(['tahunAjaran', 'waliKelas'])
            ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @return Collection<int, Siswa>
     */
    private function ambilDaftarSiswaWaliKelas(Request $request, ?Rombel $rombel = null): Collection
    {
        $rombel = $rombel ?? $this->ambilRombelWaliKelas($request);

        if (! $rombel instanceof Rombel) {
            return collect();
        }

        $cari = trim((string) $request->query('search', $request->query('q', '')));
        $jkFilter = trim((string) $request->query('jk', ''));
        $tagihanFilter = strtolower(trim((string) $request->query('tagihan', '')));

        $siswaList = Siswa::query()
            ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombel->getKey()))
            ->when($jkFilter !== '', function ($q) use ($jkFilter): void {
                $q->where('jenis_kelamin', $jkFilter);
            })
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                        ->orWhereRaw("LOWER(COALESCE(nisn, '')) LIKE ?", [$pola]);
                });
            })
            ->orderBy('nama_lengkap')
            ->orderByDesc('id')
            ->get();

        if ($siswaList->isEmpty()) {
            return $siswaList;
        }

        $siswaIds = $siswaList->pluck('id');

        // Hitung persentase kehadiran dari tabel presensi_siswa (jika model/tabel tersedia)
        $rekapPresensiPerSiswa = collect();
        if (class_exists(PresensiSiswa::class)) {
            $presensiRows = PresensiSiswa::query()
                ->whereIn('siswa_id', $siswaIds)
                ->get(['siswa_id', 'status']);

            $rekapPresensiPerSiswa = $presensiRows->groupBy('siswa_id')->map(function ($rows): float {
                $total = $rows->count();
                if ($total === 0) {
                    return 0.0;
                }
                $hadir = $rows->filter(function ($item): bool {
                    $status = is_object($item->status) ? ($item->status->value ?? '') : (string) $item->status;

                    return strtolower($status) === 'hadir';
                })->count();

                return round(($hadir / $total) * 100, 1);
            });
        }

        // Ambil relasi tagihan jika ada pada model Siswa
        $siswaList->loadMissing(['tagihan']);

        return $siswaList
            ->map(function (Siswa $siswa) use ($rekapPresensiPerSiswa): Siswa {
                $siswa->persentase_kehadiran = $rekapPresensiPerSiswa->has($siswa->id)
                    ? $rekapPresensiPerSiswa->get($siswa->id)
                    : null;

                // Tentukan status tagihan dari relasi tagihan jika tersedia
                if ($siswa->relationLoaded('tagihan') && $siswa->tagihan instanceof Collection && $siswa->tagihan->isNotEmpty()) {
                    $adaBelumLunas = $siswa->tagihan->contains(function ($t): bool {
                        $status = strtolower((string) ($t->status ?? $t->status_pembayaran ?? ''));

                        return in_array($status, ['belum_lunas', 'belum lunas', 'belum dibayar', 'jatuh tempo', 'menunggak'], true);
                    });
                    $siswa->status_tagihan = $adaBelumLunas ? 'Belum Lunas' : 'Lunas';
                } elseif (empty($siswa->status_tagihan)) {
                    $siswa->status_tagihan = 'Belum Ada Tagihan';
                }

                return $siswa;
            })
            ->filter(function (Siswa $siswa) use ($tagihanFilter): bool {
                if ($tagihanFilter === '') {
                    return true;
                }

                $statusSaatIni = strtolower((string) ($siswa->status_tagihan ?? ''));
                if ($tagihanFilter === 'lunas') {
                    return $statusSaatIni === 'lunas';
                }
                if ($tagihanFilter === 'belum_lunas') {
                    return $statusSaatIni !== 'lunas';
                }

                return true;
            })
            ->values();
    }

    public function siswa(Request $request): View
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();
        $siswa = $pengguna
            ? Siswa::query()
                ->with(['keanggotaanRombel.rombel'])
                ->where('pengguna_id', $pengguna->getKey())
                ->first()
            : null;

        $totalTagihan = $siswa instanceof Siswa
            ? (float) Tagihan::query()->where('siswa_id', $siswa->getKey())->sum('nominal')
            : 0.0;

        $totalPresensi = $siswa instanceof Siswa
            ? PresensiSiswa::query()->where('siswa_id', $siswa->getKey())->count()
            : 0;

        return view('siswa.dashboard', [
            'siswa' => $siswa,
            'statistik' => [
                'total_tagihan' => $totalTagihan,
                'total_presensi' => $totalPresensi,
            ],
        ]);
    }

    public function kepala(): View
    {
        return view('kepala-sekolah.dashboard', [
            'statistik' => [
                'total_siswa' => Siswa::query()->count(),
                'total_pegawai' => Pegawai::query()->count(),
                'total_pembayaran' => Pembayaran::query()->count(),
            ],
        ]);
    }

    public function keuangan(): View
    {
        return view('keuangan.dashboard', [
            'statistik' => [
                'total_tagihan' => (float) Tagihan::query()->sum('nominal'),
                'total_pembayaran' => Pembayaran::query()->count(),
            ],
        ]);
    }

    public function humas(): View
    {
        return view('humas.dashboard');
    }
}
