<?php

namespace App\Exports;

use App\Enums\JenisKelamin;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SiswaExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $nomorBaris = 0;

    /**
     * @param  Builder<Siswa>  $query
     */
    public function __construct(
        private readonly Builder $query,
    ) {}

    /**
     * @return Collection<int, Siswa>
     */
    public function collection(): Collection
    {
        return $this->query->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'NISN',
            'NIK',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Tingkat - Rombel',
            'Umur',
            'Status',
            'Jenis Kelamin',
            'Alamat',
            'No Telepon',
            'Kebutuhan Khusus',
            'Disabilitas',
            'Nomor KIP/PIP',
            'Nama Ayah Kandung',
            'Nama Ibu Kandung',
            'Nama Wali',
        ];
    }

    /**
     * @param  Siswa  $siswa
     * @return array<int, mixed>
     */
    public function map($siswa): array
    {
        $this->nomorBaris++;

        $rombelAktif = $siswa->keanggotaanRombel->first()?->rombel;
        $tingkatRombel = '';
        if ($rombelAktif !== null) {
            $namaRombel = trim((string) $rombelAktif->nama);
            $tingkatRombel = str_starts_with(strtolower($namaRombel), 'kelas')
                ? $namaRombel
                : "Kelas {$namaRombel}";
        }

        $jenisKelamin = match ($siswa->jenis_kelamin?->value ?? (string) $siswa->jenis_kelamin) {
            JenisKelamin::L->value, 'L', 'Laki-laki' => 'Laki-laki',
            JenisKelamin::P->value, 'P', 'Perempuan' => 'Perempuan',
            default => '',
        };

        return [
            $this->nomorBaris,
            $siswa->nama_lengkap ?? '',
            $siswa->nisn ?? '',
            $siswa->nik ?? '',
            $siswa->tempat_lahir ?? '',
            $siswa->tanggal_lahir?->format('Y-m-d') ?? '',
            $tingkatRombel,
            $siswa->tanggal_lahir ? $siswa->tanggal_lahir->age : '',
            $siswa->statusKesiswaan?->label ?? 'Aktif',
            $jenisKelamin,
            $siswa->alamat ?? '',
            $siswa->no_whatsapp_orang_tua ?? '',
            $siswa->kebutuhan_khusus ?? '',
            $siswa->disabilitas ?? '',
            $siswa->nomor_kip_pip ?? '',
            $siswa->nama_ayah ?? '',
            $siswa->nama_ibu ?? '',
            $siswa->nama_wali ?? '',
        ];
    }
}
