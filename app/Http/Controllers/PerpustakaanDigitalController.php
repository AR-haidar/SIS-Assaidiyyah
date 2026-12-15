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
use ZipArchive;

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
        $asal = $this->asalKatalog($request);
        $dariDashboard = $asal['dari'] === 'dashboard';

        return view('detail-buku', [
            'buku' => $buku,
            'urlBaca' => route('publik.perpustakaan.buku.baca', ['buku' => $bookId] + $asal),
            'urlKembali' => route($dariDashboard ? 'pustakawan.dashboard' : 'publik.perpustakaan.index', [
                'q' => $asal['q'],
                'kategori' => $asal['kategori'],
                'katalog_halaman' => $asal['katalog_halaman'],
            ]),
            'labelKembali' => $dariDashboard ? 'Kembali ke Dashboard' : 'Kembali ke Perpustakaan',
        ]);
    }

    public function baca(Request $request, int $bookId): Response
    {
        abort_unless($request->user()->aktif, 403);

        $buku = $this->katalog()->findOrFail($bookId);
        $epub = $buku->naskah?->mime === 'application/epub+zip';

        abort_unless(
            $epub || $buku->naskah?->tersediaDiPenyimpanan(),
            404,
            'Naskah buku tidak tersedia.'
        );

        return response()->view(
            $epub ? 'halaman-baca-epub' : 'halaman-baca-buku',
            [
                'buku' => $buku,
                'urlDetail' => route(
                    'publik.perpustakaan.buku.detail',
                    ['buku' => $bookId] + $this->asalKatalog($request)
                ),
            ]
        )->header('Referrer-Policy', 'same-origin');
    }

    private function asalKatalog(Request $request): array
    {
        $dariDashboard = $request->query('dari') === 'dashboard'
            && $request->session()->get('peran_aktif') === 'pustakawan';

        $kataKunci = $request->query('q');

        $kategori = filter_var(
            $request->query('kategori'),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        return [
            'dari' => $dariDashboard ? 'dashboard' : null,
            'q' => is_string($kataKunci) && Str::length($kataKunci) <= Buku::MAKS_JUDUL_KARAKTER
                ? $kataKunci : null,
            'kategori' => $dariDashboard ? null : ($kategori ?: null),
            'katalog_halaman' => max(
                1,
                $request->integer('katalog_halaman', 1)
            ),
        ];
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
        $this->pastikanPermintaanPembaca($request, $bookId);

        return response()->file(Storage::disk('local')->path($naskah->path), $this->headerBerkas($naskah))
            ->setContentDisposition('inline', 'buku-'.$bookId.'.pdf')
            ->setPrivate();
    }

    public function naskahEpub(Request $request, int $bookId): BinaryFileResponse
    {
        abort_unless($request->user()->aktif, 403);

        $naskah = $this->buku($bookId)->naskah;
        abort_unless($naskah->mime === 'application/epub+zip', 404);
        $this->pastikanPermintaanPembaca($request, $bookId);

        $path = Storage::disk('local')->path($naskah->path);
        $this->pastikanArsipEpubValid($path);

        return response()->file($path, $this->headerBerkas($naskah))->setPrivate();
    }

    private function pastikanPermintaanPembaca(Request $request, int $bookId): void
    {
        $asal = Str::before($request->header('Referer', ''), '?');

        abort_unless(
            rtrim($asal, '/') === route('publik.perpustakaan.buku.baca', $bookId)
                && $request->header('Sec-Fetch-Dest', 'empty') === 'empty'
                && $request->header('Sec-Fetch-Mode') !== 'navigate',
            403
        );
    }

    private function pastikanArsipEpubValid(string $path): void
    {
        abort_unless(class_exists(ZipArchive::class), 503);
        abort_if(filesize($path) > Buku::MAKS_NASKAH_MB * 1024 * 1024, 422);
        $arsip = new ZipArchive;
        abort_unless($arsip->open($path, ZipArchive::RDONLY | ZipArchive::CHECKCONS) === true, 422);

        try {
            abort_if($arsip->numFiles > 4096, 422);
            abort_unless(
                $arsip->getFromName('mimetype', 21) === 'application/epub+zip'
                && $arsip->locateName('META-INF/container.xml') !== false,
                422
            );

            // Batasi ukuran sebelum arsip dibuka di browser.
            $total = 0;
            for ($i = 0; $i < $arsip->numFiles; $i++) {
                $entri = $arsip->statIndex($i);
                abort_if($entri === false || $entri['encryption_method'] !== ZipArchive::EM_NONE, 422);
                $total += $entri['size'];
                abort_if($total > 150 * 1024 * 1024, 422);
            }
        } finally {
            $arsip->close();
        }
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
