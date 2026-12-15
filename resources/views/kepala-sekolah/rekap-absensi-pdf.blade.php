<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Rekap Absensi MI Assa'idiyyah</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #172033; margin: 0; }
        h1 { font-size: 16px; margin: 0 0 3px; color: #173b63; }
        .subtitle { margin: 0 0 12px; color: #5d6b80; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .meta td { padding: 3px 8px 3px 0; vertical-align: top; }
        .meta strong { color: #334155; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .summary td { width: 33.33%; border: 1px solid #d8e0ea; padding: 8px; background: #f7f9fc; }
        .summary span { display: block; color: #5d6b80; font-size: 8px; text-transform: uppercase; }
        .summary strong { display: block; font-size: 14px; color: #173b63; margin-top: 3px; }
        table.matrix { width: 100%; border-collapse: collapse; }
        table.matrix th, table.matrix td { border: 1px solid #cdd6e1; padding: 6px 5px; text-align: left; }
        table.matrix th { background: #173b63; color: #fff; font-size: 8px; text-transform: uppercase; }
        table.matrix tbody tr:nth-child(even) { background: #f5f8fb; }
        .number { text-align: right; }
        .center { text-align: center; }
        .empty { padding: 18px; text-align: center; color: #5d6b80; }
        .footer { margin-top: 12px; color: #6b7280; font-size: 8px; text-align: right; }
    </style>
</head>

<body>
    @php
        $filter = $filter ?? [];
        $ringkasan = $ringkasan ?? [];
        $matriksRombel = $matriksRombel ?? collect();
    @endphp

    <h1>Rekapitulasi Presensi MI Assa'idiyyah</h1>
    <p class="subtitle">Laporan matriks kehadiran peserta didik berdasarkan filter yang dipilih.</p>

    <table class="meta">
        <tr>
            <td><strong>Periode</strong><br>{{ $filter['periode_label'] ?? 'Semua Periode' }}</td>
            <td><strong>Kelas</strong><br>{{ $filter['rombel_label'] ?? 'Semua Kelas' }}</td>
            <td><strong>Urutan</strong><br>{{ $filter['urutan_label'] ?? 'Kelas A-Z' }}</td>
            <td><strong>Rentang Tanggal</strong><br>
                {{ !empty($filter['tanggal_mulai']) ? \Illuminate\Support\Carbon::parse($filter['tanggal_mulai'])->translatedFormat('d M Y') : 'Awal' }}
                &ndash;
                {{ !empty($filter['tanggal_selesai']) ? \Illuminate\Support\Carbon::parse($filter['tanggal_selesai'])->translatedFormat('d M Y') : 'Sekarang' }}
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td><span>Presensi Siswa</span><strong>{{ isset($ringkasan['presensi_siswa']) ? number_format((float) $ringkasan['presensi_siswa'], 1).'%' : '-' }}</strong></td>
            <td><span>Presensi Pendidik</span><strong>{{ isset($ringkasan['presensi_pendidik']) ? number_format((float) $ringkasan['presensi_pendidik'], 1).'%' : '-' }}</strong></td>
            <td><span>Hari Efektif</span><strong>{{ $ringkasan['hari_efektif'] ?? '-' }} hari</strong></td>
        </tr>
    </table>

    <table class="matrix">
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kelas</th>
                <th>Wali Kelas</th>
                <th class="center">Total Siswa</th>
                <th class="number">Hadir (%)</th>
                <th class="number">Izin (%)</th>
                <th class="number">Sakit (%)</th>
                <th class="number">Alpa (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matriksRombel as $index => $baris)
                @php
                    $namaKelas = is_array($baris) ? $baris['kelas'] ?? '—' : $baris->kelas ?? ($baris->nama ?? '—');
                    $wali = is_array($baris) ? $baris['wali_kelas'] ?? '—' : $baris->wali_kelas ?? '—';
                    $totalSiswa = is_array($baris) ? $baris['total_siswa'] ?? 0 : $baris->total_siswa ?? 0;
                    $hadirPct = is_array($baris) ? $baris['hadir_persen'] ?? 0 : $baris->hadir_persen ?? 0;
                    $izinPct = is_array($baris) ? $baris['izin_persen'] ?? 0 : $baris->izin_persen ?? 0;
                    $sakitPct = is_array($baris) ? $baris['sakit_persen'] ?? 0 : $baris->sakit_persen ?? 0;
                    $alpaPct = is_array($baris) ? $baris['alpa_persen'] ?? 0 : $baris->alpa_persen ?? 0;
                @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td><strong>{{ $namaKelas }}</strong></td>
                    <td>{{ $wali }}</td>
                    <td class="center">{{ $totalSiswa }}</td>
                    <td class="number">{{ number_format((float) $hadirPct, 1) }}%</td>
                    <td class="number">{{ number_format((float) $izinPct, 1) }}%</td>
                    <td class="number">{{ number_format((float) $sakitPct, 1) }}%</td>
                    <td class="number">{{ number_format((float) $alpaPct, 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Belum ada data rekapitulasi untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ ($dicetakPada ?? now())->translatedFormat('d M Y H:i') }} &bull; Sistem Informasi Sekolah MI Assa'idiyyah
    </div>
</body>

</html>
