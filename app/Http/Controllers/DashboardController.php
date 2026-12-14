<?php

namespace App\Http\Controllers;

use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusPresensiSiswa;
use App\Enums\StatusValidasiPresensi;
use App\Enums\StatusVerifikasi;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Support\PengumumanDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function operator(): View
    {
        return view('operator.dashboard', [
            'statistik' => [
                'total_siswa' => Siswa::query()->count(),
                'total_pegawai' => Pegawai::query()->count(),
                'total_rombel' => Rombel::query()->count(),
                'total_pengguna' => Pengguna::query()->count(),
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

        $daftarSiswa = $rombelId !== null
            ? Siswa::query()
                ->with(['presensi', 'tagihan.pembayaran'])
                ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombelId))
                ->when($search !== '', function ($q) use ($search): void {
                    $q->where(function ($sub) use ($search): void {
                        $sub->where('nama_lengkap', 'like', '%'.$search.'%')
                            ->orWhere('nisn', 'like', '%'.$search.'%');
                    });
                })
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

        $jumlahSiswa = $daftarSiswa->count();
        $semester = $rombel?->tahunAjaran?->semester()->where('aktif', true)->first();

        $daftarPengumuman = $pengguna instanceof Pengguna
            ? PengumumanDashboard::ambil($pengguna, $rombelId)
            : collect();

        return view('wali-kelas.dashboard', [
            'rombel' => $rombel,
            'tahunAjaran' => $rombel?->tahunAjaran,
            'semester' => $semester,
            'pegawai' => $pengguna?->pegawai,
            'daftarSiswa' => $daftarSiswa,
            'daftarPengumuman' => $daftarPengumuman,
            'statistik' => [
                'total_siswa' => $jumlahSiswa,
                'jumlah_siswa' => $jumlahSiswa,
                'hadir_hari_ini' => $hadirHariIni,
                'izin_sakit' => $izinHariIni + $sakitHariIni,
                'alpa' => $alpaHariIni,
            ],
        ]);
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

    public function kepala(Request $request): View
    {
        $bulan = $request->integer('bulan');
        $bulanFilter = ($bulan >= 1 && $bulan <= 12) ? $bulan : null;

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
        $hadirSiswa = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Hadir->value
        )->count();
        $izinSiswa = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Izin->value
        )->count();
        $sakitSiswa = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Sakit->value
        )->count();
        $alpaSiswa = $barisPresensiSiswa->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Alpa->value
        )->count();

        $statusValidPegawai = StatusValidasiPresensi::Valid->value;
        $presensiPegawaiQuery = PresensiPegawai::query()->where('status_validasi', $statusValidPegawai);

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
        $hadirPegawai = $barisPresensiPegawai->filter(
            fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiPegawai::Hadir->value
        )->count();

        $presensiSiswaPersen = $totalLogSiswa > 0 ? round(($hadirSiswa / $totalLogSiswa) * 100, 1) : null;
        $presensiPendidikPersen = $totalLogPegawai > 0 ? round(($hadirPegawai / $totalLogPegawai) * 100, 1) : null;

        $tagihanList = Tagihan::query()->with('pembayaran')->get();
        $targetKeuangan = (float) $tagihanList->sum(fn ($t) => (float) ($t->nominal ?? 0));
        $realisasiKeuangan = (float) $tagihanList->sum(function ($t) {
            return (float) $t->pembayaran
                ->filter(fn ($p) => $this->nilaiEnum($p->status_verifikasi) === StatusVerifikasi::Disetujui->value)
                ->sum(fn ($p) => (float) ($p->nominal ?? 0));
        });
        $tunggakanKeuangan = max(0, $targetKeuangan - $realisasiKeuangan);
        $persentaseKeuangan = $targetKeuangan > 0 ? round(($realisasiKeuangan / $targetKeuangan) * 100, 1) : 0.0;

        $rombelList = Rombel::query()
            ->with('keanggotaan')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        $rekapPerKelas = $rombelList->map(function (Rombel $rombel) use ($tagihanList): array {
            $siswaIds = $rombel->keanggotaan
                ->pluck('siswa_id')
                ->filter()
                ->unique()
                ->values();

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

        $siswaTren = PresensiSiswa::query()
            ->whereIn('tanggal', $tanggalTren->all())
            ->get(['tanggal', 'status']);

        $pegawaiTren = PresensiPegawai::query()
            ->where('status_validasi', $statusValidPegawai)
            ->whereIn('tanggal', $tanggalTren->all())
            ->get(['tanggal', 'status']);

        $siswaTrenPerTanggal = $siswaTren->groupBy(
            fn ($p) => $p->tanggal instanceof \DateTimeInterface
                ? $p->tanggal->format('Y-m-d')
                : (string) $p->tanggal
        );

        $pegawaiTrenPerTanggal = $pegawaiTren->groupBy(
            fn ($p) => $p->tanggal instanceof \DateTimeInterface
                ? $p->tanggal->format('Y-m-d')
                : (string) $p->tanggal
        );

        $trenPresensi = $tanggalTren->map(function ($tanggal) use ($siswaTrenPerTanggal, $pegawaiTrenPerTanggal): array {
            $kunci = $tanggal instanceof \DateTimeInterface
                ? $tanggal->format('Y-m-d')
                : substr((string) $tanggal, 0, 10);

            $logsSiswa = $siswaTrenPerTanggal->get($kunci, collect());
            $logsPegawai = $pegawaiTrenPerTanggal->get($kunci, collect());

            $hadirSiswaHarian = $logsSiswa->filter(
                fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiSiswa::Hadir->value
            )->count();

            $hadirPegawaiHarian = $logsPegawai->filter(
                fn ($p) => $this->nilaiEnum($p->status) === StatusPresensiPegawai::Hadir->value
            )->count();

            return [
                'tanggal' => $kunci,
                'label' => Carbon::parse($kunci)->translatedFormat('d M'),
                'siswa' => $logsSiswa->isNotEmpty()
                    ? round(($hadirSiswaHarian / $logsSiswa->count()) * 100, 1)
                    : null,
                'pendidik' => $logsPegawai->isNotEmpty()
                    ? round(($hadirPegawaiHarian / $logsPegawai->count()) * 100, 1)
                    : null,
            ];
        })->values();

        $pengguna = $request->user();
        $daftarPengumuman = $pengguna instanceof Pengguna
            ? PengumumanDashboard::ambil($pengguna, semuaSasaran: true)
            : collect();

        return view('kepala-sekolah.dashboard', [
            'daftarPengumuman' => $daftarPengumuman,
            'statistik' => [
                'total_siswa' => Siswa::query()->count(),
                'total_pegawai' => Pegawai::query()->count(),
                'total_pembayaran' => Pembayaran::query()->count(),
            ],
            'ringkasan' => [
                'presensi_siswa' => $presensiSiswaPersen,
                'presensi_pendidik' => $presensiPendidikPersen,
                'realisasi_keuangan' => $realisasiKeuangan,
                'tunggakan_keuangan' => $tunggakanKeuangan,
            ],
            'rekapPresensi' => [
                'hadir_persen' => $totalLogSiswa > 0 ? round(($hadirSiswa / $totalLogSiswa) * 100, 1) : null,
                'izin_persen' => $totalLogSiswa > 0 ? round(($izinSiswa / $totalLogSiswa) * 100, 1) : null,
                'sakit_persen' => $totalLogSiswa > 0 ? round(($sakitSiswa / $totalLogSiswa) * 100, 1) : null,
                'alpa_persen' => $totalLogSiswa > 0 ? round(($alpaSiswa / $totalLogSiswa) * 100, 1) : null,
            ],
            'keuangan' => [
                'target' => $targetKeuangan,
                'realisasi' => $realisasiKeuangan,
                'persentase' => $persentaseKeuangan,
                'defisit' => $tunggakanKeuangan,
            ],
            'rekapPerKelas' => $rekapPerKelas,
            'trenPresensi' => $trenPresensi,
        ]);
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
