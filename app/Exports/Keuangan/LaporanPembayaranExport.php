<?php

namespace App\Exports\Keuangan;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanPembayaranExport implements FromArray, ShouldAutoSize, WithHeadings
{
    /**
     * @param  Collection<int, array<string, mixed>>  $baris
     */
    public function __construct(private readonly Collection $baris) {}

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'No', 'Nama Siswa', 'NISN', 'Kelas', 'Jenis Tagihan', 'Periode', 'Nominal (Rp)',
            'Jatuh Tempo', 'Status', 'Tanggal Pembayaran', 'Metode Pembayaran', 'Diverifikasi Oleh',
        ];
    }

    /**
     * @return list<list<mixed>>
     */
    public function array(): array
    {
        return $this->baris
            ->values()
            ->map(fn (array $b, int $i): array => [
                $i + 1, $b['nama'], $b['nisn'], $b['kelas'], $b['jenis'], $b['periode'], $b['nominal'],
                $b['jatuh_tempo'], $b['status'], $b['tanggal_bayar'], $b['metode'], $b['diverifikasi_oleh'],
            ])
            ->all();
    }
}
