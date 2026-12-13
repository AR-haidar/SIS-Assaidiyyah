<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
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

        $kata = trim($filter['q'] ?? '');
        if ($kata !== '') {
            [$sebagian, $parameter] = $this->kecocokanSebagian($kata);
            $typo = $this->polaTypo($kata);
            $query->where(function (Builder $query) use ($sebagian, $parameter, $typo): void {
                $query->whereRaw($sebagian, $parameter);
                if ($typo === null) {
                    return;
                }

                foreach (['judul', 'penulis'] as $kolom) {
                    if ($typo['potongan'] === []) {
                        $query->orWhereRaw("{$kolom} ~* ?", [$typo['regex']]);

                        continue;
                    }

                    $query->orWhereRaw(
                        "CASE WHEN {$kolom} ILIKE ANY (ARRAY[?, ?, ?]) THEN {$kolom} ~* ? ELSE false END",
                        [...$typo['potongan'], $typo['regex']],
                    );
                }
            })->orderByRaw(
                "CASE WHEN lower(judul) = lower(?) OR lower(penulis) = lower(?) THEN 0
                      WHEN ({$sebagian}) THEN 1 ELSE 2 END",
                [$kata, $kata, ...$parameter],
            );
        }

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

    /** @return array{string, list<string>} */
    private function kecocokanSebagian(string $kata): array
    {
        $pola = $this->polaSebagian($kata);
        $sql = 'judul ILIKE ? OR penulis ILIKE ?';
        $parameter = [$pola, $pola];
        $bagian = preg_split('/\s+/u', $kata, -1, PREG_SPLIT_NO_EMPTY) ?: [$kata];

        if (count($bagian) > 1) {
            // Kata yang disingkat boleh dilengkapi, tetapi urutan katanya tetap.
            $awalKata = preg_match('/\A[\p{L}\p{N}]/u', $kata) === 1 ? '\\m' : '';
            $frasa = $awalKata.implode('[[:alnum:]]*[[:space:]]+', array_map(preg_quote(...), $bagian));
            $potonganAwal = $this->polaSebagian($bagian[0]);
            $sql .= ' OR CASE WHEN judul ILIKE ? THEN judul ~* ? ELSE false END'
                .' OR CASE WHEN penulis ILIKE ? THEN penulis ~* ? ELSE false END';
            array_push($parameter, $potonganAwal, $frasa, $potonganAwal, $frasa);
        }

        return [$sql, $parameter];
    }

    private function polaSebagian(string $kata): string
    {
        return '%'.addcslashes($kata, '\\%_').'%';
    }

    /** @return array{regex: string, potongan: list<string>}|null */
    private function polaTypo(string $kata): ?array
    {
        $huruf = mb_str_split($kata);
        if (count($huruf) > 64 || preg_match_all('/[\p{L}\p{N}]/u', $kata) < 4) {
            return null;
        }

        $literal = array_map(preg_quote(...), $huruf);
        $alfanumerik = array_map(static fn (string $karakter): bool => preg_match('/[\p{L}\p{N}]/u', $karakter) === 1, $huruf);
        $varian = [];

        foreach ($literal as $i => $karakter) {
            $awal = implode('', array_slice($literal, 0, $i));
            $sisa = implode('', array_slice($literal, $i + 1));
            $varian[] = $awal.'[[:alnum:]]'.$karakter.$sisa;

            if ($alfanumerik[$i]) {
                $varian[] = $awal.$sisa;
                $varian[] = $awal.'[[:alnum:]]'.$sisa;
                if ($alfanumerik[$i + 1] ?? false) {
                    $varian[] = $awal.$literal[$i + 1].$karakter.implode('', array_slice($literal, $i + 2));
                }
            }
        }

        $varian[] = implode('', $literal).'[[:alnum:]]';
        $awalKata = $alfanumerik[0] ? '\\m' : '';
        // Awalan pendek boleh dicocokkan jika didahului kata lain dalam frasa.
        $cariAwalan = preg_match('/(?:[\p{L}\p{N}]{4}|[\p{L}\p{N}]\s+[\p{L}\p{N}]{2,3})\z/u', $kata) === 1;
        $akhirKata = end($alfanumerik) && ! $cariAwalan ? '\\M' : '';

        // Satu perubahan, termasuk pertukaran huruf, menyisakan minimal satu potongan utuh.
        $panjangPotongan = intdiv(count($huruf), 3);
        $potongan = $panjangPotongan >= 3 ? array_slice(array_chunk($huruf, $panjangPotongan), 0, 3) : [];

        return [
            'regex' => $awalKata.'(?:'.implode('|', array_unique($varian)).')'.$akhirKata,
            'potongan' => array_map(fn (array $bagian): string => $this->polaSebagian(implode('', $bagian)), $potongan),
        ];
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

        $buku = $this->katalog()->findOrFail($bookId);
        $epub = $buku->naskah?->mime === 'application/epub+zip';
        abort_unless($epub || $buku->naskah?->tersediaDiPenyimpanan(), 404, 'Naskah buku tidak tersedia.');

        return response()->view($epub ? 'halaman-baca-epub' : 'halaman-baca-buku', ['buku' => $buku])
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
