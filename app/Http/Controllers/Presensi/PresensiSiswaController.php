<?php

namespace App\Http\Controllers\Presensi;

use App\Actions\Presensi\CatatPresensiSiswa;
use App\Enums\StatusPresensiSiswa;
use App\Http\Controllers\Controller;
use App\Http\Requests\Presensi\CatatPresensiSiswaRequest;
use App\Models\Pengguna;
use App\Models\PresensiSiswa;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresensiSiswaController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $tanggalInput = trim((string) $request->query('tanggal', now()->format('Y-m-d')));
        $tanggal = $this->normalisasiTanggal($tanggalInput);
        $rombelId = $request->query('rombel_id');

        $peranAktif = (string) ($request->session()->get('peran_aktif') ?? '');
        $isWaliKelas = $peranAktif === 'wali_kelas' || $pengguna->punyaPeran('wali_kelas');

        $daftarRombel = Rombel::query()
            ->with('tahunAjaran')
            ->when($isWaliKelas, function ($q) use ($pengguna): void {
                $q->whereHas('waliKelas', fn ($sub) => $sub->where('pengguna_id', $pengguna->getKey()));
            })
            ->orderByDesc('id')
            ->get();

        $rombelTerpilih = (is_numeric($rombelId) && (int) $rombelId > 0)
            ? $daftarRombel->firstWhere('id', (int) $rombelId)
            : $daftarRombel->first();

        if ($isWaliKelas && ! ($rombelTerpilih instanceof Rombel)) {
            $rombelTerpilih = $daftarRombel->first();
        }

        $daftarSiswa = ($rombelTerpilih instanceof Rombel)
            ? Siswa::query()
                ->with([
                    'presensi' => fn ($q) => $q->whereDate('tanggal', $tanggal),
                    'keanggotaanRombel.rombel',
                ])
                ->whereHas('keanggotaanRombel', fn ($sub) => $sub->where('rombel_id', $rombelTerpilih->getKey()))
                ->orderBy('nama_lengkap')
                ->get()
            : collect();

        $rekapHarian = ($rombelTerpilih instanceof Rombel)
            ? PresensiSiswa::query()
                ->whereDate('tanggal', $tanggal)
                ->whereHas('siswa.keanggotaanRombel', fn ($sub) => $sub->where('rombel_id', $rombelTerpilih->getKey()))
                ->get()
            : collect();

        return view('wali-kelas.input-presensi', [
            'tanggal' => $tanggal,
            'daftarRombel' => $daftarRombel,
            'rombelTerpilih' => $rombelTerpilih,
            'daftarSiswa' => $daftarSiswa,
            'rekapHarian' => $rekapHarian,
            'opsiStatus' => StatusPresensiSiswa::opsi(),
        ]);
    }

    public function rekapWaliKelas(Request $request): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $bulan = trim((string) $request->query('bulan', ''));
        $tahun = trim((string) $request->query('tahun', ''));

        $rombel = Rombel::query()
            ->with(['tahunAjaran', 'waliKelas'])
            ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
            ->orderByDesc('id')
            ->first();

        $daftarSiswa = Siswa::query()
            ->with(['presensi' => function ($q) use ($bulan, $tahun): void {
                if ($bulan !== '' && is_numeric($bulan)) {
                    $q->whereMonth('tanggal', (int) $bulan);
                }
                if ($tahun !== '' && is_numeric($tahun)) {
                    $q->whereYear('tanggal', (int) $tahun);
                }
            }])
            ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombel?->getKey() ?? 0))
            ->orderBy('nama_lengkap')
            ->get();

        $rekapSiswa = $daftarSiswa->map(function (Siswa $siswa): array {
            $logs = $siswa->presensi;
            $hadir = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'hadir')->count();
            $izin = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'izin')->count();
            $sakit = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'sakit')->count();
            $alpa = $logs->filter(fn ($p) => ($p->status?->value ?? (string) $p->status) === 'alpa')->count();
            $totalHari = $logs->count();
            $persentase = $totalHari > 0 ? round(($hadir / $totalHari) * 100, 1) : 0.0;

            return [
                'nama_lengkap' => $siswa->nama_lengkap,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'persentase' => $persentase,
            ];
        });

        $semuaLog = $daftarSiswa->flatMap(fn (Siswa $siswa) => $siswa->presensi);

        $mingguBuckets = [
            1 => ['label' => 'Minggu 1', 'rentang' => 'Tgl 1–7', 'hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0],
            2 => ['label' => 'Minggu 2', 'rentang' => 'Tgl 8–14', 'hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0],
            3 => ['label' => 'Minggu 3', 'rentang' => 'Tgl 15–21', 'hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0],
            4 => ['label' => 'Minggu 4', 'rentang' => 'Tgl 22–31', 'hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0],
        ];

        $totalKomposisi = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

        foreach ($semuaLog as $log) {
            $statusKode = strtolower((string) ($log->status?->value ?? $log->status ?? ''));
            if (! array_key_exists($statusKode, $totalKomposisi)) {
                continue;
            }

            $totalKomposisi[$statusKode]++;

            $hari = 1;
            if (! empty($log->tanggal)) {
                try {
                    $hari = (int) Carbon::parse((string) $log->tanggal)->day;
                } catch (\Throwable) {
                    $hari = 1;
                }
            }

            $indexMinggu = $hari <= 7 ? 1 : ($hari <= 14 ? 2 : ($hari <= 21 ? 3 : 4));
            $mingguBuckets[$indexMinggu][$statusKode]++;
        }

        $distribusiMingguan = collect($mingguBuckets)->map(function (array $bucket): array {
            $total = $bucket['hadir'] + $bucket['izin'] + $bucket['sakit'] + $bucket['alpa'];

            return array_merge($bucket, [
                'total' => $total,
                'hadir_persen' => $total > 0 ? round(($bucket['hadir'] / $total) * 100, 1) : 0.0,
                'izin_persen' => $total > 0 ? round(($bucket['izin'] / $total) * 100, 1) : 0.0,
                'sakit_persen' => $total > 0 ? round(($bucket['sakit'] / $total) * 100, 1) : 0.0,
                'alpa_persen' => $total > 0 ? round(($bucket['alpa'] / $total) * 100, 1) : 0.0,
            ]);
        })->values();

        $grandTotal = array_sum($totalKomposisi);
        $komposisiStatus = [
            'total' => $grandTotal,
            'hadir' => $totalKomposisi['hadir'],
            'izin' => $totalKomposisi['izin'],
            'sakit' => $totalKomposisi['sakit'],
            'alpa' => $totalKomposisi['alpa'],
            'hadir_persen' => $grandTotal > 0 ? round(($totalKomposisi['hadir'] / $grandTotal) * 100, 1) : 0.0,
            'izin_persen' => $grandTotal > 0 ? round(($totalKomposisi['izin'] / $grandTotal) * 100, 1) : 0.0,
            'sakit_persen' => $grandTotal > 0 ? round(($totalKomposisi['sakit'] / $grandTotal) * 100, 1) : 0.0,
            'alpa_persen' => $grandTotal > 0 ? round(($totalKomposisi['alpa'] / $grandTotal) * 100, 1) : 0.0,
        ];

        return view('wali-kelas.presensi-absensi', [
            'rombelTerpilih' => $rombel,
            'rekapSiswa' => $rekapSiswa,
            'distribusiMingguan' => $distribusiMingguan,
            'komposisiStatus' => $komposisiStatus,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
    }

    public function riwayatSiswa(Request $request): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $bulan = $request->integer('bulan');
        $bulanTerpilih = $bulan >= 1 && $bulan <= 12 ? $bulan : null;
        $daftarSemester = Semester::query()
            ->whereHas('tahunAjaran', fn ($query) => $query->aktif())
            ->orderBy('tanggal_mulai')
            ->get();
        $kodeSemester = $request->query('semester');
        $semester = $daftarSemester->first(fn (Semester $item) => $item->nama->value === $kodeSemester);

        $siswa = Siswa::query()
            ->with(['keanggotaanRombel.rombel.waliKelas', 'keanggotaanRombel.rombel.tahunAjaran'])
            ->where('pengguna_id', $pengguna->getKey())
            ->first();

        $riwayatPresensi = collect();
        if ($siswa instanceof Siswa) {
            $riwayatPresensi = PresensiSiswa::query()
                ->where('siswa_id', $siswa->getKey())
                ->when($semester, fn ($query) => $query
                    ->whereDate('tanggal', '>=', $semester->tanggal_mulai)
                    ->whereDate('tanggal', '<=', $semester->tanggal_selesai))
                ->when($bulanTerpilih, fn ($query) => $query->whereMonth('tanggal', $bulanTerpilih))
                ->orderByDesc('tanggal')
                ->get();
        }

        return view('siswa.absensi', [
            'siswa' => $siswa,
            'riwayatPresensi' => $riwayatPresensi,
            'daftarSemester' => $daftarSemester,
            'semesterTerpilih' => $semester,
            'bulanTerpilih' => $bulanTerpilih,
        ]);
    }

    public function store(
        CatatPresensiSiswaRequest $request,
        CatatPresensiSiswa $catatPresensiSiswa,
    ): RedirectResponse {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $validated = $request->validated();

        $daftarItem = [];
        foreach ($validated['presensi'] as $item) {
            $daftarItem[] = [
                'siswa_id' => (int) $item['siswa_id'],
                'status' => (string) $item['status'],
                'keterangan' => $item['keterangan'] ?? null,
            ];
        }

        $peranAktif = (string) ($request->session()->get('peran_aktif') ?? '');
        $isWaliKelas = $peranAktif === 'wali_kelas' || $pengguna->punyaPeran('wali_kelas');

        if ($isWaliKelas) {
            $rombelIdsDiampu = Rombel::query()
                ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
                ->pluck('id');

            $siswaIdsDiizinkan = Siswa::query()
                ->whereHas('keanggotaanRombel', fn ($q) => $q->whereIn('rombel_id', $rombelIdsDiampu))
                ->pluck('id')
                ->flip();

            foreach ($daftarItem as $item) {
                if (! $siswaIdsDiizinkan->has((int) $item['siswa_id'])) {
                    return back()->withErrors([
                        'presensi' => ['Terdapat siswa di luar kelas binaan Anda.'],
                    ]);
                }
            }
        }

        $catatPresensiSiswa->handle(
            tanggal: (string) $validated['tanggal'],
            daftarItem: $daftarItem,
            pencatat: $pengguna,
        );

        return back()->with('status', 'Presensi siswa berhasil disimpan.');
    }

    private function normalisasiTanggal(string $input): string
    {
        try {
            return Carbon::parse($input)->format('Y-m-d');
        } catch (\Throwable) {
            return now()->format('Y-m-d');
        }
    }
}
