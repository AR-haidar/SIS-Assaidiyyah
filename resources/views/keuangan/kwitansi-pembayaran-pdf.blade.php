<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kwitansi Pembayaran {{ $nomorKwitansi }}</title>
    <style>
        @page { margin: 18px 22px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #1e293b; line-height: 1.45; }
        .kop { width: 100%; border-bottom: 2px solid #173b66; padding-bottom: 8px; margin-bottom: 12px; }
        .kop td { vertical-align: top; }
        .school-name { font-size: 14px; font-weight: bold; color: #173b66; margin: 0 0 2px; }
        .school-meta { font-size: 8.5px; color: #475569; margin: 0; }
        .doc-title { text-align: right; }
        .doc-title strong { display: block; font-size: 13px; color: #206bc7; letter-spacing: .5px; }
        .doc-title span { font-size: 8.5px; color: #64748b; }
        .badge-lunas {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 9px;
            border: 1px solid #059669;
            border-radius: 999px;
            background: #ecfdf5;
            color: #047857;
            font-size: 8.5px;
            font-weight: bold;
            letter-spacing: .6px;
        }
        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-grid td { padding: 3px 4px; vertical-align: top; }
        .info-label { width: 18%; color: #64748b; font-size: 8.5px; }
        .info-val { width: 32%; font-weight: bold; color: #173b66; }
        .detail-table { width: 100%; border-collapse: collapse; margin: 8px 0 10px; }
        .detail-table th, .detail-table td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        .detail-table th { background: #f4f7fa; color: #52657d; font-size: 8.5px; text-transform: uppercase; text-align: left; }
        .angka { text-align: right; font-weight: bold; color: #173b66; }
        .terbilang-box {
            padding: 7px 10px;
            border: 1px solid #dce5ef;
            border-radius: 4px;
            background: #f5f8fc;
            margin-bottom: 14px;
        }
        .terbilang-box span { color: #64748b; font-size: 8.5px; }
        .terbilang-box strong { color: #173b66; font-style: italic; }
        .footer-grid { width: 100%; margin-top: 10px; }
        .footer-grid td { vertical-align: bottom; }
        .note { font-size: 8px; color: #64748b; width: 62%; }
        .sign { text-align: center; width: 38%; }
        .sign-space { height: 34px; }
        .sign-name { font-weight: bold; color: #173b66; border-top: 1px solid #94a3b8; display: inline-block; padding-top: 3px; min-width: 140px; }
    </style>
</head>

<body>
    <table class="kop">
        <tr>
            <td>
                <p class="school-name">{{ $namaSekolah }}</p>
                <p class="school-meta">
                    {{ $sekolah?->alamat ?: 'Sistem Informasi Madrasah' }}
                    @if ($sekolah?->telepon)
                        &middot; Telp. {{ $sekolah->telepon }}
                    @endif
                    @if ($sekolah?->npsn)
                        &middot; NPSN {{ $sekolah->npsn }}
                    @endif
                </p>
            </td>
            <td class="doc-title">
                <strong>KWITANSI PEMBAYARAN</strong>
                <span>No. {{ $nomorKwitansi }}</span><br>
                <span class="badge-lunas">LUNAS</span>
            </td>
        </tr>
    </table>

    <table class="info-grid">
        <tr>
            <td class="info-label">Nama Siswa</td>
            <td class="info-val">{{ $siswa?->nama_lengkap ?? '-' }}</td>
            <td class="info-label">Tahun Ajaran</td>
            <td class="info-val">{{ $tagihan?->tahunAjaran?->kode ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">NISN / Kelas</td>
            <td class="info-val">{{ $siswa?->nisn ?? '-' }} / {{ $kelas }}</td>
            <td class="info-label">Tanggal Bayar</td>
            <td class="info-val">{{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Metode Bayar</td>
            <td class="info-val">{{ $pembayaran->metodePembayaran?->label ?? '-' }}</td>
            <td class="info-label">Diverifikasi</td>
            <td class="info-val">{{ $pembayaran->diverifikasi_pada?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') ? $pembayaran->diverifikasi_pada->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') . ' WIB' : '-' }}</td>
        </tr>
    </table>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Uraian Pembayaran</th>
                <th>Periode</th>
                <th style="text-align: right;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $tagihan?->jenisTagihan?->namaTampil() ?? 'Tagihan Sekolah' }}</td>
                <td>{{ $tagihan?->periode_bulan ? $tagihan->periode_bulan->locale('id')->translatedFormat('F Y') : 'Sekali Bayar' }}</td>
                <td class="angka">Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="terbilang-box">
        <span>Terbilang: </span>
        <strong>{{ $terbilang }}</strong>
    </div>

    <table class="footer-grid">
        <tr>
            <td class="note">
                Kwitansi ini diterbitkan secara sah oleh sistem administrasi keuangan {{ $namaSekolah }}.<br>
                Dicetak pada {{ $dicetakPada->locale('id')->translatedFormat('d F Y H:i') }} WIB.
            </td>
            <td class="sign">
                <div>Petugas Keuangan / Verifikator</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $pembayaran->verifikator?->nama_tampil ?? $pembayaran->verifikator?->username ?? 'Staf Keuangan' }}</div>
            </td>
        </tr>
    </table>
</body>

</html>
