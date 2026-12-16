<?php

namespace App\Http\Controllers\Keuangan;

use App\Actions\Keuangan\SimpanJenisTagihan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Keuangan\SimpanJenisTagihanRequest;
use App\Models\JenisTagihan;
use App\Models\Tagihan;
use App\Support\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisTagihanController extends Controller
{
    public function index(): View
    {
        $daftarJenis = JenisTagihan::query()
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.jenis-tagihan.index', [
            'daftarJenis' => $daftarJenis,
        ]);
    }

    public function store(
        SimpanJenisTagihanRequest $request,
        SimpanJenisTagihan $simpanJenisTagihan,
    ): RedirectResponse {
        $simpanJenisTagihan->handle($request->validated());

        return back()->with('status', 'Jenis tagihan berhasil ditambahkan.');
    }

    public function update(
        SimpanJenisTagihanRequest $request,
        JenisTagihan $jenisTagihan,
        SimpanJenisTagihan $simpanJenisTagihan,
    ): RedirectResponse {
        $simpanJenisTagihan->handle($request->validated(), $jenisTagihan);

        return back()->with('status', 'Jenis tagihan berhasil diperbarui.');
    }

    public function destroy(JenisTagihan $jenisTagihan): RedirectResponse
    {
        $dipakai = Tagihan::query()
            ->where('jenis_tagihan_id', $jenisTagihan->getKey())
            ->exists();

        if ($dipakai) {
            return back()->with(
                'error',
                'Jenis tagihan ini masih digunakan pada data tagihan siswa sehingga tidak dapat dihapus. Ubah statusnya menjadi Nonaktif jika tidak lagi digunakan.'
            );
        }

        $nama = $jenisTagihan->namaTampil();
        $jenisTagihan->delete();

        LogAktivitas::catat(
            modul: 'keuangan',
            aksi: 'hapus_jenis_tagihan',
            objek: $jenisTagihan,
            ringkasan: "Menghapus jenis tagihan '{$nama}'.",
        );

        return back()->with('status', 'Jenis tagihan berhasil dihapus.');
    }
}
