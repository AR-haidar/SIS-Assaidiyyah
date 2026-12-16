<?php

namespace App\Http\Controllers\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\TahunAjaran;
use App\Support\IstilahTagihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class RekapPembayaranKepalaController extends Controller
{
    /** Label kartu di Blade; nama jenis tagihan lain dijumlahkan ke "Tagihan Lainnya". */
    private const KATEGORI_TETAP = ['Infaq', 'Uang Buku', 'Wisata', 'Seragam'];

    public function index(Request $request): View
    {
        $data = $this->susun($request);

        return view('kepala-sekolah.rekap-pembayaran', [
            'daftarTahunAjaran' => $data['daftarTahunAjaran'],
            'daftarRombel' => $data['daftarRombel'],
            'rincianKelas' => $data['rincianKelas'],
            'ringkasan' => $data['ringkasan'],
        ]);
    }

    public function pdf(Request $request): Response
    {
        $data = $this->susun($request);
        $kode = str_replace('/', '-', $data['tahunAjaran']?->kode ?? 'semua');

        return Pdf::loadView('kepala-sekolah.rekap-pembayaran-pdf', [
            'namaSekolah' => Sekolah::query()->value('nama') ?: "MI Assa'idiyyah",
            'tahunAjaran' => $data['tahunAjaran'],
            'rincianKelas' => $data['rincianKelas'],
            'ringkasan' => $data['ringkasan'],
            'statusFilter' => (string) $request->query('status', ''),
            'dicetakPada' => now('Asia/Jakarta'),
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

        $rombelId = $request->integer('rombel_id');
        $rombelDipakai = $daftarRombel->contains('id', $rombelId)
            ? $daftarRombel->where('id', $rombelId)->values()
            : $daftarRombel;

        // Satu query agregat untuk semua rombel: target dan realisasi (pembayaran disetujui).
        $agregat = ($tahun && $rombelDipakai->isNotEmpty())
            ? DB::table('siswa_rombel as sr')
                ->join('siswa as s', 's.id', '=', 'sr.siswa_id')
                ->join('tagihan as t', fn ($j) => $j
                    ->on('t.siswa_id', '=', 'sr.siswa_id')
                    ->where('t.tahun_ajaran_id', $tahun->getKey())
                    ->whereNull('t.dihapus_pada'))
                ->whereIn('sr.rombel_id', $rombelDipakai->pluck('id')->all())
                ->whereNull('s.dihapus_pada')
                ->groupBy('sr.rombel_id')
                ->selectRaw(
                    'sr.rombel_id, SUM(t.nominal) AS target, '
                    .'SUM(CASE WHEN EXISTS (SELECT 1 FROM pembayaran p WHERE p.tagihan_id = t.id '
                    .'AND p.status_verifikasi = ? AND p.dihapus_pada IS NULL) THEN t.nominal ELSE 0 END) AS realisasi',
                    [StatusVerifikasi::Disetujui->value],
                )
                ->get()
                ->keyBy('rombel_id')
            : collect();

        $status = (string) $request->query('status', '');

        $rincianKelas = $rombelDipakai
            ->map(function (Rombel $rombel) use ($agregat): array {
                $baris = $agregat->get($rombel->getKey());
                $target = (float) ($baris->target ?? 0);
                $realisasi = (float) ($baris->realisasi ?? 0);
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
        $totalTunggakan = (float) $rincianKelas->sum('tunggakan');

        return [
            'tahunAjaran' => $tahun,
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarRombel' => $daftarRombel,
            'rincianKelas' => $rincianKelas,
            'ringkasan' => [
                'target' => $totalTarget > 0 ? $totalTarget : null,
                'tunggakan' => $totalTarget > 0 ? $totalTunggakan : null,
                'per_kategori' => $this->perKategori($rincianKelas->pluck('rombel_id')->all(), $tahun?->getKey()),
            ],
        ];
    }

    /**
     * Total nominal tagihan per kategori, mengikuti label tetap di Blade.
     *
     * @param  list<int>  $rombelIds
     * @return array<string, float>
     */
    private function perKategori(array $rombelIds, ?int $tahunId): array
    {
        $perJenis = ($rombelIds === [] || $tahunId === null)
            ? collect()
            : DB::table('siswa_rombel as sr')
                ->join('siswa as s', 's.id', '=', 'sr.siswa_id')
                ->join('tagihan as t', fn ($j) => $j
                    ->on('t.siswa_id', '=', 'sr.siswa_id')
                    ->where('t.tahun_ajaran_id', $tahunId)
                    ->whereNull('t.dihapus_pada'))
                ->join('jenis_tagihan as j', 'j.id', '=', 't.jenis_tagihan_id')
                ->whereIn('sr.rombel_id', $rombelIds)
                ->whereNull('s.dihapus_pada')
                ->groupBy('j.nama')
                ->selectRaw('j.nama, SUM(t.nominal) AS total')
                ->pluck('total', 'nama');

        $perJenisNormal = collect();
        foreach ($perJenis as $namaAsli => $total) {
            $namaTampil = IstilahTagihan::gunakanInfaq((string) $namaAsli);
            $perJenisNormal[$namaTampil] = (float) ($perJenisNormal[$namaTampil] ?? 0) + (float) $total;
        }

        $hasil = [];
        foreach (self::KATEGORI_TETAP as $nama) {
            $hasil[$nama] = (float) ($perJenisNormal[$nama] ?? 0);
        }
        $hasil['Tagihan Lainnya'] = (float) $perJenisNormal->except(self::KATEGORI_TETAP)->sum();

        return $hasil;
    }
}
