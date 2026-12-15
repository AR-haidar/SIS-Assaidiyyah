<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Pengguna;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfilPendidikController extends Controller
{
    public function guru(Request $request): View
    {
        return view('guru.profile', $this->data($request, 'guru'));
    }

    public function wali(Request $request): View
    {
        return view('wali-kelas.profil', $this->data($request, 'wali'));
    }

    public function kepala(Request $request): View
    {
        return view('kepala-sekolah.profil', $this->data($request, 'kepala'));
    }

    public function operator(Request $request): View
    {
        return view('operator.profil', $this->data($request, 'operator'));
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

    /**
     * @return array<string, mixed>
     */
    private function data(Request $request, string $peran): array
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $pegawai = $pengguna->pegawai()
            ->with(['statusKepegawaian', 'pendidikanTerakhir', 'jenisGtk', 'pasfoto', 'rombelWali.tahunAjaran'])
            ->first();

        $rombel = $peran === 'wali'
            ? $pegawai?->rombelWali?->sortByDesc('id')->first()
            : null;
        $semester = $rombel?->tahunAjaran?->semester()->where('aktif', true)->first();
        $jumlahSiswa = $rombel instanceof Rombel
            ? Siswa::query()
                ->whereHas('keanggotaanRombel', fn ($query) => $query->where('rombel_id', $rombel->getKey()))
                ->count()
            : null;
        $adaPasfoto = $this->pasfotoTersedia($pegawai?->pasfoto);
        $sekolah = Sekolah::query()->first();

        return [
            'pengguna' => $pengguna,
            'pegawai' => $pegawai,
            'peran' => $peran,
            'rombel' => $rombel,
            'semester' => $semester,
            'jumlahSiswa' => $jumlahSiswa,
            'adaPasfoto' => $adaPasfoto,
            'pasfotoUrl' => $adaPasfoto ? route($this->routePrefix($peran).'.profil.pasfoto') : null,
            'namaMadrasah' => $sekolah?->nama ?: "MI Assa'idiyyah",
        ];
    }

    private function routePrefix(string $peran): string
    {
        return match ($peran) {
            'wali' => 'wali_kelas',
            'kepala' => 'kepala',
            'operator' => 'operator',
            default => 'guru',
        };
    }

    private function pasfotoTersedia(?Berkas $berkas): bool
    {
        return $berkas !== null
            && in_array($berkas->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && Storage::disk('local')->fileExists($berkas->path);
    }
}
