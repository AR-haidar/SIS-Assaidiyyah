<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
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

        $kata = trim($filter['q'] ?? '');
        if ($kata !== '') {
            $pola = '%'.addcslashes($kata, '\\%_').'%';
            $typo = $this->polaTypo($kata);
            $query->where(function (Builder $query) use ($pola, $typo): void {
                $query->whereLike('judul', $pola)->orWhereLike('penulis', $pola);
                if ($typo !== null) {
                    $query->orWhereRaw('judul ~* ? OR penulis ~* ?', [$typo, $typo]);
                }
            })->orderByRaw(
                'CASE WHEN lower(judul) = lower(?) OR lower(penulis) = lower(?) THEN 0
                      WHEN judul ILIKE ? OR penulis ILIKE ? THEN 1 ELSE 2 END',
                [$kata, $kata, $pola, $pola],
            );
        }

        $katalog = $query->latest(Buku::CREATED_AT)
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Buku $buku) => $this->tersedia($buku->naskah))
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

    private function polaTypo(string $kata): ?string
    {
        if (! preg_match('/\A\p{L}{4,32}\z/u', $kata)) {
            return null;
        }

        $huruf = mb_str_split($kata);
        $varian = [$kata.'[[:alpha:]]'];
        // Pertukaran huruf pada awalan panjang boleh diikuti maksimal dua huruf.
        $akhiran = count($huruf) >= 8 ? '[[:alpha:]]{0,2}' : '';

        foreach ($huruf as $i => $karakter) {
            $awal = implode('', array_slice($huruf, 0, $i));
            $sisa = implode('', array_slice($huruf, $i + 1));
            $varian[] = $awal.$sisa;
            $varian[] = $awal.'[[:alpha:]]'.$sisa;
            $varian[] = $awal.'[[:alpha:]]'.$karakter.$sisa;
            if (isset($huruf[$i + 1]) && $karakter !== $huruf[$i + 1]) {
                $varian[] = $awal.$huruf[$i + 1].$karakter.implode('', array_slice($huruf, $i + 2)).$akhiran;
            }
        }

        return '\\m(?:'.implode('|', array_unique($varian)).')\\M';
    }

    public function detail(int $bookId): View
    {
        $buku = $this->buku($bookId);
        $buku->setRelation('sampul', $this->sampulTersedia($buku->sampul));

        return view('detail-buku', ['buku' => $buku]);
    }

    public function baca(Request $request, int $bookId): View
    {
        abort_unless($request->user()->aktif, 403);

        return view('halaman-baca-buku', ['buku' => $this->buku($bookId)]);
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

        return response()->file(Storage::disk('local')->path($naskah->path), $this->headerBerkas($naskah))
            ->setContentDisposition('inline', 'buku-'.$bookId.'.pdf')
            ->setPrivate();
    }

    private function katalog(): Builder
    {
        return Buku::aktif()
            ->whereHas('naskah', fn ($query) => $query->whereIn('mime', ['application/pdf', 'application/epub+zip']))
            ->with(['kategori:id,nama', 'sampul', 'naskah']);
    }

    private function buku(int $id): Buku
    {
        $buku = $this->katalog()->findOrFail($id);
        abort_unless($this->tersedia($buku->naskah), 404, 'Naskah buku tidak tersedia.');

        return $buku;
    }

    private function tersedia(?Berkas $berkas): bool
    {
        return $berkas !== null && Storage::disk('local')->fileExists($berkas->path);
    }

    private function sampulTersedia(?Berkas $sampul): ?Berkas
    {
        return $sampul && in_array($sampul->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $this->tersedia($sampul) ? $sampul : null;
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
