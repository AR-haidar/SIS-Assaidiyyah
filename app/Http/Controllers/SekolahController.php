<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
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
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SekolahController extends Controller
{
    public function showKepala(): View
    {
        $misi = MisiSekolah::query()->orderBy('urutan')->orderBy('id')->get();

        return view('kepala-sekolah.data-sekolah', [
            'sekolah' => Sekolah::query()->with('skBerkas')->first(),
            'misiSekolah' => $misi,
            'daftarMisi' => $misi,
        ]);
    }

    public function skBerkasKepala(Request $request, BerkasService $berkasService): Response
    {
        $sekolah = Sekolah::query()->with('skBerkas')->first();
        $berkas = $sekolah?->skBerkas;

        abort_unless($berkas instanceof Berkas, 404);

        return $berkasService->respons($berkas, $request);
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
            'nama' => ['sometimes', 'required', 'string', 'max:150'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:1000'],
            'npsn' => ['sometimes', 'nullable', 'string', 'max:20'],
            'nsm' => ['sometimes', 'nullable', 'string', 'max:20'],
            'status_sekolah' => ['sometimes', 'required', 'string', 'max:100'],
            'akreditasi' => ['sometimes', 'required', 'string', 'max:50'],
            'yayasan' => ['sometimes', 'required', 'string', 'max:200'],
            'nomor_sk_operasional' => ['sometimes', 'required', 'string', 'max:150'],
            'berkas_sk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'foto_gedung' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alamat' => ['sometimes', 'required', 'string', 'max:500'],
            'kelurahan' => ['sometimes', 'required', 'string', 'max:120'],
            'kecamatan' => ['sometimes', 'required', 'string', 'max:120'],
            'kota_kabupaten' => ['sometimes', 'required', 'string', 'max:120'],
            'provinsi' => ['sometimes', 'required', 'string', 'max:120'],
            'kode_pos' => ['sometimes', 'required', 'string', 'max:20'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'website' => ['nullable', 'string', 'max:200'],
        ], [
            'nama.required' => 'Nama madrasah wajib diisi.',
            'npsn.required' => 'NPSN wajib diisi.',
            'npsn.digits' => 'NPSN harus terdiri dari tepat 8 digit angka.',
            'status_sekolah.required' => 'Status sekolah wajib diisi.',
            'akreditasi.required' => 'Peringkat akreditasi wajib diisi.',
            'yayasan.required' => 'Lembaga penyelenggara / yayasan wajib diisi.',
            'nomor_sk_operasional.required' => 'Nomor SK izin operasional wajib diisi.',
            'berkas_sk.mimes' => 'Berkas SK izin operasional harus berformat PDF, JPG, JPEG, atau PNG.',
            'berkas_sk.max' => 'Ukuran berkas SK izin operasional maksimal 5 MB.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kelurahan.required' => 'Kelurahan / desa wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kota_kabupaten.required' => 'Kota / kabupaten wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',
            'kode_pos.required' => 'Kode pos wajib diisi.',
            'email.email' => 'Format email resmi lembaga tidak valid.',
        ]);

        // Ambil hanya field yang benar-benar dikirim oleh form/modal
        $dataToSave = [];
        $textFields = [
            'nama',
            'deskripsi_singkat',
            'npsn',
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
            'visi' => ['required', 'string'],
            'misi' => ['required', 'array', 'min:1'],
            'misi.*' => ['nullable', 'string'],
        ], [
            'visi.required' => 'Teks visi madrasah wajib diisi.',
            'misi.required' => 'Daftar misi madrasah wajib diisi minimal 1 butir.',
            'misi.min' => 'Daftar misi madrasah wajib diisi minimal 1 butir.',
        ]);

        $butirBersih = collect($validated['misi'] ?? [])
            ->map(fn ($item): string => trim((string) $item))
            ->filter(fn (string $item): bool => $item !== '')
            ->values();

        if ($butirBersih->isEmpty()) {
            throw ValidationException::withMessages([
                'misi' => 'Daftar misi madrasah wajib diisi minimal 1 butir.',
            ]);
        }

        DB::transaction(function () use ($validated, $butirBersih): void {
            $sekolah = Sekolah::query()->first();

            if ($sekolah instanceof Sekolah) {
                $sekolah->update([
                    'visi' => $validated['visi'],
                ]);
            } else {
                Sekolah::query()->create([
                    'nama' => 'Madrasah Ibtidaiyah Assaidiyyah',
                    'visi' => $validated['visi'],
                ]);
            }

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
