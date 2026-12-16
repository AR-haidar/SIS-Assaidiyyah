<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5px; color: #1e293b; }
        h1 { font-size: 14px; margin: 0 0 2px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 4px 5px; }
        th { background: #f1f5f9; text-align: left; }
        .angka { text-align: right; }
        .total td { font-weight: bold; background: #f8fafc; }
    </style>
</head>

<body>
    @php
        $rupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        $labelStatus = \App\Services\Keuangan\LaporanPembayaran::STATUS[$statusFilter] ?? 'Semua Status';
        $totalNominal = $baris->sum('nominal');
        $totalTerbayar = $baris->where('status_kunci', 'lunas')->sum('nominal');
    @endphp

    <h1>Laporan Pembayaran Siswa {{ $namaSekolah ?? "MI Assa'idiyyah" }}</h1>
    <div class="muted">
        Tahun ajaran {{ $tahunAjaran?->kode ?? '-' }} &middot; {{ $labelStatus }} &middot;
        Dicetak {{ $dicetakPada->locale('id')->translatedFormat('d F Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>NISN</th>
                <th>Kelas</th>
                <th>Jenis Tagihan</th>
                <th>Periode</th>
                <th class="angka">Nominal</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Tgl Bayar</th>
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $b['nama'] }}</td>
                    <td>{{ $b['nisn'] }}</td>
                    <td>{{ $b['kelas'] }}</td>
                    <td>{{ $b['jenis'] }}</td>
                    <td>{{ $b['periode'] }}</td>
                    <td class="angka">{{ $rupiah($b['nominal']) }}</td>
                    <td>{{ $b['jatuh_tempo'] }}</td>
                    <td>{{ $b['status'] }}</td>
                    <td>{{ $b['tanggal_bayar'] }}</td>
                    <td>{{ $b['metode'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">Tidak ada data untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($baris->isNotEmpty())
            <tfoot>
                <tr class="total">
                    <td colspan="6">Total {{ $baris->count() }} tagihan</td>
                    <td class="angka">{{ $rupiah($totalNominal) }}</td>
                    <td colspan="2">Terbayar (Lunas)</td>
                    <td class="angka" colspan="2">{{ $rupiah($totalTerbayar) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>

</html>