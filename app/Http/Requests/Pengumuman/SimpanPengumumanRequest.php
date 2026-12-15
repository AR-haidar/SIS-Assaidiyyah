<?php

namespace App\Http\Requests\Pengumuman;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanPengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        return $user->punyaPeran('operator')
            || $user->punyaPeran('keuangan')
            || $user->punyaPeran('kepala');
    }

    protected function prepareForValidation(): void
    {
        $sasaran = $this->input('sasaran');
        if (is_array($sasaran)) {
            $sasaranClean = array_values(array_filter(array_map(
                static fn ($item): string => is_scalar($item) ? trim((string) $item) : '',
                $sasaran
            )));

            $this->merge([
                'sasaran_daftar' => $sasaranClean,
                'sasaran_teks' => $sasaranClean !== [] ? implode(', ', $sasaranClean) : null,
            ]);
        } elseif (is_string($sasaran)) {
            $nilai = trim($sasaran);
            $this->merge([
                'sasaran_daftar' => $nilai !== '' ? [$nilai] : [],
                'sasaran_teks' => $nilai !== '' ? $nilai : null,
            ]);
        } else {
            $this->merge([
                'sasaran_daftar' => [],
                'sasaran_teks' => null,
            ]);
        }

        if ($this->has('disematkan')) {
            $this->merge([
                'disematkan' => $this->boolean('disematkan'),
            ]);
        }

        if ($this->has('kirim_whatsapp')) {
            $this->merge([
                'kirim_whatsapp' => $this->boolean('kirim_whatsapp'),
            ]);
        }

        if ($this->input('status') === 'terjadwal') {
            $this->merge([
                'mode_publikasi' => 'terjadwal',
                'status' => 'terbit',
            ]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $wajibJadwal = $this->input('mode_publikasi') === 'terjadwal';

        return [
            'judul' => ['required', 'string', 'max:200'],
            'kategori_id' => ['nullable', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'nomor_surat' => ['nullable', 'string', 'max:120'],
            'tanggal_terbit' => [$wajibJadwal ? 'required' : 'nullable', 'date'],
            'tayang_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'sasaran_daftar' => ['required', 'array', 'min:1'],
            'sasaran_daftar.*' => ['required', 'string', 'max:100'],
            'sasaran_teks' => ['nullable', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:2000'],
            'isi' => ['required', 'string'],
            'status' => ['required', 'string', Rule::in(['draft', 'terbit', 'arsip'])],
            'disematkan' => ['nullable', 'boolean'],
            'kirim_whatsapp' => ['nullable', 'boolean'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:15360'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks yang valid.',
            'array' => 'Format pilihan :attribute tidak valid.',
            'min' => 'Pilih minimal :min :attribute.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'date' => 'Format tanggal pada :attribute tidak valid.',
            'after_or_equal' => 'Tanggal berakhir tayang harus sama atau setelah tanggal mulai tayang.',
            'in' => 'Pilihan :attribute tidak valid.',
            'lampiran.mimes' => 'Lampiran harus berformat JPG, PNG, PDF, DOC, atau DOCX.',
            'lampiran.max' => 'Ukuran file lampiran maksimal 15 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul pengumuman',
            'kategori_id' => 'kategori pengumuman',
            'kategori' => 'kategori pengumuman',
            'nomor_surat' => 'nomor surat',
            'tanggal_terbit' => 'tanggal mulai tayang',
            'tayang_selesai' => 'tanggal berakhir tayang',
            'sasaran_daftar' => 'target penerima pengumuman',
            'sasaran_teks' => 'target penerima pengumuman',
            'ringkasan' => 'ringkasan pengumuman',
            'isi' => 'isi naskah pengumuman',
            'status' => 'status naskah',
            'lampiran' => 'dokumen lampiran',
        ];
    }
}
