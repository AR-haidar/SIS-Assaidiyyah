<?php

namespace App\Http\Requests\Keuangan;

use App\Models\JenisTagihan;
use App\Models\Rombel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class BuatTagihanMassalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        $periode = $this->input('periode_bulan');
        if (is_string($periode) && preg_match('/^\d{4}-\d{2}$/', trim($periode)) === 1) {
            $data['periode_bulan'] = trim($periode).'-01';
        }

        // Dropdown "— Pilih satu siswa —" selalu mengirim siswa_ids[] kosong; middleware
        // ConvertEmptyStringsToNull mengubahnya menjadi [null] dan gagal di aturan "integer".
        // Buang entri kosong supaya memilih satu rombel penuh bisa dipakai.
        $siswaIds = $this->input('siswa_ids');
        if (is_array($siswaIds)) {
            $data['siswa_ids'] = array_values(array_filter(
                $siswaIds,
                fn ($id): bool => $id !== null && $id !== '',
            ));
        }

        $nominal = $this->input('nominal');
        if (is_string($nominal)) {
            $bersih = trim($nominal);
            if (preg_match('/^(?:Rp\.?\s*)?(\d{1,3}(?:\.\d{3})+)(?:,(\d{1,2}))?$/i', $bersih, $cocok) === 1) {
                $angka = str_replace('.', '', $cocok[1]);
                $data['nominal'] = isset($cocok[2]) ? $angka.'.'.$cocok[2] : $angka;
            } elseif (preg_match('/^Rp\.?\s*(\d+(?:[.,]\d{1,2})?)$/i', $bersih, $cocok) === 1) {
                $data['nominal'] = str_replace(',', '.', $cocok[1]);
            }
        }

        if ($data !== []) {
            $this->merge($data);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'jenis_tagihan_id' => [
                'required',
                'integer',
                Rule::exists('jenis_tagihan', 'id')
                    ->where('aktif', true)
                    ->whereNull('dihapus_pada'),
            ],
            'tahun_ajaran_id' => [
                'required',
                'integer',
                Rule::exists('tahun_ajaran', 'id')->whereNull('dihapus_pada'),
            ],
            'siswa_ids' => ['nullable', 'array'],
            'siswa_ids.*' => ['integer', Rule::exists('siswa', 'id')->whereNull('dihapus_pada')],
            'rombel_id' => ['nullable', 'integer', Rule::exists('rombel', 'id')->whereNull('dihapus_pada')],
            'periode_bulan' => ['nullable', 'date'],
            'nominal' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'jatuh_tempo' => ['required', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $siswaIds = $this->input('siswa_ids');
            $rombelId = $this->input('rombel_id');

            $punyaSiswa = is_array($siswaIds) && count(array_filter($siswaIds)) > 0;
            $punyaRombel = is_numeric($rombelId) && (int) $rombelId > 0;

            if (! $punyaSiswa && ! $punyaRombel) {
                $validator->errors()->add(
                    'siswa_ids',
                    'Pilih minimal satu siswa atau satu rombel tujuan tagihan.',
                );
            }

            if ($punyaSiswa && $punyaRombel) {
                $validator->errors()->add('rombel_id', 'Pilih siswa tertentu atau seluruh rombel sebagai target tagihan.');
            }

            if ($punyaRombel && is_numeric($this->input('tahun_ajaran_id'))) {
                $cocok = Rombel::query()
                    ->whereKey((int) $rombelId)
                    ->where('tahun_ajaran_id', (int) $this->input('tahun_ajaran_id'))
                    ->exists();

                if (! $cocok) {
                    $validator->errors()->add(
                        'rombel_id',
                        'Rombel yang dipilih tidak berada pada tahun ajaran tersebut.',
                    );
                }
            }

            $jenisId = $this->input('jenis_tagihan_id');
            if (is_numeric($jenisId)) {
                $jenis = JenisTagihan::query()->find((int) $jenisId);
                if ($jenis instanceof JenisTagihan && $jenis->bulanan && ! $this->filled('periode_bulan')) {
                    $validator->errors()->add(
                        'periode_bulan',
                        'Periode bulan wajib diisi untuk jenis tagihan bulanan.',
                    );
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'jenis_tagihan_id' => 'jenis tagihan',
            'tahun_ajaran_id' => 'tahun ajaran',
            'siswa_ids' => 'daftar siswa',
            'rombel_id' => 'rombel',
            'periode_bulan' => 'periode bulan',
            'nominal' => 'nominal tagihan',
            'jatuh_tempo' => 'tanggal jatuh tempo',
        ];
    }
}
