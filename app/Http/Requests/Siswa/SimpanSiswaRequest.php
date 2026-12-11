<?php

namespace App\Http\Requests\Siswa;

use App\Enums\JenisKelamin;
use App\Models\Siswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $routeSiswa = $this->route('siswa');
        $siswaId = $routeSiswa instanceof Siswa
            ? $routeSiswa->getKey()
            : (is_numeric($routeSiswa) ? (int) $routeSiswa : null);

        $tahunMaks = (int) now()->format('Y') + 1;

        return [
            // Langkah 1: Akademik
            'nis' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('siswa', 'nis')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'nisn' => [
                'nullable',
                'string',
                'digits:10',
                Rule::unique('siswa', 'nisn')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'tahun_masuk' => [
                'nullable',
                'integer',
                'min:1900',
                'max:'.$tahunMaks,
            ],
            'status_masuk_id' => [
                'nullable',
                'integer',
            ],
            'status_masuk_input' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status_masuk_manual' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status_kesiswaan_id' => [
                'nullable',
                'integer',
            ],
            'status_kesiswaan_input' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status_kesiswaan_manual' => [
                'nullable',
                'string',
                'max:100',
            ],
            'rombel_id' => [
                'nullable',
                'integer',
            ],
            'rombel_input' => [
                'nullable',
                'string',
                'max:50',
            ],
            'nomor_kip_pip' => [
                'nullable',
                'string',
                'max:50',
            ],

            // Langkah 2: Biodata
            'nik' => [
                'nullable',
                'string',
                'digits:16',
                Rule::unique('siswa', 'nik')
                    ->ignore($siswaId)
                    ->whereNull('dihapus_pada'),
            ],
            'nama_lengkap' => [
                'nullable',
                'string',
                'max:150',
            ],
            'tempat_lahir' => [
                'nullable',
                'string',
                'max:80',
            ],
            'tanggal_lahir' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'jenis_kelamin' => [
                'nullable',
                Rule::enum(JenisKelamin::class),
            ],
            'kebutuhan_khusus' => [
                'nullable',
                'string',
                'max:150',
            ],
            'disabilitas' => [
                'nullable',
                'string',
                'max:150',
            ],
            'alamat' => [
                'nullable',
                'string',
                'max:2000',
            ],

            // Langkah 3: Orang Tua / Wali
            'nama_ayah' => [
                'nullable',
                'string',
                'max:150',
            ],
            'nik_ayah' => [
                'nullable',
                'string',
                'digits:16',
            ],
            'pekerjaan_ayah_id' => [
                'nullable',
                'integer',
            ],
            'pekerjaan_ayah_input' => [
                'nullable',
                'string',
                'max:100',
            ],
            'nama_ibu' => [
                'nullable',
                'string',
                'max:150',
            ],
            'nik_ibu' => [
                'nullable',
                'string',
                'digits:16',
            ],
            'nama_wali' => [
                'nullable',
                'string',
                'max:150',
            ],
            'no_whatsapp_orang_tua' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]{6,20}$/',
            ],

            // Langkah 4: Berkas Siswa
            'pasfoto' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:51200',
            ],
            'kartu_keluarga' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:51200',
            ],
            'akta_lahir' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:51200',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nis.max' => 'NIS terlalu panjang (maksimal 20 karakter).',
            'nis.unique' => 'NIS ini sudah terdaftar pada siswa lain.',

            'nisn.digits' => 'NISN harus terdiri dari 10 angka.',
            'nisn.unique' => 'NISN ini sudah terdaftar pada siswa lain.',

            'tahun_masuk.integer' => 'Tahun masuk harus diisi dengan angka tahun.',
            'tahun_masuk.min' => 'Tahun masuk tidak boleh sebelum tahun 1900.',
            'tahun_masuk.max' => 'Tahun masuk tidak boleh melebihi tahun depan.',

            'status_masuk_input.max' => 'Status masuk terlalu panjang (maksimal 100 karakter).',
            'status_masuk_manual.max' => 'Status masuk manual terlalu panjang (maksimal 100 karakter).',
            'status_kesiswaan_input.max' => 'Status kesiswaan terlalu panjang (maksimal 100 karakter).',
            'status_kesiswaan_manual.max' => 'Status kesiswaan manual terlalu panjang (maksimal 100 karakter).',
            'rombel_input.max' => 'Nama rombel terlalu panjang (maksimal 50 karakter).',
            'nomor_kip_pip.max' => 'Nomor KIP/PIP terlalu panjang (maksimal 50 karakter).',

            'nik.digits' => 'NIK siswa harus terdiri dari 16 angka.',
            'nik.unique' => 'NIK siswa ini sudah terdaftar pada siswa lain.',

            'nama_lengkap.max' => 'Nama lengkap terlalu panjang (maksimal 150 karakter).',
            'tempat_lahir.max' => 'Tempat lahir terlalu panjang (maksimal 80 karakter).',

            'tanggal_lahir.date' => 'Masukkan tanggal lahir yang benar.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',

            'jenis_kelamin.enum' => 'Silakan pilih jenis kelamin Laki-laki atau Perempuan.',
            'kebutuhan_khusus.max' => 'Isian kebutuhan khusus terlalu panjang (maksimal 150 karakter).',
            'disabilitas.max' => 'Isian disabilitas terlalu panjang (maksimal 150 karakter).',
            'alamat.max' => 'Alamat terlalu panjang (maksimal 2000 karakter).',

            'nama_ayah.max' => 'Nama ayah terlalu panjang (maksimal 150 karakter).',
            'nik_ayah.digits' => 'NIK ayah harus terdiri dari 16 angka.',
            'pekerjaan_ayah_input.max' => 'Pekerjaan ayah terlalu panjang (maksimal 100 karakter).',

            'nama_ibu.max' => 'Nama ibu terlalu panjang (maksimal 150 karakter).',
            'nik_ibu.digits' => 'NIK ibu harus terdiri dari 16 angka.',
            'nama_wali.max' => 'Nama wali terlalu panjang (maksimal 150 karakter).',

            'no_whatsapp_orang_tua.max' => 'Nomor WhatsApp orang tua terlalu panjang.',
            'no_whatsapp_orang_tua.regex' => 'Nomor WhatsApp orang tua tidak sesuai. Gunakan angka (6–20 digit).',

            'pasfoto.image' => 'Pasfoto harus berupa file gambar.',
            'pasfoto.mimes' => 'Pasfoto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'pasfoto.max' => 'Ukuran pasfoto maksimal 50 MB.',

            'kartu_keluarga.mimes' => 'Kartu Keluarga harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'kartu_keluarga.max' => 'Ukuran file Kartu Keluarga maksimal 50 MB.',

            'akta_lahir.mimes' => 'Akta lahir harus berformat PDF, JPG, JPEG, PNG, atau WEBP.',
            'akta_lahir.max' => 'Ukuran file akta lahir maksimal 50 MB.',
        ];
    }
}
