<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengumuman;
use App\Http\Requests\Pengumuman\SimpanPengumumanRequest;
use App\Models\Berkas;
use App\Models\Pengumuman;
use App\Models\Peran;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Services\BerkasService;
use App\Services\NotifikasiWhatsAppService;
use App\Support\IstilahTagihan;
use App\Support\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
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
        $variasiCari = $prefix === 'keuangan' ? IstilahTagihan::variasiPencarian($cari) : [$cari];

        $query = Pengumuman::query()->with('kategori')
            ->withCount('lampiran')
            ->when(
                $statusFilter !== '' && ! in_array($statusFilter, ['all', 'published', 'archive'], true),
                fn ($q) => $q->where('status', $statusFilter)
            )
            ->when($statusFilter === 'published', fn ($q) => $q->where('status', StatusPengumuman::Terbit->value))
            ->when($statusFilter === 'archive', fn ($q) => $q->where('status', StatusPengumuman::Arsip->value))
            ->when($kategoriFilter !== '' && $kategoriFilter !== 'Semua Kategori', function ($q) use ($kategoriFilter): void {
                if (ctype_digit($kategoriFilter)) {
                    $q->where('kategori_id', (int) $kategoriFilter);
                } else {
                    $q->whereHas('kategori', fn ($kategori) => $kategori->where('label', $kategoriFilter));
                }
            })
            ->when($cari !== '', function ($q) use ($cari, $variasiCari): void {
                $q->where(function ($sub) use ($cari, $variasiCari): void {
                    $polaNomor = '%'.mb_strtolower($cari).'%';
                    $sub->whereRaw("LOWER(COALESCE(nomor_surat, '')) LIKE ?", [$polaNomor]);
                    foreach ($variasiCari as $istilah) {
                        $pola = '%'.mb_strtolower((string) $istilah).'%';
                        $sub->orWhereRaw("LOWER(COALESCE(judul, '')) LIKE ?", [$pola])
                            ->orWhereRaw("LOWER(COALESCE(isi, '')) LIKE ?", [$pola]);
                    }
                });
            });

        $driver = DB::connection()->getDriverName();
        $query->orderByDesc('disematkan');
        if ($driver === 'pgsql') {
            $query->orderByRaw('tanggal_terbit DESC NULLS LAST');
        } else {
            $query->orderByRaw('tanggal_terbit IS NULL ASC')->orderByDesc('tanggal_terbit');
        }
        $query->orderByDesc('id');

        $daftarPengumuman = $query->paginate(15)->withQueryString();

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
            'kepala' => 'kepala-sekolah.tambah-pengumuman',
            default => 'operator.tambah-pengumuman',
        };

        return view($viewName, [
            'pengumuman' => new Pengumuman([
                'status' => StatusPengumuman::Draft->value,
            ]),
            'opsiStatus' => StatusPengumuman::opsi(),
            'daftarKategori' => Referensi::query()->kelompok('kategori_pengumuman')
                ->orderBy('label')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
            'sasaranTersimpan' => [],
        ]);
    }

    public function store(SimpanPengumumanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $status = (string) ($data['status'] ?? StatusPengumuman::Draft->value);

        $kategoriInput = $data['kategori_id'] ?? ($data['kategori'] ?? null);
        $kategoriId = $this->selesaikanKategoriId($kategoriInput, null);

        $pengumuman = new Pengumuman;
        $this->simpanNaskah($pengumuman, [
            'judul' => $data['judul'],
            'kategori_id' => $kategoriId,
            'nomor_surat' => $data['nomor_surat'] ?? null,
            'isi' => $data['isi'] ?? ($data['ringkasan'] ?? null),
            'status' => $status,
            'disematkan' => (bool) ($data['disematkan'] ?? false),
            'tanggal_terbit' => $status === StatusPengumuman::Terbit->value
                ? ($data['tanggal_terbit'] ?? now())
                : ($data['tanggal_terbit'] ?? null),
            'tayang_selesai' => $data['tayang_selesai'] ?? null,
            'dibuat_oleh' => $request->user()?->getKey(),
        ], $data['sasaran_daftar'], $request->file('lampiran'));

        LogAktivitas::catat(
            modul: 'pengumuman',
            aksi: 'simpan_pengumuman',
            objek: $pengumuman,
            ringkasan: "Menyimpan pengumuman '{$pengumuman->judul}' dengan status {$status}.",
        );

        $harusKirimWa = $status === StatusPengumuman::Terbit->value
            && ($request->has('kirim_whatsapp') ? $request->boolean('kirim_whatsapp') : true);

        $catatanWa = $harusKirimWa ? $this->kirimNotifikasiWhatsApp($pengumuman) : '';

        return redirect()
            ->route($this->prefixRoute($request).'pengumuman.index')
            ->with('status', 'Pengumuman berhasil disimpan.'.$catatanWa);
    }

    public function edit(Request $request, Pengumuman $pengumuman): View
    {
        $prefix = $this->prefixPeran($request);
        $pengumuman->load('lampiran');

        $viewName = match ($prefix) {
            'keuangan' => 'keuangan.tambah-pengumuman',
            'kepala' => 'kepala-sekolah.tambah-pengumuman',
            default => 'operator.tambah-pengumuman',
        };

        return view($viewName, [
            'pengumuman' => $pengumuman,
            'opsiStatus' => StatusPengumuman::opsi(),
            'daftarKategori' => Referensi::query()->kelompok('kategori_pengumuman')
                ->orderBy('label')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
            'sasaranTersimpan' => $this->ambilSasaranPengumuman($pengumuman),
        ]);
    }

    public function update(SimpanPengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $prefix = $this->prefixPeran($request);
        $data = $request->validated();
        $statusSebelum = $pengumuman->status?->value ?? (string) $pengumuman->status;
        $status = (string) ($data['status'] ?? $statusSebelum);

        $kategoriInput = $data['kategori_id'] ?? ($data['kategori'] ?? null);
        $kategoriId = $this->selesaikanKategoriId(
            $kategoriInput,
            $pengumuman->kategori_id !== null ? (int) $pengumuman->kategori_id : null,
        );

        $tanggalTerbit = $data['tanggal_terbit'] ?? $pengumuman->tanggal_terbit;
        if ($status === StatusPengumuman::Terbit->value && empty($tanggalTerbit)) {
            $tanggalTerbit = now();
        }

        $this->simpanNaskah($pengumuman, [
            'judul' => $data['judul'],
            'kategori_id' => $kategoriId,
            'nomor_surat' => $data['nomor_surat'] ?? $pengumuman->nomor_surat,
            'isi' => $data['isi'] ?? ($data['ringkasan'] ?? $pengumuman->isi),
            'status' => $status,
            'disematkan' => array_key_exists('disematkan', $data)
                ? (bool) $data['disematkan']
                : (bool) ($pengumuman->disematkan ?? false),
            'tanggal_terbit' => $tanggalTerbit,
            'tayang_selesai' => $data['tayang_selesai'] ?? $pengumuman->tayang_selesai,
        ], $data['sasaran_daftar'], $request->file('lampiran'));

        LogAktivitas::catat(
            modul: 'pengumuman',
            aksi: 'perbarui_pengumuman',
            objek: $pengumuman,
            ringkasan: "Memperbarui pengumuman '{$pengumuman->judul}' dengan status {$status}.",
        );

        $harusKirimWa = $status === StatusPengumuman::Terbit->value
            && ($request->has('kirim_whatsapp')
                ? $request->boolean('kirim_whatsapp')
                : $statusSebelum !== StatusPengumuman::Terbit->value);

        $catatanWa = $harusKirimWa ? $this->kirimNotifikasiWhatsApp($pengumuman) : '';

        $routeIndex = "{$prefix}.pengumuman.index";

        return redirect()
            ->route(Route::has($routeIndex) ? $routeIndex : 'operator.pengumuman.index')
            ->with('status', 'Pengumuman berhasil diperbarui.'.$catatanWa);
    }

    public function destroy(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $prefix = $this->prefixPeran($request);
        $judul = (string) $pengumuman->judul;

        DB::table('pengumuman_sasaran')
            ->where('pengumuman_id', $pengumuman->getKey())
            ->delete();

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

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $prefix = $this->prefixPeran($request);
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $jumlah = 0;

        DB::transaction(function () use ($ids, &$jumlah): void {
            $daftar = Pengumuman::query()->whereIn('id', $ids)->get();

            foreach ($daftar as $pengumuman) {
                $judul = (string) $pengumuman->judul;

                DB::table('pengumuman_sasaran')
                    ->where('pengumuman_id', $pengumuman->getKey())
                    ->delete();

                $pengumuman->delete();
                $jumlah++;

                LogAktivitas::catat(
                    modul: 'pengumuman',
                    aksi: 'hapus_pengumuman',
                    objek: $pengumuman,
                    ringkasan: "Menghapus pengumuman '{$judul}' (aksi massal).",
                );
            }
        });

        $routeIndex = "{$prefix}.pengumuman.index";

        return redirect()
            ->route(Route::has($routeIndex) ? $routeIndex : 'operator.pengumuman.index')
            ->with('status', "{$jumlah} pengumuman berhasil dihapus.");
    }

    public function unduhLampiran(
        Request $request,
        Pengumuman $pengumuman,
        Berkas $berkas,
        BerkasService $penyimpanan,
    ): Response {
        abort_unless($pengumuman->lampiran()->whereKey($berkas->getKey())->exists(), 404);

        return $penyimpanan->respons($berkas, $request, unduh: true);
    }

    public function lampiran(
        Request $request,
        Pengumuman $pengumuman,
        Berkas $berkas,
        BerkasService $penyimpanan,
    ): Response {
        abort_unless($pengumuman->lampiran()->whereKey($berkas->getKey())->exists(), 404);

        return $penyimpanan->respons($berkas, $request);
    }

    public function lampiranSiswa(
        Request $request,
        Pengumuman $pengumuman,
        Berkas $berkas,
        BerkasService $penyimpanan,
    ): Response {
        abort_unless($pengumuman->status === StatusPengumuman::Terbit, 404);
        abort_unless($pengumuman->lampiran()->whereKey($berkas->getKey())->exists(), 404);

        $siswa = $request->user()?->siswa()->with('keanggotaanRombel')->first();
        $rombelIds = $siswa?->keanggotaanRombel->pluck('rombel_id')->filter()->values()->all() ?? [];
        $peranSiswaIds = Peran::query()->whereIn('kode', ['siswa', 'murid'])->pluck('id')->all();

        $diizinkan = DB::table('pengumuman_sasaran')
            ->where('pengumuman_id', $pengumuman->getKey())
            ->where(function ($target) use ($rombelIds, $peranSiswaIds): void {
                $target->where('jenis_sasaran', 'publik');
                if ($peranSiswaIds !== []) {
                    $target->orWhere(function ($q) use ($peranSiswaIds): void {
                        $q->where('jenis_sasaran', 'peran')
                            ->whereIn('peran_id', $peranSiswaIds);
                    });
                }
                if ($rombelIds !== []) {
                    $target->orWhere(function ($q) use ($rombelIds): void {
                        $q->where('jenis_sasaran', 'rombel')
                            ->whereIn('rombel_id', $rombelIds);
                    });
                }
            })
            ->exists();

        abort_unless($diizinkan, 403);

        return $penyimpanan->respons($berkas, $request);
    }

    private function simpanNaskah(Pengumuman $pengumuman, array $atribut, array $sasaran, ?UploadedFile $file): void
    {
        $penyimpanan = app(BerkasService::class);
        $lampiran = $file ? $penyimpanan->simpan($file, 'pengumuman/lampiran') : null;

        try {
            DB::transaction(function () use ($pengumuman, $atribut, $sasaran, $lampiran): void {
                $pengumuman->fill($atribut)->save();
                $this->simpanSasaranPengumuman($pengumuman, $sasaran);
                if ($lampiran) {
                    $pengumuman->lampiran()->attach($lampiran);
                }
            });
        } catch (\Throwable $exception) {
            if ($lampiran) {
                $penyimpanan->hapus($lampiran);
            }

            throw $exception;
        }
    }

    private function selesaikanKategoriId(mixed $kategoriInput, ?int $fallbackId = null): ?int
    {
        if ((is_string($kategoriInput) || is_int($kategoriInput)) && ctype_digit((string) $kategoriInput)) {
            return (int) $kategoriInput;
        }

        if (is_string($kategoriInput) && trim($kategoriInput) !== '') {
            $teks = trim($kategoriInput);
            $id = Referensi::query()
                ->where('kelompok', 'kategori_pengumuman')
                ->where(function ($q) use ($teks): void {
                    $q->where('label', $teks)->orWhere('kode', mb_strtolower($teks));
                })
                ->value('id');

            if ($id !== null) {
                return (int) $id;
            }
        }

        return $fallbackId;
    }

    /**
     * @param  array<int, mixed>  $daftarSasaran
     */
    private function simpanSasaranPengumuman(Pengumuman $pengumuman, array $daftarSasaran): void
    {
        $normal = collect($daftarSasaran)
            ->map(static fn ($item): string => is_scalar($item) ? trim((string) $item) : '')
            ->filter()
            ->unique()
            ->values();

        DB::table('pengumuman_sasaran')
            ->where('pengumuman_id', $pengumuman->getKey())
            ->delete();

        if ($normal->isEmpty()) {
            return;
        }

        $kodePeran = $normal
            ->filter(static fn (string $val): bool => ! str_starts_with($val, 'rombel:') && $val !== 'semua')
            ->map(static fn (string $val): string => $val === 'murid' ? 'siswa' : $val)
            ->values();

        $mapPeranId = $kodePeran->isNotEmpty()
            ? Peran::query()->whereIn('kode', $kodePeran->all())->pluck('id', 'kode')
            : collect();

        $now = now();
        $rows = [];

        foreach ($normal as $nilai) {
            if ($nilai === 'semua') {
                $rows[] = [
                    'pengumuman_id' => $pengumuman->getKey(),
                    'jenis_sasaran' => 'publik',
                    'peran_id' => null,
                    'rombel_id' => null,
                    'dibuat_pada' => $now,
                    'diubah_pada' => $now,
                ];
            } elseif (str_starts_with($nilai, 'rombel:')) {
                $rombelId = (int) substr($nilai, strlen('rombel:'));
                if ($rombelId > 0) {
                    $rows[] = [
                        'pengumuman_id' => $pengumuman->getKey(),
                        'jenis_sasaran' => 'rombel',
                        'peran_id' => null,
                        'rombel_id' => $rombelId,
                        'dibuat_pada' => $now,
                        'diubah_pada' => $now,
                    ];
                }
            } else {
                $kode = $nilai === 'murid' ? 'siswa' : $nilai;
                $peranId = $mapPeranId->get($kode);
                if ($peranId !== null) {
                    $rows[] = [
                        'pengumuman_id' => $pengumuman->getKey(),
                        'jenis_sasaran' => 'peran',
                        'peran_id' => (int) $peranId,
                        'rombel_id' => null,
                        'dibuat_pada' => $now,
                        'diubah_pada' => $now,
                    ];
                }
            }
        }

        if ($rows !== []) {
            DB::table('pengumuman_sasaran')->insert($rows);
        }
    }

    /**
     * @return array<int, string>
     */
    private function ambilSasaranPengumuman(Pengumuman $pengumuman): array
    {
        $rows = DB::table('pengumuman_sasaran')
            ->where('pengumuman_id', $pengumuman->getKey())
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $peranKodeMap = Peran::query()->pluck('kode', 'id');

        return $rows->map(static function ($row) use ($peranKodeMap): ?string {
            return match ($row->jenis_sasaran) {
                'publik' => 'semua',
                'rombel' => $row->rombel_id ? 'rombel:'.$row->rombel_id : null,
                'peran' => $row->peran_id
                    ? (($peranKodeMap->get($row->peran_id) === 'siswa') ? 'murid' : $peranKodeMap->get($row->peran_id))
                    : null,
                default => null,
            };
        })->filter()->unique()->values()->all();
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

    private function kirimNotifikasiWhatsApp(Pengumuman $pengumuman): string
    {
        try {
            $hasil = app(NotifikasiWhatsAppService::class)->kirimPengumuman($pengumuman->fresh() ?? $pengumuman);

            if ($hasil['dijadwalkan']) {
                return ' Notifikasi WhatsApp dijadwalkan mengikuti tanggal mulai tayang.';
            }

            if ($hasil['total'] === 0) {
                return '';
            }

            if ($hasil['terkirim'] > 0) {
                $mode = $hasil['driver'] === 'log' ? ' (simulasi log)' : '';

                return " Notifikasi WhatsApp{$mode} diteruskan ke {$hasil['terkirim']} penerima.";
            }

            if ($hasil['gagal'] > 0) {
                return ' Notifikasi WhatsApp belum terkirim ke gateway (periksa konfigurasi).';
            }
        } catch (\Throwable) {
            // Jangan sampai kendala gateway mengganggu penyimpanan pengumuman.
        }

        return '';
    }
}
