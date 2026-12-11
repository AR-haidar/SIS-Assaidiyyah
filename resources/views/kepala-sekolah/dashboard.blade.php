@extends('kepala-sekolah.layout')
@section('title', 'Dashboard Kepala Sekolah')
@section('page-class', 'ks-dashboard-page')

@section('content')
    @php
        $ringkasan = $ringkasan ?? [];
        $rekapPresensi = $rekapPresensi ?? [];
        $keuangan = $keuangan ?? [];
        $rekapPerTingkat = $rekapPerTingkat ?? collect();
        if (!$rekapPerTingkat instanceof \Illuminate\Support\Collection) {
            $rekapPerTingkat = collect($rekapPerTingkat);
        }

        $daftarPengumuman = $daftarPengumuman ?? collect();
        if (!$daftarPengumuman instanceof \Illuminate\Support\Collection) {
            $daftarPengumuman = collect($daftarPengumuman);
        }

        $daftarBulan = $daftarBulan ?? [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $bulanTerpilih = (string) request('bulan', '');
        $periodeLabel =
            $bulanTerpilih !== '' && isset($daftarBulan[(int) $bulanTerpilih])
                ? 'Bulan ' . $daftarBulan[(int) $bulanTerpilih]
                : 'Data Harian Terbaru';

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('kepala.dashboard')
            ? route('kepala.dashboard')
            : url('/kepala-sekolah/dashboard');
        $pengumumanIndexUrl = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.index')
            ? route('kepala.pengumuman.index')
            : url('/kepala-sekolah/pengumuman');
        $pengumumanCreateUrl = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.create')
            ? route('kepala.pengumuman.create')
            : $pengumumanIndexUrl;

        $progressKeuangan = min(100, max(0, (float) ($keuangan['persentase'] ?? 0)));

        $hadirVal = isset($rekapPresensi['hadir_persen'])
            ? min(100, max(0, (float) $rekapPresensi['hadir_persen']))
            : null;
        $izinVal = isset($rekapPresensi['izin_persen'])
            ? min(100, max(0, (float) $rekapPresensi['izin_persen']))
            : null;
        $sakitVal = isset($rekapPresensi['sakit_persen'])
            ? min(100, max(0, (float) $rekapPresensi['sakit_persen']))
            : null;
        $alpaVal = isset($rekapPresensi['alpa_persen'])
            ? min(100, max(0, (float) $rekapPresensi['alpa_persen']))
            : null;
        $adaDataPresensi = $hadirVal !== null || $izinVal !== null || $sakitVal !== null || $alpaVal !== null;
    @endphp

    <style>
        .ks-dashboard-page,
        .ks-dashboard-page *,
        .ks-dashboard-page *::before,
        .ks-dashboard-page *::after {
            box-sizing: border-box;
        }

        .ks-dashboard-page {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-page-heading h1 {
            margin: 0;
            font-size: clamp(21px, 2.3vw, 26px);
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-page-heading p {
            margin: 6px 0 0;
            font-size: 14px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-dashboard-page .ks-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .ks-dashboard-page .ks-summary-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 8px;
            min-width: 0;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .ks-dashboard-page .ks-summary-card span {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            line-height: 1.35;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .ks-dashboard-page .ks-summary-card strong {
            font-size: clamp(18px, 1.8vw, 22px);
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .ks-dashboard-page .ks-dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(290px, 1fr);
            gap: 20px;
            align-items: start;
            width: 100%;
            min-width: 0;
        }

        .ks-dashboard-page .ks-dashboard-primary {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        .ks-dashboard-page .ks-panel {
            min-width: 0;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ks-dashboard-page .ks-panel-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 14px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .ks-dashboard-page .ks-panel-heading>div {
            min-width: 0;
        }

        .ks-dashboard-page .ks-panel-heading h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-panel-heading p {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .ks-dashboard-page .ks-panel-heading>a {
            font-size: 13px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }

        .ks-dashboard-page .ks-panel-heading>a:hover {
            text-decoration: underline;
        }

        .ks-dashboard-page .ks-compact-select select {
            min-height: 36px;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            font-size: 13px;
            font-weight: 500;
            color: #0f172a;
        }

        /* Rekap Presensi Baru: Stacked Bar + 4 Kartu Status */
        .ks-dashboard-page .ks-attendance-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .ks-dashboard-page .ks-proportion-box {
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
        }

        .ks-dashboard-page .ks-proportion-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px 12px;
            margin-bottom: 10px;
        }

        .ks-dashboard-page .ks-proportion-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-proportion-meta {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .ks-dashboard-page .ks-stacked-bar {
            display: flex;
            width: 100%;
            height: 14px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .ks-dashboard-page .ks-stacked-segment {
            height: 100%;
            transition: width 0.25s ease;
        }

        .ks-dashboard-page .ks-stacked-segment.is-hadir {
            background: #059669;
        }

        .ks-dashboard-page .ks-stacked-segment.is-izin {
            background: #2563eb;
        }

        .ks-dashboard-page .ks-stacked-segment.is-sakit {
            background: #d97706;
        }

        .ks-dashboard-page .ks-stacked-segment.is-alpa {
            background: #dc2626;
        }

        .ks-dashboard-page .ks-attendance-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .ks-dashboard-page .ks-attendance-metric-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            background: #ffffff;
        }

        .ks-dashboard-page .ks-metric-top {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
        }

        .ks-dashboard-page .ks-metric-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .ks-dashboard-page .ks-metric-dot.is-hadir {
            background: #059669;
        }

        .ks-dashboard-page .ks-metric-dot.is-izin {
            background: #2563eb;
        }

        .ks-dashboard-page .ks-metric-dot.is-sakit {
            background: #d97706;
        }

        .ks-dashboard-page .ks-metric-dot.is-alpa {
            background: #dc2626;
        }

        .ks-dashboard-page .ks-attendance-metric-card strong {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
        }

        /* Keuangan */
        .ks-dashboard-page .ks-finance-summary-panel>h2 {
            margin: 0;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: 700;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-budget-progress {
            padding: 18px 20px 14px;
        }

        .ks-dashboard-page .ks-budget-progress>div:first-child,
        .ks-dashboard-page .ks-budget-progress>div:last-child {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px 12px;
            font-size: 13px;
            color: #475569;
        }

        .ks-dashboard-page .ks-progress-track {
            display: block;
            width: 100%;
            height: 9px;
            margin: 10px 0;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .ks-dashboard-page .ks-progress-track>i {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: #2563eb;
        }

        .ks-dashboard-page .ks-mini-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ks-dashboard-page table.ks-mini-table {
            width: 100%;
            min-width: 440px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ks-dashboard-page table.ks-mini-table th,
        .ks-dashboard-page table.ks-mini-table td {
            padding: 11px 16px;
            border-top: 1px solid #f1f5f9;
            text-align: left;
            white-space: nowrap;
        }

        .ks-dashboard-page table.ks-mini-table thead th {
            background: #f8fafc;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
        }

        /* Pengumuman */
        .ks-dashboard-page .ks-announcement-summary {
            display: flex;
            flex-direction: column;
        }

        .ks-dashboard-page .ks-announcement-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 16px 18px;
        }

        .ks-dashboard-page .ks-announcement-list article {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }

        .ks-dashboard-page .ks-announcement-list strong {
            font-size: 13.5px;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .ks-dashboard-page .ks-announcement-list small {
            font-size: 12px;
            color: #64748b;
        }

        .ks-dashboard-page .ks-announcement-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            padding: 26px 18px;
        }

        .ks-dashboard-page .ks-announcement-empty strong {
            font-size: 14.5px;
            color: #0f172a;
        }

        .ks-dashboard-page .ks-announcement-empty p {
            margin: 0;
            max-width: 340px;
            font-size: 13px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-dashboard-page .ks-announcement-footer {
            padding: 0 18px 18px;
        }

        .ks-dashboard-page .ks-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .ks-dashboard-page .ks-primary-button:hover {
            background: #1d4ed8;
        }

        @media (max-width: 1199px) {

            .ks-dashboard-page .ks-summary-grid,
            .ks-dashboard-page .ks-attendance-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1024px) {
            .ks-dashboard-page .ks-dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .ks-dashboard-page {
                gap: 14px;
            }

            .ks-dashboard-page .ks-summary-grid,
            .ks-dashboard-page .ks-attendance-metrics {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .ks-dashboard-page .ks-panel-heading,
            .ks-dashboard-page .ks-attendance-body,
            .ks-dashboard-page .ks-budget-progress,
            .ks-dashboard-page .ks-announcement-list,
            .ks-dashboard-page .ks-announcement-footer {
                padding-left: 14px;
                padding-right: 14px;
            }

            .ks-dashboard-page .ks-panel-heading form {
                width: 100%;
            }

            .ks-dashboard-page .ks-compact-select,
            .ks-dashboard-page .ks-compact-select select {
                width: 100%;
            }
        }
    </style>

    <header class="ks-page-heading">
        <h1>Dashboard Kepala MI Assaidiyyah</h1>
        <p>Ringkasan pemantauan terpadu presensi madrasah, ketercapaian pembayaran Infaq dan tagihan lain, serta edaran
            resmi.</p>
    </header>

    <section class="ks-summary-grid" aria-label="Ringkasan madrasah">
        <article class="ks-summary-card">
            <span>PRESENSI SISWA HARIAN</span>
            <strong>{{ isset($ringkasan['presensi_siswa']) ? number_format((float) $ringkasan['presensi_siswa'], 1) . ' %' : '- %' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>KEHADIRAN GURU &amp; STAF HARIAN</span>
            <strong>{{ isset($ringkasan['presensi_pendidik']) ? number_format((float) $ringkasan['presensi_pendidik'], 1) . ' %' : '- %' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>REALISASI INFAQ &amp; TAGIHAN SEMESTER INI</span>
            <strong>{{ isset($ringkasan['realisasi_keuangan']) ? 'Rp ' . number_format((float) $ringkasan['realisasi_keuangan'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>TUNGGAKAN TAGIHAN BERJALAN</span>
            <strong>{{ isset($ringkasan['tunggakan_keuangan']) ? 'Rp ' . number_format((float) $ringkasan['tunggakan_keuangan'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
    </section>

    <div class="ks-dashboard-grid">
        <div class="ks-dashboard-primary">
            <section class="ks-panel" aria-labelledby="ksRekapPresensiTitle">
                <div class="ks-panel-heading">
                    <div>
                        <h2 id="ksRekapPresensiTitle">Rekapitulasi Presensi</h2>
                        <p>Proporsi status kehadiran siswa &bull; {{ $periodeLabel }}</p>
                    </div>
                    <form method="GET" action="{{ $dashboardUrl }}">
                        <label class="ks-compact-select">
                            <span class="sr-only">Pilih bulan</span>
                            <select name="bulan" aria-label="Pilih bulan" onchange="this.form.submit()">
                                <option value="">Bulan</option>
                                @foreach ($daftarBulan as $angkaBulan => $namaBulan)
                                    <option value="{{ $angkaBulan }}" @selected($bulanTerpilih === (string) $angkaBulan)>
                                        {{ $namaBulan }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </form>
                </div>

                <div class="ks-attendance-body">
                    <div class="ks-proportion-box">
                        <div class="ks-proportion-header">
                            <span class="ks-proportion-title">Komposisi Kehadiran</span>
                            <span class="ks-proportion-meta">{{ $periodeLabel }}</span>
                        </div>

                        <div class="ks-stacked-bar" role="img" aria-label="Komposisi persentase kehadiran siswa">
                            @if ($adaDataPresensi)
                                <span class="ks-stacked-segment is-hadir" style="width: {{ $hadirVal ?? 0 }}%;"
                                    title="Hadir: {{ number_format($hadirVal ?? 0, 1) }}%"></span>
                                <span class="ks-stacked-segment is-izin" style="width: {{ $izinVal ?? 0 }}%;"
                                    title="Izin: {{ number_format($izinVal ?? 0, 1) }}%"></span>
                                <span class="ks-stacked-segment is-sakit" style="width: {{ $sakitVal ?? 0 }}%;"
                                    title="Sakit: {{ number_format($sakitVal ?? 0, 1) }}%"></span>
                                <span class="ks-stacked-segment is-alpa" style="width: {{ $alpaVal ?? 0 }}%;"
                                    title="Alpa: {{ number_format($alpaVal ?? 0, 1) }}%"></span>
                            @endif
                        </div>
                    </div>

                    <div class="ks-attendance-metrics">
                        <div class="ks-attendance-metric-card">
                            <div class="ks-metric-top">
                                <span class="ks-metric-dot is-hadir" aria-hidden="true"></span>
                                <span>Hadir (H)</span>
                            </div>
                            <strong>{{ $hadirVal !== null ? number_format($hadirVal, 1) . ' %' : '- %' }}</strong>
                        </div>

                        <div class="ks-attendance-metric-card">
                            <div class="ks-metric-top">
                                <span class="ks-metric-dot is-izin" aria-hidden="true"></span>
                                <span>Izin (I)</span>
                            </div>
                            <strong>{{ $izinVal !== null ? number_format($izinVal, 1) . ' %' : '- %' }}</strong>
                        </div>

                        <div class="ks-attendance-metric-card">
                            <div class="ks-metric-top">
                                <span class="ks-metric-dot is-sakit" aria-hidden="true"></span>
                                <span>Sakit (S)</span>
                            </div>
                            <strong>{{ $sakitVal !== null ? number_format($sakitVal, 1) . ' %' : '- %' }}</strong>
                        </div>

                        <div class="ks-attendance-metric-card">
                            <div class="ks-metric-top">
                                <span class="ks-metric-dot is-alpa" aria-hidden="true"></span>
                                <span>Alpa (A)</span>
                            </div>
                            <strong>{{ $alpaVal !== null ? number_format($alpaVal, 1) . ' %' : '- %' }}</strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ks-panel ks-finance-summary-panel" aria-labelledby="ksRekapKeuanganTitle">
                <h2 id="ksRekapKeuanganTitle">Rekapitulasi Keuangan</h2>
                <div class="ks-budget-progress">
                    <div>
                        <span>Target RAPBM:
                            <b>{{ isset($keuangan['target']) ? 'Rp ' . number_format((float) $keuangan['target'], 0, ',', '.') : 'Rp -' }}</b></span>
                        <span>Realisasi Kas:
                            <b>{{ isset($keuangan['realisasi']) ? 'Rp ' . number_format((float) $keuangan['realisasi'], 0, ',', '.') : 'Rp -' }}</b></span>
                    </div>
                    <div class="ks-progress-track"><i style="width: {{ $progressKeuangan }}%;"></i></div>
                    <div>
                        <span>Progress Pengumpulan:
                            {{ isset($keuangan['persentase']) ? number_format((float) $keuangan['persentase'], 1) . ' %' : '- %' }}</span>
                        <span>Sisa Defisit:
                            {{ isset($keuangan['defisit']) ? 'Rp ' . number_format((float) $keuangan['defisit'], 0, ',', '.') : 'Rp -' }}</span>
                    </div>
                </div>

                <div class="ks-mini-table-wrap">
                    <table class="ks-mini-table">
                        <thead>
                            <tr>
                                <th>Tingkat Kelas</th>
                                <th>Total Santri</th>
                                <th>Tercapai</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($rekapPerTingkat->isNotEmpty())
                                @foreach ($rekapPerTingkat as $baris)
                                    @php
                                        $tingkat = is_array($baris) ? $baris['tingkat'] ?? '-' : $baris->tingkat ?? '-';
                                        $totalSantri = is_array($baris)
                                            ? $baris['total_santri'] ?? 0
                                            : $baris->total_santri ?? 0;
                                        $tercapai = is_array($baris) ? $baris['tercapai'] ?? 0 : $baris->tercapai ?? 0;
                                        $persen = is_array($baris)
                                            ? $baris['persentase'] ?? 0
                                            : $baris->persentase ?? 0;
                                    @endphp
                                    <tr>
                                        <td>Kelas {{ $tingkat }}</td>
                                        <td>{{ $totalSantri }}</td>
                                        <td>Rp {{ number_format((float) $tercapai, 0, ',', '.') }}</td>
                                        <td>{{ number_format((float) $persen, 1) }} %</td>
                                    </tr>
                                @endforeach
                            @else
                                @foreach (['I', 'II', 'III', 'IV', 'V', 'VI'] as $kelas)
                                    <tr>
                                        <td>Kelas {{ $kelas }}</td>
                                        <td>-</td>
                                        <td>Rp -</td>
                                        <td>- %</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="ks-panel ks-announcement-summary" aria-labelledby="ksPengumumanTitle">
            <div class="ks-panel-heading">
                <h2 id="ksPengumumanTitle">Pengumuman</h2>
                <a href="{{ $pengumumanIndexUrl }}">Kelola</a>
            </div>

            @if ($daftarPengumuman->isNotEmpty())
                <div class="ks-announcement-list">
                    @foreach ($daftarPengumuman as $item)
                        @php
                            $statusLabel =
                                is_object($item->status ?? null) && method_exists($item->status, 'label')
                                    ? $item->status->label()
                                    : ucfirst((string) ($item->status ?? 'Terbit'));
                        @endphp
                        <article>
                            <strong>{{ $item->judul }}</strong>
                            <small>
                                {{ !empty($item->tanggal_terbit) ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') : '-' }}
                                &bull;
                                {{ $statusLabel }}
                            </small>
                        </article>
                    @endforeach
                </div>
                <div class="ks-announcement-footer">
                    <a class="ks-primary-button" href="{{ $pengumumanCreateUrl }}"><span>+</span> Buat Pengumuman Baru</a>
                </div>
            @else
                <div class="ks-announcement-empty">
                    <span class="shared-announcement-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                            <path d="M18 9a4 4 0 0 1 0 6" />
                        </svg>
                    </span>
                    <strong>Belum Ada Pengumuman Diterbitkan</strong>
                    <p>Pengumuman dan instruksi resmi Kepala Madrasah akan tampil di sini untuk siswa dan dewan guru.</p>
                    <a class="ks-primary-button" href="{{ $pengumumanCreateUrl }}"><span>+</span> Buat Pengumuman Baru</a>
                </div>
            @endif
        </section>
    </div>
@endsection
