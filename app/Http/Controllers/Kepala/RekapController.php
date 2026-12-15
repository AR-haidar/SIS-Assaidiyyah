<?php

namespace App\Http\Controllers\Kepala;

use App\Enums\StatusValidasiPresensi;
use App\Http\Controllers\Controller;
use App\Models\PresensiPegawai;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function absensi(Request $request): View
    {
        return view('kepala-sekolah.rekap-absensi', $this->susunAbsensi($request));
    }

    public function absensiPdf(Request $request): Response
    {
        $data = $this->susunAbsensi($request);
        $data['dicetakPada'] = Carbon::now();

        return Pdf::loadView('kepala-sekolah.rekap-absensi-pdf', $data)
            ->setPaper('a4', 'landscape')
            ->stream('rekap-absensi-'.Carbon::now()->format('Ymd-His').'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function susunAbsensi(Request $request): array
    {
        $periode = trim((string) $request->query('periode', ''));
        $rombelId = $request->query('rombel_id');
        $filterRombelId = (is_numeric($rombelId) && (int) $rombelId > 0) ? (int) $rombelId : null;

        $kataCari = mb_strtolower(trim((string) $request->query('cari', $request->query('q', ''))));
        $urutan = (string) $request->query('urutan', 'kelas_asc');
        $urutanValid = ['kelas_asc', 'hadir_desc', 'hadir_asc', 'alpa_asc'];
        if (! in_array($urutan, $urutanValid, true)) {
            $urutan = 'kelas_asc';
        }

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
            'alpa_asc' => $matriksRombel->sortBy('alpa_persen')->values(),
            default => $matriksRombel->values(),
        };

        $presensiSiswaFilter = fn (Builder $q) => $q
            ->when($filterRombelId !== null, function (Builder $sub) use ($filterRombelId): void {
                $sub->whereHas('siswa.keanggotaanRombel', fn (Builder $rk) => $rk->where('rombel_id', $filterRombelId));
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

        $labelPeriode = collect([
            ['nilai' => 'hari-ini', 'label' => 'Hari Ini'],
            ['nilai' => 'bulan-ini', 'label' => 'Bulan Ini'],
            ['nilai' => 'semester-ini', 'label' => 'Semester Ini'],
        ])->firstWhere('nilai', $periode)['label'] ?? 'Semua Periode';

        $labelRombel = $filterRombelId !== null
            ? ($daftarRombel->firstWhere('id', $filterRombelId)?->nama ?? 'Semua Kelas')
            : 'Semua Kelas';

        $labelUrutan = [
            'kelas_asc' => 'Kelas A-Z',
            'hadir_desc' => 'Hadir tertinggi',
            'hadir_asc' => 'Hadir terendah',
            'alpa_asc' => 'Alpa terendah',
        ][$urutan];

        return [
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
            'filter' => [
                'periode' => $periode,
                'periode_label' => $labelPeriode,
                'rombel_id' => $filterRombelId,
                'rombel_label' => $labelRombel,
                'cari' => $kataCari,
                'urutan' => $urutan,
                'urutan_label' => $labelUrutan,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
            ],
        ];
    }

    public function pembayaran(Request $request): View
    {
        $tahunAjaranId = $request->query('tahun_ajaran_id');
        $rombelId = $request->query('rombel_id');

        $daftarTahunAjaran = TahunAjaran::query()
            ->orderByDesc('aktif')
            ->orderByDesc('kode')
            ->get();

        $daftarRombel = Rombel::query()
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        $rincianKelas = $daftarRombel
            ->when(
                is_numeric($rombelId) && (int) $rombelId > 0,
                fn ($col) => $col->where('id', (int) $rombelId)
            )
            ->values()
            ->map(function (Rombel $rombel) use ($tahunAjaranId): array {
                $tagihanQuery = Tagihan::query()
                    ->whereHas('siswa.keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombel->getKey()))
                    ->when(
                        is_numeric($tahunAjaranId) && (int) $tahunAjaranId > 0,
                        fn ($q) => $q->where('tahun_ajaran_id', (int) $tahunAjaranId)
                    );

                $target = (float) (clone $tagihanQuery)->sum('nominal');
                $realisasi = (float) (clone $tagihanQuery)
                    ->whereHas('pembayaran', fn ($q) => $q->where('status_verifikasi', 'disetujui'))
                    ->sum('nominal');
                $tunggakan = max(0.0, $target - $realisasi);
                $rasio = $target > 0 ? round(($realisasi / $target) * 100, 1) : 0.0;
                $jumlahSiswa = $rombel->keanggotaan()->count();

                return [
                    'kelas' => $rombel->nama,
                    'jumlah_siswa' => $jumlahSiswa,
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
