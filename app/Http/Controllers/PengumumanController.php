<?php

namespace App\Http\Controllers;

use App\Enums\JenisSasaran;
use App\Enums\StatusPengumuman;
use App\Models\Berkas;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Services\BerkasService;
use App\Support\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        $prefix = $this->prefixPeran($request);
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $statusFilter = trim((string) $request->query('status', ''));
        $kategoriFilter = trim((string) $request->query('kategori_id', $request->query('kategori', $request->query('category', ''))));

        $daftarPengumuman = Pengumuman::query()->with('kategori')
            ->when($statusFilter !== '' && $statusFilter !== 'all' && $statusFilter !== 'published', function ($q) use ($statusFilter): void {
                $q->where('status', $statusFilter);
            })
            ->when($statusFilter === 'published', function ($q): void {
                $q->where('status', StatusPengumuman::Terbit->value);
            })
            ->when($kategoriFilter !== '' && $kategoriFilter !== 'Semua Kategori', function ($q) use ($kategoriFilter): void {
                if (ctype_digit($kategoriFilter)) {
                    $q->where('kategori_id', (int) $kategoriFilter);
                } else {
                    $q->whereHas('kategori', fn ($kategori) => $kategori->where('label', $kategoriFilter));
                }
            })
            ->when($cari !== '', function ($q) use ($cari): void {
                $q->where(function ($sub) use ($cari): void {
                    $sub->where('judul', 'like', '%'.$cari.'%')
                        ->orWhere('nomor_surat', 'like', '%'.$cari.'%')
                        ->orWhere('isi', 'like', '%'.$cari.'%');
                });
            })
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pengumumanIds = $daftarPengumuman->pluck('id')->filter()->values();

        if ($pengumumanIds->isNotEmpty()) {
            $sasaranRows = DB::table('pengumuman_sasaran')
                ->whereIn('pengumuman_id', $pengumumanIds->all())
                ->get()
                ->groupBy('pengumuman_id');

            $peranNamaMap = Peran::query()->pluck('nama', 'id');
            $rombelNamaMap = Rombel::query()->pluck('nama', 'id');

            foreach ($daftarPengumuman as $item) {
                $rows = $sasaranRows->get($item->id, collect());

                $list = $rows->map(static function ($row) use ($peranNamaMap, $rombelNamaMap): ?string {
                    if ($row->jenis_sasaran === 'publik') {
                        return 'Semua Warga';
                    }

                    if ($row->jenis_sasaran === 'peran' && $row->peran_id) {
                        return $peranNamaMap->get($row->peran_id) ?? 'Peran';
                    }

                    if ($row->jenis_sasaran === 'rombel' && $row->rombel_id) {
                        $namaRombel = $rombelNamaMap->get($row->rombel_id);

                        return $namaRombel ? 'Rombel '.$namaRombel : 'Rombel';
                    }

                    return null;
                })->filter()->unique()->values()->all();

                $item->setAttribute('sasaran_list', $list !== [] ? $list : ['Umum']);
            }
        }

        $statistik = [
            'total' => Pengumuman::query()->count(),
            'terbit' => Pengumuman::query()->where('status', StatusPengumuman::Terbit->value)->count(),
            'draft' => Pengumuman::query()->where('status', StatusPengumuman::Draft->value)->count(),
            'arsip' => Pengumuman::query()->where('status', StatusPengumuman::Arsip->value)->count(),
        ];

        $viewName = match ($prefix) {
            'keuangan' => 'keuangan.pengumuman',
            'kepala' => 'kepala-sekolah.pengumuman',
            default => 'operator.pengumuman',
        };

        return view($viewName, [
            'list' => $request->only(['q', 'kategori_id', 'status', 'page']),
            'daftarPengumuman' => $daftarPengumuman,
            'statistik' => $statistik,
            'daftarKategori' => Referensi::query()->kelompok('kategori_pengumuman')
                ->orderBy('label')->get(),
            'filter' => [
                'q' => $cari,
                'status' => $statusFilter,
                'kategori' => $kategoriFilter,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $prefix = $this->prefixPeran($request);
        $viewName = match ($prefix) {
            'keuangan' => 'keuangan.tambah-pengumuman',
            'kepala' => 'kepala-sekolah.pengumuman-form',
            default => 'operator.tambah-pengumuman',
        };

        return view($viewName, $this->dataForm(new Pengumuman([
            'status' => StatusPengumuman::Draft->value,
        ])));
    }

    public function store(Request $request, BerkasService $berkasService): RedirectResponse
    {
        $data = $this->validasi($request);

        $pengumuman = DB::transaction(function () use ($request, $data, $berkasService): Pengumuman {
            $pengumuman = Pengumuman::query()->create([
                'judul' => $data['judul'],
                'nomor_surat' => $data['nomor_surat'] ?? null,
                'kategori_id' => $this->kategoriId($data['kategori_id'] ?? $data['kategori'] ?? null),
                'isi' => $data['isi'] ?? ($data['ringkasan'] ?? null),
                'status' => $data['status'],
                'disematkan' => $request->boolean('disematkan'),
                'tanggal_terbit' => $data['status'] === StatusPengumuman::Terbit->value
                    ? ($data['tanggal_terbit'] ?? now())
                    : ($data['tanggal_terbit'] ?? null),
                'tayang_selesai' => $data['tayang_selesai'] ?? null,
                'dibuat_oleh' => $request->user()?->getKey(),
            ]);

            $this->simpanSasaran($pengumuman, $data['sasaran'] ?? []);
            $this->simpanLampiran($pengumuman, $request->file('lampiran'), $berkasService, $data['lampiran_nama'] ?? null);

            return $pengumuman;
        });

        LogAktivitas::catat(
            modul: 'pengumuman',
            aksi: 'simpan_pengumuman',
            objek: $pengumuman,
            ringkasan: "Menyimpan pengumuman '{$pengumuman->judul}' dengan status {$data['status']}.",
        );

        return redirect()
            ->route($this->prefixRoute().'pengumuman.index')
            ->with('status', 'Pengumuman berhasil disimpan.');
    }


    private function prefixRoute(?Request $request = null): string
    {
        $request ??= request();
        $routeName = (string) ($request->route()?->getName() ?? '');

        if (str_starts_with($routeName, 'keuangan.')) {
            return 'keuangan.';
        }

        if (str_starts_with($routeName, 'kepala.')) {
            return 'kepala.';
        }

        if (str_starts_with($routeName, 'operator.')) {
            return 'operator.';
        }

        $peranAktif = (string) session('peran_aktif', 'operator');

        return match ($peranAktif) {
            'keuangan' => 'keuangan.',
            'kepala' => 'kepala.',
            default => 'operator.',
        };
    }

    public function edit(Request $request, Pengumuman $pengumuman): View
    {
        $prefix = $this->prefixPeran($request);
        if ($prefix === 'kepala') {
            $view = $this->index($request);
            $view->getData()['daftarPengumuman']->withPath(route('kepala.pengumuman.index'));

            return $view->with($this->dataForm($pengumuman));
        }

        $viewName = $prefix === 'keuangan' ? 'keuangan.tambah-pengumuman' : 'operator.tambah-pengumuman';

        $pengumuman->load(['kategori', 'sasaran.peran', 'sasaran.rombel', 'lampiran']);

        return view($viewName, $this->dataForm($pengumuman));
    }

    public function lampiran(Request $request, Pengumuman $pengumuman, Berkas $berkas, BerkasService $berkasService): Response
    {
        abort_unless(
            $pengumuman->lampiran()->where('berkas.id', $berkas->getKey())->exists(),
            404
        );

        return $berkasService->respons($berkas, $request);
    }

    public function update(Request $request, Pengumuman $pengumuman, BerkasService $berkasService): RedirectResponse
    {
        $prefix = $this->prefixPeran($request);
        try {
            $data = $this->validasi($request, true);
        } catch (ValidationException $exception) {
            if ($prefix === 'kepala') {
                $exception->redirectTo(route('kepala.pengumuman.edit', array_merge(
                    $request->query->all('list'), ['pengumuman' => $pengumuman->getKey()]
                )));
            }
            throw $exception;
        }

        DB::transaction(function () use ($request, $pengumuman, $data, $berkasService): void {
            $status = $data['status'] ?? $pengumuman->status?->value ?? StatusPengumuman::Draft->value;
            $tanggalTerbit = $data['tanggal_terbit'] ?? $pengumuman->tanggal_terbit;

            if ($status === StatusPengumuman::Terbit->value && $tanggalTerbit === null) {
                $tanggalTerbit = now();
            }

            $pengumuman->update([
                'judul' => $data['judul'],
                'nomor_surat' => $data['nomor_surat'] ?? null,
                'kategori_id' => $this->kategoriId($data['kategori_id'] ?? $data['kategori'] ?? null),
                'isi' => $data['isi'] ?? ($data['ringkasan'] ?? null),
                'status' => $status,
                'disematkan' => $request->boolean('disematkan'),
                'tanggal_terbit' => $tanggalTerbit,
                'tayang_selesai' => $data['tayang_selesai'] ?? null,
            ]);
            if ($request->has('sasaran')) {
                $this->simpanSasaran($pengumuman, $data['sasaran'] ?? []);
            }
            $this->simpanLampiran($pengumuman, $request->file('lampiran'), $berkasService, $data['lampiran_nama'] ?? null);
        });

        LogAktivitas::catat(
            modul: 'pengumuman',
            aksi: 'ubah_pengumuman',
            objek: $pengumuman,
            ringkasan: "Memperbarui pengumuman '{$pengumuman->judul}'.",
        );

        $routeIndex = "{$prefix}.pengumuman.index";

        return redirect()
            ->route(Route::has($routeIndex) ? $routeIndex : 'operator.pengumuman.index', $prefix === 'kepala' ? $request->query->all('list') : [])
            ->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $prefix = $this->prefixPeran($request);
        $judul = $pengumuman->judul;
        $pengumuman->delete();

        LogAktivitas::catat(
            modul: 'pengumuman',
            aksi: 'hapus_pengumuman',
            objek: $pengumuman,
            ringkasan: "Menghapus pengumuman '{$judul}'.",
        );

        $routeIndex = "{$prefix}.pengumuman.index";

        return redirect()
            ->route(Route::has($routeIndex) ? $routeIndex : 'operator.pengumuman.index')
            ->with('status', 'Pengumuman berhasil dihapus.');
    }

    private function prefixPeran(Request $request): string
    {
        $routeName = (string) ($request->route()?->getName() ?? '');

        if (str_starts_with($routeName, 'keuangan.')) {
            return 'keuangan';
        }

        if (str_starts_with($routeName, 'kepala.')) {
            return 'kepala';
        }

        return 'operator';
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request, bool $saatUpdate = false): array
    {
        if (is_string($request->input('sasaran'))) {
            $request->merge(['sasaran' => [$request->input('sasaran')]]);
        }

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori_id' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'nomor_surat' => ['nullable', 'string', 'max:100'],
            'tanggal_terbit' => ['nullable', 'date'],
            'tayang_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'sasaran' => ['nullable', 'array'],
            'sasaran.*' => ['nullable', 'string', 'max:150'],
            'ringkasan' => ['nullable', 'string'],
            'isi' => ['nullable', 'string'],
            'status' => [$saatUpdate ? 'nullable' : 'required', 'in:draft,terbit,arsip,jadwalkan'],
            'disematkan' => ['nullable'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,odt', 'max:15360'],
            'lampiran_nama' => ['nullable', 'string', 'max:200'],
        ]);

        $status = $data['status'] ?? null;
        if ($status === 'jadwalkan') {
            $request->validate(['tanggal_terbit' => ['required', 'date']]);
            $data['status'] = StatusPengumuman::Terbit->value;
            $data['tanggal_terbit'] = $request->input('tanggal_terbit');
        }

        if ($status === StatusPengumuman::Terbit->value && ! $request->filled('tanggal_terbit')) {
            $data['tanggal_terbit'] = now();
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function dataForm(Pengumuman $pengumuman): array
    {
        $pengumuman->loadMissing(['sasaran.peran', 'sasaran.rombel', 'lampiran']);

        return [
            'pengumuman' => $pengumuman,
            'opsiStatus' => StatusPengumuman::opsi(),
            'daftarKategori' => Referensi::query()->kelompok('kategori_pengumuman')->orderBy('label')->get(),
            'daftarRombel' => Rombel::query()->orderBy('tingkat')->orderBy('nama')->get(),
            'sasaranTerpilih' => $this->tokenSasaran($pengumuman),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function tokenSasaran(Pengumuman $pengumuman): array
    {
        return $pengumuman->sasaran->map(function ($sasaran): ?string {
            $jenis = $sasaran->jenis_sasaran?->value ?? $sasaran->jenis_sasaran;

            return match ($jenis) {
                JenisSasaran::Publik->value => 'semua',
                JenisSasaran::Peran->value => match ($sasaran->peran?->kode) {
                    'guru' => 'guru',
                    'siswa' => 'murid',
                    default => $sasaran->peran_id ? 'peran:'.$sasaran->peran_id : null,
                },
                JenisSasaran::Rombel->value => $sasaran->rombel_id ? 'rombel:'.$sasaran->rombel_id : null,
                default => null,
            };
        })->filter()->unique()->values()->all();
    }

    /**
     * @param  array<int, string>  $tokens
     */
    private function simpanSasaran(Pengumuman $pengumuman, array $tokens): void
    {
        $tokens = collect($tokens)
            ->map(fn ($token) => is_string($token) ? trim($token) : '')
            ->filter()
            ->unique()
            ->values();

        if ($tokens->isEmpty()) {
            $tokens = collect(['semua']);
        }

        $pengumuman->sasaran()->delete();

        $baris = $tokens->map(function (string $token): ?array {
            if ($token === 'semua') {
                return ['jenis_sasaran' => JenisSasaran::Publik->value];
            }

            if ($token === 'guru') {
                $peranId = Peran::query()->where('kode', 'guru')->value('id');

                return $peranId ? ['jenis_sasaran' => JenisSasaran::Peran->value, 'peran_id' => $peranId] : null;
            }

            if ($token === 'murid') {
                $peranId = Peran::query()->where('kode', 'siswa')->value('id');

                return $peranId ? ['jenis_sasaran' => JenisSasaran::Peran->value, 'peran_id' => $peranId] : null;
            }

            if (str_starts_with($token, 'peran:')) {
                $peranId = (int) substr($token, 6);

                return $peranId > 0
                    ? ['jenis_sasaran' => JenisSasaran::Peran->value, 'peran_id' => $peranId]
                    : null;
            }

            if (str_starts_with($token, 'rombel:')) {
                $rombelId = (int) substr($token, 7);

                return $rombelId > 0
                    ? ['jenis_sasaran' => JenisSasaran::Rombel->value, 'rombel_id' => $rombelId]
                    : null;
            }

            return null;
        })->filter()->unique(fn (array $baris) => implode(':', [
            $baris['jenis_sasaran'],
            $baris['peran_id'] ?? '',
            $baris['rombel_id'] ?? '',
        ]))->values();

        if ($baris->isEmpty()) {
            $baris = collect([['jenis_sasaran' => JenisSasaran::Publik->value]]);
        }

        $pengumuman->sasaran()->createMany($baris->all());
    }

    private function simpanLampiran(Pengumuman $pengumuman, mixed $files, BerkasService $berkasService, ?string $nama = null): void
    {
        $files = is_array($files) ? $files : ($files ? [$files] : []);

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $berkas = $berkasService->simpan($file, 'pengumuman/lampiran');
            if ($nama !== null && trim($nama) !== '') {
                $nama = trim(preg_replace('/[\\x00-\\x1F\\x7F\\\\\\/]/u', '', $nama));
                $extension = $file->getClientOriginalExtension();
                if ($nama !== '') {
                    $berkas->update(['nama_asli' => $nama.(str_ends_with(strtolower($nama), '.'.strtolower($extension)) ? '' : '.'.$extension)]);
                }
            }
            $pengumuman->lampiran()->syncWithoutDetaching([$berkas->getKey()]);
        }
    }

    private function kategoriId(mixed $nilai): ?int
    {
        if (is_numeric($nilai)) {
            $id = (int) $nilai;

            return Referensi::query()->whereKey($id)->exists() ? $id : null;
        }

        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return null;
        }

        $id = Referensi::query()
            ->kelompok('kategori_pengumuman')
            ->where(fn ($q) => $q->where('label', $nilai)->orWhere('kode', $nilai))
            ->value('id');

        return is_numeric($id) ? (int) $id : null;
    }
}
