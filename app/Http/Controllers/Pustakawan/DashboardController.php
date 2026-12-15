<?php

namespace App\Http\Controllers\Pustakawan;

use App\Enums\JenisSasaran;
use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengumuman;
use App\Models\Referensi;
use App\Support\PencarianPustakawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $filter = $request->validate(['q' => ['nullable', 'string', 'max:'.Buku::MAKS_JUDUL_KARAKTER]]);

        if ($request->header('X-Pustakawan-Announcement-Fragment') === '1') {
            return response()
                ->view(
                    'perpustakaan.partials.hasil-pengumuman',
                    $this->dataPengumuman($request)
                )
                ->header(
                    'Vary',
                    'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
                );
        }
        $katalog = Buku::untukKatalog()
            ->with(['kategori:id,nama', 'sampul:id,mime', 'naskah:id,mime,path']);

        $kataKunci = trim($filter['q'] ?? '');
        PencarianPustakawan::terapkan($katalog, $kataKunci, 'judul', 'penulis');

        $data = [
            'katalog' => $katalog->latest(Buku::CREATED_AT)
                ->orderByDesc('id')
                ->get(['id', 'judul', 'penulis', 'sampul_berkas_id', 'naskah_berkas_id'])
                ->filter(fn (Buku $buku) => $buku->naskah?->tersediaDiPenyimpanan()),

            'kataKunci' => $kataKunci,
        ];

        if ($request->header('X-Catalog-Fragment') === '1') {
            return response()->view('perpustakaan.partials.hasil-katalog', $data)
                ->header(
                    'Vary',
                    'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
                );
        }

        return response()->view('perpustakaan.dashboard', $data + $this->dataPengumuman($request) + [
            'peran' => 'pustakawan',
            'totalBuku' => Buku::count(),
            'totalKategori' => KategoriBuku::count(),
        ])->header(
            'Vary',
            'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
        );
    }

    private function dataPengumuman(Request $request): array
    {
        $filter = $request->validate([
            'pengumuman_q' => ['nullable', 'string', 'max:200'],
            'pengumuman_kategori' => ['nullable', 'integer', 'min:1'],
            'pengumuman_halaman' => ['nullable', 'integer', 'min:1'],
        ]);

        $aktif = Pengumuman::terbit()->whereHas('sasaran', function (Builder $sasaran): void {
            $sasaran->where(fn (Builder $pilihan) => $pilihan->where('jenis_sasaran', JenisSasaran::Publik)
                ->orWhere(fn (Builder $peran) => $peran->where('jenis_sasaran', JenisSasaran::Peran)
                    ->whereRelation('peran', 'kode', 'pustakawan')));
        });

        $hasil = (clone $aktif)->with('kategori:id,label')
            ->when(isset($filter['pengumuman_kategori']), fn (Builder $query) => $query->where('kategori_id', $filter['pengumuman_kategori']));
        PencarianPustakawan::terapkanPadaKolom($hasil, trim($filter['pengumuman_q'] ?? ''), ['judul', 'isi'], hurufHilangDanTertukar: true);
        $daftar = $hasil->orderByDesc('disematkan')->orderByRaw('tanggal_terbit DESC NULLS LAST')->orderByDesc('id')
            ->paginate(12, ['*'], 'pengumuman_halaman')->withQueryString()->fragment('pengumuman');

        return [
            'daftarPengumuman' => $daftar,
            'adaPengumumanAktif' => $daftar->total() > 0 || $aktif->exists(),
            'kategoriPengumuman' => Referensi::query()->whereIn('id', $aktif->select('kategori_id'))
                ->orderBy('label')->get(['id', 'label']),
            'filterPengumuman' => $filter,
        ];
    }
}
