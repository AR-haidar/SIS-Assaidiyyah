<?php

namespace App\Http\Controllers\Pustakawan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $filter = $request->validate(['q' => ['nullable', 'string', 'max:'.Buku::MAKS_JUDUL_KARAKTER]]);

        $katalog = Buku::aktif()->whereHas('naskah')
            ->with(['kategori:id,nama', 'sampul:id,mime', 'naskah:id,mime']);

        $kataKunci = trim($filter['q'] ?? '');
        if ($kataKunci !== '') {
            $pola = '%'.addcslashes($kataKunci, '\\%_').'%';
            $typo = $this->polaTypo($kataKunci);
            $katalog->where(function ($query) use ($pola, $typo): void {
                $query->whereLike('judul', $pola)->orWhereLike('penulis', $pola);
                if ($typo !== null) {
                    $query->orWhereRaw('judul ~* ? OR penulis ~* ?', [$typo, $typo]);
                }
            })->orderByRaw(
                'CASE WHEN lower(judul) = lower(?) OR lower(penulis) = lower(?) THEN 0
                      WHEN judul ILIKE ? OR penulis ILIKE ? THEN 1 ELSE 2 END',
                [$kataKunci, $kataKunci, $pola, $pola],
            );
        }

        $data = [
            'katalog' => $katalog->latest(Buku::CREATED_AT)->orderByDesc('id')
                ->get(['id', 'judul', 'penulis', 'sampul_berkas_id', 'naskah_berkas_id']),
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

    private function polaTypo(string $kata): ?string
    {
        // Gunakan satu perubahan pada kata atau frasa utuh dan batasi panjang regex.
        if (! preg_match('/\A[\p{L}\p{N}][\p{L}\p{N} ]{2,30}[\p{L}\p{N}]\z/u', $kata)) {
            return null;
        }

        $huruf = mb_str_split($kata);
        $varian = [];

        foreach ($huruf as $i => $karakter) {
            $awal = implode('', array_slice($huruf, 0, $i));
            $sisa = implode('', array_slice($huruf, $i + 1));
            $varian[] = $awal.'[[:alnum:]]'.$karakter.$sisa;

            if ($karakter !== ' ') {
                $varian[] = $awal.$sisa;
                $varian[] = $awal.'[[:alnum:]]'.$sisa;
                if (isset($huruf[$i + 1]) && $huruf[$i + 1] !== ' ') {
                    $varian[] = $awal.$huruf[$i + 1].$karakter.implode('', array_slice($huruf, $i + 2));
                }
            }
        }

        $varian[] = $kata.'[[:alnum:]]';

        return '\\m(?:'.implode('|', array_unique($varian)).')\\M';
    }
}
