<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Controller;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function absensi(Request $request): View
    {
        $rombelId = $request->query('rombel_id');
        $filterRombelId = (is_numeric($rombelId) && (int) $rombelId > 0) ? (int) $rombelId : null;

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

        $logsPerRombel = collect();
        if ($targetIds !== []) {
            $barisPresensi = PresensiSiswa::query()
                ->join('siswa_rombel', 'siswa_rombel.siswa_id', '=', 'presensi_siswa.siswa_id')
                ->whereIn('siswa_rombel.rombel_id', $targetIds)
                ->whereNull('presensi_siswa.dihapus_pada')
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

        $totalSiswaLogs = PresensiSiswa::query()->count();
        $hadirSiswaLogs = PresensiSiswa::query()->where('status', 'hadir')->count();
        $presensiSiswaPct = $totalSiswaLogs > 0 ? round(($hadirSiswaLogs / $totalSiswaLogs) * 100, 1) : null;

        $totalPegawaiLogs = PresensiPegawai::query()->count();
        $hadirPegawaiLogs = PresensiPegawai::query()->where('status', 'hadir')->count();
        $presensiPendidikPct = $totalPegawaiLogs > 0 ? round(($hadirPegawaiLogs / $totalPegawaiLogs) * 100, 1) : null;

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
                'hari_efektif' => null,
            ],
        ]);
    }

    public function pembayaran(Request $request): View
    {
        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $filterTaId = (is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0) ? (int) $tahunAjaranId : null;

        $rombelId = $request->query('rombel_id');
        $filterRombelId = (is_numeric($rombelId) && (int) $rombelId > 0) ? (int) $rombelId : null;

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
                ->select('siswa_rombel.rombel_id', DB::raw('SUM(tagihan.nominal) AS total_realisasi'))
                ->groupBy('siswa_rombel.rombel_id')
                ->pluck('total_realisasi', 'rombel_id');
        }

        $rincianKelas = $rombelTarget->map(function (Rombel $rombel) use ($targetPerRombel, $realisasiPerRombel): array {
            $id = $rombel->getKey();
            $target = (float) ($targetPerRombel[$id] ?? 0);
            $realisasi = (float) ($realisasiPerRombel[$id] ?? 0);
            $tunggakan = max(0.0, $target - $realisasi);
            $rasio = $target > 0 ? round(($realisasi / $target) * 100, 1) : 0.0;

            return [
                'kelas' => $rombel->nama,
                'jumlah_siswa' => (int) ($rombel->keanggotaan_count ?? 0), // <-- di sini
                'target' => $target,
                'realisasi' => $realisasi,
                'tunggakan' => $tunggakan,
                'rasio' => $rasio,
                'status' => $tunggakan <= 0 && $target > 0 ? 'Tercapai' : 'Berjalan',
            ];
        });

        $totalTarget = (float) $rincianKelas->sum('target');
        $totalTunggakan = (float) $rincianKelas->sum('tunggakan');

        return view('kepala-sekolah.rekap-pembayaran', [
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarRombel' => $daftarRombel,
            'rincianKelas' => $rincianKelas,
            'ringkasan' => [
                'target' => $totalTarget > 0 ? $totalTarget : null,
                'tunggakan' => $totalTarget > 0 ? $totalTunggakan : null,
                'per_kategori' => [],
            ],
        ]);
    }
}
