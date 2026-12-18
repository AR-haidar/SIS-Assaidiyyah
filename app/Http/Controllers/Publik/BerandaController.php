<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KontakSekolah;
use App\Models\KontenBeranda;
use App\Models\MisiSekolah;
use App\Models\PrestasiSekolah;
use App\Models\ProfilGuruPublik;
use App\Models\ProgramUnggulan;
use App\Models\Sekolah;
use App\Support\PortalPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $profilGuruPublik = Schema::hasTable('profil_guru_publik')
            ? ProfilGuruPublik::query()
                ->with(['pegawai', 'foto'])
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get()
            : collect();

        $prestasiSekolah = Schema::hasTable('prestasi_sekolah')
            ? PrestasiSekolah::query()
                ->with('foto')
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderByDesc('id')
                ->get()
            : collect();

        $programUnggulan = Schema::hasTable('program_unggulan')
            ? ProgramUnggulan::query()
                ->with('foto')
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get()
            : collect();

        $kontenBeranda = Schema::hasTable('konten_beranda')
            ? KontenBeranda::query()
                ->with('banner')
                ->where('status', 'terbit')
                ->latest('id')
                ->first()
            : null;

        $kontak = Schema::hasTable('kontak_sekolah')
            ? KontakSekolah::query()
                ->where('status', 'terbit')
                ->latest('id')
                ->first()
            : null;

        return view('home', [
            'portal' => route(PortalPublik::rute($request)),
            'sekolah' => Schema::hasTable('sekolah') ? Sekolah::with('fotoGedung')->first() : null,
            'misiSekolah' => Schema::hasTable('misi_sekolah') ? MisiSekolah::query()->orderBy('urutan')->orderBy('id')->get() : collect(),
            'programUnggulan' => $programUnggulan,
            'profilGuruPublik' => $profilGuruPublik,
            'prestasiSekolah' => $prestasiSekolah,
            'kontenBeranda' => $kontenBeranda,
            'kontak' => $kontak,
            'katalogSampulUrl' => ($bukuPratinjau = Schema::hasTable('buku') ? Buku::untukPratinjau() : null)
                ? route('publik.foto', ['buku', $bukuPratinjau->id])
                : null,
        ]);
    }

    public function foto(string $jenis, int $id): StreamedResponse
    {
        $berkas = match ($jenis) {
            'gedung' => Sekolah::query()->findOrFail($id)->fotoGedung,
            'beranda', 'banner' => KontenBeranda::query()->findOrFail($id)->banner,
            'program' => ProgramUnggulan::query()->where('aktif', true)->findOrFail($id)->foto,
            'guru' => ProfilGuruPublik::query()->where('aktif', true)->findOrFail($id)->foto,
            'prestasi' => PrestasiSekolah::query()->where('aktif', true)->findOrFail($id)->foto,
            'buku' => Buku::query()->aktif()->findOrFail($id)->sampul,
            default => null,
        };

        abort_unless($berkas instanceof Berkas && in_array($berkas->mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        $diskName = $berkas->diskPenyimpanan();
        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($berkas->path), 404);

        return new StreamedResponse(function () use ($disk, $berkas): void {
            $stream = $disk->readStream($berkas->path);
            abort_unless(is_resource($stream), 404);

            fpassthru($stream);

            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $berkas->mime,
            'Content-Disposition' => 'inline; filename="'.str_replace(['"', "\r", "\n"], '', $berkas->nama_asli ?: basename($berkas->path)).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
