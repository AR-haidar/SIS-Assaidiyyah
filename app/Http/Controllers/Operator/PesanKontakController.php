<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesanKontakController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));

        $daftarPesan = PesanKontak::query()
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($subQuery) use ($cari): void {
                    $subQuery->where('nama_pengirim', 'ilike', "%{$cari}%")
                        ->orWhere('kontak', 'ilike', "%{$cari}%")
                        ->orWhere('isi_pesan', 'ilike', "%{$cari}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('operator.pesan-kontak', [
            'daftarPesan' => $daftarPesan,
            'cari' => $cari,
        ]);
    }

    public function destroy(PesanKontak $pesanKontak): RedirectResponse
    {
        $pesanKontak->delete();

        return back()->with('status', 'Pesan kontak berhasil dihapus.');
    }
}
