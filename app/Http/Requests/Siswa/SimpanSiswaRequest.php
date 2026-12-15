<?php

namespace App\Http\Requests\Siswa;

use App\Enums\JenisKelamin;
use App\Enums\StatusDataSiswa;
use App\Models\Siswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function hendakVerifikasi(): bool
    {
        $statusInput = (string) $this->input('status_data', '');
        $aksiInput = (string) $this->input('aksi', '');

        if ($statusInput === StatusDataSiswa::Draft->value || $aksiInput === 'draf') {
            return false;
        }

        if ($statusInput === StatusDataSiswa::Terverifikasi->value || $aksiInput === 'verifikasi') {
            return true;
        }

        return (bool) $this->routeIs('*.verifikasi');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $siswaRoute = $this->route('siswa');
        $siswa = $siswaRoute instanceof Siswa ? $siswaRoute : null;
        $siswaId = $siswa instanceof Siswa
            ? $siswa->getKey()
            : (is_numeric($siswaRoute) ? (int) $siswaRoute : null);

        $wajibVerifikasi = $this->hendakVerifikasi();
        $aturanIntiVerifikasi = fn (string $field, mixed $nilaiTersimpan): array => $wajibVerifikasi
            && ($this->exists($field) || blank($nilaiTersimpan))
            ? ['required']
            : ['nullable'];

        $wajibStatusMasuk = $wajibVerifikasi
            && ($this->exists('status_masuk_input') || blank($siswa?->status_masuk_id));

        return [
            'nama_lengkap' => [
                $this->exists('nama_lengkap') || ! ($siswa instanceof Siswa) || blank($siswa->nama_lengkap)
                    ? 'required'
                    : 'sometimes',
                'string',
                'max:150',
            ],

            // Identitas akademik & registrasi
            'nis' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('siswa', 'nis')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'nisn' => [
                ...$aturanIntiVerifikasi('nisn', $siswa?->nisn),
                'digits:10',
                Rule::unique('siswa', 'nisn')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'tahun_masuk' => [
                ...$aturanIntiVerifikasi('tahun_masuk', $siswa?->tahun_masuk),
                'integer',
                'min:1900',
                'max:'.((int) now()->format('Y') + 1),
            ],
            'status_masuk_id' => [
                'nullable',
                'integer',
                Rule::exists('referensi', 'id')
                    ->where('kelompok', 'status_masuk')
                    ->where('aktif', true),
            ],
            'status_masuk_input' => [
                $wajibStatusMasuk ? 'required_without_all:status_masuk_id,status_masuk_manual' : 'nullable',
                'string',
                'max:100',
            ],
            'status_masuk_manual' => ['nullable', 'string', 'max:100'],
            'status_kesiswaan_id' => [
                'nullable',
                'integer',
                Rule::exists('referensi', 'id')
                    ->where('kelompok', 'status_kesiswaan')
                    ->where('aktif', true),
            ],
            'status_kesiswaan_input' => ['nullable', 'string', 'max:100'],
            'status_kesiswaan_manual' => ['nullable', 'string', 'max:100'],
            'rombel_id' => ['nullable', 'integer', 'exists:rombel,id'],
            'rombel_input' => ['nullable', 'string', 'max:50'],
            'nomor_kip_pip' => ['nullable', 'string', 'max:50'],

            // Biodata diri siswa
            'nik' => [
                ...$aturanIntiVerifikasi('nik', $siswa?->nik),
                'digits:16',
                Rule::unique('siswa', 'nik')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'tempat_lahir' => [
                ...$aturanIntiVerifikasi('tempat_lahir', $siswa?->tempat_lahir),
                'string',
                'max:80',
            ],
            'tanggal_lahir' => [
                ...$aturanIntiVerifikasi('tanggal_lahir', $siswa?->tanggal_lahir),
                'date',
                'before_or_equal:today',
            ],
            'jenis_kelamin' => [
                ...$aturanIntiVerifikasi('jenis_kelamin', $siswa?->jenis_kelamin),
                Rule::enum(JenisKelamin::class),
            ],
            'kebutuhan_khusus' => ['nullable', 'string', 'max:150'],
            'disabilitas' => ['nullable', 'string', 'max:150'],
            'alamat' => [
                ...$aturanIntiVerifikasi('alamat', $siswa?->alamat),
                'string',
                'max:1000',
            ],

            // Data orang tua / wali
            'nama_ayah' => [
                ...$aturanIntiVerifikasi('nama_ayah', $siswa?->nama_ayah),
                'string',
                'max:150',
            ],
            'nik_ayah' => ['nullable', 'digits:16'],
            'pekerjaan_ayah_id' => [
                'nullable',
                'integer',
                Rule::exists('referensi', 'id')
                    ->where('kelompok', 'pekerjaan')
                    ->where('aktif', true),
            ],
            'pekerjaan_ayah_input' => ['nullable', 'string', 'max:100'],
            'nama_ibu' => [
                ...$aturanIntiVerifikasi('nama_ibu', $siswa?->nama_ibu),
                'string',
                'max:150',
            ],
            'nik_ibu' => ['nullable', 'digits:16'],
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'no_whatsapp_orang_tua' => [
                ...$aturanIntiVerifikasi('no_whatsapp_orang_tua', $siswa?->no_whatsapp_orang_tua),
                'string',
                'max:20',
                'regex:/^[0-9+\-\s]{6,20}$/',
            ],

            // Status & berkas
            'status_data' => ['nullable', Rule::enum(StatusDataSiswa::class)],
            'aksi' => ['nullable', 'string', 'max:30'],
            'pin' => ['nullable', 'digits:6'],
            'pasfoto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'kartu_keluarga' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'akta_lahir' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'Nama lengkap siswa',
            'nis' => 'NIS lokal',
            'nisn' => 'NISN',
            'tahun_masuk' => 'Tahun masuk',
            'status_masuk_id' => 'Status masuk',
            'status_masuk_input' => 'Status masuk',
            'rombel_id' => 'Rombel',
            'rombel_input' => 'Rombel awal',
            'nomor_kip_pip' => 'Nomor KIP / PIP',
            'nik' => 'NIK siswa',
            'tempat_lahir' => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'kebutuhan_khusus' => 'Kebutuhan khusus',
            'disabilitas' => 'Disabilitas',
            'alamat' => 'Alamat tempat tinggal',
            'nama_ayah' => 'Nama ayah kandung',
            'nik_ayah' => 'NIK ayah',
            'pekerjaan_ayah_id' => 'Pekerjaan ayah',
            'pekerjaan_ayah_input' => 'Pekerjaan ayah',
            'nama_ibu' => 'Nama ibu kandung',
            'nik_ibu' => 'NIK ibu',
            'nama_wali' => 'Nama wali',
            'no_whatsapp_orang_tua' => 'Nomor WhatsApp / HP orang tua',
            'pasfoto' => 'Pasfoto resmi',
            'kartu_keluarga' => 'Kartu Keluarga (KK)',
            'akta_lahir' => 'Akta Kelahiran',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap siswa wajib diisi sebelum menyimpan data (termasuk saat disimpan sebagai Draf).',
            'required' => ':attribute wajib diisi untuk menyimpan data sebagai Terverifikasi. Jika belum lengkap, pilih "Simpan sebagai Draf".',
            'status_masuk_input.required_without_all' => 'Status masuk wajib diisi untuk menyimpan data sebagai Terverifikasi. Jika belum lengkap, pilih "Simpan sebagai Draf".',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'tanggal_lahir.before_or_equal' => ':attribute tidak boleh melebihi tanggal hari ini.',
            'tahun_masuk.min' => ':attribute minimal tahun :min.',
            'tahun_masuk.max' => ':attribute maksimal tahun :max.',
            'nisn.digits' => ':attribute harus terdiri dari tepat 10 digit angka.',
            'nisn.unique' => ':attribute sudah digunakan oleh siswa lain.',
            'nis.unique' => ':attribute sudah digunakan oleh siswa lain.',
            'nik.digits' => ':attribute harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => ':attribute sudah digunakan oleh siswa lain.',
            'nik_ayah.digits' => ':attribute harus terdiri dari tepat 16 digit angka.',
            'nik_ibu.digits' => ':attribute harus terdiri dari tepat 16 digit angka.',
            'jenis_kelamin.*' => 'Pilih jenis kelamin yang valid.',
            'status_masuk_id.exists' => ':attribute tidak valid atau tidak aktif.',
            'status_kesiswaan_id.exists' => ':attribute tidak valid atau tidak aktif.',
            'pekerjaan_ayah_id.exists' => ':attribute tidak valid atau tidak aktif.',
            'no_whatsapp_orang_tua.regex' => 'Format :attribute tidak valid (gunakan 6–20 digit angka).',
            'pasfoto.mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
            'kartu_keluarga.mimes' => ':attribute harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'akta_lahir.mimes' => ':attribute harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            '*.max' => 'Ukuran atau panjang :attribute melebihi batas maksimal.',
        ];
    }
}
