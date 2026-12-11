<?php

namespace App\Exports;

use App\Enums\JenisKelamin;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PegawaiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    /**
     * @param  Builder<Pegawai>  $query
     */
    public function __construct(
        private readonly Builder $query,
    ) {}

    /**
     * @return Collection<int, Pegawai>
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
            'Nama Lengkap',
            'NIK',
            'NUPTK',
            'Status Kepegawaian',
            'NIP',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Nomor Handphone',
            'Email',
            'Tugas',
            'Mata Pelajaran',
            'Penempatan',
        ];
    }

    /**
     * @param  Pegawai  $pegawai
     * @return array<int, mixed>
     */
    public function map($pegawai): array
    {
        $jenisKelamin = match ($pegawai->jenis_kelamin?->value ?? (string) $pegawai->jenis_kelamin) {
            JenisKelamin::L->value, 'L', 'Laki-laki' => 'Laki-laki',
            JenisKelamin::P->value, 'P', 'Perempuan' => 'Perempuan',
            default => '',
        };

        $penempatan = $pegawai->penempatan;
        if (($penempatan === null || $penempatan === '') && $pegawai->relationLoaded('rombelWali') && $pegawai->rombelWali->isNotEmpty()) {
            $penempatan = $pegawai->rombelWali->pluck('nama')->join(', ');
        }

        return [
            $pegawai->nama_lengkap ?? '',
            $pegawai->nik ?? '',
            $pegawai->nuptk ?? '',
            $pegawai->statusKepegawaian?->label ?? '',
            $pegawai->nip ?? '',
            $jenisKelamin,
            $pegawai->tempat_lahir ?? '',
            $pegawai->tanggal_lahir?->format('Y-m-d') ?? '',
            $pegawai->no_hp_wa ?? '',
            $pegawai->email ?? '',
            $pegawai->jenisGtk?->label ?? '',
            $pegawai->mata_pelajaran_diampu ?? '',
            $penempatan ?? '',
        ];
    }
}
