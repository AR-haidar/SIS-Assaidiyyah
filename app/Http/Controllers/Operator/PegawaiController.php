<?php

namespace App\Http\Controllers\Operator;

use App\Actions\Operator\HapusPegawai;
use App\Actions\Operator\SimpanPegawai;
use App\Enums\JenisAkun;
use App\Exports\PegawaiExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Operator\SimpanPegawaiRequest;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Referensi;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PegawaiController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('search', $request->query('cari', '')));
        $statusKepegawaianId = $request->query('status_kepegawaian_id');
        $jenisGtkId = $request->query('jenis_gtk_id');

        $pegawaiList = Pegawai::query()
            ->select([
                'id',
                'pengguna_id',
                'nama_lengkap',
                'nip',
                'nuptk',
                'nik',
                'jenis_kelamin',
                'no_hp_wa',
                'status_kepegawaian_id',
                'mata_pelajaran_diampu',
                'jenis_gtk_id',
                'penempatan',
            ])
            ->with([
                'pengguna:id,username',
                'statusKepegawaian:id,label',
                'jenisGtk:id,label',
                'rombelWali:id,wali_kelas_id,nama',
            ])
            ->when($cari !== '', function ($query) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';

                $query->where(function ($sub) use ($pola): void {
                    $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nip, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nuptk, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nik, \'\')) LIKE ?', [$pola]);
                });
            })
            ->when(
                filled($statusKepegawaianId),
                fn ($query) => $query->where('status_kepegawaian_id', (int) $statusKepegawaianId)
            )
            ->when(
                filled($jenisGtkId),
                fn ($query) => $query->where('jenis_gtk_id', (int) $jenisGtkId)
            )
            ->orderBy('nama_lengkap')
            ->paginate(30)
            ->withQueryString();

        $statistik = [
            'total' => Pegawai::query()->count(),
            'wali_kelas' => Rombel::query()->whereNotNull('wali_kelas_id')->distinct('wali_kelas_id')->count('wali_kelas_id'),
        ];

        return view('operator.data-pegawai', [
            'pegawaiList' => $pegawaiList,
            'statistik' => $statistik,
            'opsiStatusKepegawaian' => Referensi::query()->kelompok('status_kepegawaian')->get(),
            'opsiJenisGtk' => Referensi::query()->kelompok('jenis_gtk')->get(),
            'filter' => [
                'search' => $cari,
                'status_kepegawaian_id' => $statusKepegawaianId,
                'jenis_gtk_id' => $jenisGtkId,
            ],
        ]);
    }

    public function create(): View
    {
        return view('operator.tambah-pegawai', [
            'pegawai' => new Pegawai,
            ...$this->dataFormulir(),
        ]);
    }

    public function store(SimpanPegawaiRequest $request, SimpanPegawai $aksi): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('pasfoto')) {
            $data['pasfoto'] = $request->file('pasfoto');
        }

        $pegawai = $aksi->handle($data);

        return redirect()
            ->route('operator.pegawai.index')
            ->with('status', "Data pegawai {$pegawai->nama_lengkap} berhasil disimpan.");
    }

    public function edit(Pegawai $pegawai): View
    {
        $pegawai->load(['pasfoto', 'pengguna', 'rombelWali']);

        return view('operator.edit-pegawai', [
            'pegawai' => $pegawai,
            'daftarRombel' => Rombel::query()->orderBy('tingkat')->orderBy('nama')->get(),
            ...$this->dataFormulir(),
        ]);
    }

    public function update(SimpanPegawaiRequest $request, Pegawai $pegawai, SimpanPegawai $aksi): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('pasfoto')) {
            $data['pasfoto'] = $request->file('pasfoto');
        }

        $diperbarui = $aksi->handle($data, $pegawai);

        return redirect()
            ->route('operator.pegawai.index')
            ->with('status', "Data pegawai {$diperbarui->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Pegawai $pegawai, HapusPegawai $aksi): RedirectResponse
    {
        $aksi->handle($pegawai);

        return redirect()
            ->route('operator.pegawai.index')
            ->with('status', 'Data pegawai berhasil dihapus.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $cari = trim((string) $request->query('search', $request->query('q', '')));
        $statusKepegawaianId = $request->query('status_kepegawaian_id');
        $jenisGtkId = $request->query('jenis_gtk_id');

        $query = Pegawai::query()
            ->with([
                'statusKepegawaian:id,label',
                'jenisGtk:id,label',
                'rombelWali:id,wali_kelas_id,nama',
            ])
            ->when($statusKepegawaianId !== null && $statusKepegawaianId !== '', function ($q) use ($statusKepegawaianId): void {
                $q->where('status_kepegawaian_id', $statusKepegawaianId);
            })
            ->when($jenisGtkId !== null && $jenisGtkId !== '', function ($q) use ($jenisGtkId): void {
                $q->where('jenis_gtk_id', $jenisGtkId);
            })
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';

                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nip, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nuptk, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nik, \'\')) LIKE ?', [$pola]);
                });
            })
            ->orderBy('nama_lengkap')
            ->orderByDesc('id');

        $namaFile = 'data-pegawai-'.now()->format('Ymd-His').'.xlsx';

        return Excel::download(new PegawaiExport($query), $namaFile);
    }

    public function arsip(Request $request): View
    {
        $cari = trim((string) $request->query('search', $request->query('q', '')));
        $statusKepegawaianId = $request->query('status_kepegawaian_id');
        $jenisGtkId = $request->query('jenis_gtk_id');

        $pegawaiList = Pegawai::onlyTrashed()
            ->select([
                'id',
                'pengguna_id',
                'nama_lengkap',
                'nip',
                'nuptk',
                'nik',
                'jenis_kelamin',
                'no_hp_wa',
                'status_kepegawaian_id',
                'jenis_gtk_id',
                'penempatan',
                'dihapus_pada',
            ])
            ->with([
                'pengguna:id,username',
                'statusKepegawaian:id,label',
                'jenisGtk:id,label',
            ])
            ->when($statusKepegawaianId !== null && $statusKepegawaianId !== '', fn ($q) => $q->where('status_kepegawaian_id', $statusKepegawaianId))
            ->when($jenisGtkId !== null && $jenisGtkId !== '', fn ($q) => $q->where('jenis_gtk_id', $jenisGtkId))
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';

                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nip, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nuptk, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nik, \'\')) LIKE ?', [$pola]);
                });
            })
            ->orderByDesc('dihapus_pada')
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('operator.arsip-pegawai', [
            'pegawaiList' => $pegawaiList,
            'opsiStatusKepegawaian' => Referensi::query()->kelompok('status_kepegawaian')->get(),
            'opsiJenisGtk' => Referensi::query()->kelompok('jenis_gtk')->get(),
            'filter' => [
                'search' => $cari,
                'status_kepegawaian_id' => $statusKepegawaianId,
                'jenis_gtk_id' => $jenisGtkId,
            ],
        ]);
    }

    public function restore(int $pegawaiId): RedirectResponse
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($pegawaiId);
        $pegawai->restore();

        return redirect()
            ->route('operator.pegawai.arsip')
            ->with('status', 'Data pegawai berhasil dipulihkan.');
    }

    public function forceDestroy(int $pegawaiId): RedirectResponse
    {
        $pegawai = Pegawai::onlyTrashed()->findOrFail($pegawaiId);

        DB::transaction(function () use ($pegawai): void {
            Rombel::query()->where('wali_kelas_id', $pegawai->id)->update(['wali_kelas_id' => null]);
            $pegawai->forceDelete();
        });

        return redirect()
            ->route('operator.pegawai.arsip')
            ->with('status', 'Data pegawai berhasil dihapus secara permanen.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);

        $jumlah = Pegawai::query()
            ->whereIn('id', $ids)
            ->delete();

        return redirect()
            ->route('operator.pegawai.index', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data pegawai berhasil diarsipkan.");
    }

    public function bulkRestore(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);

        $jumlah = Pegawai::onlyTrashed()
            ->whereIn('id', $ids)
            ->restore();

        return redirect()
            ->route('operator.pegawai.arsip', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data pegawai berhasil dipulihkan.");
    }

    public function bulkForceDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);
        $jumlah = 0;

        DB::transaction(function () use ($ids, &$jumlah): void {
            $daftarPegawai = Pegawai::onlyTrashed()
                ->whereIn('id', $ids)
                ->get();

            foreach ($daftarPegawai as $pegawai) {
                Rombel::query()->where('wali_kelas_id', $pegawai->id)->update(['wali_kelas_id' => null]);
                $pegawai->forceDelete();
                $jumlah++;
            }
        });

        return redirect()
            ->route('operator.pegawai.arsip', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data pegawai berhasil dihapus secara permanen.");
    }

    /**
     * @return list<int>
     */
    private function validasiIdsMassal(Request $request): array
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        return array_map('intval', $validated['ids']);
    }

    /**
     * @return array<string, mixed>
     */
    private function dataFormulir(): array
    {
        return [
            'opsiPendidikan' => Referensi::query()->kelompok('pendidikan_terakhir')->get(),
            'opsiStatusKepegawaian' => Referensi::query()->kelompok('status_kepegawaian')->get(),
            'opsiJenisGtk' => Referensi::query()->kelompok('jenis_gtk')->get(),
            'daftarAkunGuru' => Pengguna::query()
                ->where('jenis_akun', JenisAkun::Staf->value)
                ->whereHas('peran', fn ($q) => $q->where('kode', 'guru'))
                ->orderBy('username')
                ->get(),
        ];
    }
}
