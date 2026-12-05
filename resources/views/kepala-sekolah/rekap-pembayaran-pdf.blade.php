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
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; }
        th { background: #f1f5f9; text-align: left; }
        .angka { text-align: right; }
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

    <h1>Rekapitulasi Pembayaran MI Assaidiyyah</h1>
    <div class="muted">
        Tahun ajaran {{ $tahunAjaran?->kode ?? '-' }} &middot; {{ $labelStatus }} &middot;
        Dicetak {{ $dicetakPada->translatedFormat('d F Y H:i') }}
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
            <td class="angka">{{ isset($ringkasan['target']) ? $rupiah($ringkasan['target']) : '-' }}</td>
            <td class="angka">{{ isset($ringkasan['tunggakan']) ? $rupiah($ringkasan['tunggakan']) : '-' }}</td>
            @foreach ($ringkasan['per_kategori'] as $nominal)
                <td class="angka">{{ $rupiah($nominal) }}</td>
            @endforeach
        </tr>
    </table>

    <h2>Rincian per Kelas</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th class="angka">Jumlah Siswa</th>
                <th class="angka">Target</th>
                <th class="angka">Realisasi</th>
                <th class="angka">Sisa Tunggakan</th>
                <th class="angka">Rasio</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rincianKelas as $baris)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $baris['kelas'] }}</td>
                    <td class="angka">{{ $baris['jumlah_siswa'] }}</td>
                    <td class="angka">{{ $rupiah($baris['target']) }}</td>
                    <td class="angka">{{ $rupiah($baris['realisasi']) }}</td>
                    <td class="angka">{{ $rupiah($baris['tunggakan']) }}</td>
                    <td class="angka">{{ number_format($baris['rasio'], 1) }}%</td>
                    <td>{{ $baris['status'] }}</td>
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
                    <td class="angka">{{ $totalSiswa }}</td>
                    <td class="angka">{{ $rupiah($totalTarget) }}</td>
                    <td class="angka">{{ $rupiah($totalRealisasi) }}</td>
                    <td class="angka">{{ $rupiah($totalTunggakan) }}</td>
                    <td class="angka">{{ $totalTarget > 0 ? number_format($totalRealisasi / $totalTarget * 100, 1) : '0.0' }}%</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>

</html>