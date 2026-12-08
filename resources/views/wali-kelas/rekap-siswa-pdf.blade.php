<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Siswa Kelas Binaan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #0f172a;
            margin: 22px;
        }

        .btn-unduh-pdf {
            display: inline-block;
            padding: 7px 14px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-unduh-pdf:hover {
            background: #1d4ed8;
        }

        .kop {
            margin-bottom: 14px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
        }

        .kop h1 {
            font-size: 16px;
            margin: 0 0 4px;
        }

        .kop p {
            margin: 0;
            font-size: 11px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f1f5f9;
            font-weight: 700;
            font-size: 10.5px;
            text-transform: uppercase;
        }

        .text-center {
            text-align: center;
        }

        @media print {
            body {
                margin: 12px;
            }
        }
    </style>
</head>

<body @if (!empty($autoPrint)) onload="window.print()" @endif>
    @php
        $rombelNama = $rombel->nama ?? ($rombelLabel ?? '-');
        $taNama = $rombel->tahunAjaran->kode ?? ($rombel->tahunAjaran->nama ?? ($tahunAjaranLabel ?? '-'));
        $daftarSiswa = $daftarSiswa ?? collect();
    @endphp

    <div class="kop">
        <h1>Rekapitulasi Siswa Kelas Binaan</h1>
        <p>
            MI Assaidiyyah &bull; Kelas: <strong>{{ $rombelNama }}</strong>
            &bull; Tahun Ajaran: <strong>{{ $taNama }}</strong>
            &bull; Dicetak: {{ now()->translatedFormat('d M Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 42px;">No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th class="text-center" style="width: 60px;">L/P</th>
                <th class="text-center" style="width: 95px;">Kehadiran</th>
                <th style="width: 120px;">Status Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarSiswa as $index => $siswa)
                @php
                    $jkRaw = is_object($siswa->jenis_kelamin)
                        ? $siswa->jenis_kelamin->value ?? '-'
                        : $siswa->jenis_kelamin ?? '-';
                    $persen = $siswa->persentase_kehadiran ?? null;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $siswa->nisn ?? '-' }}</td>
                    <td><strong>{{ $siswa->nama_lengkap ?? '-' }}</strong></td>
                    <td class="text-center">{{ $jkRaw ?: '-' }}</td>
                    <td class="text-center">
                        {{ $persen !== null ? number_format((float) $persen, 1) . ' %' : '- %' }}
                    </td>
                    <td>{{ $siswa->status_tagihan ?? 'Lunas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data siswa pada kelas binaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
