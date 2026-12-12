<?php

namespace App\Http\Controllers\Pustakawan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Support\PencarianPustakawan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $filter = $request->validate(['q' => ['nullable', 'string', 'max:'.Buku::MAKS_JUDUL_KARAKTER]]);

        $katalog = Buku::untukKatalog()
            ->with(['kategori:id,nama', 'sampul:id,mime', 'naskah:id,mime,path']);

        $kataKunci = trim($filter['q'] ?? '');
        PencarianPustakawan::terapkan($katalog, $kataKunci, 'judul', 'penulis');

        $data = [
            'katalog' => $katalog->latest(Buku::CREATED_AT)->orderByDesc('id')
                ->get(['id', 'judul', 'penulis', 'sampul_berkas_id', 'naskah_berkas_id'])
                ->filter(fn (Buku $buku) => $buku->naskah?->tersediaDiPenyimpanan()),
            'kataKunci' => $kataKunci,
        ];

        if ($request->header('X-Catalog-Fragment') === '1') {
            return response()->view('perpustakaan.partials.hasil-katalog', $data)
                ->header('Vary', 'X-Catalog-Fragment');
        }

        return response()->view('perpustakaan.dashboard', $data + [
            'peran' => 'pustakawan',
            'totalBuku' => Buku::count(),
            'totalKategori' => KategoriBuku::count(),
        ])->header('Vary', 'X-Catalog-Fragment');
    }
}
