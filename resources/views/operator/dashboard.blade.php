@extends('operator.layout')
@section('title', 'Dashboard Operator')
@section('content')
    @php
        $statistik = $statistik ?? [];
        $aktivitasTerbaru = $aktivitasTerbaru ?? collect();
        $pengumumanAktif = $pengumumanAktif ?? collect();
        $daftarModul = $daftarModul ?? [
            'siswa' => 'Kesiswaan',
            'pegawai' => 'Kepegawaian (GTK)',
            'wali_kelas' => 'Wali Kelas & Rombel',
            'akun_staf' => 'Akun Staf',
            'pengumuman' => 'Pengumuman',
            'sekolah' => 'Data Sekolah',
        ];
        $daftarPeriode = $daftarPeriode ?? [
            'hari_ini' => 'Hari Ini',
            '7_hari' => '7 Hari Terakhir',
            '30_hari' => '30 Hari Terakhir',
        ];

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
            ? route('operator.dashboard')
            : url('/operator/dashboard');
        $siswaCreateUrl = \Illuminate\Support\Facades\Route::has('operator.siswa.create')
            ? route('operator.siswa.create')
            : (\Illuminate\Support\Facades\Route::has('operator.siswa.index')
                ? route('operator.siswa.index')
                : url('/operator/data-siswa/tambah'));
        $pegawaiCreateUrl = \Illuminate\Support\Facades\Route::has('operator.data-pegawai.create')
            ? route('operator.data-pegawai.create')
            : (\Illuminate\Support\Facades\Route::has('operator.pegawai.create')
                ? route('operator.pegawai.create')
                : url('/operator/data-pegawai/tambah'));
        $waliKelasUrl = \Illuminate\Support\Facades\Route::has('operator.wali-kelas.index')
            ? route('operator.wali-kelas.index')
            : url('/operator/wali-kelas');
        $sekolahUrl = \Illuminate\Support\Facades\Route::has('operator.sekolah.edit')
            ? route('operator.sekolah.edit')
            : url('/operator/data-sekolah');
        $pengumumanIndexUrl = \Illuminate\Support\Facades\Route::has('operator.pengumuman.index')
            ? route('operator.pengumuman.index')
            : url('/operator/pengumuman');
        $pengumumanCreateUrl = \Illuminate\Support\Facades\Route::has('operator.pengumuman.create')
            ? route('operator.pengumuman.create')
            : $pengumumanIndexUrl;

        $isPaginator = $aktivitasTerbaru instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $kataKunci = (string) request('search', '');
        $modulAktif = (string) request('modul', '');
        $periodeAktif = (string) request('periode', '');
        $adaFilterAktif = $kataKunci !== '' || $modulAktif !== '' || $periodeAktif !== '';
    @endphp

    <style>
        .operator-dash {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        /* Header */
        .operator-dash .operator-dash-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .operator-dash .operator-dash-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-dash .operator-dash-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        /* Kartu Statistik 4 Kolom */
        .operator-dash .operator-dash-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .operator-dash .operator-stat-card {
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

        .operator-dash .operator-stat-icon {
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

        .operator-dash .operator-stat-icon.is-green {
            background: #ecfdf5;
            color: #059669;
        }

        .operator-dash .operator-stat-icon.is-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .operator-dash .operator-stat-icon.is-purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .operator-dash .operator-stat-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }

        .operator-dash .operator-stat-meta span {
            font-size: 12px;
            font-weight: 600;
            line-height: 1.3;
            color: #64748b;
        }

        .operator-dash .operator-stat-meta strong {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.15;
            color: #0f172a;
        }

        /* Grid Utama 2 Kolom */
        .operator-dash .operator-dash-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .operator-dash .operator-card {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .operator-dash .operator-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .operator-dash .operator-card-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-dash .operator-card-body {
            padding: 18px 20px;
        }

        /* Filter Aktivitas */
        .operator-dash .operator-filters {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr) minmax(0, 1fr);
            gap: 10px;
            margin-bottom: 4px;
        }

        .operator-dash .operator-filters.has-reset {
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1fr) auto;
        }

        .operator-dash .operator-input-group {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .operator-dash .operator-input-group svg {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
        }

        .operator-dash .operator-input-group input,
        .operator-dash .operator-input-group select {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .operator-dash .operator-input-group input:focus,
        .operator-dash .operator-input-group select:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .operator-dash .operator-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .operator-dash .operator-btn-reset:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* Tabel Aktivitas */
        .operator-dash .operator-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .operator-dash table.operator-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .operator-dash table.operator-table thead th {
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

        .operator-dash table.operator-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .operator-dash table.operator-table tbody tr:hover {
            background: #f8fafc;
        }

        .operator-dash .operator-badge-modul {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            margin-right: 6px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .operator-dash .operator-badge-status {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .operator-dash .operator-empty-cell {
            padding: 36px 16px !important;
            text-align: center;
        }

        .operator-dash .operator-empty-cell strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .operator-dash .operator-empty-cell p {
            margin: 0 auto;
            max-width: 420px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .operator-dash .operator-table-foot {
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

        /* Kolom Kanan */
        .operator-dash .operator-side {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .operator-dash .operator-announcement-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .operator-dash .operator-announcement-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 11px 13px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .operator-dash .operator-announcement-item:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .operator-dash .operator-announcement-item strong {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.4;
        }

        .operator-dash .operator-announcement-item small {
            font-size: 12px;
            color: #64748b;
        }

        .operator-dash .operator-link-more {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 12px;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .operator-dash .operator-link-more:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .operator-dash .operator-empty-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            padding: 12px 4px;
        }

        .operator-dash .operator-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
        }

        .operator-dash .operator-empty-box strong {
            font-size: 14px;
            color: #0f172a;
        }

        .operator-dash .operator-empty-box p {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
        }

        .operator-dash .operator-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 4px;
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .operator-dash .operator-btn-primary:hover {
            background: #1d4ed8;
        }

        /* Akses Ringkas */
        .operator-dash .operator-quick-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .operator-dash .operator-quick-links a {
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

        .operator-dash .operator-quick-links a:hover {
            border-color: #93c5fd;
            background: #eff6ff;
            color: #1d4ed8;
        }

        @media (max-width: 1024px) {
            .operator-dash .operator-dash-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .operator-dash .operator-dash-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {

            .operator-dash .operator-dash-stats,
            .operator-dash .operator-filters,
            .operator-dash .operator-filters.has-reset,
            .operator-dash .operator-quick-links {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="operator-dash">
        <header class="operator-dash-heading">
            <div>
                <h1>Dashboard Administrasi Operator</h1>
                <p>Pusat kendali pengelolaan data pokok MI Assaidiyyah, kesiswaan, kepegawaian, dan pengumuman resmi
                    lembaga.</p>
            </div>
        </header>

        {{-- Kartu Ringkasan Statistik --}}
        <section class="operator-dash-stats" aria-label="Ringkasan administrasi">
            <div class="operator-stat-card">
                <span class="operator-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Total Siswa Terdaftar</span>
                    <strong>{{ isset($statistik['total_siswa']) ? $statistik['total_siswa'] . ' Siswa' : '0 Siswa' }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Pendidik &amp; Tenaga Kependidikan</span>
                    <strong>{{ $statistik['total_gtk'] ?? (isset($statistik['total_pegawai']) ? $statistik['total_pegawai'] . ' GTK' : '0 GTK') }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                        <path d="M9 9v.01M9 13v.01M9 17v.01" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Kelas / Rombel</span>
                    <strong>{{ isset($statistik['total_kelas']) ? $statistik['total_kelas'] . ' Kelas' : '0 Kelas' }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-purple" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                        <path d="M18 9a4 4 0 0 1 0 6" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Pengumuman Aktif</span>
                    <strong>{{ isset($statistik['pengumuman_aktif']) ? $statistik['pengumuman_aktif'] . ' Pengumuman' : '0 Pengumuman' }}</strong>
                </div>
            </div>
        </section>

        {{-- Konten Utama 2 Kolom --}}
        <div class="operator-dash-grid">
            <section class="operator-card" aria-label="Aktivitas administrasi terbaru">
                <header class="operator-card-head">
                    <h2>Aktivitas Administrasi Terbaru</h2>
                </header>

                <div class="operator-card-body" style="padding-bottom:14px;">
                    <form method="GET" action="{{ $dashboardUrl }}"
                        class="operator-filters {{ $adaFilterAktif ? 'has-reset' : '' }}" id="operator-dash-filter-form">
                        <label class="operator-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                            <input type="search" name="search" value="{{ $kataKunci }}"
                                placeholder="Cari kata kunci aktivitas lalu tekan Enter..." aria-label="Cari aktivitas">
                        </label>

                        <label class="operator-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                            </svg>
                            <select name="modul" aria-label="Pilih modul" onchange="this.form.submit()">
                                <option value="">Semua Modul</option>
                                @foreach ($daftarModul as $kodeModul => $labelModul)
                                    <option value="{{ $kodeModul }}" @selected($modulAktif === (string) $kodeModul)>{{ $labelModul }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="operator-input-group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <select name="periode" aria-label="Pilih periode" onchange="this.form.submit()">
                                <option value="">Semua Periode</option>
                                @foreach ($daftarPeriode as $kodePeriode => $labelPeriode)
                                    <option value="{{ $kodePeriode }}" @selected($periodeAktif === (string) $kodePeriode)>{{ $labelPeriode }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        @if ($adaFilterAktif)
                            <a href="{{ $dashboardUrl }}" class="operator-btn-reset">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="operator-table-scroll">
                    <table class="operator-table">
                        <thead>
                            <tr>
                                <th style="width:52px;">No</th>
                                <th>Waktu</th>
                                <th>Aktivitas / Perubahan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($aktivitasTerbaru as $index => $log)
                                @php
                                    $nomor = $isPaginator ? $aktivitasTerbaru->firstItem() + $index : $index + 1;
                                    $waktuLog = $log->waktu ?? ($log->created_at ?? ($log->dibuat_pada ?? null));
                                    $kodeModulLog = (string) ($log->modul ?? '');
                                    $labelModulLog =
                                        $daftarModul[$kodeModulLog] ??
                                        ($kodeModulLog !== '' ? ucfirst(str_replace('_', ' ', $kodeModulLog)) : '');
                                    $statusLog =
                                        $log->status ??
                                        ucfirst(str_replace('_', ' ', (string) ($log->aksi ?? 'Tercatat')));
                                @endphp
                                <tr>
                                    <td>{{ $nomor }}</td>
                                    <td style="white-space:nowrap;">
                                        {{ !empty($waktuLog) ? \Illuminate\Support\Carbon::parse($waktuLog)->translatedFormat('d M Y H:i') : '-' }}
                                    </td>
                                    <td>
                                        @if ($labelModulLog !== '')
                                            <span class="operator-badge-modul">{{ $labelModulLog }}</span>
                                        @endif
                                        <span>{{ $log->ringkasan ?? ($log->deskripsi ?? '-') }}</span>
                                    </td>
                                    <td><span class="operator-badge-status">{{ $statusLog }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="operator-empty-cell">
                                        <strong>Belum Ada Aktivitas Tercatat</strong>
                                        <p>Seluruh riwayat penambahan siswa, perubahan GTK, dan penerbitan pengumuman akan
                                            tercatat secara kronologis di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="operator-table-foot">
                    <span>
                        Menampilkan
                        <strong>{{ $aktivitasTerbaru->count() }}</strong>{{ $isPaginator ? ' dari ' . $aktivitasTerbaru->total() : '' }}
                        aktivitas
                    </span>
                    @if ($isPaginator && $aktivitasTerbaru->hasPages())
                        <div>{{ $aktivitasTerbaru->links() }}</div>
                    @endif
                </footer>
            </section>

            <div class="operator-side">
                <section class="operator-card" aria-label="Pengumuman aktif">
                    <header class="operator-card-head">
                        <h2>Pengumuman MI Assaidiyyah</h2>
                    </header>

                    <div class="operator-card-body">
                        @if ($pengumumanAktif->isNotEmpty())
                            <div class="operator-announcement-list">
                                @foreach ($pengumumanAktif as $item)
                                    @php
                                        $itemEditUrl = \Illuminate\Support\Facades\Route::has(
                                            'operator.pengumuman.edit',
                                        )
                                            ? route('operator.pengumuman.edit', $item)
                                            : $pengumumanIndexUrl;
                                        $kategoriItem = $item->kategori?->label ?? ($item->kategori?->nama ?? null);
                                        $tanggalItem = !empty($item->tanggal_terbit)
                                            ? \Illuminate\Support\Carbon::parse(
                                                $item->tanggal_terbit,
                                            )->translatedFormat('d M Y')
                                            : 'Terbit';
                                    @endphp
                                    <a href="{{ $itemEditUrl }}" class="operator-announcement-item">
                                        <strong>{{ $item->judul }}</strong>
                                        <small>{{ $kategoriItem ? $kategoriItem . ' • ' : '' }}{{ $tanggalItem }}</small>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ $pengumumanIndexUrl }}" class="operator-link-more">Kelola Semua Pengumuman</a>
                        @else
                            <div class="operator-empty-box">
                                <span class="operator-empty-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                        <path d="M18 9a4 4 0 0 1 0 6" />
                                    </svg>
                                </span>
                                <strong>Belum Ada Pengumuman Aktif</strong>
                                <p>Pengumuman internal guru maupun siaran terbuka belum dirilis.</p>
                                <a href="{{ $pengumumanCreateUrl }}" class="operator-btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                    <span>Buat Pengumuman Baru</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="operator-card" aria-label="Akses ringkas operasional">
                    <header class="operator-card-head">
                        <h2>Akses Ringkas Operasional</h2>
                    </header>

                    <div class="operator-card-body">
                        <div class="operator-quick-links">
                            <a href="{{ $siswaCreateUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 20v-1a6 6 0 0 1 12 0v1M19 8v6M16 11h6" />
                                </svg>
                                <span>Input Siswa</span>
                            </a>

                            <a href="{{ $pegawaiCreateUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 20v-1a6 6 0 0 1 12 0v1M16 4h5v5M18 10l3-3" />
                                </svg>
                                <span>Input GTK</span>
                            </a>

                            <a href="{{ $waliKelasUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="17" rx="2" />
                                    <circle cx="12" cy="11" r="3" />
                                    <path d="M7 21v-1a5 5 0 0 1 10 0v1M8 2v4M16 2v4" />
                                </svg>
                                <span>Wali Kelas &amp; Rombel</span>
                            </a>

                            <a href="{{ $sekolahUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                    <path d="M9 9v.01M9 13v.01M9 17v.01" />
                                </svg>
                                <span>Profil Sekolah</span>
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
