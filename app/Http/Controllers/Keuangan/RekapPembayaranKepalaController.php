<?php

namespace App\Http\Controllers\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class RekapPembayaranKepalaController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->susun($request);

        return view('kepala-sekolah.rekap-pembayaran', $data);
    }

    public function pdf(Request $request): Response
    {
        $data = $this->susun($request);
        $kode = str_replace('/', '-', $data['tahunAjaran']?->kode ?? 'semua');

        return Pdf::loadView('kepala-sekolah.rekap-pembayaran-pdf', [
            'tahunAjaran' => $data['tahunAjaran'],
            'rincianKelas' => $data['rincianKelas'],
            'ringkasan' => $data['ringkasan'],
            'statusFilter' => $data['filter']['status'],
            'dicetakPada' => now(),
        ])->setPaper('a4', 'landscape')->stream("rekap-pembayaran-{$kode}.pdf");
    }

    /**
     * Satu sumber hitungan untuk halaman dan PDF.
     *
     * @return array<string, mixed>
     */
    private function susun(Request $request): array
    {
        $daftarTahunAjaran = TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get();
        $tahun = $daftarTahunAjaran->firstWhere('id', $request->integer('tahun_ajaran_id'))
            ?? $daftarTahunAjaran->firstWhere('aktif', true)
            ?? $daftarTahunAjaran->first();

        // Hanya rombel pada tahun ajaran terpilih, supaya tagihan tidak terhitung dua kali.
        $daftarRombel = $tahun
            ? Rombel::query()
                ->where('tahun_ajaran_id', $tahun->getKey())
                ->withCount('keanggotaan')
                ->orderBy('tingkat')
                ->orderBy('nama')
                ->get()
            : collect();

        $rombelId = $daftarRombel->firstWhere('id', $request->integer('rombel_id'))?->getKey();
        $rombelDipakai = $rombelId === null ? $daftarRombel : $daftarRombel->where('id', $rombelId);

        $agregat = ($tahun && $rombelDipakai->isNotEmpty())
            ? DB::table('siswa_rombel as sr')
                ->join('siswa as s', 's.id', '=', 'sr.siswa_id')
                ->join('tagihan as t', fn ($j) => $j
                    ->on('t.siswa_id', '=', 'sr.siswa_id')
                    ->where('t.tahun_ajaran_id', $tahun->getKey())
                    ->whereNull('t.dihapus_pada'))
                ->whereIn('sr.rombel_id', $rombelDipakai->pluck('id')->all())
                ->whereNull('s.dihapus_pada')
                ->groupBy('sr.rombel_id', 't.jenis_tagihan_id')
                ->selectRaw(
                    'sr.rombel_id, t.jenis_tagihan_id, SUM(t.nominal) AS target, '
                    .'SUM(CASE WHEN EXISTS (SELECT 1 FROM pembayaran p WHERE p.tagihan_id = t.id '
                    .'AND p.status_verifikasi = ? AND p.dihapus_pada IS NULL) THEN t.nominal ELSE 0 END) AS realisasi',
                    [StatusVerifikasi::Disetujui->value],
                )
                ->get()
                ->groupBy('rombel_id')
            : collect();

        $status = $request->query('status');
        $status = in_array($status, ['lunas', 'belum_lunas'], true) ? $status : '';

        $rincianKelas = $rombelDipakai
            ->map(function (Rombel $rombel) use ($agregat): array {
                $baris = $agregat->get($rombel->getKey(), collect());
                $target = (float) $baris->sum('target');
                $realisasi = (float) $baris->sum('realisasi');
                $tunggakan = max(0.0, round($target - $realisasi, 2));

                return [
                    'rombel_id' => $rombel->getKey(),
                    'kelas' => $rombel->nama,
                    'jumlah_siswa' => $rombel->keanggotaan_count,
                    'target' => $target,
                    'realisasi' => $realisasi,
                    'tunggakan' => $tunggakan,
                    'rasio' => $target > 0 ? round($realisasi / $target * 100, 1) : 0.0,
                    'status' => ($target > 0 && $tunggakan <= 0) ? 'Tercapai' : 'Berjalan',
                ];
            })
            ->when($status === 'lunas', fn (Collection $c) => $c->where('status', 'Tercapai'))
            ->when($status === 'belum_lunas', fn (Collection $c) => $c->where('status', 'Berjalan'))
            ->values();

        $totalTarget = (float) $rincianKelas->sum('target');
        $totalRealisasi = (float) $rincianKelas->sum('realisasi');
        $totalTunggakan = (float) $rincianKelas->sum('tunggakan');

        return [
            'tahunAjaran' => $tahun,
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarRombel' => $daftarRombel,
            'rincianKelas' => $rincianKelas,
            'filter' => [
                'tahun_ajaran_id' => $tahun?->getKey(),
                'rombel_id' => $rombelId ?? '',
                'status' => $status,
            ],
            'ringkasan' => [
                'target' => $totalTarget > 0 ? $totalTarget : null,
                'realisasi' => $totalTarget > 0 ? $totalRealisasi : null,
                'tunggakan' => $totalTarget > 0 ? $totalTunggakan : null,
                ...$this->perKategori($agregat->only($rincianKelas->pluck('rombel_id')->all())->collapse()),
            ],
        ];
    }

    private function perKategori(Collection $agregat): array
    {
        $aktif = JenisTagihan::query()->where('aktif', true)->orderBy('nama')->pluck('nama', 'id');
        $kelompok = $agregat->groupBy(fn ($baris) => $aktif->get($baris->jenis_tagihan_id, 'Tagihan Lainnya'));
        $kategori = [];
        foreach ($aktif->values()->merge($kelompok->keys())->unique()->whenEmpty(fn () => collect(['Tagihan Lainnya'])) as $nama) {
            $baris = $kelompok->get($nama, collect());
            $target = (float) $baris->sum('target');
            $realisasi = (float) $baris->sum('realisasi');
            $kategori[$nama] = [
                'target' => $target,
                'realisasi' => $realisasi,
                'rasio' => $target > 0 ? round($realisasi / $target * 100, 1) : 0.0,
            ];
        }

        return [
            'per_kategori' => array_map(fn (array $nilai): float => $nilai['target'], $kategori),
            'kategori' => $kategori,
        ];
    }
}
