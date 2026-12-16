<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Pembayaran</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 15px; margin: 0 0 2px; }
        h2 { font-size: 11px; margin: 14px 0 4px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: center; vertical-align: middle; font-variant-numeric: tabular-nums; }
        th { background: #f1f5f9; }
        .total td { font-weight: bold; background: #f8fafc; }
    </style>
</head>

<body>
    @php
        $rupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        $labelStatus = ['lunas' => 'Lunas (Tercapai)', 'belum_lunas' => 'Belum Lunas (Berjalan)'][$statusFilter] ?? 'Semua Status';
        $totalSiswa = $rincianKelas->sum('jumlah_siswa');
        $totalTarget = $rincianKelas->sum('target');
        $totalRealisasi = $rincianKelas->sum('realisasi');
        $totalTunggakan = $rincianKelas->sum('tunggakan');
    @endphp

    <h1>Rekapitulasi Pembayaran {{ $namaSekolah ?? "MI Assa'idiyyah" }}</h1>
    <div class="muted">
        Tahun ajaran {{ $tahunAjaran?->kode ?? '-' }} &middot; {{ $labelStatus }} &middot;
        Dicetak {{ $dicetakPada->locale('id')->translatedFormat('d F Y H:i') }} WIB
    </div>

    <h2>Ringkasan</h2>
    <table>
        <tr>
            <th>Target Pagu Anggaran</th>
            <th>Total Tunggakan</th>
            @foreach ($ringkasan['per_kategori'] as $nama => $nominal)
                <th>{{ $nama }}</th>
            @endforeach
        </tr>
        <tr>
            <td>{{ isset($ringkasan['target']) ? $rupiah($ringkasan['target']) : '-' }}</td>
            <td>{{ isset($ringkasan['tunggakan']) ? $rupiah($ringkasan['tunggakan']) : '-' }}</td>
            @foreach ($ringkasan['per_kategori'] as $nominal)
                <td>{{ $rupiah($nominal) }}</td>
            @endforeach
        </tr>
    </table>

    <h2>Rincian per Kelas</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Jumlah Siswa</th>
                <th>Target</th>
                <th>Realisasi</th>
                <th>Sisa Tunggakan</th>
                <th>Rasio</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rincianKelas as $baris)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $baris['kelas'] }}</td>
                    <td>{{ $baris['jumlah_siswa'] }}</td>
                    <td>{{ $rupiah($baris['target']) }}</td>
                    <td>{{ $rupiah($baris['realisasi']) }}</td>
                    <td>{{ $rupiah($baris['tunggakan']) }}</td>
                    <td>{{ number_format($baris['rasio'], 1) }}%</td>
                    <td>{{ $baris['status'] === 'Tercapai' ? 'Lunas' : 'Belum Lunas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Tidak ada data untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($rincianKelas->isNotEmpty())
            <tfoot>
                <tr class="total">
                    <td colspan="2">Total</td>
                    <td>{{ $totalSiswa }}</td>
                    <td>{{ $rupiah($totalTarget) }}</td>
                    <td>{{ $rupiah($totalRealisasi) }}</td>
                    <td>{{ $rupiah($totalTunggakan) }}</td>
                    <td>{{ $totalTarget > 0 ? number_format($totalRealisasi / $totalTarget * 100, 1) : '0.0' }}%</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>

</html>