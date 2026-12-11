<?php

namespace App\Http\Controllers\Kepala;

use App\Enums\StatusValidasiPresensi;
use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function absensi(Request $request): View
    {
        $periode = trim((string) $request->query('periode', ''));
        $rombelId = $request->query('rombel_id');
        $filterRombelId = (is_numeric($rombelId) && (int) $rombelId > 0) ? (int) $rombelId : null;

        $kataCari = mb_strtolower(trim((string) $request->query('cari', $request->query('q', ''))));
        $urutan = (string) $request->query('urutan', 'kelas_asc');

        [$tanggalMulai, $tanggalSelesai] = $this->rentangPeriode($periode);

        $daftarRombel = Rombel::query()
            ->with(['waliKelas'])
            ->withCount('keanggotaan')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        $rombelTarget = $daftarRombel->when(
            $filterRombelId !== null,
            fn ($col) => $col->where('id', $filterRombelId)
        )->values();

        $targetIds = $rombelTarget->pluck('id')->all();

        $logsPerRombel = collect();
        if ($targetIds !== []) {
            $barisPresensi = PresensiSiswa::query()
                ->join('siswa_rombel', 'siswa_rombel.siswa_id', '=', 'presensi_siswa.siswa_id')
                ->whereIn('siswa_rombel.rombel_id', $targetIds)
                ->whereNull('presensi_siswa.dihapus_pada')
                ->when($tanggalMulai !== null && $tanggalSelesai !== null, function ($q) use ($tanggalMulai, $tanggalSelesai): void {
                    $q->whereBetween('presensi_siswa.tanggal', [$tanggalMulai, $tanggalSelesai]);
                })
                ->select('siswa_rombel.rombel_id', 'presensi_siswa.status')
                ->get();

            $logsPerRombel = $barisPresensi->groupBy('rombel_id');
        }

        $matriksRombel = $rombelTarget->map(function (Rombel $rombel) use ($logsPerRombel): array {
            $logs = $logsPerRombel->get($rombel->getKey(), collect());
            $totalLog = $logs->count();
            $hadir = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'hadir')->count();
            $izin = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'izin')->count();
            $sakit = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'sakit')->count();
            $alpa = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'alpa')->count();

            return [
                'kelas' => $rombel->nama,
                'wali_kelas' => $rombel->waliKelas?->nama_lengkap ?? '—',
                'total_siswa' => (int) ($rombel->keanggotaan_count ?? 0),
                'hadir_persen' => $totalLog > 0 ? round(($hadir / $totalLog) * 100, 1) : 0.0,
                'izin_persen' => $totalLog > 0 ? round(($izin / $totalLog) * 100, 1) : 0.0,
                'sakit_persen' => $totalLog > 0 ? round(($sakit / $totalLog) * 100, 1) : 0.0,
                'alpa_persen' => $totalLog > 0 ? round(($alpa / $totalLog) * 100, 1) : 0.0,
            ];
        });

        if ($kataCari !== '') {
            $matriksRombel = $matriksRombel->filter(function (array $baris) use ($kataCari): bool {
                $teks = mb_strtolower(($baris['kelas'] ?? '').' '.($baris['wali_kelas'] ?? ''));

                return mb_strpos($teks, $kataCari) !== false;
            })->values();
        }

        $matriksRombel = match ($urutan) {
            'hadir_desc' => $matriksRombel->sortByDesc('hadir_persen')->values(),
            'hadir_asc' => $matriksRombel->sortBy('hadir_persen')->values(),
            'alpa_desc' => $matriksRombel->sortByDesc('alpa_persen')->values(),
            default => $matriksRombel->values(),
        };

        $presensiSiswaFilter = fn (Builder $q) => $q
            ->when($filterRombelId !== null, function (Builder $sub) use ($filterRombelId): void {
                $sub->whereHas('siswa.keanggotaan', fn (Builder $rk) => $rk->where('rombel_id', $filterRombelId));
            })
            ->when($tanggalMulai !== null && $tanggalSelesai !== null, function (Builder $sub) use ($tanggalMulai, $tanggalSelesai): void {
                $sub->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            });

        $totalSiswaLogs = PresensiSiswa::query()->tap($presensiSiswaFilter)->count();
        $hadirSiswaLogs = PresensiSiswa::query()->tap($presensiSiswaFilter)->where('status', 'hadir')->count();
        $presensiSiswaPct = $totalSiswaLogs > 0 ? round(($hadirSiswaLogs / $totalSiswaLogs) * 100, 1) : null;

        $statusValidPegawai = StatusValidasiPresensi::Valid->value;
        $presensiPegawaiFilter = fn (Builder $q) => $q
            ->where('status_validasi', $statusValidPegawai)
            ->when($tanggalMulai !== null && $tanggalSelesai !== null, function (Builder $sub) use ($tanggalMulai, $tanggalSelesai): void {
                $sub->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            });

        $totalPegawaiLogs = PresensiPegawai::query()->tap($presensiPegawaiFilter)->count();
        $hadirPegawaiLogs = PresensiPegawai::query()->tap($presensiPegawaiFilter)->where('status', 'hadir')->count();
        $presensiPendidikPct = $totalPegawaiLogs > 0 ? round(($hadirPegawaiLogs / $totalPegawaiLogs) * 100, 1) : null;

        $hariEfektif = PresensiSiswa::query()
            ->tap($presensiSiswaFilter)
            ->distinct()
            ->count('tanggal');

        return view('kepala-sekolah.rekap-absensi', [
            'daftarPeriode' => collect([
                ['nilai' => 'hari-ini', 'label' => 'Hari Ini'],
                ['nilai' => 'bulan-ini', 'label' => 'Bulan Ini'],
                ['nilai' => 'semester-ini', 'label' => 'Semester Ini'],
            ]),
            'daftarRombel' => $daftarRombel,
            'matriksRombel' => $matriksRombel,
            'ringkasan' => [
                'presensi_siswa' => $presensiSiswaPct,
                'presensi_pendidik' => $presensiPendidikPct,
                'hari_efektif' => $hariEfektif,
            ],
        ]);
    }

    public function pembayaran(Request $request): View
    {
        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $filterTaId = (is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0) ? (int) $tahunAjaranId : null;

        $rombelId = $request->query('rombel_id');
        $filterRombelId = (is_numeric($rombelId) && (int) $rombelId > 0) ? (int) $rombelId : null;

        $statusFilter = trim((string) $request->query('status', ''));

        $daftarTahunAjaran = TahunAjaran::query()
            ->orderByDesc('aktif')
            ->orderByDesc('kode')
            ->get();

        $daftarRombel = Rombel::query()
            ->withCount('keanggotaan')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        $rombelTarget = $daftarRombel->when(
            $filterRombelId !== null,
            fn ($col) => $col->where('id', $filterRombelId)
        )->values();

        $targetIds = $rombelTarget->pluck('id')->all();

        $targetPerRombel = collect();
        $realisasiPerRombel = collect();

        if ($targetIds !== []) {
            $targetPerRombel = Tagihan::query()
                ->join('siswa_rombel', 'siswa_rombel.siswa_id', '=', 'tagihan.siswa_id')
                ->whereIn('siswa_rombel.rombel_id', $targetIds)
                ->whereNull('tagihan.dihapus_pada')
                ->when($filterTaId !== null, fn ($q) => $q->where('tagihan.tahun_ajaran_id', $filterTaId))
                ->select('siswa_rombel.rombel_id', DB::raw('SUM(tagihan.nominal) AS total_target'))
                ->groupBy('siswa_rombel.rombel_id')
                ->pluck('total_target', 'rombel_id');

            $realisasiPerRombel = Tagihan::query()
                ->join('siswa_rombel', 'siswa_rombel.siswa_id', '=', 'tagihan.siswa_id')
                ->join('pembayaran', 'pembayaran.tagihan_id', '=', 'tagihan.id')
                ->whereIn('siswa_rombel.rombel_id', $targetIds)
                ->whereNull('tagihan.dihapus_pada')
                ->whereNull('pembayaran.dihapus_pada')
                ->where('pembayaran.status_verifikasi', 'disetujui')
                ->when($filterTaId !== null, fn ($q) => $q->where('tagihan.tahun_ajaran_id', $filterTaId))
                ->select('siswa_rombel.rombel_id', DB::raw('SUM(pembayaran.nominal) AS total_realisasi'))
                ->groupBy('siswa_rombel.rombel_id')
                ->pluck('total_realisasi', 'rombel_id');
        }

        $rincianSemua = $rombelTarget->map(function (Rombel $rombel) use ($targetPerRombel, $realisasiPerRombel): array {
            $id = $rombel->getKey();
            $target = (float) ($targetPerRombel[$id] ?? 0);
            $realisasi = (float) ($realisasiPerRombel[$id] ?? 0);
            $tunggakan = max(0.0, $target - $realisasi);
            $rasio = $target > 0 ? round(($realisasi / $target) * 100, 1) : 0.0;
            $lunas = $target > 0 && $tunggakan <= 0;

            return [
                'kelas' => $rombel->nama,
                'jumlah_siswa' => (int) ($rombel->keanggotaan_count ?? 0),
                'target' => $target,
                'realisasi' => $realisasi,
                'tunggakan' => $tunggakan,
                'rasio' => $rasio,
                'status' => $lunas ? 'Lunas' : 'Belum Lunas',
            ];
        });

        if ($statusFilter === 'lunas') {
            $rincianSemua = $rincianSemua->where('status', 'Lunas')->values();
        } elseif ($statusFilter === 'belum_lunas') {
            $rincianSemua = $rincianSemua->where('status', 'Belum Lunas')->values();
        }

        $totalTarget = (float) $rincianSemua->sum('target');
        $totalTunggakan = (float) $rincianSemua->sum('tunggakan');

        // Ambil langsung seluruh jenis tagihan aktif dari tabel jenis_tagihan
        $daftarJenisTagihan = JenisTagihan::query()
            ->where('aktif', true)
            ->orderBy('nama')
            ->get();

        $nominalPerJenisId = Tagihan::query()
            ->whereNull('tagihan.dihapus_pada')
            ->when($filterTaId !== null, fn ($q) => $q->where('tagihan.tahun_ajaran_id', $filterTaId))
            ->when($targetIds !== [], function ($q) use ($targetIds): void {
                $q->whereExists(function ($sub) use ($targetIds): void {
                    $sub->select(DB::raw(1))
                        ->from('siswa_rombel')
                        ->whereColumn('siswa_rombel.siswa_id', 'tagihan.siswa_id')
                        ->whereIn('siswa_rombel.rombel_id', $targetIds);
                });
            })
            ->select('tagihan.jenis_tagihan_id', DB::raw('SUM(tagihan.nominal) AS total_nominal'))
            ->groupBy('tagihan.jenis_tagihan_id')
            ->pluck('total_nominal', 'jenis_tagihan_id');

        $perKategori = [];
        foreach ($daftarJenisTagihan as $jenis) {
            $perKategori[$jenis->nama] = (float) ($nominalPerJenisId[$jenis->id] ?? 0);
        }

        $perHalaman = 10;
        $halamanAktif = LengthAwarePaginator::resolveCurrentPage();
        $itemHalaman = $rincianSemua->slice(($halamanAktif - 1) * $perHalaman, $perHalaman)->values();

        $rincianPaginated = new LengthAwarePaginator(
            $itemHalaman,
            $rincianSemua->count(),
            $perHalaman,
            $halamanAktif,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('kepala-sekolah.rekap-pembayaran', [
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarRombel' => $daftarRombel,
            'rincianKelas' => $rincianPaginated,
            'ringkasan' => [
                'target' => $totalTarget > 0 ? $totalTarget : null,
                'tunggakan' => $totalTarget > 0 ? $totalTunggakan : null,
                'per_kategori' => $perKategori,
            ],
        ]);
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function rentangPeriode(string $periode): array
    {
        $sekarang = Carbon::now();

        return match ($periode) {
            'hari-ini' => [
                $sekarang->copy()->startOfDay()->toDateString(),
                $sekarang->copy()->endOfDay()->toDateString(),
            ],
            'bulan-ini' => [
                $sekarang->copy()->startOfMonth()->toDateString(),
                $sekarang->copy()->endOfMonth()->toDateString(),
            ],
            'semester-ini' => $sekarang->month >= 7
                ? [
                    $sekarang->copy()->month(7)->startOfMonth()->toDateString(),
                    $sekarang->copy()->month(12)->endOfMonth()->toDateString(),
                ]
                : [
                    $sekarang->copy()->month(1)->startOfMonth()->toDateString(),
                    $sekarang->copy()->month(6)->endOfMonth()->toDateString(),
                ],
            default => [null, null],
        };
    }
}
