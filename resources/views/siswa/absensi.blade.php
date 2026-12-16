@extends('siswa.layout')
@section('title', 'Absensi Siswa')

@section('content')
    @php
        $riwayatPresensi = collect($riwayatPresensi ?? []);
        $jumlahHadir =
            $jumlahHadir ??
            $riwayatPresensi
                ->filter(fn($item) => ($item->status?->value ?? (string) $item->status) === 'hadir')
                ->count();
        $jumlahIzin =
            $jumlahIzin ??
            $riwayatPresensi
                ->filter(fn($item) => ($item->status?->value ?? (string) $item->status) === 'izin')
                ->count();
        $jumlahSakit =
            $jumlahSakit ??
            $riwayatPresensi
                ->filter(fn($item) => ($item->status?->value ?? (string) $item->status) === 'sakit')
                ->count();
        $jumlahAlpa =
            $jumlahAlpa ??
            $riwayatPresensi
                ->filter(fn($item) => ($item->status?->value ?? (string) $item->status) === 'alpa')
                ->count();

        $memilikiData = isset($siswa) && $siswa !== null;
        $keanggotaan = $siswa?->keanggotaanRombel;
        $rombelAktif = ($keanggotaan?->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan?->first())?->rombel;
        $rombelSiswa = $rombelAktif?->nama ?? '—';
        $waliKelasNama = $rombelAktif?->waliKelas?->nama_lengkap ?? '—';
        $semesterLabel = $semesterTerpilih ? 'Semester '.$semesterTerpilih->nama->label() : 'Semua Semester';
        $absensiActionUrl = \Illuminate\Support\Facades\Route::has('siswa.absensi.index')
            ? route('siswa.absensi.index')
            : url('/siswa/absensi');

        $presensiTerurut = $riwayatPresensi
            ->map(function ($log) {
                $carbonDate = \Illuminate\Support\Carbon::parse($log->tanggal)->startOfDay();
                $weekStart = $carbonDate->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
                $weekEnd = $weekStart->copy()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
                $weekKey = $weekStart->format('Y-m-d');
                $kodeStatus = strtolower((string) ($log->status?->value ?? $log->status));
                $labelStatus =
                    is_object($log->status ?? null) && method_exists($log->status, 'label')
                        ? $log->status->label()
                        : ucfirst($kodeStatus ?: '—');

                return (object) [
                    'tanggal_iso' => $carbonDate->format('Y-m-d'),
                    'tanggal_label' => $carbonDate->locale('id')->translatedFormat('l, d M Y'),
                    'kode_status' => $kodeStatus,
                    'label_status' => $labelStatus,
                    'keterangan' => $log->keterangan ?: '—',
                    'week_key' => $weekKey,
                    'week_label' =>
                        'Minggu ' . $weekStart->locale('id')->translatedFormat('d M') . ' – ' . $weekEnd->locale('id')->translatedFormat('d M Y'),
                ];
            })
            ->sortByDesc('tanggal_iso')
            ->values();

        $kelompokMingguan = $presensiTerurut
            ->groupBy('week_key')
            ->map(function ($items, $weekKey) {
                $first = $items->first();
                return [
                    'key' => $weekKey,
                    'label' => $first->week_label,
                    'total' => $items->count(),
                    'hadir' => $items->where('kode_status', 'hadir')->count(),
                    'izin' => $items->where('kode_status', 'izin')->count(),
                    'sakit' => $items->where('kode_status', 'sakit')->count(),
                    'alpa' => $items->where('kode_status', 'alpa')->count(),
                    'items' => $items->values(),
                ];
            })
            ->values();

        $mingguTerbaruKey = $kelompokMingguan->first()['key'] ?? null;
    @endphp

    @push('styles')
        <style>
            .siswa-abs,
            .siswa-abs *,
            .siswa-abs *::before,
            .siswa-abs *::after {
                box-sizing: border-box;
            }

            .siswa-abs {
                display: flex;
                flex-direction: column;
                gap: 20px;
                width: 100%;
                max-width: 100%;
                min-width: 0;
                font-size: 14px;
                line-height: 1.55;
                color: #263b53;
            }

            .siswa-abs .abs-header h1 {
                margin: 0;
                font-size: clamp(22px, 2.2vw, 26px);
                font-weight: 700;
                line-height: 1.25;
                letter-spacing: -.35px;
                color: #173b66;
            }

            .siswa-abs .abs-header p {
                margin: 5px 0 0;
                font-size: 13px;
                font-weight: 400;
                line-height: 1.5;
                color: #60758d;
            }

            .siswa-abs .abs-info-card,
            .siswa-abs .abs-filter-card,
            .siswa-abs .abs-table-card {
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
                min-width: 0;
            }

            .siswa-abs .abs-info-card {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 14px;
                padding: 18px 20px;
            }

            .siswa-abs .abs-info-col {
                display: flex;
                flex-direction: column;
                gap: 4px;
                min-width: 0;
                padding: 12px 14px;
                border: 1px solid #dce5ef;
                border-radius: 8px;
                background: #f8fafc;
            }

            .siswa-abs .abs-info-key {
                font-size: 11.5px;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1.3;
                color: #60758d;
                text-transform: uppercase;
            }

            .siswa-abs .abs-info-val {
                font-size: 14px;
                font-weight: 700;
                line-height: 1.4;
                color: #173b66;
                overflow-wrap: anywhere;
            }

            .siswa-abs .abs-filter-card {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr)) auto;
                gap: 14px 16px;
                align-items: end;
                padding: 18px 20px;
            }

            .siswa-abs .abs-filter-group {
                display: flex;
                flex-direction: column;
                gap: 6px;
                min-width: 0;
            }

            .siswa-abs .abs-filter-label {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.35;
                color: #263b53;
            }

            .siswa-abs .abs-select-wrapper {
                position: relative;
                display: flex;
                align-items: center;
                width: 100%;
            }

            .siswa-abs .abs-select-input {
                width: 100%;
                min-height: 38px;
                appearance: none;
                padding: 8px 36px 8px 12px;
                border: 1px solid #cfdbe8;
                border-radius: 8px;
                background: #ffffff;
                color: #263b53;
                font-size: 13.5px;
                font-weight: 500;
                line-height: 1.4;
                cursor: pointer;
            }

            .siswa-abs .abs-select-input:focus {
                outline: none;
                border-color: #206bc7;
                box-shadow: 0 0 0 3px rgb(32 107 199 / 12%);
            }

            .siswa-abs .abs-select-icon {
                pointer-events: none;
                position: absolute;
                right: 12px;
                display: inline-flex;
                color: #60758d;
            }

            .siswa-abs .abs-btn-filter {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                min-height: 38px;
                padding: 0 16px;
                border: 1px solid #206bc7;
                border-radius: 8px;
                background: #206bc7;
                color: #ffffff;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.25;
                white-space: nowrap;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease;
            }

            .siswa-abs .abs-btn-filter:hover {
                background: #1956a3;
                border-color: #1956a3;
            }

            .siswa-abs .abs-stat-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
                width: 100%;
            }

            .siswa-abs .abs-stat-box {
                display: flex;
                flex-direction: column;
                gap: 8px;
                min-width: 0;
                padding: 16px 18px;
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            }

            .siswa-abs .abs-stat-header {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .siswa-abs .abs-status-dot {
                width: 9px;
                height: 9px;
                border-radius: 999px;
                flex-shrink: 0;
            }

            .siswa-abs .abs-stat-box.hadir .abs-status-dot {
                background: #059669;
            }

            .siswa-abs .abs-stat-box.izin .abs-status-dot {
                background: #206bc7;
            }

            .siswa-abs .abs-stat-box.sakit .abs-status-dot {
                background: #d97706;
            }

            .siswa-abs .abs-stat-box.alpa .abs-status-dot {
                background: #dc2626;
            }

            .siswa-abs .abs-status-title {
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1.3;
                color: #60758d;
            }

            .siswa-abs .abs-stat-value {
                font-size: 23px;
                font-weight: 700;
                line-height: 1.15;
                color: #173b66;
                overflow-wrap: anywhere;
            }

            .siswa-abs .abs-table-card {
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            .siswa-abs .abs-table-head {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 16px;
                padding: 16px 20px;
                background: #f8fafc;
                border-bottom: 1px solid #dce5ef;
            }

            .siswa-abs .abs-table-head h2 {
                margin: 0;
                font-size: 16px;
                line-height: 1.35;
                color: #173b66;
            }

            .siswa-abs .abs-table-head p {
                margin: 3px 0 0;
                font-size: 13px;
                color: #60758d;
            }

            .siswa-abs .abs-weekly-bar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px 16px;
                padding: 14px 20px;
                border-bottom: 1px solid #dce5ef;
                background: #ffffff;
            }

            .siswa-abs .abs-quick-pills {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
            }

            .siswa-abs .abs-pill-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 34px;
                padding: 0 13px;
                border: 1px solid #cbd8e7;
                border-radius: 8px;
                background: #ffffff;
                color: #206bc7;
                font-size: 12.5px;
                font-weight: 600;
                line-height: 1.2;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            .siswa-abs .abs-pill-btn:hover {
                background: #edf4fc;
                border-color: #9eb8d5;
                color: #173b66;
            }

            .siswa-abs .abs-pill-btn.is-active {
                background: #206bc7;
                border-color: #206bc7;
                color: #ffffff;
            }

            .siswa-abs .abs-pill-btn.is-active:hover {
                background: #1956a3;
                border-color: #1956a3;
                color: #ffffff;
            }

            .siswa-abs .abs-week-stepper {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
                min-width: 0;
            }

            .siswa-abs .abs-step-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                flex-shrink: 0;
                border: 1px solid #cbd8e7;
                border-radius: 8px;
                background: #ffffff;
                color: #206bc7;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            .siswa-abs .abs-step-btn:hover:not(:disabled) {
                background: #edf4fc;
                border-color: #9eb8d5;
                color: #173b66;
            }

            .siswa-abs .abs-step-btn:disabled {
                opacity: 0.45;
                cursor: not-allowed;
            }

            .siswa-abs .abs-active-week-badge {
                padding: 7px 12px;
                border: 1px solid #dce5ef;
                border-radius: 8px;
                background: #f8fafc;
                font-size: 13px;
                font-weight: 700;
                color: #173b66;
            }

            .siswa-abs .abs-date-jump-box {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .siswa-abs .abs-date-jump-box label {
                font-size: 12.5px;
                font-weight: 600;
                color: #263b53;
            }

            .siswa-abs .abs-date-jump-box input[type="date"] {
                min-height: 36px;
                padding: 6px 11px;
                border: 1px solid #cfdbe8;
                border-radius: 8px;
                background: #ffffff;
                color: #263b53;
                font-size: 13px;
                font-weight: 500;
            }

            .siswa-abs .abs-date-jump-box input[type="date"]:focus {
                outline: none;
                border-color: #206bc7;
                box-shadow: 0 0 0 3px rgb(32 107 199 / 12%);
            }

            .siswa-abs .abs-btn-clear {
                min-height: 36px;
                padding: 0 12px;
                border: 1px solid #cbd8e7;
                border-radius: 8px;
                background: #ffffff;
                color: #206bc7;
                font-size: 12.5px;
                font-weight: 600;
                cursor: pointer;
            }

            .siswa-abs .abs-btn-clear:hover {
                background: #edf4fc;
                border-color: #9eb8d5;
                color: #173b66;
            }

            .siswa-abs .abs-week-groups {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 20px;
            }

            .siswa-abs .abs-week-block {
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #ffffff;
                overflow: hidden;
            }

            .siswa-abs .abs-week-header {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 14px;
                padding: 13px 16px;
                background: #f8fafc;
                border-bottom: 1px solid #dce5ef;
            }

            .siswa-abs .abs-week-title {
                font-size: 14px;
                font-weight: 700;
                color: #173b66;
            }

            .siswa-abs .abs-week-summary {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
            }

            .siswa-abs .abs-week-chip {
                display: inline-flex;
                align-items: center;
                padding: 3px 9px;
                border-radius: 999px;
                border: 1px solid #dce5ef;
                background: #ffffff;
                font-size: 12px;
                font-weight: 600;
                color: #263b53;
            }

            .siswa-abs .abs-table-wrap {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .siswa-abs .abs-table-wrap:focus-visible {
                outline: 2px solid #206bc7;
                outline-offset: -2px;
            }

            .siswa-abs .abs-table {
                width: 100%;
                min-width: 560px;
                border-collapse: separate;
                border-spacing: 0;
                text-align: left;
            }

            .siswa-abs .abs-table th {
                height: 42px;
                padding: 0 16px;
                border-bottom: 1px solid #dce5ef;
                background: #f4f7fa;
                font-size: 11px;
                letter-spacing: 0.28px;
                line-height: 1.35;
                color: #52657d;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .siswa-main .siswa-abs :is(.abs-table-head h2, .abs-table thead th) {
                font-weight: 700;
            }

            .siswa-abs .abs-table td {
                padding: 11px 16px;
                border-bottom: 1px solid #e7edf4;
                font-size: 13px;
                font-weight: 500;
                line-height: 1.45;
                color: #263b53;
                vertical-align: middle;
            }

            .siswa-abs .abs-table tbody tr:nth-child(even) td {
                background: #fbfcfe;
            }

            .siswa-abs .abs-table tbody tr:hover td {
                background: #f2f7ff;
            }

            .siswa-abs .abs-table tbody tr:last-child td {
                border-bottom: 0;
            }

            .siswa-abs .abs-table tbody tr.is-highlighted td {
                background: #edf4fc;
            }

            .siswa-abs .abs-badge {
                display: inline-flex;
                align-items: center;
                padding: 3px 10px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 600;
                line-height: 1.3;
                white-space: nowrap;
            }

            .siswa-abs .abs-badge.is-hadir {
                background: #ecfdf5;
                color: #047857;
            }

            .siswa-abs .abs-badge.is-izin {
                background: #eaf2ff;
                color: #206bc7;
            }

            .siswa-abs .abs-badge.is-sakit {
                background: #fffbeb;
                color: #b45309;
            }

            .siswa-abs .abs-badge.is-alpa {
                background: #fef2f2;
                color: #b91c1c;
            }

            .siswa-abs .abs-empty {
                padding: 28px 20px;
                text-align: center;
                font-size: 13.5px;
                color: #60758d;
            }

            @media (max-width: 1199px) {

                .siswa-abs .abs-info-card,
                .siswa-abs .abs-stat-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 768px) {
                .siswa-abs .abs-filter-card {
                    grid-template-columns: 1fr;
                }

                .siswa-abs .abs-btn-filter {
                    width: 100%;
                }
            }

            @media (max-width: 640px) {
                .siswa-abs {
                    gap: 16px;
                }

                .siswa-abs .abs-header h1 {
                    font-size: 22px;
                }

                .siswa-abs .abs-stat-value {
                    font-size: 21px;
                }

                .siswa-abs .abs-info-card {
                    grid-template-columns: 1fr;
                    gap: 12px;
                }

                .siswa-abs .abs-stat-grid {
                    gap: 10px;
                }

                .siswa-abs .abs-info-card,
                .siswa-abs .abs-filter-card,
                .siswa-abs .abs-table-head,
                .siswa-abs .abs-weekly-bar,
                .siswa-abs .abs-week-groups {
                    padding-left: 16px;
                    padding-right: 16px;
                }

                .siswa-abs .abs-quick-pills,
                .siswa-abs .abs-week-stepper,
                .siswa-abs .abs-date-jump-box {
                    width: 100%;
                }

                .siswa-abs .abs-pill-btn {
                    flex: 1 1 auto;
                }

                .siswa-abs :is(.abs-pill-btn, .abs-step-btn, .abs-btn-filter, .abs-btn-clear, select, input[type="date"]) {
                    min-height: 44px;
                }

                .siswa-abs :is(select, input[type="date"]) {
                    min-width: 0;
                    max-width: 100%;
                    font-size: 16px;
                }

                .siswa-abs .abs-date-jump-box input[type="date"] {
                    flex: 1 1 140px;
                }

                .siswa-abs .abs-table th,
                .siswa-abs .abs-table td {
                    padding: 11px 14px;
                }
            }

            @media (max-width: 400px) {
                .siswa-abs .abs-header h1 {
                    font-size: 20px;
                }

                .siswa-abs .abs-stat-box {
                    padding: 14px;
                }

                .siswa-abs .abs-stat-value {
                    font-size: 19px;
                }
            }
        </style>
    @endpush

    <section class="siswa-abs" aria-labelledby="absPageTitle">
        <header class="abs-header">
            <h1 id="absPageTitle">Absensi Siswa</h1>
            <p>Informasi rekapitulasi absen siswa &bull; {{ $semesterLabel }}</p>
        </header>

        <section class="abs-info-card" aria-label="Informasi siswa">
            <div class="abs-info-col">
                <span class="abs-info-key">NAMA SISWA</span>
                <span class="abs-info-val">{{ $memilikiData ? $siswa->nama_lengkap ?? '—' : '—' }}</span>
            </div>
            <div class="abs-info-col">
                <span class="abs-info-key">KELAS</span>
                <span class="abs-info-val">{{ $rombelSiswa }}</span>
            </div>
            <div class="abs-info-col">
                <span class="abs-info-key">NISN</span>
                <span class="abs-info-val">{{ $memilikiData ? $siswa->nisn ?? '—' : '—' }}</span>
            </div>
            <div class="abs-info-col">
                <span class="abs-info-key">WALI KELAS</span>
                <span class="abs-info-val">{{ $waliKelasNama }}</span>
            </div>
        </section>

        <form method="GET" action="{{ $absensiActionUrl }}" class="abs-filter-card" aria-label="Filter periode presensi">
            <div class="abs-filter-group">
                <label class="abs-filter-label" for="filterSemester">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg>
                    <span>Semester Akademik</span>
                </label>
                <div class="abs-select-wrapper">
                    <select id="filterSemester" name="semester" class="abs-select-input">
                        <option value="all" @selected(!$semesterTerpilih)>Semua Semester</option>
                        @foreach ($daftarSemester as $semester)
                            <option value="{{ $semester->nama->value }}" @selected($semesterTerpilih?->is($semester))>
                                Semester {{ $semester->nama->label() }}
                            </option>
                        @endforeach
                    </select>
                    <span class="abs-select-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </span>
                </div>
            </div>

            <div class="abs-filter-group">
                <label class="abs-filter-label" for="filterBulan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg>
                    <span>Bulan</span>
                </label>
                <div class="abs-select-wrapper">
                    <select id="filterBulan" name="bulan" class="abs-select-input">
                        <option value="all" @selected($bulanTerpilih === null)>Semua Bulan</option>
                        <option value="7" @selected($bulanTerpilih === 7)>Juli</option>
                        <option value="8" @selected($bulanTerpilih === 8)>Agustus</option>
                        <option value="9" @selected($bulanTerpilih === 9)>September</option>
                        <option value="10" @selected($bulanTerpilih === 10)>Oktober</option>
                        <option value="11" @selected($bulanTerpilih === 11)>November</option>
                        <option value="12" @selected($bulanTerpilih === 12)>Desember</option>
                        <option value="1" @selected($bulanTerpilih === 1)>Januari</option>
                        <option value="2" @selected($bulanTerpilih === 2)>Februari</option>
                        <option value="3" @selected($bulanTerpilih === 3)>Maret</option>
                        <option value="4" @selected($bulanTerpilih === 4)>April</option>
                        <option value="5" @selected($bulanTerpilih === 5)>Mei</option>
                        <option value="6" @selected($bulanTerpilih === 6)>Juni</option>
                    </select>
                    <span class="abs-select-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </span>
                </div>
            </div>

            <button type="submit" class="abs-btn-filter">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                <span>Terapkan Filter</span>
            </button>
        </form>

        <section class="abs-stat-grid" aria-label="Rekapitulasi jumlah kehadiran">
            <div class="abs-stat-box hadir">
                <div class="abs-stat-header">
                    <span class="abs-status-dot" aria-hidden="true"></span>
                    <span class="abs-status-title">HADIR</span>
                </div>
                <span class="abs-stat-value">{{ $memilikiData ? $jumlahHadir . ' Hari' : '— Hari' }}</span>
            </div>

            <div class="abs-stat-box izin">
                <div class="abs-stat-header">
                    <span class="abs-status-dot" aria-hidden="true"></span>
                    <span class="abs-status-title">IZIN</span>
                </div>
                <span class="abs-stat-value">{{ $memilikiData ? $jumlahIzin . ' Hari' : '— Hari' }}</span>
            </div>

            <div class="abs-stat-box sakit">
                <div class="abs-stat-header">
                    <span class="abs-status-dot" aria-hidden="true"></span>
                    <span class="abs-status-title">SAKIT</span>
                </div>
                <span class="abs-stat-value">{{ $memilikiData ? $jumlahSakit . ' Hari' : '— Hari' }}</span>
            </div>

            <div class="abs-stat-box alpa">
                <div class="abs-stat-header">
                    <span class="abs-status-dot" aria-hidden="true"></span>
                    <span class="abs-status-title">ALPA</span>
                </div>
                <span class="abs-stat-value">{{ $memilikiData ? $jumlahAlpa . ' Hari' : '— Hari' }}</span>
            </div>
        </section>

        <section class="abs-table-card" aria-labelledby="absTableTitle">
            <header class="abs-table-head">
                <div>
                    <h2 id="absTableTitle">Riwayat Kehadiran Harian</h2>
                    <p>Ditampilkan per minggu agar ringan di HP &bull; Geser minggu atau cari tanggal tertentu</p>
                </div>
            </header>

            @if ($kelompokMingguan->isNotEmpty())
                <div class="abs-weekly-bar" aria-label="Navigasi mingguan dan pencarian tanggal">
                    <div class="abs-quick-pills" role="group" aria-label="Pintasan rentang minggu">
                        <button type="button" class="abs-pill-btn is-active" data-quick-mode="latest">
                            Minggu Terbaru
                        </button>
                        <button type="button" class="abs-pill-btn" data-quick-mode="all">
                            Semua ({{ $kelompokMingguan->count() }} Minggu)
                        </button>
                    </div>

                    <div class="abs-week-stepper">
                        <button type="button" class="abs-step-btn" data-prev-week title="Minggu lebih lama"
                            aria-label="Lihat minggu lebih lama">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                        </button>
                        <span class="abs-active-week-badge" data-active-week-label>
                            {{ $kelompokMingguan->first()['label'] }}
                        </span>
                        <button type="button" class="abs-step-btn" data-next-week title="Minggu lebih baru"
                            aria-label="Lihat minggu lebih baru">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </div>

                    <div class="abs-date-jump-box">
                        <label for="cariTanggal">Tanggal:</label>
                        <input id="cariTanggal" type="date" data-date-jump>
                        <button type="button" class="abs-btn-clear" data-clear-date hidden>Hapus</button>
                    </div>
                </div>

                <div class="abs-week-groups" data-week-groups>
                    @foreach ($kelompokMingguan as $index => $minggu)
                        <div class="abs-week-block" data-week-key="{{ $minggu['key'] }}"
                            data-week-label="{{ $minggu['label'] }}" data-week-index="{{ $index }}">
                            <div class="abs-week-header">
                                <span class="abs-week-title">{{ $minggu['label'] }}</span>
                                <div class="abs-week-summary">
                                    <span class="abs-week-chip">Hadir: {{ $minggu['hadir'] }}</span>
                                    <span class="abs-week-chip">Izin: {{ $minggu['izin'] }}</span>
                                    <span class="abs-week-chip">Sakit: {{ $minggu['sakit'] }}</span>
                                    <span class="abs-week-chip">Alpa: {{ $minggu['alpa'] }}</span>
                                </div>
                            </div>

                            <div class="abs-table-wrap" role="region" aria-label="Tabel absensi {{ $minggu['label'] }}" tabindex="0">
                                <table class="abs-table">
                                    <thead>
                                        <tr>
                                            <th>TANGGAL PRESENSI</th>
                                            <th>STATUS KEHADIRAN</th>
                                            <th>KETERANGAN / CATATAN GURU</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($minggu['items'] as $item)
                                            <tr data-attendance-date="{{ $item->tanggal_iso }}">
                                                <td>{{ $item->tanggal_label }}</td>
                                                <td>
                                                    <span class="abs-badge is-{{ $item->kode_status }}">
                                                        {{ $item->label_status }}
                                                    </span>
                                                </td>
                                                <td>{{ $item->keterangan }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="abs-empty" data-weekly-empty hidden>
                    Tidak ada catatan kehadiran untuk tanggal yang dipilih.
                </div>
            @else
                <div class="abs-empty">
                    Belum ada data riwayat kehadiran harian untuk periode yang dipilih.
                </div>
            @endif
        </section>
    </section>

    @push('scripts')
        <script>
            (function() {
                const weekBlocks = Array.from(document.querySelectorAll('[data-week-key]'));
                if (weekBlocks.length === 0) {
                    return;
                }

                const latestBtn = document.querySelector('[data-quick-mode="latest"]');
                const allBtn = document.querySelector('[data-quick-mode="all"]');
                const prevBtn = document.querySelector('[data-prev-week]');
                const nextBtn = document.querySelector('[data-next-week]');
                const activeWeekLabel = document.querySelector('[data-active-week-label]');
                const dateInput = document.querySelector('[data-date-jump]');
                const clearDateBtn = document.querySelector('[data-clear-date]');
                const emptyState = document.querySelector('[data-weekly-empty]');

                // Index 0 = minggu paling baru (diurutkan desc).
                // prevBtn bergerak ke index + 1 (minggu lebih lama).
                // nextBtn bergerak ke index - 1 (minggu lebih baru).
                let mode = 'single'; // 'single' | 'all'
                let activeIndex = 0;

                function clearHighlights() {
                    document.querySelectorAll('tr.is-highlighted').forEach(function(row) {
                        row.classList.remove('is-highlighted');
                    });
                }

                function updateControls() {
                    if (latestBtn) {
                        latestBtn.classList.toggle('is-active', mode === 'single' && !dateInput?.value);
                    }
                    if (allBtn) {
                        allBtn.classList.toggle('is-active', mode === 'all' && !dateInput?.value);
                    }
                    if (activeWeekLabel) {
                        if (dateInput?.value) {
                            activeWeekLabel.textContent = 'Hasil Tanggal';
                        } else if (mode === 'all') {
                            activeWeekLabel.textContent = 'Semua Minggu (' + weekBlocks.length + ')';
                        } else {
                            activeWeekLabel.textContent = weekBlocks[activeIndex]?.getAttribute('data-week-label') || '';
                        }
                    }
                    if (prevBtn) {
                        prevBtn.disabled = Boolean(dateInput?.value) || mode === 'all' || activeIndex >= weekBlocks.length -
                            1;
                    }
                    if (nextBtn) {
                        nextBtn.disabled = Boolean(dateInput?.value) || mode === 'all' || activeIndex <= 0;
                    }
                    if (clearDateBtn && dateInput) {
                        clearDateBtn.hidden = !dateInput.value;
                    }
                }

                function renderView(shouldScroll) {
                    const selectedDate = dateInput?.value || '';
                    let visibleBlocks = 0;
                    let matchedRow = null;

                    clearHighlights();

                    weekBlocks.forEach(function(block, idx) {
                        const rows = Array.from(block.querySelectorAll('tbody tr[data-attendance-date]'));
                        let visibleRowsInBlock = 0;

                        if (selectedDate) {
                            rows.forEach(function(row) {
                                const isMatch = row.getAttribute('data-attendance-date') === selectedDate;
                                row.hidden = !isMatch;
                                if (isMatch) {
                                    visibleRowsInBlock += 1;
                                    row.classList.add('is-highlighted');
                                    if (!matchedRow) {
                                        matchedRow = row;
                                    }
                                }
                            });
                            block.hidden = visibleRowsInBlock === 0;
                            if (visibleRowsInBlock > 0) {
                                visibleBlocks += 1;
                            }
                        } else {
                            rows.forEach(function(row) {
                                row.hidden = false;
                            });
                            const showBlock = mode === 'all' || idx === activeIndex;
                            block.hidden = !showBlock;
                            if (showBlock) {
                                visibleBlocks += 1;
                            }
                        }
                    });

                    if (emptyState) {
                        emptyState.hidden = visibleBlocks > 0;
                    }

                    updateControls();

                    if (shouldScroll && matchedRow) {
                        matchedRow.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }

                latestBtn?.addEventListener('click', function() {
                    if (dateInput) {
                        dateInput.value = '';
                    }
                    mode = 'single';
                    activeIndex = 0;
                    renderView(false);
                });

                allBtn?.addEventListener('click', function() {
                    if (dateInput) {
                        dateInput.value = '';
                    }
                    mode = 'all';
                    renderView(false);
                });

                prevBtn?.addEventListener('click', function() {
                    if (activeIndex < weekBlocks.length - 1) {
                        mode = 'single';
                        activeIndex += 1;
                        renderView(false);
                    }
                });

                nextBtn?.addEventListener('click', function() {
                    if (activeIndex > 0) {
                        mode = 'single';
                        activeIndex -= 1;
                        renderView(false);
                    }
                });

                dateInput?.addEventListener('change', function() {
                    renderView(true);
                });

                clearDateBtn?.addEventListener('click', function() {
                    if (dateInput) {
                        dateInput.value = '';
                    }
                    mode = 'single';
                    renderView(false);
                });

                renderView(false);
            })();
        </script>
    @endpush
@endsection
