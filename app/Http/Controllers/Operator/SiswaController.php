<?php

namespace App\Http\Controllers\Operator;

use App\Actions\Siswa\AturRombelSiswa;
use App\Actions\Siswa\KelolaAkunSiswa;
use App\Actions\Siswa\SimpanSiswa;
use App\Actions\Siswa\VerifikasiSiswa;
use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Exports\SiswaExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\SimpanSiswaRequest;
use App\Http\Requests\Siswa\VerifikasiSiswaRequest;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $statusFilter = trim((string) $request->query('status_data', ''));
        $tingkatFilter = trim((string) $request->query('kelas', ''));
        $rombelNamaFilter = trim((string) $request->query('rombel', ''));

        $daftarSiswa = $this->buatQueryDaftarSiswa($request)
            ->paginate(30)
            ->withQueryString();

        $statistik = [
            'total' => Siswa::query()->count(),
            'laki_laki' => Siswa::query()->where('jenis_kelamin', JenisKelamin::L->value)->count(),
            'perempuan' => Siswa::query()->where('jenis_kelamin', JenisKelamin::P->value)->count(),
        ];

        $daftarRombel = Rombel::query()
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('operator.data-siswa', [
            'daftarSiswa' => $daftarSiswa,
            'daftarRombel' => $daftarRombel,
            'statistik' => $statistik,
            'opsiStatusData' => StatusDataSiswa::opsi(),
            'filter' => [
                'q' => $cari,
                'status_data' => $statusFilter,
                'kelas' => $tingkatFilter,
                'rombel' => $rombelNamaFilter,
            ],
        ]);
    }

    public function create(): View
    {
        return view('operator.tambah-siswa', [
            'siswa' => new Siswa(['status_data' => StatusDataSiswa::Draft]),
            ...$this->dataFormulir(),
        ]);
    }

    public function store(
        SimpanSiswaRequest $request,
        SimpanSiswa $simpanSiswa,
        VerifikasiSiswa $verifikasiSiswa,
        AturRombelSiswa $aturRombelSiswa,
        KelolaAkunSiswa $kelolaAkunSiswa,
    ): RedirectResponse {
        $berkas = $this->ambilBerkas($request);
        $tervalidasi = $request->validated();
        $rombelId = $this->selesaikanRombelDariInput($tervalidasi);
        $payload = $this->siapkanDataSiswa($tervalidasi);
        $siswa = $simpanSiswa->handle($payload, null, $berkas);

        $this->sinkronkanRombel($siswa, $aturRombelSiswa, $rombelId);

        $flash = ['status' => 'Draf data siswa berhasil disimpan.', 'status_title' => 'Data siswa berhasil ditambahkan.'];

        // Otomatis buatkan akun siswa jika NISN sudah valid (10 digit) dan belum punya akun
        $nisn = trim((string) ($siswa->nisn ?? ''));
        if (preg_match('/^\d{10}$/', $nisn) && ! $siswa->pengguna) {
            $pinInput = $request->string('pin')->toString() ?: null;
            $hasilAkun = $kelolaAkunSiswa->buatAtauResetPin($siswa, $pinInput);
            $flash['pin_baru'] = $hasilAkun['pin_terang'];
            $flash['akun_username'] = $hasilAkun['pengguna']->username;
            $flash['status'] = 'Draf data siswa dan akun login siswa berhasil dibuat.';
        }

        if ($request->input('status_data') === StatusDataSiswa::Terverifikasi->value || $request->input('aksi') === 'verifikasi') {
            $siswa = $verifikasiSiswa->handle($siswa);
            $flash['status'] = 'Data siswa berhasil disimpan dan diverifikasi.';
        }

        return redirect()
            ->route('operator.siswa.edit', $siswa)
            ->with($flash);
    }

    public function edit(Siswa $siswa): View
    {
        $siswa->load([
            'keanggotaanRombel.rombel.tahunAjaran',
            'berkas',
            'pengguna',
        ]);

        return view('operator.edit-siswa', [
            'siswa' => $siswa,
            ...$this->dataFormulir(),
        ]);
    }

    public function update(
        SimpanSiswaRequest $request,
        Siswa $siswa,
        SimpanSiswa $simpanSiswa,
        VerifikasiSiswa $verifikasiSiswa,
        AturRombelSiswa $aturRombelSiswa,
    ): RedirectResponse {
        $berkas = $this->ambilBerkas($request);
        $tervalidasi = $request->validated();
        $rombelId = $this->selesaikanRombelDariInput($tervalidasi);
        $payload = $this->siapkanDataSiswa($tervalidasi);

        $simpanDrafDipilih = $request->input('status_data') === StatusDataSiswa::Draft->value
            || $request->input('aksi') === 'draf';

        if ($simpanDrafDipilih) {
            $payload['status_data'] = StatusDataSiswa::Draft;
        } else {
            unset($payload['status_data']);
        }

        $siswa = $simpanSiswa->handle($payload, $siswa, $berkas);

        $this->sinkronkanRombel($siswa, $aturRombelSiswa, $rombelId);

        $flash = [
            'status' => $simpanDrafDipilih
                ? 'Perubahan data siswa berhasil disimpan sebagai Draf.'
                : 'Data siswa berhasil diperbarui.',
        ];

        if (! $simpanDrafDipilih && ($request->input('status_data') === StatusDataSiswa::Terverifikasi->value || $request->input('aksi') === 'verifikasi')) {
            $verifikasiSiswa->handle($siswa);
            $flash['status'] = 'Data siswa berhasil diperbarui dan diverifikasi.';
        }

        return redirect()
            ->route('operator.siswa.edit', $siswa)
            ->with($flash);
    }

    public function verifikasi(
        VerifikasiSiswaRequest $request,
        Siswa $siswa,
        VerifikasiSiswa $verifikasiSiswa,
    ): RedirectResponse {
        $berkas = $this->ambilBerkas($request);
        $verifikasiSiswa->handle($siswa, $request->validated(), $berkas);

        return redirect()
            ->route('operator.siswa.edit', $siswa)
            ->with('status', 'Status data siswa berhasil diverifikasi.');
    }

    public function aturRombel(
        Request $request,
        Siswa $siswa,
        AturRombelSiswa $aturRombelSiswa,
    ): RedirectResponse {
        $validated = $request->validate([
            'rombel_id' => ['required', 'integer', 'exists:rombel,id'],
        ]);

        /** @var Rombel $rombel */
        $rombel = Rombel::query()->findOrFail((int) $validated['rombel_id']);
        $aturRombelSiswa->handle($siswa, $rombel);

        return back()->with('status', 'Rombel siswa berhasil diperbarui.');
    }

    public function buatAkun(
        Request $request,
        Siswa $siswa,
        KelolaAkunSiswa $kelolaAkunSiswa,
    ): RedirectResponse {
        $validated = $request->validate([
            'pin' => ['nullable', 'digits:6'],
        ]);

        $pinInput = isset($validated['pin']) && is_string($validated['pin']) && $validated['pin'] !== ''
            ? $validated['pin']
            : null;

        $hasil = $kelolaAkunSiswa->buatAtauResetPin($siswa, $pinInput);

        return back()->with([
            'status' => 'Akun siswa berhasil dibuat/diaktifkan.',
            'pin_baru' => $hasil['pin_terang'],
            'akun_username' => $hasil['pengguna']->username,
        ]);
    }

    public function resetPin(
        Request $request,
        Siswa $siswa,
        KelolaAkunSiswa $kelolaAkunSiswa,
    ): RedirectResponse {
        $validated = $request->validate([
            'pin' => ['nullable', 'digits:6'],
            'pin_baru' => ['nullable', 'digits:6'],
        ]);

        $pinRaw = $validated['pin_baru'] ?? $validated['pin'] ?? null;
        $pinInput = is_string($pinRaw) && $pinRaw !== '' ? $pinRaw : null;

        $hasil = $kelolaAkunSiswa->buatAtauResetPin($siswa, $pinInput);

        return back()->with([
            'status' => 'PIN akun siswa berhasil direset.',
            'pin_baru' => $hasil['pin_terang'],
            'akun_username' => $hasil['pengguna']->username,
        ]);
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()
            ->route('operator.siswa.index')
            ->with('status', 'Data siswa berhasil diarsipkan.');
    }

    public function restore(int $siswaId): RedirectResponse
    {
        $siswa = Siswa::onlyTrashed()->findOrFail($siswaId);
        $siswa->restore();

        return redirect()
            ->route('operator.siswa.arsip', ['arsip' => 1])
            ->with('status', 'Data siswa berhasil dipulihkan.');
    }

    public function forceDestroy(int $siswaId): RedirectResponse
    {
        $siswa = Siswa::onlyTrashed()->findOrFail($siswaId);

        // Bersihkan relasi pivot non-soft-delete (seperti siswa_rombel & berkas_siswa) bila diperlukan sebelum hapus permanen
        $siswa->keanggotaanRombel()->delete();
        $siswa->berkas()->detach();
        $siswa->forceDelete();

        return redirect()
            ->route('operator.siswa.index', ['arsip' => 1])
            ->with('status', 'Data siswa berhasil dihapus secara permanen.');
    }

    public function arsip(Request $request): View
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $statusFilter = trim((string) $request->query('status_data', ''));
        $tingkatFilter = trim((string) $request->query('kelas', ''));
        $rombelNamaFilter = trim((string) $request->query('rombel', ''));

        $daftarSiswa = $this->buatQueryDaftarSiswa($request, true)
            ->orderByDesc('dihapus_pada')
            ->paginate(30)
            ->withQueryString();

        $daftarRombel = Rombel::query()
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('operator.arsip-siswa', [
            'daftarSiswa' => $daftarSiswa,
            'daftarRombel' => $daftarRombel,
            'opsiStatusData' => StatusDataSiswa::opsi(),
            'filter' => [
                'q' => $cari,
                'status_data' => $statusFilter,
                'kelas' => $tingkatFilter,
                'rombel' => $rombelNamaFilter,
            ],
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);

        $jumlah = Siswa::query()
            ->whereIn('id', $ids)
            ->delete();

        return redirect()
            ->route('operator.siswa.index', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data siswa berhasil diarsipkan.");
    }

    public function bulkRestore(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);

        $jumlah = Siswa::onlyTrashed()
            ->whereIn('id', $ids)
            ->restore();

        return redirect()
            ->route('operator.siswa.arsip', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data siswa berhasil dipulihkan.");
    }

    public function bulkForceDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validasiIdsMassal($request);

        $jumlah = 0;

        DB::transaction(function () use ($ids, &$jumlah): void {
            $daftarSiswa = Siswa::onlyTrashed()
                ->whereIn('id', $ids)
                ->get();

            foreach ($daftarSiswa as $siswa) {
                $siswa->keanggotaanRombel()->delete();
                $siswa->berkas()->detach();
                $siswa->forceDelete();
                $jumlah++;
            }
        });

        return redirect()
            ->route('operator.siswa.arsip', $request->except(['_token', '_method', 'ids']))
            ->with('status', "{$jumlah} data siswa berhasil dihapus secara permanen.");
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
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function siapkanDataSiswa(array $data): array
    {
        $data['status_masuk_id'] = $this->selesaikanReferensiDariInput(
            kelompok: 'status_masuk',
            input: $data['status_masuk_input'] ?? $data['status_masuk_manual'] ?? $data['status_masuk_id'] ?? null,
        );

        $data['status_kesiswaan_id'] = $this->selesaikanReferensiDariInput(
            kelompok: 'status_kesiswaan',
            input: $data['status_kesiswaan_input'] ?? $data['status_kesiswaan_manual'] ?? $data['status_kesiswaan_id'] ?? null,
        );

        $data['pekerjaan_ayah_id'] = $this->selesaikanReferensiDariInput(
            kelompok: 'pekerjaan',
            input: $data['pekerjaan_ayah_input'] ?? $data['pekerjaan_ayah_id'] ?? null,
        );

        unset(
            $data['status_masuk_input'],
            $data['status_masuk_manual'],
            $data['status_kesiswaan_input'],
            $data['status_kesiswaan_manual'],
            $data['pekerjaan_ayah_input'],
            $data['rombel_id'],
            $data['rombel_input'],
        );

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function selesaikanRombelDariInput(array $data): ?int
    {
        $rombelId = $data['rombel_id'] ?? null;
        if (is_numeric($rombelId) && (int) $rombelId > 0) {
            $ada = Rombel::query()->whereKey((int) $rombelId)->exists();
            if ($ada) {
                return (int) $rombelId;
            }
        }

        $namaRombel = trim((string) ($data['rombel_input'] ?? ''));
        if ($namaRombel === '') {
            return null;
        }

        $namaBersih = Str::limit($namaRombel, 20, '');

        $sudahAda = Rombel::query()
            ->whereRaw('LOWER(nama) = ?', [Str::lower($namaBersih)])
            ->orderByDesc('id')
            ->first();

        if ($sudahAda instanceof Rombel) {
            return (int) $sudahAda->getKey();
        }

        $tahunAjaranId = TahunAjaran::query()
            ->where('aktif', true)
            ->value('id')
            ?? TahunAjaran::query()->orderByDesc('id')->value('id');

        if (! $tahunAjaranId) {
            return null;
        }

        $tingkat = 1;
        if (preg_match('/^([1-6])/', $namaBersih, $cocok)) {
            $tingkat = (int) $cocok[1];
        }

        $rombelBaru = Rombel::query()->firstOrCreate(
            [
                'tahun_ajaran_id' => (int) $tahunAjaranId,
                'nama' => $namaBersih,
            ],
            [
                'tingkat' => $tingkat,
                'wali_kelas_id' => null,
            ]
        );

        return (int) $rombelBaru->getKey();
    }

    private function selesaikanReferensiDariInput(string $kelompok, mixed $input): ?int
    {
        if (is_int($input) || (is_string($input) && ctype_digit(trim($input)))) {
            $id = (int) trim((string) $input);
            if ($id > 0) {
                $ada = Referensi::query()
                    ->where('kelompok', $kelompok)
                    ->where('aktif', true)
                    ->whereKey($id)
                    ->exists();

                return $ada ? $id : null;
            }
        }

        $teks = is_string($input) ? trim($input) : '';
        if ($teks === '') {
            return null;
        }

        $label = Str::limit($teks, 100, '');
        $kode = Str::of($label)
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_')
            ->toString();
        $kode = $kode !== '' ? Str::limit($kode, 40, '') : 'lainnya';

        $ref = Referensi::query()->firstOrCreate(
            [
                'kelompok' => $kelompok,
                'kode' => $kode,
            ],
            [
                'label' => $label,
                'urutan' => 0,
                'aktif' => true,
            ]
        );

        return (int) $ref->getKey();
    }

    /**
     * @return array<string, UploadedFile|null>
     */
    private function ambilBerkas(Request $request): array
    {
        $hasil = [];
        foreach (['pasfoto', 'kartu_keluarga', 'akta_lahir'] as $field) {
            $file = $request->file($field);
            $hasil[$field] = $file instanceof UploadedFile ? $file : null;
        }

        return $hasil;
    }

    private function sinkronkanRombel(
        Siswa $siswa,
        AturRombelSiswa $aturRombelSiswa,
        ?int $rombelId,
    ): void {
        if (! $rombelId || $rombelId <= 0) {
            return;
        }

        $rombel = Rombel::query()->find($rombelId);
        if ($rombel instanceof Rombel) {
            $aturRombelSiswa->handle($siswa, $rombel);
        }
    }

    public function export(Request $request): BinaryFileResponse
    {
        $query = $this->buatQueryDaftarSiswa($request);

        $bagianNama = ['data-siswa'];

        $tingkatFilter = trim((string) $request->query('kelas', ''));
        if ($tingkatFilter !== '') {
            $bagianNama[] = 'kelas-'.Str::slug($tingkatFilter);
        }

        $rombelNamaFilter = trim((string) $request->query('rombel', ''));
        if ($rombelNamaFilter !== '') {
            $bagianNama[] = 'rombel-'.Str::slug($rombelNamaFilter);
        }

        $statusFilter = trim((string) $request->query('status_data', ''));
        if ($statusFilter !== '') {
            $bagianNama[] = 'status-'.Str::slug($statusFilter);
        }

        $cari = trim((string) $request->query('q', $request->query('search', '')));
        if ($cari !== '') {
            $bagianNama[] = 'cari-'.Str::limit(Str::slug($cari), 40, '');
        }

        $bagianNama[] = now()->format('Ymd-His');

        $namaFile = implode('-', array_filter($bagianNama)).'.xlsx';

        return Excel::download(new SiswaExport($query), $namaFile);
    }

    /**
     * @return Builder<Siswa>
     */
    private function buatQueryDaftarSiswa(Request $request, bool $hanyaArsip = false): Builder
    {
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $statusFilter = trim((string) $request->query('status_data', ''));
        $tingkatFilter = trim((string) $request->query('kelas', ''));
        $rombelNamaFilter = trim((string) $request->query('rombel', ''));

        $baseQuery = $hanyaArsip ? Siswa::onlyTrashed() : Siswa::query();

        return $baseQuery
            ->with([
                'statusKesiswaan',
                'keanggotaanRombel.rombel.tahunAjaran',
                'pengguna',
            ])
            ->when($statusFilter !== '', fn ($q) => $q->where('status_data', $statusFilter))
            ->when($tingkatFilter !== '' && is_numeric($tingkatFilter), function ($q) use ($tingkatFilter): void {
                $q->whereHas('keanggotaanRombel.rombel', fn ($sub) => $sub->where('tingkat', (int) $tingkatFilter));
            })
            ->when($rombelNamaFilter !== '', function ($q) use ($rombelNamaFilter): void {
                $q->whereHas('keanggotaanRombel.rombel', function ($sub) use ($rombelNamaFilter): void {
                    $sub->whereRaw('LOWER(nama) = ?', [mb_strtolower($rombelNamaFilter)])
                        ->orWhereRaw('LOWER(nama) LIKE ?', ['%'.mb_strtolower($rombelNamaFilter)]);
                });
            })
            ->when($cari !== '', function ($q) use ($cari): void {
                $pola = '%'.mb_strtolower($cari).'%';

                $q->where(function ($sub) use ($pola): void {
                    $sub->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nisn, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nis, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nik, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(no_whatsapp_orang_tua, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nama_ayah, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nama_ibu, \'\')) LIKE ?', [$pola])
                        ->orWhereRaw('LOWER(COALESCE(nama_wali, \'\')) LIKE ?', [$pola]);
                });
            })
            ->orderBy('nama_lengkap')
            ->orderByDesc('id');
    }

    /**
     * @return array<string, mixed>
     */
    private function dataFormulir(): array
    {
        return [
            'opsiJenisKelamin' => JenisKelamin::opsi(),
            'opsiStatusData' => StatusDataSiswa::opsi(),
            'opsiStatusMasuk' => Referensi::query()->kelompok('status_masuk')->orderBy('label')->get(),
            'opsiStatusKesiswaan' => Referensi::query()->kelompok('status_kesiswaan')->orderBy('label')->get(),
            'opsiAgama' => Referensi::query()->kelompok('agama')->get(),
            'opsiKebutuhanKhusus' => Referensi::query()->kelompok('kebutuhan_khusus')->get(),
            'opsiDisabilitas' => Referensi::query()->kelompok('disabilitas')->get(),
            'opsiPekerjaan' => Referensi::query()->kelompok('pekerjaan')->get(),
            'opsiJenisBerkasSiswa' => Referensi::query()->kelompok('jenis_berkas_siswa')->get(),
            'daftarTahunAjaran' => TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get(),
            'daftarRombel' => Rombel::query()->with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get(),
        ];
    }
}
