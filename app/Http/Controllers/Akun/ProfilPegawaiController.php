<?php

namespace App\Http\Controllers\Akun;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfilPegawaiController extends Controller
{
    public function show(Request $request, string $layout): View
    {
        $pengguna = $request->user();
        $pegawai = $pengguna->pegawai()->with(['statusKepegawaian', 'pendidikanTerakhir', 'pasfoto'])->first();

        return view('shared.profil-pegawai', [
            'layout' => $layout,
            'pengguna' => $pengguna,
            'pegawai' => $pegawai,
            'nama' => $pegawai?->nama_lengkap ?: $pengguna->nama_tampil,
            'tempatTanggalLahir' => implode(', ', array_filter([
                $pegawai?->tempat_lahir,
                $pegawai?->tanggal_lahir?->format('d-m-Y'),
            ])),
            'urlPasfoto' => $this->pasfotoTersedia($pegawai?->pasfoto)
                ? route($request->session()->get('peran_aktif').'.profil.pasfoto')
                : null,
        ]);
    }

    public function pasfoto(Request $request): StreamedResponse
    {
        $pasfoto = $request->user()->pegawai()->with('pasfoto')->first()?->pasfoto;
        abort_unless($this->pasfotoTersedia($pasfoto), 404);

        return Storage::disk('local')->response($pasfoto->path, null, [
            'Content-Type' => $pasfoto->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function pasfotoTersedia(?Berkas $berkas): bool
    {
        return $berkas !== null
            && in_array($berkas->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && Storage::disk('local')->fileExists($berkas->path);
    }
}
