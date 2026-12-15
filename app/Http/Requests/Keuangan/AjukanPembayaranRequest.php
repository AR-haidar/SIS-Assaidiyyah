<?php

namespace App\Http\Requests\Keuangan;

use App\Models\Referensi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AjukanPembayaranRequest extends FormRequest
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
        $metodePembayaran = Rule::exists('referensi', 'id')
            ->where('kelompok', 'metode_pembayaran')
            ->where('aktif', true)
            ->whereNull('dihapus_pada');
        $buktiPembayaran = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:51200'];

        if ($this->routeIs('siswa.tagihan.konfirmasi-pembayaran')) {
            $kode = $this->route('metode');
            $metodePembayaran->where('kode', $kode);
            $format = $kode === 'transfer_bank' ? 'mimes:jpg,jpeg,png,pdf' : 'mimes:jpg,jpeg,png,webp';
            $buktiPembayaran = ['required', 'file', $format, 'max:5120'];
        } elseif ($this->routeIs('siswa.tagihan.ajukan-pembayaran')) {
            $metodePembayaran->whereIn('kode', Referensi::METODE_PEMBAYARAN_SISWA);
        }

        return [
            'nominal' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'metode_pembayaran_id' => array_merge(
                $this->routeIs('siswa.tagihan.ajukan-pembayaran') ? ['required'] : ['nullable'],
                [
                    'integer',
                    Rule::exists('referensi', 'id')
                        ->where('kelompok', 'metode_pembayaran')
                        ->where('aktif', true)
                        ->whereNull('dihapus_pada'),
                ],
            ),
            'tanggal_pembayaran' => ['nullable', 'date'],
            'bukti_berkas' => $buktiPembayaran,
            'langsung_setujui' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nominal' => 'nominal pembayaran',
            'metode_pembayaran_id' => 'metode pembayaran',
            'tanggal_pembayaran' => 'tanggal pembayaran',
            'bukti_berkas' => 'bukti pembayaran',
        ];
    }
}
