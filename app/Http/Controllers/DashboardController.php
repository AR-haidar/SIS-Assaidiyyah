<?php

namespace App\Http\Controllers;

use App\Enums\JenisBerkasSiswa;
use App\Enums\StatusPengumuman;
use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusPresensiSiswa;
use App\Enums\StatusValidasiPresensi;
use App\Enums\StatusVerifikasi;
use App\Exports\RekapSiswaWaliKelasExport;
use App\Models\Berkas;
use App\Models\LogAktivitas;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        $pengumumanAktifCount = $this->queryPengumumanTayang()->count();

        $kataKunci = trim((string) $request->query('search', ''));
        $modul = trim((string) $request->query('modul', ''));
        $periode = trim((string) $request->query('periode', ''));

        $queryLog = LogAktivitas::query()
            ->with('pengguna')
            ->when($modul !== '', function ($q) use ($modul): void {
                if ($modul === 'akademik') {
                    $q->whereIn('modul', ['akademik', 'wali_kelas', 'presensi', 'presensi_siswa', 'presensi_pegawai']);
                } elseif ($modul === 'akun' || $modul === 'akun_staf') {
                    $q->whereIn('modul', ['akun', 'akun_staf', 'auth']);
                } else {
                    $q->where('modul', $modul);
                }
            })
            ->when($kataKunci !== '', function ($q) use ($kataKunci): void {
                $pola = '%'.mb_strtolower($kataKunci).'%';
                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw("LOWER(COALESCE(ringkasan, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(aksi, '')) LIKE ?", [$pola])
                        ->orWhereRaw("REPLACE(LOWER(COALESCE(aksi, '')), '_', ' ') LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(modul, '')) LIKE ?", [$pola])
                        ->orWhereRaw("REPLACE(LOWER(COALESCE(modul, '')), '_', ' ') LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(objek, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(CAST(waktu AS TEXT)) LIKE ?", [$pola])
                        ->orWhereHas('pengguna', fn ($p) => $p->whereRaw("LOWER(COALESCE(nama_lengkap, '')) LIKE ?", [$pola]));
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

        $pengumumanAktif = $this->queryPengumumanTayang()
            ->with(['kategori', 'sasaran.peran', 'sasaran.rombel', 'lampiran'])
            ->limit(5)
            ->get();

        return view('operator.dashboard', [
            'statistik' => [
                'total_siswa' => $totalSiswa,
                'total_pegawai' => $totalPegawai,
                'total_gtk' => $totalPegawai,
                'total_rombel' => $totalRombel,
                'total_kelas' => $totalRombel,
                'total_pengguna' => $totalPengguna,
                'pengumuman_aktif' => $pengumumanAktifCount,
            ],
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'pengumumanAktif' => $pengumumanAktif,
            'daftarModul' => [
                'siswa' => 'Kesiswaan',
                'pegawai' => 'Kepegawaian (GTK)',
                'wali_kelas' => 'Wali Kelas & Rombel',
                'akun_staf' => 'Akun Staf',
                'pengumuman' => 'Pengumuman',
                'sekolah' => 'Data Sekolah',
            ],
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
            ? $this->queryPengumumanTayang()
                ->with('kategori')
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
                ->with([
                    'keanggotaanRombel.rombel.waliKelas',
                    'keanggotaanRombel.rombel.tahunAjaran.semester',
                    'statusKesiswaan',
                    'berkas',
                ])
                ->where('pengguna_id', $pengguna->getKey())
                ->first()
            : null;

        // 1. Rekap presensi siswa (hadir, izin, sakit, alpa, hari efektif, persentase)
        $hadirCount = 0;
        $izinCount = 0;
        $sakitCount = 0;
        $alpaCount = 0;
        $hariEfektif = 0;

        if ($siswa instanceof Siswa) {
            $presensiRows = PresensiSiswa::query()
                ->where('siswa_id', $siswa->getKey())
                ->get();

            $hariEfektif = $presensiRows
                ->map(fn ($row) => optional($row->tanggal)->toDateString() ?? (string) $row->tanggal)
                ->filter()
                ->unique()
                ->count();

            foreach ($presensiRows as $row) {
                $status = strtolower((string) ($row->status?->value ?? $row->status ?? ''));
                if ($status === 'hadir') {
                    $hadirCount++;
                } elseif ($status === 'izin') {
                    $izinCount++;
                } elseif ($status === 'sakit') {
                    $sakitCount++;
                } elseif ($status === 'alpa') {
                    $alpaCount++;
                }
            }
        }

        $totalTercatat = $hadirCount + $izinCount + $sakitCount + $alpaCount;
        $persentaseHadir = $totalTercatat > 0
            ? round(($hadirCount / $totalTercatat) * 100, 1)
            : null;

        $ringkasanPresensi = [
            'hadir' => $hadirCount,
            'izin' => $izinCount,
            'sakit' => $sakitCount,
            'alpa' => $alpaCount,
            'hari_efektif' => $hariEfektif,
            'persentase' => $persentaseHadir,
        ];

        // 2. Status tagihan infaq & tagihan siswa
        $jumlahBelumLunas = 0;
        $statusTagihan = 'Tidak Ada Tagihan';
        $nominalTagihan = null;
        $jatuhTempo = '—';
        $kodePembayaran = $siswa?->nisn ?? '-';
        $totalTagihanNominal = 0.0;

        if ($siswa instanceof Siswa) {
            $tagihanList = $siswa->tagihan()
                ->with('pembayaranTerakhir')
                ->orderByDesc('jatuh_tempo')
                ->orderByDesc('id')
                ->get();
            $totalTagihanNominal = (float) $tagihanList->sum('nominal');

            $belumLunasItems = $tagihanList->filter(
                fn (Tagihan $tagihan) => $tagihan->pembayaranTerakhir?->status_verifikasi !== StatusVerifikasi::Disetujui
            );

            $jumlahBelumLunas = $belumLunasItems->count();
            $tagihanAcuan = $belumLunasItems->first() ?? $tagihanList->first();

            if ($tagihanAcuan) {
                $nominalTagihan = (float) $tagihanAcuan->nominal;
                $jatuhTempo = $tagihanAcuan->jatuh_tempo?->locale('id')->translatedFormat('d M Y') ?? '—';
                $statusTagihan = match ($tagihanAcuan->pembayaranTerakhir?->status_verifikasi) {
                    StatusVerifikasi::Disetujui => 'Lunas',
                    StatusVerifikasi::Menunggu => 'Menunggu Verifikasi',
                    StatusVerifikasi::Ditolak => 'Ditolak',
                    default => 'Belum Dibayar',
                };
            }
        }

        $ringkasanTagihan = [
            'jumlah_belum_lunas' => $jumlahBelumLunas,
            'status_tagihan' => $statusTagihan,
            'nominal' => $nominalTagihan,
            'jatuh_tempo' => $jatuhTempo,
            'kode_pembayaran' => $kodePembayaran,
        ];

        // 3. Pengumuman madrasah (status 'terbit', dalam masa tayang & khusus sasaran siswa)
        $daftarPengumuman = collect();
        $statistikPengumuman = [
            'total' => 0,
            'active' => 0,
            'academic' => 0,
            'student' => 0,
            'finance' => 0,
            'archive' => 0,
        ];

        $keanggotaan = $siswa?->keanggotaanRombel;
        $rombelAktif = ($keanggotaan?->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan?->first())?->rombel;
        $semesterAktif = $rombelAktif?->tahunAjaran?->semester->firstWhere('aktif', true);

        if (class_exists(Pengumuman::class)) {
            $pengumumanModel = new Pengumuman;
            $tabelPengumuman = $pengumumanModel->getTable();

            if (Schema::hasTable($tabelPengumuman)) {
                $pengumumanQuery = $this->queryPengumumanTayang();

                if (Schema::hasTable('pengumuman_sasaran')) {
                    $rombelId = $rombelAktif?->getKey();
                    $peranSiswaIds = Schema::hasTable('peran')
                        ? DB::table('peran')
                            ->whereIn('kode', ['siswa', 'murid'])
                            ->pluck('id')
                            ->all()
                        : [];

                    $pengumumanQuery->whereExists(function ($sub) use ($tabelPengumuman, $rombelId, $peranSiswaIds): void {
                        $sub->selectRaw('1')
                            ->from('pengumuman_sasaran')
                            ->whereColumn('pengumuman_sasaran.pengumuman_id', "{$tabelPengumuman}.id")
                            ->where(function ($target) use ($rombelId, $peranSiswaIds): void {
                                // Sasaran umum / publik (semua)
                                $target->where('pengumuman_sasaran.jenis_sasaran', 'publik');

                                // Sasaran peran siswa/murid
                                if ($peranSiswaIds !== []) {
                                    $target->orWhere(function ($q) use ($peranSiswaIds): void {
                                        $q->where('pengumuman_sasaran.jenis_sasaran', 'peran')
                                            ->whereIn('pengumuman_sasaran.peran_id', $peranSiswaIds);
                                    });
                                }

                                // Sasaran rombel kelas siswa aktif
                                if ($rombelId !== null) {
                                    $target->orWhere(function ($q) use ($rombelId): void {
                                        $q->where('pengumuman_sasaran.jenis_sasaran', 'rombel')
                                            ->where('pengumuman_sasaran.rombel_id', $rombelId);
                                    });
                                }
                            });
                    });
                }

                $daftarPengumuman = $pengumumanQuery
                    ->with(['kategori', 'lampiran'])
                    ->limit(10)
                    ->get();
                $statistikPengumuman['total'] = $daftarPengumuman->count();
                $statistikPengumuman['active'] = $daftarPengumuman->count();
            }
        }

        $pasfoto = $siswa?->berkas->firstWhere('pivot.jenis', JenisBerkasSiswa::Pasfoto->value);
        $pasfotoTersedia = $pasfoto instanceof Berkas
            && in_array($pasfoto->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $pasfoto->tersediaDiPenyimpanan();

        return view('siswa.dashboard', [
            'siswa' => $siswa,
            'pasfotoUrl' => $pasfotoTersedia ? route('siswa.profil.pasfoto') : null,
            'kelasNama' => $rombelAktif?->nama ?? 'Kelas -',
            'waliKelasNama' => $rombelAktif?->waliKelas?->nama_lengkap ?? '—',
            'tahunAjaranLabel' => $rombelAktif?->tahunAjaran?->kode ?? '—',
            'semesterLabel' => $semesterAktif ? 'Semester '.$semesterAktif->nama->label() : null,
            'ringkasanPresensi' => $ringkasanPresensi,
            'ringkasanTagihan' => $ringkasanTagihan,
            'daftarPengumuman' => $daftarPengumuman,
            'statistikPengumuman' => $statistikPengumuman,
            'statistik' => [
                'total_tagihan' => $totalTagihanNominal,
                'total_presensi' => $totalTercatat,
            ],
        ]);
    }

    // KEPALA SEKOLAH
    public function kepala(Request $request): View
    {
        $bulan = $request->integer('bulan');
        $bulanFilter = ($bulan >= 1 && $bulan <= 12) ? $bulan : null;

        $totalSiswa = Siswa::query()->count();
        $totalPegawai = Pegawai::query()->count();
        $totalPembayaran = Pembayaran::query()->count();

        // 1. Rekap presensi siswa
        $presensiSiswaQuery = PresensiSiswa::query();
        if ($bulanFilter !== null) {
            $presensiSiswaQuery->whereMonth('tanggal', $bulanFilter);
        } else {
            $tanggalTerakhirSiswa = PresensiSiswa::query()->max('tanggal');
            if ($tanggalTerakhirSiswa !== null) {
                $presensiSiswaQuery->whereDate('tanggal', $tanggalTerakhirSiswa);
            }
        }

        $barisPresensiSiswa = $presensiSiswaQuery->get(['status']);
        $totalLogSiswa = $barisPresensiSiswa->count();

        $hadirSiswaCount = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Hadir->value
        )->count();
        $izinSiswaCount = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Izin->value
        )->count();
        $sakitSiswaCount = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Sakit->value
        )->count();
        $alpaSiswaCount = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Alpa->value
        )->count();

        $presensiSiswaPersen = $totalLogSiswa > 0
            ? round(($hadirSiswaCount / $totalLogSiswa) * 100, 1)
            : null;

        // 2. Rekap presensi pegawai/pendidik (hanya status_validasi = valid)
        $statusValidPegawai = StatusValidasiPresensi::Valid->value;
        $presensiPegawaiQuery = PresensiPegawai::query()
            ->where('status_validasi', $statusValidPegawai);

        if ($bulanFilter !== null) {
            $presensiPegawaiQuery->whereMonth('tanggal', $bulanFilter);
        } else {
            $tanggalTerakhirPegawai = PresensiPegawai::query()
                ->where('status_validasi', $statusValidPegawai)
                ->max('tanggal');
            if ($tanggalTerakhirPegawai !== null) {
                $presensiPegawaiQuery->whereDate('tanggal', $tanggalTerakhirPegawai);
            }
        }

        $barisPresensiPegawai = $presensiPegawaiQuery->get(['status']);
        $totalLogPegawai = $barisPresensiPegawai->count();
        $hadirPegawaiCount = $barisPresensiPegawai->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiPegawai::Hadir->value
        )->count();

        $presensiPendidikPersen = $totalLogPegawai > 0
            ? round(($hadirPegawaiCount / $totalLogPegawai) * 100, 1)
            : null;

        // 3. Rekapitulasi keuangan (pembayaran dengan status_verifikasi = disetujui)
        $tagihanList = Tagihan::query()
            ->with('pembayaran')
            ->get();

        $targetKeuangan = (float) $tagihanList->sum(fn ($t) => (float) ($t->nominal ?? 0));
        $realisasiKeuangan = (float) $tagihanList->sum(function ($t) {
            return (float) $t->pembayaran
                ->filter(fn ($p) => $this->nilaiEnum($p->status_verifikasi) === StatusVerifikasi::Disetujui->value)
                ->sum(fn ($p) => (float) ($p->nominal ?? 0));
        });
        $tunggakanKeuangan = max(0, $targetKeuangan - $realisasiKeuangan);
        $persentaseKeuangan = $targetKeuangan > 0
            ? round(($realisasiKeuangan / $targetKeuangan) * 100, 1)
            : 0.0;

        // 4. Rekap per tingkat kelas (I - VI)
        $tingkatMap = [
            'I' => 1,
            'II' => 2,
            'III' => 3,
            'IV' => 4,
            'V' => 5,
            'VI' => 6,
        ];

        $rombelList = Rombel::query()
            ->with('keanggotaan')
            ->get();

        $rekapPerTingkat = collect($tingkatMap)->map(function (int $angkaTingkat, string $romawiTingkat) use ($rombelList, $tagihanList) {
            $rombelTingkat = $rombelList->filter(function ($r) use ($angkaTingkat, $romawiTingkat) {
                $tingkatRombel = strtoupper(trim((string) ($r->tingkat ?? '')));
                $namaRombel = strtoupper(trim((string) ($r->nama ?? '')));

                return $tingkatRombel === (string) $angkaTingkat
                    || $tingkatRombel === $romawiTingkat
                    || preg_match('/\b'.preg_quote($romawiTingkat, '/').'\b/', $namaRombel) === 1;
            });

            $siswaIds = $rombelTingkat
                ->flatMap(fn ($r) => $r->keanggotaan->pluck('siswa_id'))
                ->filter()
                ->unique()
                ->values();

            $tagihanTingkat = $tagihanList->filter(fn ($t) => $siswaIds->contains($t->siswa_id));
            $targetTingkat = (float) $tagihanTingkat->sum(fn ($t) => (float) ($t->nominal ?? 0));
            $tercapaiTingkat = (float) $tagihanTingkat->sum(function ($t) {
                return (float) $t->pembayaran
                    ->filter(fn ($p) => $this->nilaiEnum($p->status_verifikasi) === StatusVerifikasi::Disetujui->value)
                    ->sum(fn ($p) => (float) ($p->nominal ?? 0));
            });

            $persenTingkat = $targetTingkat > 0
                ? round(($tercapaiTingkat / $targetTingkat) * 100, 1)
                : 0.0;

            return [
                'tingkat' => $romawiTingkat,
                'total_santri' => $siswaIds->count(),
                'tercapai' => $tercapaiTingkat,
                'persentase' => $persenTingkat,
            ];
        })->values();

        $rekapPerKelas = $rombelList->sortBy(['tingkat', 'nama'])->map(function (Rombel $rombel) use ($tagihanList): array {
            $siswaIds = $rombel->keanggotaan->pluck('siswa_id')->filter()->unique()->values();
            $tagihanKelas = $tagihanList->whereIn('siswa_id', $siswaIds->all());
            $targetKelas = (float) $tagihanKelas->sum(fn ($t) => (float) ($t->nominal ?? 0));
            $tercapaiKelas = (float) $tagihanKelas->sum(function ($t) {
                return (float) $t->pembayaran
                    ->filter(fn ($p) => $this->nilaiEnum($p->status_verifikasi) === StatusVerifikasi::Disetujui->value)
                    ->sum(fn ($p) => (float) ($p->nominal ?? 0));
            });

            return [
                'kelas' => $rombel->nama,
                'tingkat' => $rombel->tingkat,
                'total_santri' => $siswaIds->count(),
                'target' => $targetKelas,
                'tercapai' => $tercapaiKelas,
                'persentase' => $targetKelas > 0 ? round(($tercapaiKelas / $targetKelas) * 100, 1) : 0.0,
            ];
        })->values();

        $tanggalTren = PresensiSiswa::query()
            ->when($bulanFilter !== null, fn ($q) => $q->whereMonth('tanggal', $bulanFilter))
            ->when($bulanFilter === null, fn ($q) => $q->whereDate('tanggal', '>=', now()->subDays(30)->toDateString()))
            ->distinct()
            ->orderByDesc('tanggal')
            ->limit(10)
            ->pluck('tanggal')
            ->reverse()
            ->values();

        $siswaTrenPerTanggal = PresensiSiswa::query()
            ->whereIn('tanggal', $tanggalTren->all())
            ->get(['tanggal', 'status'])
            ->groupBy(fn ($p) => $p->tanggal instanceof \DateTimeInterface ? $p->tanggal->format('Y-m-d') : substr((string) $p->tanggal, 0, 10));

        $pegawaiTrenPerTanggal = PresensiPegawai::query()
            ->where('status_validasi', $statusValidPegawai)
            ->whereIn('tanggal', $tanggalTren->all())
            ->get(['tanggal', 'status'])
            ->groupBy(fn ($p) => $p->tanggal instanceof \DateTimeInterface ? $p->tanggal->format('Y-m-d') : substr((string) $p->tanggal, 0, 10));

        $trenPresensi = $tanggalTren->map(function ($tanggal) use ($siswaTrenPerTanggal, $pegawaiTrenPerTanggal): array {
            $kunci = $tanggal instanceof \DateTimeInterface ? $tanggal->format('Y-m-d') : substr((string) $tanggal, 0, 10);
            $logsSiswa = $siswaTrenPerTanggal->get($kunci, collect());
            $logsPegawai = $pegawaiTrenPerTanggal->get($kunci, collect());
            $hadirS = $logsSiswa->filter(fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Hadir->value)->count();
            $hadirP = $logsPegawai->filter(fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiPegawai::Hadir->value)->count();

            return [
                'tanggal' => $kunci,
                'label' => \Illuminate\Support\Carbon::parse($kunci)->translatedFormat('d M'),
                'siswa' => $logsSiswa->count() > 0 ? round(($hadirS / $logsSiswa->count()) * 100, 1) : null,
                'pendidik' => $logsPegawai->count() > 0 ? round(($hadirP / $logsPegawai->count()) * 100, 1) : null,
            ];
        })->values();

        // 5. Pengumuman terbit
        $daftarPengumuman = $this->queryPengumumanTayang()
            ->with(['kategori', 'sasaran.peran', 'sasaran.rombel', 'lampiran'])
            ->limit(5)
            ->get();

        return view('kepala-sekolah.dashboard', [
            'statistik' => [
                'total_siswa' => $totalSiswa,
                'total_pegawai' => $totalPegawai,
                'total_pembayaran' => $totalPembayaran,
            ],
            'ringkasan' => [
                'presensi_siswa' => $presensiSiswaPersen,
                'presensi_pendidik' => $presensiPendidikPersen,
                'realisasi_keuangan' => $realisasiKeuangan,
                'tunggakan_keuangan' => $tunggakanKeuangan,
            ],
            'rekapPresensi' => [
                'hadir_persen' => $totalLogSiswa > 0 ? round(($hadirSiswaCount / $totalLogSiswa) * 100, 1) : null,
                'izin_persen' => $totalLogSiswa > 0 ? round(($izinSiswaCount / $totalLogSiswa) * 100, 1) : null,
                'sakit_persen' => $totalLogSiswa > 0 ? round(($sakitSiswaCount / $totalLogSiswa) * 100, 1) : null,
                'alpa_persen' => $totalLogSiswa > 0 ? round(($alpaSiswaCount / $totalLogSiswa) * 100, 1) : null,
            ],
            'keuangan' => [
                'target' => $targetKeuangan,
                'realisasi' => $realisasiKeuangan,
                'persentase' => $persentaseKeuangan,
                'defisit' => $tunggakanKeuangan,
            ],
            'rekapPerTingkat' => $rekapPerTingkat,
            'rekapPerKelas' => $rekapPerKelas,
            'trenPresensi' => $trenPresensi,
            'daftarPengumuman' => $daftarPengumuman,
        ]);
    }

    /**
     * Query dasar pengumuman berstatus terbit yang sedang dalam rentang waktu tayang.
     *
     * @return Builder<Pengumuman>
     */
    private function queryPengumumanTayang(): Builder
    {
        $hariIniWib = now('Asia/Jakarta')->toDateString();

        $query = Pengumuman::query()
            ->where('status', StatusPengumuman::Terbit->value)
            ->where(function ($q) use ($hariIniWib): void {
                $q->whereNull('tanggal_terbit')
                    ->orWhereDate('tanggal_terbit', '<=', $hariIniWib);
            })
            ->where(function ($q) use ($hariIniWib): void {
                $q->whereNull('tayang_selesai')
                    ->orWhereDate('tayang_selesai', '>=', $hariIniWib);
            })
            ->orderByDesc('disematkan');

        $driver = DB::connection()->getDriverName();
        if ($driver === 'pgsql') {
            $query->orderByRaw('tanggal_terbit DESC NULLS LAST');
        } else {
            $query->orderByRaw('tanggal_terbit IS NULL ASC')->orderByDesc('tanggal_terbit');
        }

        return $query->orderByDesc('id');
    }

    private function nilaiEnum(mixed $value): string
    {
        if ($value instanceof \BackedEnum) {
            return strtolower((string) $value->value);
        }

        if ($value instanceof \UnitEnum) {
            return strtolower($value->name);
        }

        return strtolower(trim((string) $value));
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
