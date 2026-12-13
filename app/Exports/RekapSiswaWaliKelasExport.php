<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapSiswaWaliKelasExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $nomor = 0;

    /**
     * @param  Collection<int, object|array<string, mixed>>  $daftarSiswa
     */
    public function __construct(
        private readonly Collection $daftarSiswa,
    ) {}

    /**
     * @return Collection<int, object|array<string, mixed>>
     */
    public function collection(): Collection
    {
        return $this->daftarSiswa;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'NISN',
            'Nama Siswa',
            'L/P',
            'Kehadiran',
            'Status Tagihan',
        ];
    }

    /**
     * @param  object|array<string, mixed>  $siswa
     * @return array<int, mixed>
     */
    public function map($siswa): array
    {
        $this->nomor++;

        $nisn = is_array($siswa) ? ($siswa['nisn'] ?? '-') : ($siswa->nisn ?? '-');
        $nama = is_array($siswa) ? ($siswa['nama_lengkap'] ?? '-') : ($siswa->nama_lengkap ?? '-');
        $jkRaw = is_array($siswa) ? ($siswa['jenis_kelamin'] ?? '-') : ($siswa->jenis_kelamin ?? '-');
        $jk = is_object($jkRaw) ? ($jkRaw->value ?? '-') : ($jkRaw ?: '-');
        $persen = is_array($siswa)
            ? ($siswa['persentase_kehadiran'] ?? null)
            : ($siswa->persentase_kehadiran ?? null);
        $tagihan = is_array($siswa)
            ? ($siswa['status_tagihan'] ?? 'Lunas')
            : ($siswa->status_tagihan ?? 'Lunas');

        return [
            $this->nomor,
            $nisn,
            $nama,
            $jk,
            $persen !== null ? number_format((float) $persen, 1).' %' : '- %',
            $tagihan,
        ];
    }
}
