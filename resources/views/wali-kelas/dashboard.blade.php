@extends('wali-kelas.layout')
@section('title', 'Dashboard Wali Kelas')

@section('content')
    @php
        $rombelLabel = $rombelLabel ?? ($rombel->nama ?? '-');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($tahunAjaran->kode ?? ($tahunAjaran->nama ?? ($rombel?->tahunAjaran?->kode ?? '-')));
        $semesterLabel = $semesterLabel ?? ($semester->nama ?? 'Semester Ganjil');

        $statistik = $statistik ?? [];
        $totalSiswa = $statistik['total_siswa'] ?? ($statistik['jumlah_siswa'] ?? 0);
        $hadirHariIni = $statistik['hadir_hari_ini'] ?? '-';
        $izinSakit = $statistik['izin_sakit'] ?? '-';
        $alpa = $statistik['alpa'] ?? '-';

        $daftarPengumuman = $daftarPengumuman ?? collect();
        $daftarSiswa = $daftarSiswa ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $queryAktif = request()->query();
        $exportXlsxUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard.export')
            ? route('wali_kelas.dashboard.export', array_merge(['format' => 'xlsx'], $queryAktif))
            : url('/wali-kelas/dashboard/export/xlsx') . ($queryAktif ? '?' . http_build_query($queryAktif) : '');
        $exportPdfUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard.export')
            ? route('wali_kelas.dashboard.export', array_merge(['format' => 'pdf'], $queryAktif))
            : url('/wali-kelas/dashboard/export/pdf') . ($queryAktif ? '?' . http_build_query($queryAktif) : '');

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard')
            ? route('wali_kelas.dashboard')
            : url('/wali-kelas/dashboard');
        $dataSiswaUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
            ? route('wali_kelas.siswa.index')
            : url('/wali-kelas/data-siswa');
        $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
            ? route('wali_kelas.presensi.index')
            : url('/wali-kelas/presensi-absensi');
        $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
            ? route('wali_kelas.keuangan.index')
            : url('/wali-kelas/keuangan-spp');
    @endphp

    <style>
        .wali-dash {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .wali-dash .wali-dash-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .wali-dash .wali-dash-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-dash .wali-dash-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .wali-dash .wali-dash-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .wali-dash .wali-stat-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 14px !important;
            padding: 16px 18px !important;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            text-align: left !important;
        }

        .wali-dash .wali-stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            flex-shrink: 0;
        }

        .wali-dash .wali-stat-icon.is-green {
            background: #ecfdf5;
            color: #059669;
        }

        .wali-dash .wali-stat-icon.is-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .wali-dash .wali-stat-icon.is-rose {
            background: #fef2f2;
            color: #dc2626;
        }

        .wali-dash .wali-stat-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }

        .wali-dash .wali-stat-meta span {
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
            color: #64748b;
        }

        .wali-dash .wali-stat-meta strong {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.15;
            color: #0f172a;
        }

        .wali-dash .wali-dash-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .wali-dash .wali-card {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .wali-dash .wali-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-dash .wali-card-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-dash .wali-card-body {
            padding: 18px 20px;
        }

        .wali-dash .wali-export-group {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .wali-dash .wali-export-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .wali-dash .wali-export-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .wali-dash .wali-filters {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr) minmax(0, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        .wali-dash .wali-input-group {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .wali-dash .wali-input-group svg {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
        }

        .wali-dash .wali-input-group input,
        .wali-dash .wali-input-group select {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
        }

        .wali-dash .wali-input-group input:focus,
        .wali-dash .wali-input-group select:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .wali-dash .wali-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .wali-dash table.wali-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .wali-dash table.wali-table thead th {
            padding: 11px 14px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
            white-space: nowrap;
        }

        .wali-dash table.wali-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .wali-dash table.wali-table tbody tr:hover {
            background: #f8fafc;
        }

        .wali-dash .wali-empty-cell {
            padding: 36px 16px !important;
            text-align: center;
        }

        .wali-dash .wali-empty-cell strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .wali-dash .wali-empty-cell p {
            margin: 0 auto;
            max-width: 420px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .wali-dash .wali-table-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #64748b;
        }

        .wali-dash .wali-side {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .wali-dash .wali-announcement-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .wali-dash .wali-announcement-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 11px 13px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }

        .wali-dash .wali-announcement-item strong {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.4;
        }

        .wali-dash .wali-announcement-item small {
            font-size: 12px;
            color: #64748b;
        }

        .wali-dash .wali-announcement-read-btn {
            align-self: flex-start;
            margin-top: 6px;
            padding: 5px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .wali-dash .wali-announcement-read-btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        .wali-dash .wali-empty-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            padding: 12px 4px;
        }

        .wali-dash .wali-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
        }

        .wali-dash .wali-empty-box strong {
            font-size: 14px;
            color: #0f172a;
        }

        .wali-dash .wali-empty-box p {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
        }

        .wali-dash .wali-quick-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .wali-dash .wali-quick-links a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .wali-dash .wali-quick-links a:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .wali-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.5);
        }

        .wali-modal-backdrop.is-open {
            display: flex;
        }

        .wali-modal-card {
            width: 100%;
            max-width: 560px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .wali-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-modal-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-modal-head p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .wali-modal-close {
            padding: 5px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
        }

        .wali-modal-close:hover {
            background: #f1f5f9;
        }

        .wali-modal-body {
            padding: 18px 20px;
            max-height: 65vh;
            overflow-y: auto;
            font-size: 13.5px;
            line-height: 1.65;
            color: #1e293b;
            white-space: pre-line;
        }

        @media (max-width: 1024px) {
            .wali-dash .wali-dash-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .wali-dash .wali-dash-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {

            .wali-dash .wali-dash-stats,
            .wali-dash .wali-filters,
            .wali-dash .wali-quick-links {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="wali-dash">
        <header class="wali-dash-heading">
            <div>
                <h1>Dashboard Wali Kelas {{ $rombelLabel !== '-' ? $rombelLabel : '' }}</h1>
                <p>Pusat kendali kelas binaan MI Assaidiyyah &bull; Tahun Ajaran {{ $tahunAjaranLabel }}
                    ({{ $semesterLabel }})</p>
            </div>
        </header>

        <section class="wali-dash-stats" aria-label="Ringkasan siswa dan kehadiran">
            <div class="wali-stat-card">
                <span class="wali-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="wali-stat-meta">
                    <span>Total Siswa Kelas Binaan</span>
                    <strong>{{ is_numeric($totalSiswa) ? $totalSiswa . ' Siswa' : $totalSiswa }}</strong>
                </div>
            </div>

            <div class="wali-stat-card">
                <span class="wali-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </span>
                <div class="wali-stat-meta">
                    <span>Hadir Hari Ini</span>
                    <strong>{{ is_numeric($hadirHariIni) ? $hadirHariIni . ' Siswa' : $hadirHariIni }}</strong>
                </div>
            </div>

            <div class="wali-stat-card">
                <span class="wali-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </span>
                <div class="wali-stat-meta">
                    <span>Izin / Sakit Hari Ini</span>
                    <strong>{{ is_numeric($izinSakit) ? $izinSakit . ' Siswa' : $izinSakit }}</strong>
                </div>
            </div>

            <div class="wali-stat-card">
                <span class="wali-stat-icon is-rose" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </span>
                <div class="wali-stat-meta">
                    <span>Tanpa Keterangan</span>
                    <strong>{{ is_numeric($alpa) ? $alpa . ' Siswa' : $alpa }}</strong>
                </div>
            </div>
        </section>

        <div class="wali-dash-grid">
            <section class="wali-card" aria-labelledby="waliStudentsTitle">
                <header class="wali-card-head">
                    <h2 id="waliStudentsTitle">Daftar Siswa Kelas Binaan</h2>
                    <div class="wali-export-group" aria-label="Pilihan format export rekap">
                        <a href="{{ $exportXlsxUrl }}" class="wali-export-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            <span>Export XLSX</span>
                        </a>

                        <a href="{{ $exportPdfUrl }}" target="_blank" rel="noopener noreferrer" class="wali-export-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                            <span>Export PDF</span>
                        </a>
                    </div>
                </header>

                <div class="wali-card-body" style="padding-bottom:14px;">
                    <form method="GET" action="{{ $dashboardUrl }}" class="wali-filters">
                        <label class="wali-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                            <input type="search" name="search" value="{{ request('search', '') }}"
                                placeholder="Cari nama siswa atau NISN..." aria-label="Cari siswa atau NISN">
                        </label>

                        <label class="wali-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                            </svg>
                            <select name="jk" aria-label="Filter jenis kelamin" onchange="this.form.submit()">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="L" @selected((string) request('jk') === 'L')>Laki-laki</option>
                                <option value="P" @selected((string) request('jk') === 'P')>Perempuan</option>
                            </select>
                        </label>

                        <label class="wali-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <select name="tagihan" aria-label="Filter status tagihan" onchange="this.form.submit()">
                                <option value="">Semua Status Tagihan</option>
                                <option value="lunas" @selected((string) request('tagihan') === 'lunas')>Lunas</option>
                                <option value="belum_lunas" @selected((string) request('tagihan') === 'belum_lunas')>Belum Lunas</option>
                            </select>
                        </label>
                    </form>
                </div>

                <div class="wali-table-scroll">
                    <table class="wali-table">
                        <thead>
                            <tr>
                                <th style="width:52px;">No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>L/P</th>
                                <th>Kehadiran</th>
                                <th>Status Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $index => $siswa)
                                @php
                                    $nomor = $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1;
                                    $persenHadirSiswa = $siswa->persentase_kehadiran ?? null;
                                    $jkRaw = is_object($siswa->jenis_kelamin)
                                        ? $siswa->jenis_kelamin->value ?? null
                                        : $siswa->jenis_kelamin ?? null;
                                @endphp
                                <tr>
                                    <td>{{ $nomor }}</td>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                    <td><strong>{{ $siswa->nama_lengkap ?? '-' }}</strong></td>
                                    <td>{{ $jkRaw ?? '-' }}</td>
                                    <td>{{ $persenHadirSiswa !== null ? number_format((float) $persenHadirSiswa, 1) . ' %' : '- %' }}
                                    </td>
                                    <td>{{ $siswa->status_tagihan ?? 'Lunas' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="wali-empty-cell">
                                        <strong>Belum Ada Data Siswa Kelas Binaan</strong>
                                        <p>Daftar peserta didik kelas binaan akan tampil di sini setelah penempatan rombel
                                            dilakukan oleh Operator.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="wali-table-foot">
                    <span>
                        Menampilkan
                        <strong>{{ $daftarSiswa->count() }}</strong>{{ $isPaginator ? ' dari ' . $daftarSiswa->total() : '' }}
                        siswa
                    </span>
                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <div>{{ $daftarSiswa->withQueryString()->links() }}</div>
                    @endif
                </footer>
            </section>

            <div class="wali-side">
                <section class="wali-card" aria-labelledby="waliAnnouncementsTitle">
                    <header class="wali-card-head">
                        <h2 id="waliAnnouncementsTitle">Pengumuman MI Assaidiyyah</h2>
                    </header>

                    <div class="wali-card-body">
                        @if ($daftarPengumuman->isNotEmpty())
                            <div class="wali-announcement-list">
                                @foreach ($daftarPengumuman as $item)
                                    @php
                                        $isiMentah =
                                            (string) ($item->isi ?? ($item->konten ?? ($item->deskripsi ?? '')));
                                        $isiTeks = trim(
                                            html_entity_decode(strip_tags($isiMentah), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                        );
                                        $kategoriLabel = trim(
                                            html_entity_decode(
                                                (string) ($item->kategori?->label ??
                                                    ($item->kategori?->nama ?? 'Informasi Umum')),
                                                ENT_QUOTES | ENT_HTML5,
                                                'UTF-8',
                                            ),
                                        );
                                        $judulTeks = trim(
                                            html_entity_decode(
                                                (string) ($item->judul ?? 'Pengumuman'),
                                                ENT_QUOTES | ENT_HTML5,
                                                'UTF-8',
                                            ),
                                        );
                                        $tanggalLabel = !empty($item->tanggal_terbit)
                                            ? \Illuminate\Support\Carbon::parse(
                                                $item->tanggal_terbit,
                                            )->translatedFormat('d M Y')
                                            : '-';
                                        $metaTeks = $kategoriLabel . ' • ' . $tanggalLabel;
                                    @endphp
                                    <article class="wali-announcement-item">
                                        <strong>{{ $judulTeks }}</strong>
                                        <small>
                                            {{ $kategoriLabel }}
                                            &bull;
                                            {{ $tanggalLabel }}
                                        </small>
                                        <button type="button" class="wali-announcement-read-btn" data-baca-pengumuman
                                            data-judul="{{ $judulTeks }}" data-meta="{{ $metaTeks }}"
                                            data-isi="{{ $isiTeks !== '' ? $isiTeks : 'Tidak ada rincian isi pengumuman.' }}">
                                            Baca Pengumuman
                                        </button>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="wali-empty-box">
                                <span class="wali-empty-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                        <path d="M18 9a4 4 0 0 1 0 6" />
                                    </svg>
                                </span>
                                <strong>Belum Ada Pengumuman Aktif</strong>
                                <p>Pengumuman resmi madrasah untuk guru dan wali kelas belum dirilis.</p>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="wali-card" aria-label="Akses ringkas wali kelas">
                    <header class="wali-card-head">
                        <h2>Akses Ringkas Wali Kelas</h2>
                    </header>

                    <div class="wali-card-body">
                        <div class="wali-quick-links">
                            <a href="{{ $presensiUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                    <path d="m9 16 2 2 4-4" />
                                </svg>
                                <span>Input Presensi</span>
                            </a>

                            <a href="{{ $dataSiswaUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="10" cy="7" r="4" />
                                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span>Data Siswa</span>
                            </a>

                            <a href="{{ $keuanganUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                    <path d="M16 15h2" />
                                </svg>
                                <span>Pantau SPP</span>
                            </a>

                            <a href="{{ $presensiUrl }}?rekap=1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="16" y1="13" x2="8" y2="13" />
                                    <line x1="16" y1="17" x2="8" y2="17" />
                                </svg>
                                <span>Rekap Absensi</span>
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

    <div id="waliPengumumanModal" class="wali-modal-backdrop" role="dialog" aria-modal="true"
        aria-labelledby="waliPengumumanJudul">
        <div class="wali-modal-card">
            <div class="wali-modal-head">
                <div>
                    <h3 id="waliPengumumanJudul"></h3>
                    <p id="waliPengumumanMeta"></p>
                </div>
                <button type="button" id="waliPengumumanTutup" class="wali-modal-close" aria-label="Tutup">
                    Tutup
                </button>
            </div>
            <div id="waliPengumumanIsi" class="wali-modal-body"></div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('waliPengumumanModal');
            const judulEl = document.getElementById('waliPengumumanJudul');
            const metaEl = document.getElementById('waliPengumumanMeta');
            const isiEl = document.getElementById('waliPengumumanIsi');
            const tutupBtn = document.getElementById('waliPengumumanTutup');

            if (!modal || !judulEl || !metaEl || !isiEl || !tutupBtn) {
                return;
            }

            function tutupModal() {
                modal.classList.remove('is-open');
            }

            document.querySelectorAll('[data-baca-pengumuman]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    judulEl.textContent = tombol.getAttribute('data-judul') || 'Pengumuman';
                    metaEl.textContent = tombol.getAttribute('data-meta') || '';
                    isiEl.textContent = tombol.getAttribute('data-isi') || '';
                    modal.classList.add('is-open');
                });
            });

            tutupBtn.addEventListener('click', tutupModal);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    tutupModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    tutupModal();
                }
            });
        })();
    </script>
@endsection
