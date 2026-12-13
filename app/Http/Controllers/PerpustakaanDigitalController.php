<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Support\PencarianPustakawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PerpustakaanDigitalController extends Controller
{
    public function index(Request $request): Response
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:'.Buku::MAKS_JUDUL_KARAKTER],
            'kategori' => ['nullable', 'integer', Rule::exists('kategori_buku', 'id')->where('aktif', true)->whereNull('dihapus_pada')],
        ]);

        $query = $this->katalog()
            ->when(isset($filter['kategori']), fn ($query) => $query->whereHas('kategori', fn ($query) => $query->whereKey($filter['kategori'])));

        PencarianPustakawan::terapkan($query, trim($filter['q'] ?? ''), 'judul', 'penulis');

        $katalog = $query->latest(Buku::CREATED_AT)
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Buku $buku) => $buku->naskah?->tersediaDiPenyimpanan())
            ->each(fn (Buku $buku) => $buku->setRelation('sampul', $this->sampulTersedia($buku->sampul)));

        $data = ['katalog' => $katalog, 'filter' => $filter];

        if ($request->header('X-Public-Library-Fragment') === '1') {
            return response()->view('perpustakaan.partials.hasil-katalog-publik', $data)
                ->header('Vary', 'X-Public-Library-Fragment');
        }

        return response()->view('perpustakaan-digital', $data + [
            'kategoriBuku' => KategoriBuku::where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
        ])->header('Vary', 'X-Public-Library-Fragment');
    }

    public function detail(Request $request, int $bookId): View
    {
        abort_unless($request->user()->aktif, 403);

        $buku = $this->buku($bookId);
        $buku->setRelation('sampul', $this->sampulTersedia($buku->sampul));

        return view('detail-buku', ['buku' => $buku]);
    }

    public function baca(Request $request, int $bookId): Response
    {
        abort_unless($request->user()->aktif, 403);

        return response()->view('halaman-baca-buku', ['buku' => $this->buku($bookId)])
            ->header('Referrer-Policy', 'same-origin');
    }

    public function sampul(int $bookId): BinaryFileResponse
    {
        $sampul = $this->sampulTersedia($this->buku($bookId)->sampul);
        abort_if($sampul === null, 404);

        return response()->file(Storage::disk('local')->path($sampul->path), $this->headerBerkas($sampul))->setPrivate();
    }

    public function naskah(Request $request, int $bookId): BinaryFileResponse
    {
        abort_unless($request->user()->aktif, 403);

        $naskah = $this->buku($bookId)->naskah;
        abort_unless($naskah->mime === 'application/pdf', 404);

        $asal = Str::before($request->header('Referer', ''), '?');
        abort_unless(
            rtrim($asal, '/') === route('publik.perpustakaan.buku.baca', $bookId)
                && $request->header('Sec-Fetch-Dest', 'empty') === 'empty'
                && $request->header('Sec-Fetch-Mode') !== 'navigate',
            403
        );

        return response()->file(Storage::disk('local')->path($naskah->path), $this->headerBerkas($naskah))
            ->setContentDisposition('inline', 'buku-'.$bookId.'.pdf')
            ->setPrivate();
    }

    private function katalog(): Builder
    {
        return Buku::untukKatalog()
            ->with(['kategori:id,nama', 'sampul', 'naskah']);
    }

    private function buku(int $id): Buku
    {
        $buku = $this->katalog()->findOrFail($id);
        abort_unless($buku->naskah?->tersediaDiPenyimpanan(), 404, 'Naskah buku tidak tersedia.');

        return $buku;
    }

    private function sampulTersedia(?Berkas $sampul): ?Berkas
    {
        return $sampul && in_array($sampul->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $sampul->tersediaDiPenyimpanan() ? $sampul : null;
    }

    private function headerBerkas(Berkas $berkas): array
    {
        return [
            'Content-Type' => $berkas->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];
    }
}
