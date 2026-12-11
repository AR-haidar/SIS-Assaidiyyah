<?php

namespace App\Http\Controllers\Pustakawan;

use App\Http\Controllers\Controller;
use App\Models\KategoriBuku;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KategoriBukuController extends Controller
{
    public function index(Request $request): Response
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $kategori = KategoriBuku::query()
            ->when(isset($filter['status']), fn ($query) => $query->where('aktif', $filter['status'] === 'active'));

        $kata = trim($filter['q'] ?? '');
        if ($kata !== '') {
            $pola = '%'.addcslashes($kata, '\\%_').'%';
            $typo = $this->polaTypo($kata);
            $kategori->where(function ($query) use ($pola, $typo): void {
                $query->whereLike('nama', $pola);
                if ($typo !== null) {
                    $query->orWhereRaw('nama ~* ?', [$typo]);
                }
            })->orderByRaw('CASE WHEN lower(nama) = lower(?) THEN 0 WHEN nama ILIKE ? THEN 1 ELSE 2 END', [$kata, $pola]);
        }

        $data = [
            'kategoriBuku' => $kategori
                ->withCount('buku')
                ->orderBy('nama')->orderBy('id')
                ->paginate(12)
                ->withQueryString(),
            'filter' => $filter,
        ];

        if ($request->header('X-Category-List-Fragment') === '1') {
            return response()->view('perpustakaan.partials.hasil-kategori-buku', $data)
                ->header('X-Category-Total', (string) $data['kategoriBuku']->total())
                ->header('Vary', 'X-Category-List-Fragment');
        }

        return response()->view('perpustakaan.kategori-buku', $data + [
            'totalAktif' => KategoriBuku::where('aktif', true)->count(),
        ])->header('Vary', 'X-Category-List-Fragment');
    }

    private function polaTypo(string $kata): ?string
    {
        if (! preg_match('/\A\p{L}{4,32}\z/u', $kata)) {
            return null;
        }

        $huruf = mb_str_split($kata);
        $varian = [$kata.'[[:alpha:]]'];
        // Awalan yang panjang boleh kurang hingga dua huruf di akhir, khusus untuk typo pertukaran.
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

    public function store(Request $request): RedirectResponse
    {
        return $this->simpan($request, new KategoriBuku);
    }

    public function edit(KategoriBuku $kategoriBuku): View
    {
        return view('perpustakaan.edit-kategori-buku', ['kategori' => $kategoriBuku]);
    }

    public function update(Request $request, KategoriBuku $kategoriBuku): RedirectResponse
    {
        return $this->simpan($request, $kategoriBuku);
    }

    private function simpan(Request $request, KategoriBuku $kategori): RedirectResponse
    {
        $edit = $kategori->exists;
        $namaUnik = Rule::unique('kategori_buku', 'nama');
        if ($edit) {
            $namaUnik->ignore($kategori);
        }

        $pesanNamaDuplikat = 'Nama kategori buku sudah digunakan.';
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', $namaUnik],
            'deskripsi' => ['required', 'string'],
            'category_status' => ['required', 'in:active,inactive'],
        ], [
            'nama.required' => 'Nama kategori buku wajib diisi.',
            'nama.string' => 'Nama kategori buku harus berupa teks.',
            'nama.max' => 'Nama kategori buku maksimal 100 karakter.',
            'nama.unique' => $pesanNamaDuplikat,
            'deskripsi.required' => 'Deskripsi kategori buku wajib diisi.',
            'deskripsi.string' => 'Deskripsi kategori buku harus berupa teks.',
            'category_status.required' => 'Status kategori buku wajib dipilih.',
            'category_status.in' => 'Status kategori buku harus aktif atau nonaktif.',
        ]);

        $tersimpan = false;
        try {
            $tersimpan = DB::transaction(fn () => $kategori->fill([
                'nama' => $data['nama'],
                'deskripsi' => $data['deskripsi'],
                'aktif' => $data['category_status'] === 'active',
            ])->save());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nama' => $pesanNamaDuplikat]);
        } catch (QueryException $exception) {
            report($exception);
        }

        if (! $tersimpan) {
            return ($edit
                ? redirect()->route('pustakawan.kategori-buku.edit', $kategori)
                : redirect()->route('pustakawan.kategori-buku.create'))
                ->withInput()
                ->withErrors(['simpan' => $edit
                    ? 'Kategori buku gagal diperbarui. Silakan coba lagi.'
                    : 'Kategori buku gagal disimpan. Silakan coba lagi.']);
        }

        return redirect()->route('pustakawan.kategori-buku.index')
            ->with('status', $edit ? 'Kategori buku berhasil diperbarui.' : 'Kategori buku berhasil ditambahkan.');
    }

    public function destroy(int $kategoriBuku): RedirectResponse
    {
        $dihapus = DB::transaction(function () use ($kategoriBuku): bool {
            $kategori = KategoriBuku::query()->lockForUpdate()->findOrFail($kategoriBuku);

            if (DB::table('buku_kategori')->where('kategori_buku_id', $kategori->id)->exists()) {
                return false;
            }

            return $kategori->delete();
        });

        $redirect = redirect()->route('pustakawan.kategori-buku.index');

        if (! $dihapus) {
            return $redirect->withErrors(['kategori_buku' => 'Kategori buku masih digunakan oleh buku.']);
        }

        return $redirect->with('status', 'Kategori buku berhasil dihapus.');
    }
}
