<?php

namespace App\Http\Controllers;

use App\Models\MisiSekolah;
use App\Models\PrestasiSekolah;
use App\Models\ProfilGuruPublik;
use App\Models\ProgramUnggulan;
use App\Models\Sekolah;
use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class SekolahController extends Controller
{
    public function showKepala(): View
    {
        return view('kepala-sekolah.data-sekolah', [
            'sekolah' => Sekolah::query()->first(),
        ]);
    }

    public function showHumas(): View
    {
        return view('humas.data-sekolah', [
            'sekolah' => Sekolah::query()->first(),
        ]);
    }

    public function editOperator(): View
    {
        return view('operator.data-sekolah', [
            'sekolah' => Sekolah::query()->first(),
            'daftarMisi' => MisiSekolah::query()->orderBy('urutan')->orderBy('id')->get(),
        ]);
    }

    public function previewLanding(): View
    {
        $sekolah = Sekolah::query()->with('fotoGedung')->first();

        return view('operator.landing-preview', [
            'sekolah' => $sekolah,
            'misiSekolah' => MisiSekolah::query()->orderBy('urutan')->orderBy('id')->get(),
            'programUnggulan' => class_exists(ProgramUnggulan::class)
                ? ProgramUnggulan::query()->orderBy('id')->get()
                : collect(),
            'profilGuruPublik' => class_exists(ProfilGuruPublik::class)
                ? ProfilGuruPublik::query()->with('pegawai')->orderBy('id')->get()
                : collect(),
            'prestasiSekolah' => class_exists(PrestasiSekolah::class)
                ? PrestasiSekolah::query()->orderByDesc('id')->get()
                : collect(),
            'portal' => Route::has('login') ? route('login') : url('/login'),
        ]);
    }

    public function updateOperator(Request $request, ?BerkasService $berkasService = null): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:1000'],
            'npsn' => ['nullable', 'string', 'max:20'],
            'nsm' => ['nullable', 'string', 'max:20'],
            'status_sekolah' => ['nullable', 'string', 'max:100'],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'yayasan' => ['nullable', 'string', 'max:200'],
            'nomor_sk_operasional' => ['nullable', 'string', 'max:150'],
            'berkas_sk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'foto_gedung' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kelurahan' => ['nullable', 'string', 'max:120'],
            'kecamatan' => ['nullable', 'string', 'max:120'],
            'kota_kabupaten' => ['nullable', 'string', 'max:120'],
            'provinsi' => ['nullable', 'string', 'max:120'],
            'kode_pos' => ['nullable', 'string', 'max:20'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'website' => ['nullable', 'string', 'max:200'],
        ]);

        // Ambil hanya field yang benar-benar dikirim oleh form/modal
        $dataToSave = [];
        $textFields = [
            'nama',
            'deskripsi_singkat',
            'npsn',
            'nsm',
            'status_sekolah',
            'akreditasi',
            'yayasan',
            'nomor_sk_operasional',
            'alamat',
            'kelurahan',
            'kecamatan',
            'kota_kabupaten',
            'provinsi',
            'kode_pos',
            'telepon',
            'email',
            'website',
        ];

        foreach ($textFields as $field) {
            if ($request->has($field)) {
                $dataToSave[$field] = $validated[$field] ?? null;
            }
        }

        if ($request->has('akreditasi')) {
            $dataToSave['status_akreditasi'] = $validated['akreditasi'] ?? null;
        }

        $service = $berkasService ?? app(BerkasService::class);

        if ($request->hasFile('berkas_sk')) {
            $berkasSk = $service->simpan($request->file('berkas_sk'), 'sekolah');
            $dataToSave['sk_berkas_id'] = $berkasSk->getKey();
        }

        if ($request->hasFile('foto_gedung')) {
            $berkasGedung = $service->simpan($request->file('foto_gedung'), 'sekolah');
            $dataToSave['foto_gedung_berkas_id'] = $berkasGedung->getKey();
        }

        $sekolah = Sekolah::query()->first();

        if ($sekolah instanceof Sekolah) {
            $sekolah->update($dataToSave);
        } else {
            Sekolah::query()->create($dataToSave);
        }

        return back()
            ->with('status', 'Data pokok madrasah berhasil diperbarui.')
            ->with('active_tab', 'profil');
    }

    public function updateVisiMisi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'array'],
            'misi.*' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated): void {
            $sekolah = Sekolah::query()->first();

            if ($sekolah instanceof Sekolah) {
                $sekolah->update([
                    'visi' => $validated['visi'] ?? null,
                ]);
            } else {
                Sekolah::query()->create([
                    'nama' => 'Madrasah Ibtidaiyah Assaidiyyah',
                    'visi' => $validated['visi'] ?? null,
                ]);
            }

            $butirBersih = collect($validated['misi'] ?? [])
                ->map(fn($item): string => trim((string) $item))
                ->filter(fn(string $item): bool => $item !== '')
                ->values();

            MisiSekolah::query()->delete();

            foreach ($butirBersih as $index => $isiMisi) {
                MisiSekolah::query()->create([
                    'urutan' => $index + 1,
                    'isi' => $isiMisi,
                ]);
            }
        });

        return back()
            ->with('status', 'Visi dan misi sekolah berhasil diperbarui.')
            ->with('active_tab', 'visi-misi');
    }


    public function updateKepala(Request $request, ?BerkasService $berkasService = null): RedirectResponse
    {
        return $this->updateOperator($request, $berkasService);
    }
}
