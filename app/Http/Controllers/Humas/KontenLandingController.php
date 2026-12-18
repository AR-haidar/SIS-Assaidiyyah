<?php

namespace App\Http\Controllers\Humas;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KontakSekolah;
use App\Models\KontenBeranda;
use App\Models\MisiSekolah;
use App\Models\Pegawai;
use App\Models\PrestasiSekolah;
use App\Models\ProfilGuruPublik;
use App\Models\ProgramUnggulan;
use App\Models\Sekolah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KontenLandingController extends Controller
{
    public function prestasiIndex(Request $request): View
    {
        return $this->renderHalamanPrestasi($request, null);
    }

    public function prestasiCreate(): View
    {
        return view('humas.prestasi-tambah', [
            'prestasiEdit' => null,
        ]);
    }

    public function prestasiEdit(PrestasiSekolah $prestasi): View
    {
        $prestasi->loadMissing('foto');

        return view('humas.prestasi-tambah', [
            'prestasiEdit' => $prestasi,
        ]);
    }

    public function prestasiFoto(PrestasiSekolah $prestasi): StreamedResponse
    {
        $foto = $prestasi->foto;
        $disk = $this->diskFotoPrestasi($foto);
        abort_if($disk === null || $foto === null || blank($foto->path), 404);

        $stream = Storage::disk($disk)->readStream($foto->path);
        abort_if(! is_resource($stream), 404);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache',
        ];

        if (! empty($foto->mime)) {
            $headers['Content-Type'] = $foto->mime;
        }

        return response()->stream(function () use ($stream): void {
            if (is_resource($stream)) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, $headers);
    }

    private function diskFotoPrestasi(?Berkas $foto): ?string
    {
        if (! $foto || blank($foto->path) || ! in_array($foto->mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $path = ltrim((string) $foto->path, '/');

        foreach (['public', 'local'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }

    public function prestasiUpdate(Request $request, PrestasiSekolah $prestasi): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'peraih' => ['sometimes', 'nullable', 'string', 'max:200'],
            'keterangan_peraih' => ['sometimes', 'nullable', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:80'],
            'tingkat' => ['nullable', 'string', 'max:80'],
            'tahun' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'tanggal' => ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'aktif' => ['nullable'],
        ]);

        $prestasi->loadMissing('foto');
        $fotoLama = $prestasi->foto;
        $fotoBerkasId = $prestasi->foto_berkas_id;

        if ($request->hasFile('foto')) {
            $fotoBerkasId = $this->simpanFotoPublik($request->file('foto'), 'prestasi', $request->user()?->getKey());
            $this->hapusBerkasFoto($fotoLama);
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusBerkasFoto($fotoLama);
            $fotoBerkasId = null;
        }

        $statusInput = $request->boolean('simpan_draf') ? '0' : (string) $request->input('aktif', '1');
        $isDiarsipkan = $statusInput === '-1';
        $isAktif = $statusInput === '1';
        $tanggal = $validated['tanggal'] ?? null;
        $tahun = $validated['tahun'] ?? ($tanggal ? Carbon::parse($tanggal)->year : $prestasi->tahun);

        $prestasi->update([
            'judul' => $validated['judul'],
            'peraih' => array_key_exists('peraih', $validated) ? $validated['peraih'] : $prestasi->peraih,
            'keterangan_peraih' => array_key_exists('keterangan_peraih', $validated) ? $validated['keterangan_peraih'] : $prestasi->keterangan_peraih,
            'kategori' => $validated['kategori'] ?? null,
            'tingkat' => $validated['tingkat'] ?? null,
            'tahun' => $tahun,
            'tanggal' => $tanggal,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_berkas_id' => $fotoBerkasId,
            'urutan' => (int) ($validated['urutan'] ?? $prestasi->urutan ?? 0),
            'aktif' => $isAktif,
        ]);

        return redirect()
            ->route('humas.prestasi.index')
            ->with('status', $isDiarsipkan
                ? 'Data prestasi sekolah berhasil diarsipkan.'
                : 'Data prestasi sekolah berhasil diperbarui.');
    }

    private function renderHalamanPrestasi(Request $request, ?PrestasiSekolah $prestasiEdit): View
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $kategori = trim((string) $request->query('category', $request->query('kategori', '')));
        $tingkat = trim((string) $request->query('tingkat', ''));
        $aktifParam = trim((string) $request->query('aktif', $request->query('status', '')));

        $daftarPrestasi = PrestasiSekolah::query()
            ->with('foto')
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw("LOWER(COALESCE(judul, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(peraih, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(keterangan_peraih, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(deskripsi, '')) LIKE ?", [$pola]);
                });
            })
            ->when($kategori !== '', fn($q) => $q->where('kategori', $kategori))
            ->when($tingkat !== '', fn($q) => $q->where('tingkat', $tingkat))
            ->when($aktifParam !== '', function ($q) use ($aktifParam): void {
                if (in_array($aktifParam, ['Published', '1', 'aktif', 'true'], true)) {
                    $q->where('aktif', true);
                } elseif (in_array($aktifParam, ['Draft', '0', 'nonaktif', 'false'], true)) {
                    $q->where('aktif', false);
                }
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('humas.prestasi', [
            'daftarPrestasi' => $daftarPrestasi,
            'prestasiDenganFoto' => $daftarPrestasi->getCollection()
                ->filter(fn(PrestasiSekolah $prestasi) => $this->diskFotoPrestasi($prestasi->foto) !== null)
                ->modelKeys(),
            'prestasiEdit' => $prestasiEdit,
            'statistik' => [
                'total' => PrestasiSekolah::query()->count(),
                'aktif' => PrestasiSekolah::query()->where('aktif', true)->count(),
                'keagamaan' => PrestasiSekolah::query()->where('kategori', 'Keagamaan')->count(),
                'akademik' => PrestasiSekolah::query()->where('kategori', 'Akademik')->count(),
                'olahraga_seni' => PrestasiSekolah::query()->where('kategori', 'Olahraga & Seni')->count(),
            ],
        ]);
    }

    public function prestasiStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'peraih' => ['nullable', 'string', 'max:200'],
            'keterangan_peraih' => ['nullable', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:80'],
            'tingkat' => ['nullable', 'string', 'max:80'],
            'tahun' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'tanggal' => ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'aktif' => ['nullable'],
        ]);

        $fotoBerkasId = $request->hasFile('foto')
            ? $this->simpanFotoPublik($request->file('foto'), 'prestasi', $request->user()?->getKey())
            : null;
        $tanggal = $validated['tanggal'] ?? null;
        $tahun = $validated['tahun'] ?? ($tanggal ? Carbon::parse($tanggal)->year : now()->year);

        PrestasiSekolah::query()->create([
            'judul' => $validated['judul'],
            'peraih' => $validated['peraih'] ?? null,
            'keterangan_peraih' => $validated['keterangan_peraih'] ?? null,
            'kategori' => $validated['kategori'] ?? null,
            'tingkat' => $validated['tingkat'] ?? null,
            'tahun' => $tahun,
            'tanggal' => $tanggal,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_berkas_id' => $fotoBerkasId,
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'aktif' => ! $request->boolean('simpan_draf') && $request->boolean('aktif', true),
        ]);

        return redirect()
            ->route('humas.prestasi.index')
            ->with('status', 'Data prestasi sekolah berhasil disimpan.');
    }

    public function prestasiDestroy(PrestasiSekolah $prestasi): RedirectResponse
    {
        $prestasi->delete();

        return back()->with('status', 'Data prestasi sekolah berhasil dihapus.');
    }

    public function guruIndex(Request $request): View
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $aktifFilter = trim((string) $request->query('aktif', $request->query('visibility', '')));
        $jabatanFilter = trim((string) $request->query('jabatan', ''));

        $daftarProfil = ProfilGuruPublik::query()
            ->with(['pegawai', 'foto'])
            ->when($jabatanFilter !== '', fn($q) => $q->where('jabatan_tampil', $jabatanFilter))
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw("LOWER(COALESCE(nama_tampil, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(jabatan_tampil, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(bio_singkat, '')) LIKE ?", [$pola])
                        ->orWhereHas('pegawai', fn ($p) => $p->whereRaw("LOWER(COALESCE(nama_lengkap, '')) LIKE ?", [$pola]));
                });
            })
            ->when($aktifFilter !== '', function ($q) use ($aktifFilter): void {
                if (in_array($aktifFilter, ['1', 'Published', 'aktif', 'true'], true)) {
                    $q->where('aktif', true);
                } elseif (in_array($aktifFilter, ['0', 'Draft', 'nonaktif', 'false'], true)) {
                    $q->where('aktif', false);
                }
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('humas.guru', [
            'daftarProfil' => $daftarProfil,
            'jabatanOptions' => ProfilGuruPublik::query()->whereNotNull('jabatan_tampil')->distinct()->orderBy('jabatan_tampil')->pluck('jabatan_tampil'),
            'profilPratinjau' => ProfilGuruPublik::query()->with('foto')->where('aktif', true)->orderBy('urutan')->orderByDesc('id')->limit(3)->get(),
            'statistik' => [
                'aktif' => ProfilGuruPublik::query()->where('aktif', true)->count(),
                'nonaktif' => ProfilGuruPublik::query()->where('aktif', false)->count(),
            ],
        ]);
    }

    public function guruCreate(): View
    {
        $sudahTerdaftarIds = ProfilGuruPublik::query()
            ->whereNotNull('pegawai_id')
            ->pluck('pegawai_id');

        $daftarPegawai = Pegawai::query()
            ->whereNotIn('id', $sudahTerdaftarIds)
            ->orderBy('nama_lengkap')
            ->get();

        return view('humas.guru-tambah', [
            'daftarPegawai' => $daftarPegawai,
        ]);
    }

    protected function susunUrutanProfilGuru(int $urutanTarget, ?int $kecualiId = null): int
    {
        $urutan = max(1, $urutanTarget);

        $bentrok = ProfilGuruPublik::query()
            ->where('urutan', '>=', $urutan)
            ->when($kecualiId !== null, fn($q) => $q->where('id', '!=', $kecualiId))
            ->exists();

        if ($bentrok) {
            ProfilGuruPublik::query()
                ->where('urutan', '>=', $urutan)
                ->when($kecualiId !== null, fn($q) => $q->where('id', '!=', $kecualiId))
                ->increment('urutan');
        }

        return $urutan;
    }

    public function guruStore(Request $request): RedirectResponse
    {
        $aktif = $this->profilGuruAkanTampil($request);
        $validated = $request->validate([
            'pegawai_id' => ['nullable', 'integer'],
            'nama_tampil' => ['required', 'string', 'max:150'],
            'jabatan_tampil' => ['required', 'string', 'max:150'],
            'bio_singkat' => ['nullable', 'string', 'max:500'],
            'foto' => [Rule::requiredIf($aktif), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'aktif' => ['nullable'],
            'saveMode' => ['nullable', 'string'],
        ], ['foto.required' => 'Unggah foto profil sebelum memublikasikan profil guru.']);

        $fotoBerkasId = $request->hasFile('foto')
            ? $this->simpanFotoPublik($request->file('foto'), 'profil-guru', $request->user()?->getKey())
            : null;

        DB::transaction(function () use ($validated, $fotoBerkasId, $aktif): void {
            $urutanFinal = $this->susunUrutanProfilGuru((int) ($validated['urutan'] ?? 1));

            ProfilGuruPublik::query()->create([
                'pegawai_id' => isset($validated['pegawai_id']) && is_numeric($validated['pegawai_id'])
                    ? (int) $validated['pegawai_id']
                    : null,
                'nama_tampil' => $validated['nama_tampil'],
                'jabatan_tampil' => $validated['jabatan_tampil'],
                'bio_singkat' => $validated['bio_singkat'] ?? null,
                'foto_berkas_id' => $fotoBerkasId,
                'urutan' => $urutanFinal,
                'aktif' => $aktif,
            ]);
        });

        return redirect()
            ->route('humas.guru.index')
            ->with('status', 'Sorotan profil guru berhasil ditambahkan dan urutan telah disesuaikan.');
    }

    public function guruDestroy(ProfilGuruPublik $profil): RedirectResponse
    {
        $profil->delete();

        return back()->with('status', 'Sorotan profil guru berhasil dihapus.');
    }

    public function dataSekolah(): View
    {
        return view('humas.data-sekolah', [
            'sekolah' => Sekolah::query()->first(),
        ]);
    }

    public function prestasiBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', 'string', 'in:archive,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ], [
            'ids.required' => 'Pilih minimal satu data prestasi terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu data prestasi terlebih dahulu.',
        ]);

        $ids = array_map('intval', $validated['ids']);
        $query = PrestasiSekolah::query()->whereIn('id', $ids);
        $jumlah = (int) $query->count();

        if ($jumlah === 0) {
            return back()->withErrors(['ids' => 'Data prestasi yang dipilih tidak ditemukan.']);
        }

        if ($validated['aksi'] === 'archive') {
            $query->update([
                'aktif' => false,
            ]);

            return back()->with('status', "{$jumlah} data prestasi berhasil diarsipkan.");
        }

        $query->delete();

        return back()->with('status', "{$jumlah} data prestasi berhasil dihapus.");
    }

    private function simpanFotoPublik(UploadedFile $file, string $folder, ?int $penggunaId): int
    {
        $path = $file->store($folder, 'public');
        if ($path === false) {
            throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan. Silakan unggah kembali.']);
        }

        $mime = $file->getMimeType();
        if (! is_string($mime) || $mime === '') {
            $mime = $file->getClientMimeType() ?: 'application/octet-stream';
        }

        $berkas = Berkas::query()->create([
            'nama_asli' => $file->getClientOriginalName(),
            'path' => $path,
            'disk' => 'public',
            'mime' => $mime,
            'ukuran_byte' => (int) $file->getSize(),
            'diunggah_oleh' => $penggunaId,
        ]);

        return (int) $berkas->getKey();
    }

    private function hapusBerkasFoto(?Berkas $berkas): void
    {
        if (! $berkas instanceof Berkas) {
            return;
        }

        $path = ltrim((string) $berkas->path, '/');
        if ($path !== '') {
            foreach (['public', 'local'] as $disk) {
                if (Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            }
        }

        $berkas->delete();
    }

    public function guruEdit(ProfilGuruPublik $profil): View
    {
        $profil->loadMissing('foto');

        $sudahTerdaftarIds = ProfilGuruPublik::query()
            ->whereNotNull('pegawai_id')
            ->where('id', '!=', $profil->id)
            ->pluck('pegawai_id');

        $daftarPegawai = Pegawai::query()
            ->whereNotIn('id', $sudahTerdaftarIds)
            ->orderBy('nama_lengkap')
            ->get();

        return view('humas.guru-tambah', [
            'daftarPegawai' => $daftarPegawai,
            'profilEdit' => $profil,
            'fotoTersedia' => $this->fotoProfilGuruTersedia($profil),
        ]);
    }

    public function guruUpdate(Request $request, ProfilGuruPublik $profil): RedirectResponse
    {
        $aktif = $this->profilGuruAkanTampil($request);
        $fotoWajibDiunggah = $aktif && (! $this->fotoProfilGuruTersedia($profil) || $request->boolean('hapus_foto'));

        $validated = $request->validate([
            'pegawai_id' => ['nullable', 'integer'],
            'nama_tampil' => ['required', 'string', 'max:150'],
            'jabatan_tampil' => ['required', 'string', 'max:150'],
            'bio_singkat' => ['nullable', 'string', 'max:500'],
            'foto' => [Rule::requiredIf($fotoWajibDiunggah), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'aktif' => ['nullable'],
            'saveMode' => ['nullable', 'string'],
        ], ['foto.required' => 'Unggah foto profil sebelum memublikasikan profil guru.']);

        $profil->loadMissing('foto');
        $fotoLama = $profil->foto;
        $fotoBerkasId = $profil->foto_berkas_id;

        if ($request->hasFile('foto')) {
            $fotoBerkasId = $this->simpanFotoPublik($request->file('foto'), 'profil-guru', $request->user()?->getKey());
            $this->hapusBerkasFoto($fotoLama);
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusBerkasFoto($fotoLama);
            $fotoBerkasId = null;
        }

        DB::transaction(function () use ($profil, $validated, $fotoBerkasId, $aktif): void {
            $urutanFinal = $this->susunUrutanProfilGuru(
                (int) ($validated['urutan'] ?? $profil->urutan ?? 1),
                $profil->id
            );

            $profil->update([
                'pegawai_id' => isset($validated['pegawai_id']) && is_numeric($validated['pegawai_id'])
                    ? (int) $validated['pegawai_id']
                    : $profil->pegawai_id,
                'nama_tampil' => $validated['nama_tampil'],
                'jabatan_tampil' => $validated['jabatan_tampil'],
                'bio_singkat' => $validated['bio_singkat'] ?? null,
                'foto_berkas_id' => $fotoBerkasId,
                'urutan' => $urutanFinal,
                'aktif' => $aktif,
            ]);
        });

        return redirect()
            ->route('humas.guru.index')
            ->with('status', 'Sorotan profil guru berhasil diperbarui dan urutan telah disesuaikan.');
    }

    public function guruVisibilitas(Request $request, ProfilGuruPublik $profil): RedirectResponse
    {
        $validated = $request->validate(['aktif' => ['required', 'boolean']]);
        if ($validated['aktif'] && ! $this->fotoProfilGuruTersedia($profil)) {
            return back()->withErrors(['foto' => 'Unggah foto profil melalui Edit sebelum menampilkannya di landing page.']);
        }

        $profil->update(['aktif' => (bool) $validated['aktif']]);

        return back()->with('status', 'Visibilitas profil guru berhasil diperbarui.');
    }

    private function profilGuruAkanTampil(Request $request): bool
    {
        return match ($request->input('saveMode')) {
            'Draft' => false,
            'Published' => true,
            default => $request->boolean('aktif', true),
        };
    }

    private function fotoProfilGuruTersedia(ProfilGuruPublik $profil): bool
    {
        $profil->loadMissing('foto');
        $path = $profil->foto?->path;

        if (blank($path)) {
            return false;
        }

        $cleanPath = ltrim((string) $path, '/');

        return Storage::disk('public')->exists($cleanPath)
            || Storage::disk('local')->exists($cleanPath);
    }

    public function guruBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', 'string', 'in:archive,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ], [
            'ids.required' => 'Pilih minimal satu profil guru terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu profil guru terlebih dahulu.',
        ]);

        $ids = array_map('intval', $validated['ids']);
        $query = ProfilGuruPublik::query()->whereIn('id', $ids);
        $jumlah = (int) $query->count();

        if ($jumlah === 0) {
            return back()->withErrors(['ids' => 'Profil guru yang dipilih tidak ditemukan.']);
        }

        if ($validated['aksi'] === 'archive') {
            $query->update(['aktif' => false]);

            return back()->with('status', "{$jumlah} profil guru berhasil diarsipkan.");
        }

        $query->delete();

        return back()->with('status', "{$jumlah} profil guru berhasil dihapus.");
    }

    public function programIndex(Request $request): View
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $kelompok = trim((string) $request->query('kelompok', ''));
        $status = trim((string) $request->query('status', ''));

        $query = ProgramUnggulan::query()
            ->with('foto')
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';
                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", [$pola])
                        ->orWhereRaw("LOWER(COALESCE(deskripsi, '')) LIKE ?", [$pola]);
                });
            })
            ->when($kelompok === 'unggulan', fn ($q) => $q->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", ['%unggulan%']))
            ->when($kelompok === 'ekstrakurikuler', fn ($q) => $q->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", ['%ekstrakurikuler%']))
            ->when($status !== '', function ($q) use ($status): void {
                if (in_array($status, ['terbit', '1', 'aktif', 'published'], true)) {
                    $q->where('aktif', true);
                } elseif (in_array($status, ['draft', '0', 'nonaktif'], true)) {
                    $q->where('aktif', false);
                }
            });

        $daftarProgram = (clone $query)
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('humas.program', [
            'daftarProgram' => $daftarProgram,
            'statistik' => [
                'total' => ProgramUnggulan::query()->count(),
                'draft' => ProgramUnggulan::query()->where('aktif', false)->count(),
                'unggulan' => ProgramUnggulan::query()->whereRaw("LOWER(COALESCE(nama, '')) LIKE ?", ['%unggulan%'])->count(),
            ],
        ]);
    }

    public function programCreate(): View
    {
        return $this->programIndex(request());
    }

    public function programEdit(ProgramUnggulan $program): View
    {
        $program->loadMissing('foto');

        return $this->programIndex(request())->with('programEdit', $program);
    }

    public function programStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'aktif' => ['nullable'],
        ]);

        $fotoBerkasId = $request->hasFile('foto')
            ? $this->simpanFotoPublik($request->file('foto'), 'program-unggulan', $request->user()?->getKey())
            : null;

        $aktif = $request->boolean('aktif', true);

        DB::transaction(function () use ($validated, $fotoBerkasId, $aktif): void {
            $urutanFinal = $this->susunUrutanProgramUnggulan((int) ($validated['urutan'] ?? 1));

            ProgramUnggulan::query()->create([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'],
                'foto_berkas_id' => $fotoBerkasId,
                'urutan' => $urutanFinal,
                'aktif' => $aktif,
            ]);
        });

        return redirect()
            ->route('humas.program.index')
            ->with('status', 'Program berhasil ditambahkan dan urutan telah disesuaikan.');
    }

    public function programUpdate(Request $request, ProgramUnggulan $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'aktif' => ['nullable'],
        ]);

        $program->loadMissing('foto');
        $fotoLama = $program->foto;
        $fotoBerkasId = $program->foto_berkas_id;

        if ($request->hasFile('foto')) {
            $fotoBerkasId = $this->simpanFotoPublik($request->file('foto'), 'program-unggulan', $request->user()?->getKey());
            $this->hapusBerkasFoto($fotoLama);
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusBerkasFoto($fotoLama);
            $fotoBerkasId = null;
        }

        $aktif = $request->boolean('aktif', true);

        DB::transaction(function () use ($program, $validated, $fotoBerkasId, $aktif): void {
            $urutanFinal = $this->susunUrutanProgramUnggulan(
                (int) ($validated['urutan'] ?? $program->urutan ?? 1),
                $program->id
            );

            $program->update([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'],
                'foto_berkas_id' => $fotoBerkasId,
                'urutan' => $urutanFinal,
                'aktif' => $aktif,
            ]);
        });

        return redirect()
            ->route('humas.program.index')
            ->with('status', 'Program berhasil diperbarui dan urutan telah disesuaikan.');
    }

    public function programDestroy(ProgramUnggulan $program): RedirectResponse
    {
        $program->delete();

        return back()->with('status', 'Program berhasil dihapus.');
    }

    public function programBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', 'string', 'in:draft,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ], [
            'ids.required' => 'Pilih minimal satu program terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu program terlebih dahulu.',
        ]);

        $ids = array_map('intval', $validated['ids']);
        $query = ProgramUnggulan::query()->whereIn('id', $ids);
        $jumlah = (int) $query->count();

        if ($jumlah === 0) {
            return back()->withErrors(['ids' => 'Data program yang dipilih tidak ditemukan.']);
        }

        if ($validated['aksi'] === 'draft') {
            $query->update(['aktif' => false]);

            return back()->with('status', "{$jumlah} program berhasil dijadikan Draft.");
        }

        $query->delete();

        return back()->with('status', "{$jumlah} program berhasil dihapus.");
    }

    protected function susunUrutanProgramUnggulan(int $urutanTarget, ?int $kecualiId = null): int
    {
        $urutan = max(1, $urutanTarget);

        $bentrok = ProgramUnggulan::query()
            ->where('urutan', '>=', $urutan)
            ->when($kecualiId !== null, fn($q) => $q->where('id', '!=', $kecualiId))
            ->exists();

        if ($bentrok) {
            ProgramUnggulan::query()
                ->where('urutan', '>=', $urutan)
                ->when($kecualiId !== null, fn($q) => $q->where('id', '!=', $kecualiId))
                ->increment('urutan');
        }

        return $urutan;
    }

    public function profilEdit(): View
    {
        $sekolah = Sekolah::query()->first();
        $daftarMisi = Schema::hasTable('misi_sekolah')
            ? MisiSekolah::query()->orderBy('urutan')->orderBy('id')->get()
            : collect();

        return view('humas.profil', [
            'profil' => $sekolah,
            'daftarMisi' => $daftarMisi,
        ]);
    }

    public function profilUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visi' => ['nullable', 'string', 'max:200'],
            'misi' => ['nullable', 'array'],
            'misi.*' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'string', 'in:draft,terbit'],
        ]);

        $visi = isset($validated['visi']) ? trim((string) $validated['visi']) : null;
        $visi = $visi !== '' ? $visi : null;

        $butirMisiBersih = collect($validated['misi'] ?? [])
            ->map(fn($item): string => trim((string) $item))
            ->filter(fn(string $item): bool => $item !== '')
            ->values();

        DB::transaction(function () use ($visi, $butirMisiBersih): void {
            if (Schema::hasTable('sekolah')) {
                $sekolah = Sekolah::query()->first();

                if ($sekolah instanceof Sekolah) {
                    $sekolah->update(['visi' => $visi]);
                } else {
                    Sekolah::query()->create([
                        'nama' => 'Madrasah Ibtidaiyah Assaidiyyah',
                        'visi' => $visi,
                    ]);
                }
            }

            if (Schema::hasTable('misi_sekolah')) {
                MisiSekolah::query()->delete();

                foreach ($butirMisiBersih as $index => $isi) {
                    MisiSekolah::query()->create([
                        'urutan' => $index + 1,
                        'isi' => $isi,
                    ]);
                }
            }
        });

        $pesan = ($validated['status'] ?? 'terbit') === 'draft'
            ? 'Draft visi & misi berhasil disimpan.'
            : 'Visi & misi berhasil dipublikasikan ke landing page.';

        return redirect()
            ->route('humas.profil-sekolah.edit')
            ->with('status', $pesan);
    }

    public function berandaEdit(): View
    {
        return view('humas.beranda', [
            'kontenBeranda' => $this->ambilKontenBeranda(),
        ]);
    }

    public function berandaUpdate(Request $request): RedirectResponse
    {
        $saatIni = $this->ambilKontenBeranda();
        $bannerBerkasId = is_object($saatIni) ? ($saatIni->banner_berkas_id ?? null) : null;
        $akanHapusBanner = $request->boolean('hapus_banner');

        $validated = $request->validate([
            'badge' => ['required', 'string', 'max:100'],
            'headline' => ['required', 'string', 'max:100'],
            'intro' => ['required', 'string', 'max:220'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banner_drop' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_banner' => ['nullable', 'boolean'],
            'status' => ['required', 'string', 'in:draft,terbit'],
        ], [
            'badge.required' => 'Badge / label informasi atas wajib diisi.',
            'headline.required' => 'Judul utama landing page wajib diisi.',
            'intro.required' => 'Subjudul / teks pengantar singkat wajib diisi.',
            'banner.image' => 'File banner harus berupa gambar.',
            'banner.mimes' => 'Format banner harus JPG, PNG, atau WebP.',
            'banner.max' => 'Ukuran gambar banner maksimal 5 MB.',
            'banner_drop.image' => 'File banner harus berupa gambar.',
            'banner_drop.mimes' => 'Format banner harus JPG, PNG, atau WebP.',
            'banner_drop.max' => 'Ukuran gambar banner maksimal 5 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
        ]);

        $fileBanner = $request->file('banner') ?? $request->file('banner_drop');
        $bannerLama = $bannerBerkasId ? Berkas::query()->find($bannerBerkasId) : null;

        if ($fileBanner) {
            $bannerBerkasId = $this->simpanFotoPublik(
                $fileBanner,
                'beranda-banner',
                $request->user()?->getKey()
            );
            $this->hapusBerkasFoto($bannerLama);
        } elseif ($akanHapusBanner) {
            $this->hapusBerkasFoto($bannerLama);
            $bannerBerkasId = null;
        }

        $status = $validated['status'];
        $dataSimpan = [
            'badge' => $validated['badge'],
            'headline' => $validated['headline'],
            'intro' => $validated['intro'],
            'banner_berkas_id' => $bannerBerkasId,
            'status' => $status,
        ];

        if (Schema::hasTable('konten_beranda')) {
            $existing = KontenBeranda::query()->latest('id')->first();
            if ($existing instanceof KontenBeranda) {
                $existing->update($dataSimpan);
            } else {
                KontenBeranda::query()->create($dataSimpan);
            }
        } else {
            Cache::put('humas.konten_beranda', array_merge($dataSimpan, [
                'diubah_pada' => now()->toDateTimeString(),
            ]));
            $sekolah = Sekolah::query()->first();
            if ($sekolah && ! empty($validated['intro'])) {
                $sekolah->update(['deskripsi_singkat' => $validated['intro']]);
            }
        }

        $pesan = $status === 'draft'
            ? 'Draft konten beranda berhasil disimpan.'
            : 'Konten beranda berhasil dipublikasikan.';

        if ($request->boolean('_dari_preview')) {
            $urlPreview = Route::has('humas.landing-preview')
                ? route('humas.landing-preview')
                : url('/humas/landing-preview');

            return redirect($urlPreview)->with('status', $pesan);
        }

        return redirect()
            ->route('humas.beranda.edit')
            ->with('status', $pesan);
    }

    protected function ambilKontenBeranda(): object
    {
        if (Schema::hasTable('konten_beranda')) {
            $row = KontenBeranda::query()->with('banner')->latest('id')->first();
            if ($row instanceof KontenBeranda) {
                return $row;
            }
        }

        $cached = Cache::get('humas.konten_beranda');
        if (is_array($cached)) {
            return (object) $cached;
        }

        $sekolah = Sekolah::query()->first();

        return (object) [
            'badge' => null,
            'headline' => null,
            'intro' => $sekolah->deskripsi_singkat ?? null,
            'banner_berkas_id' => null,
            'banner' => null,
            'status' => 'terbit',
        ];
    }

    public function kontakEdit(): View
    {
        return view('humas.kontak', [
            'kontak' => $this->ambilKontakSekolah(),
        ]);
    }

    public function kontakUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alamat' => ['nullable', 'string', 'max:500'],
            'wilayah' => ['nullable', 'string', 'max:120'],
            'kode_pos' => ['nullable', 'string', 'max:15'],
            'peta_url' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:120'],
            'email_spmb' => ['nullable', 'email', 'max:120'],
            'jam_layanan' => ['nullable', 'string', 'max:255'],
            'catatan_layanan' => ['nullable', 'string', 'max:500'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'youtube' => ['nullable', 'string', 'max:255'],
            'tiktok' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'in:draft,terbit'],
        ]);

        $petaUrl = trim((string) ($validated['peta_url'] ?? ''));
        $petaUrl = preg_replace('#^https?://#i', '', $petaUrl);

        $status = $validated['status'] ?? 'terbit';
        $dataSimpan = [
            'alamat' => $validated['alamat'] ?? null,
            'wilayah' => $validated['wilayah'] ?? null,
            'kode_pos' => $validated['kode_pos'] ?? null,
            'peta_url' => $petaUrl !== '' ? $petaUrl : null,
            'telepon' => $validated['telepon'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'email' => $validated['email'] ?? null,
            'email_spmb' => $validated['email_spmb'] ?? null,
            'jam_layanan' => $validated['jam_layanan'] ?? null,
            'catatan_layanan' => $validated['catatan_layanan'] ?? null,
            'facebook' => $validated['facebook'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'youtube' => $validated['youtube'] ?? null,
            'tiktok' => $validated['tiktok'] ?? null,
            'status' => $status,
        ];

        if (Schema::hasTable('kontak_sekolah')) {
            $existing = KontakSekolah::query()->latest('id')->first();
            if ($existing instanceof KontakSekolah) {
                $existing->update($dataSimpan);
            } else {
                KontakSekolah::query()->create($dataSimpan);
            }
        } else {
            Cache::put('humas.kontak_sekolah', $dataSimpan);
        }

        $sekolah = Sekolah::query()->first();
        if ($sekolah) {
            $sekolah->update(array_filter([
                'alamat' => $dataSimpan['alamat'] ?? $sekolah->alamat,
                'telepon' => $dataSimpan['telepon'] ?? $sekolah->telepon,
                'email' => $dataSimpan['email'] ?? $sekolah->email,
            ], fn($val) => $val !== null));
        }

        $pesan = $status === 'draft'
            ? 'Draf informasi kontak berhasil disimpan.'
            : 'Informasi kontak & media resmi berhasil dipublikasikan.';

        return redirect()
            ->route('humas.kontak.edit')
            ->with('status', $pesan);
    }

    protected function ambilKontakSekolah(): object
    {
        if (Schema::hasTable('kontak_sekolah')) {
            $row = KontakSekolah::query()->latest('id')->first();
            if ($row instanceof KontakSekolah) {
                return $row;
            }
        }

        $cached = Cache::get('humas.kontak_sekolah');
        if (is_array($cached)) {
            return (object) $cached;
        }

        $sekolah = Sekolah::query()->first();

        return (object) [
            'alamat' => $sekolah->alamat ?? null,
            'wilayah' => null,
            'kode_pos' => null,
            'peta_url' => null,
            'telepon' => $sekolah->telepon ?? null,
            'whatsapp' => null,
            'email' => $sekolah->email ?? null,
            'email_spmb' => null,
            'jam_layanan' => null,
            'catatan_layanan' => null,
            'facebook' => null,
            'instagram' => null,
            'youtube' => null,
            'tiktok' => null,
            'status' => 'draft',
        ];
    }

    public function dashboard(Request $request): View
    {
        $cari = strtolower(trim((string) $request->query('q', '')));
        $aktivitas = collect();
        $urlPratinjau = route('humas.landing-preview');

        if (Schema::hasTable('konten_beranda')) {
            $beranda = KontenBeranda::query()->latest('id')->first();
            if ($beranda) {
                $aktivitas->push((object) [
                    'bagian' => 'Beranda (Hero)',
                    'judul' => $beranda->headline ?: ($beranda->badge ?: 'Konten Hero Beranda'),
                    'status' => $beranda->status === 'terbit' ? 'Published' : 'Draft',
                    'diubah_pada' => $beranda->diubah_pada ?? $beranda->dibuat_pada,
                    'tautan' => Route::has('humas.beranda.edit')
                        ? route('humas.beranda.edit')
                        : url('/humas/beranda'),
                    'tautan_pratinjau' => $urlPratinjau . '#beranda',
                ]);
            }
        }

        $sekolah = Sekolah::query()->first();
        if ($sekolah && ! empty($sekolah->visi)) {
            $aktivitas->push((object) [
                'bagian' => 'Profil & Visi Misi',
                'judul' => $sekolah->visi,
                'status' => 'Published',
                'diubah_pada' => $sekolah->diubah_pada ?? $sekolah->dibuat_pada,
                'tautan' => Route::has('humas.profil-sekolah.edit')
                    ? route('humas.profil-sekolah.edit')
                    : url('/humas/profil'),
                'tautan_pratinjau' => $urlPratinjau . '#profil',
            ]);
        }

        if (Schema::hasTable('kontak_sekolah')) {
            $kontak = KontakSekolah::query()->latest('id')->first();
            if ($kontak) {
                $aktivitas->push((object) [
                    'bagian' => 'Kontak & Media',
                    'judul' => $kontak->alamat ?: ($kontak->email ?: 'Informasi Kontak Madrasah'),
                    'status' => ($kontak->status ?? 'draft') === 'terbit' ? 'Published' : 'Draft',
                    'diubah_pada' => $kontak->diubah_pada ?? $kontak->dibuat_pada,
                    'tautan' => Route::has('humas.kontak.edit')
                        ? route('humas.kontak.edit')
                        : url('/humas/kontak'),
                    'tautan_pratinjau' => $urlPratinjau . '#kontak',
                ]);
            }
        }

        if (Schema::hasTable('program_unggulan')) {
            foreach (ProgramUnggulan::query()->latest('id')->take(3)->get() as $prog) {
                $aktivitas->push((object) [
                    'bagian' => 'Program & Ekskul',
                    'judul' => $prog->nama,
                    'status' => $prog->aktif ? 'Published' : 'Draft',
                    'diubah_pada' => $prog->diubah_pada ?? $prog->dibuat_pada,
                    'tautan' => route('humas.program.edit', $prog),
                    'tautan_pratinjau' => $prog->aktif ? $urlPratinjau . '#program-' . $prog->id : null,
                ]);
            }
        }

        if (Schema::hasTable('prestasi_sekolah')) {
            foreach (PrestasiSekolah::query()->latest('id')->take(3)->get() as $pres) {
                $aktivitas->push((object) [
                    'bagian' => 'Prestasi Sekolah',
                    'judul' => $pres->judul,
                    'status' => $pres->aktif ? 'Published' : 'Draft',
                    'diubah_pada' => $pres->diubah_pada ?? $pres->dibuat_pada,
                    'tautan' => route('humas.prestasi.edit', $pres),
                    'tautan_pratinjau' => $pres->aktif ? $urlPratinjau . '#prestasi-' . $pres->id : null,
                ]);
            }
        }

        if (Schema::hasTable('profil_guru_publik')) {
            foreach (ProfilGuruPublik::query()->latest('id')->take(3)->get() as $guru) {
                $aktivitas->push((object) [
                    'bagian' => 'Profil Guru Publik',
                    'judul' => $guru->nama_tampil,
                    'status' => $guru->aktif ? 'Published' : 'Draft',
                    'diubah_pada' => $guru->diubah_pada ?? $guru->dibuat_pada,
                    'tautan' => route('humas.guru.edit', $guru),
                    'tautan_pratinjau' => $guru->aktif ? $urlPratinjau . '#guru-' . $guru->id : null,
                ]);
            }
        }

        if ($cari !== '') {
            $aktivitas = $aktivitas->filter(function ($item) use ($cari): bool {
                return str_contains(strtolower((string) ($item->bagian ?? '')), $cari)
                    || str_contains(strtolower((string) ($item->judul ?? '')), $cari)
                    || str_contains(strtolower((string) ($item->status ?? '')), $cari);
            })->values();
        }

        $daftarPengumuman = collect();
        if (Schema::hasTable('pengumuman')) {
            $hariIniWib = now('Asia/Jakarta')->toDateString();
            $peranHumasIds = Schema::hasTable('peran')
                ? DB::table('peran')->where('kode', 'humas')->pluck('id')->all()
                : [];

            $pengumumanQuery = DB::table('pengumuman')
                ->whereNull('dihapus_pada')
                ->where('status', 'terbit')
                ->where(function ($q) use ($hariIniWib): void {
                    $q->whereNull('tanggal_terbit')
                        ->orWhereDate('tanggal_terbit', '<=', $hariIniWib);
                })
                ->where(function ($q) use ($hariIniWib): void {
                    $q->whereNull('tayang_selesai')
                        ->orWhereDate('tayang_selesai', '>=', $hariIniWib);
                });

            if (Schema::hasTable('pengumuman_sasaran')) {
                $pengumumanQuery->whereExists(function ($sub) use ($peranHumasIds): void {
                    $sub->selectRaw('1')
                        ->from('pengumuman_sasaran')
                        ->whereColumn('pengumuman_sasaran.pengumuman_id', 'pengumuman.id')
                        ->where(function ($target) use ($peranHumasIds): void {
                            $target->where('pengumuman_sasaran.jenis_sasaran', 'publik');
                            if ($peranHumasIds !== []) {
                                $target->orWhere(function ($q) use ($peranHumasIds): void {
                                    $q->where('pengumuman_sasaran.jenis_sasaran', 'peran')
                                        ->whereIn('pengumuman_sasaran.peran_id', $peranHumasIds);
                                });
                            }
                        });
                });
            }

            $daftarPengumuman = $pengumumanQuery
                ->orderByDesc('disematkan')
                ->orderByDesc('tanggal_terbit')
                ->orderByDesc('id')
                ->limit(5)
                ->get();
        }

        return view('humas.dashboard', [
            'daftarAktivitas' => $aktivitas,
            'daftarPengumuman' => $daftarPengumuman,
        ]);
    }

    public function previewLanding(): View
    {
        $sekolah = Sekolah::query()->with('fotoGedung')->first();

        $misiSekolah = collect();
        if (Schema::hasTable('misi_sekolah')) {
            $misiSekolah = MisiSekolah::query()
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();
        }

        $programUnggulan = Schema::hasTable('program_unggulan')
            ? ProgramUnggulan::query()->with('foto')->where('aktif', true)->orderBy('urutan')->orderBy('id')->get()
            : collect();

        $profilGuruPublik = Schema::hasTable('profil_guru_publik')
            ? ProfilGuruPublik::query()->with(['pegawai', 'foto'])->where('aktif', true)->orderBy('urutan')->orderBy('id')->get()
            : collect();

        $prestasiSekolah = Schema::hasTable('prestasi_sekolah')
            ? PrestasiSekolah::query()->with('foto')->where('aktif', true)->orderBy('urutan')->orderByDesc('id')->get()
            : collect();

        $kontenBeranda = Schema::hasTable('konten_beranda')
            ? KontenBeranda::query()->with('banner')->latest('id')->first()
            : null;

        $kontak = $this->ambilKontakSekolah();

        $portal = Route::has('login') ? route('login') : url('/login');

        return view('humas.landing-preview', [
            'sekolah' => $sekolah,
            'misiSekolah' => $misiSekolah,
            'programUnggulan' => $programUnggulan,
            'profilGuruPublik' => $profilGuruPublik,
            'prestasiSekolah' => $prestasiSekolah,
            'kontenBeranda' => $kontenBeranda,
            'kontak' => $kontak,
            'portal' => $portal,
            'katalogSampulUrl' => ($bukuPratinjau = Schema::hasTable('buku') ? Buku::untukPratinjau() : null)
                ? route('publik.foto', ['buku', $bukuPratinjau->id])
                : null,
        ]);
    }
}