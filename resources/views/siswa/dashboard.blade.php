@php
    $siswa = $siswa ?? null;
    $namaLengkap = $siswa->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa');
    $nis = $siswa->nis ?? null;
    $nisn = $siswa->nisn ?? '-';
    $nisNisnLabel = $nis ? "{$nis} / {$nisn}" : $nisn;

    $rombelAktif = $siswa?->keanggotaanRombel?->first()?->rombel;
    $kelasNama = $kelasNama ?? ($rombelAktif->nama ?? 'Kelas -');
    $waliKelasNama = $waliKelasNama ?? ($rombelAktif?->waliKelas?->nama_lengkap ?? '—');
    $tahunAjaranLabel = $tahunAjaranLabel ?? ($rombelAktif?->tahunAjaran?->nama ?? '—');
    $semesterLabel = $semesterLabel ?? 'Semester Ganjil';
    $statusAkademik = $statusAkademik ?? ($siswa?->statusKesiswaan?->nama ?? 'Siswa Aktif');
    $pasfotoUrl = $pasfotoUrl ?? ($siswa->pasfoto_url ?? null);

    $ringkasanPresensi = $ringkasanPresensi ?? [];
    $persenHadir = $ringkasanPresensi['persentase'] ?? null;
    $progressWidth = min(100, max(0, (float) ($persenHadir ?? 0)));

    $ringkasanTagihan = $ringkasanTagihan ?? [];
    $jumlahTagihanBelumLunas = (int) ($ringkasanTagihan['jumlah_belum_lunas'] ?? 0);

    $daftarPengumuman = $daftarPengumuman ?? collect();
    $statistikPengumuman = $statistikPengumuman ?? [
        'total' => $daftarPengumuman->count(),
        'active' => $daftarPengumuman->count(),
        'finance' => 0,
        'archive' => 0,
    ];

    $dashboardUrl = \Illuminate\Support\Facades\Route::has('siswa.dashboard')
        ? route('siswa.dashboard')
        : url('/siswa/dashboard');
    $profilUrl = \Illuminate\Support\Facades\Route::has('siswa.profil.show')
        ? route('siswa.profil.show')
        : url('/siswa/data-diri');
    $absensiUrl = \Illuminate\Support\Facades\Route::has('siswa.absensi.index')
        ? route('siswa.absensi.index')
        : url('/siswa/absensi');
    $tagihanUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.index')
        ? route('siswa.tagihan.index')
        : url('/siswa/tagihan-spp');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa — SIS MI Assa'idiyyah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/keuangan/revisi.css', 'resources/js/app.js', 'resources/js/frontend-demo.js'])
</head>

<body class="siswa-page">

    <header class="siswa-topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle-btn" id="sidebarToggle" title="Buka/Tutup Sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>

            <a href="{{ url('/') }}" class="topbar-brand-wrap">
                <div class="topbar-logo-slot" title="Logo MI Assa'idiyyah">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                    </svg>
                </div>
                <div class="topbar-brand-text">
                    <span class="topbar-school-name">MI Assaidiyyah</span>
                    <span class="topbar-system-name">Sistem Informasi Madrasah</span>
                </div>
            </a>
        </div>

        <div class="topbar-right">
            <div class="topbar-semester-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
                <span>Tahun Ajaran</span>
                <span class="semester-badge">{{ $semesterLabel }}</span>
            </div>

            <div class="topbar-divider"></div>

            <div class="topbar-user-info">
                <span class="topbar-user-role">Siswa</span>
                <span class="topbar-user-nip">NISN. {{ $nisn }}</span>
            </div>

            <a class="student-bell" href="{{ $tagihanUrl }}" aria-label="Notifikasi tagihan">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M10 21h4" />
                </svg>
                <b data-bill-count>{{ $jumlahTagihanBelumLunas }}</b>
            </a>
            <div class="topbar-avatar-box" title="Profil Saya">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                </svg>
            </div>
        </div>
    </header>

    <div class="siswa-layout">

        <aside class="siswa-sidebar" id="siswaSidebar">
            <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                    <path d="M20 12H9" />
                    <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            <nav class="sidebar-nav">
                <a href="{{ $dashboardUrl }}" class="sidebar-nav-item active">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <rect x="14" y="14" width="7" height="7" rx="1" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ $profilUrl }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <circle cx="12" cy="11" r="2" />
                        <path d="M8.5 15a4 4 0 0 1 7 0" />
                    </svg>
                    Data Diri
                </a>

                <a href="{{ $absensiUrl }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    Absensi
                </a>

                <a href="{{ $tagihanUrl }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <line x1="2" y1="10" x2="22" y2="10" />
                    </svg>
                    Tagihan
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="sidebar-user-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                        </svg>
                    </div>
                    <div>
                        <div class="sidebar-user-name">{{ $namaLengkap }}</div>
                        <div class="sidebar-user-meta">{{ $kelasNama }} &bull; {{ $nisn }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0"
                        onsubmit="return confirm('Yakin ingin keluar dari sistem?')">
                        @csrf
                        <button type="submit" title="Keluar dari sistem" aria-label="Keluar"
                            class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-current opacity-65 transition-all duration-150 hover:bg-red-500/15 hover:text-red-500 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" class="h-4 w-4"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="siswa-main">

            <div class="dashboard-header">
                <div class="dashboard-header-left">
                    <h1>Dashboard Siswa</h1>
                    <p>Informasi akademik, presensi harian, dan administrasi kewajiban siswa</p>
                </div>
                <div class="dashboard-header-right">
                    <div class="identity-card-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <circle cx="12" cy="11" r="2" />
                            <path d="M8.5 15a4 4 0 0 1 7 0" />
                        </svg>
                        <div>
                            <span class="identity-card-label">Kartu Identitas Digital</span>
                            <span class="identity-card-value">{{ $statusAkademik }}</span>
                        </div>
                    </div>
                    <a href="{{ $dashboardUrl }}" class="btn-refresh-icon" title="Segarkan Data">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                            <path d="M21 3v5h-5" />
                            <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                            <path d="M8 16H3v5" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="card-identitas">
                <div class="card-section-header">
                    <div>
                        <div class="card-section-title">Identitas Siswa</div>
                        <div class="card-section-sub">Data primer terdaftar pada database pokok madrasah</div>
                    </div>
                </div>
                <div class="card-identitas-body">

                    <div class="pasfoto-box">
                        <div class="pasfoto-frame">
                            @if (!empty($pasfotoUrl))
                                <img src="{{ $pasfotoUrl }}" alt="Pasfoto {{ $namaLengkap }}">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                                </svg>
                                <span class="pasfoto-label">PASFOTO</span>
                            @endif
                        </div>
                        <span class="pasfoto-format">Format 3×4</span>
                    </div>

                    <div class="identitas-data-grid">
                        <div class="identitas-field">
                            <div class="field-key">Nama Lengkap</div>
                            <div class="field-value">{{ $namaLengkap }}</div>
                        </div>
                        <div class="identitas-field">
                            <div class="field-key">NIS / NISN</div>
                            <div class="field-value">{{ $nisNisnLabel }}</div>
                        </div>
                        <div class="identitas-field">
                            <div class="field-key">Kelas &amp; Rombel</div>
                            <div class="field-value">{{ $kelasNama }}</div>
                        </div>
                        <div class="identitas-field">
                            <div class="field-key">Wali Kelas</div>
                            <div class="field-value">{{ $waliKelasNama }}</div>
                        </div>
                        <div class="identitas-field">
                            <div class="field-key">Tahun Ajaran</div>
                            <div class="field-value">{{ $tahunAjaranLabel }}</div>
                        </div>
                        <div class="identitas-field">
                            <div class="field-key">Status Akademik</div>
                            <div class="field-value">{{ $statusAkademik }}</div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="dashboard-two-col">

                <div class="card-presensi">
                    <div class="card-section-header">
                        <div>
                            <div class="card-section-title">Ringkasan Presensi</div>
                            <div class="card-section-sub">Semester Berjalan (Aktif)</div>
                        </div>
                    </div>

                    <div class="presensi-stats-row">
                        <div class="presensi-stat-item hadir">
                            <span class="presensi-stat-label">Hadir</span>
                            <span class="presensi-stat-value">{{ $ringkasanPresensi['hadir'] ?? '—' }}</span>
                        </div>
                        <div class="presensi-stat-item izin">
                            <span class="presensi-stat-label">Izin</span>
                            <span class="presensi-stat-value">{{ $ringkasanPresensi['izin'] ?? '—' }}</span>
                        </div>
                        <div class="presensi-stat-item sakit">
                            <span class="presensi-stat-label">Sakit</span>
                            <span class="presensi-stat-value">{{ $ringkasanPresensi['sakit'] ?? '—' }}</span>
                        </div>
                        <div class="presensi-stat-item alpa">
                            <span class="presensi-stat-label">ALPA</span>
                            <span class="presensi-stat-value">{{ $ringkasanPresensi['alpa'] ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="presensi-progress-box">
                        <div class="progress-header">
                            <span class="progress-title">Tingkat Kehadiran Kumulatif</span>
                            <span
                                class="progress-percent">{{ $persenHadir !== null ? number_format((float) $persenHadir, 1) . '%' : '—%' }}</span>
                        </div>
                        <div class="progress-bar-track">
                            <div class="progress-bar-fill" style="width: {{ $progressWidth }}%;"></div>
                        </div>
                        <div class="progress-footer">
                            <span>Target madrasah: min. 85%</span>
                            <span>Total: {{ $ringkasanPresensi['hari_efektif'] ?? '—' }} Hari Efektif</span>
                        </div>
                        <div class="progress-divider"></div>
                        <div class="presensi-info-row">
                            <div class="presensi-info-note">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="16" x2="12" y2="12" />
                                    <line x1="12" y1="8" x2="12.01" y2="8" />
                                </svg>
                                Data presensi diperbarui setiap jam operasional berakhir
                            </div>
                            <a href="{{ $absensiUrl }}" class="presensi-detail-link">Lihat Rincian Harian</a>
                        </div>
                    </div>
                </div>

                <div class="card-spp">
                    <div class="frontend-bill-alert" data-dashboard-bills
                        @if ($jumlahTagihanBelumLunas === 0) hidden @endif>
                        🔔 Ada {{ $jumlahTagihanBelumLunas > 0 ? $jumlahTagihanBelumLunas : '' }} tagihan yang belum
                        dibayar. <a href="{{ $tagihanUrl }}">Lihat detail tagihan</a>
                    </div>
                    <div class="card-section-header">
                        <div>
                            <div class="card-section-title">Status Tagihan Infaq &amp; Lainnya</div>
                        </div>
                    </div>
                    <div class="spp-body">
                        <div class="spp-field-group">
                            <span class="spp-field-key">Status Pembayaran Bulan Ini</span>
                            <span class="spp-field-value">{{ $ringkasanTagihan['status_bulan_ini'] ?? '—' }}</span>
                        </div>
                        <div class="spp-row-two">
                            <div class="spp-field-group">
                                <span class="spp-field-key">Nominal Tagihan</span>
                                <span
                                    class="spp-field-value big">{{ isset($ringkasanTagihan['nominal']) ? 'Rp ' . number_format((float) $ringkasanTagihan['nominal'], 0, ',', '.') : 'Rp —' }}</span>
                            </div>
                            <div class="spp-field-group">
                                <span class="spp-field-key">Batas Waktu Jatuh Tempo</span>
                                <span class="spp-field-value">{{ $ringkasanTagihan['jatuh_tempo'] ?? '—' }}</span>
                            </div>
                        </div>
                        <div class="spp-divider"></div>
                        <div class="spp-field-group">
                            <span class="spp-field-key">Kode Pembayaran Siswa</span>
                            <span class="spp-field-value">{{ $ringkasanTagihan['kode_pembayaran'] ?? $nisn }}</span>
                        </div>
                    </div>
                    <div class="spp-actions">
                        <a href="{{ $tagihanUrl }}" class="btn-spp btn-spp-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                            Rincian Tagihan
                        </a>
                        <a href="{{ $tagihanUrl }}" class="btn-spp btn-spp-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            Riwayat Setoran
                        </a>
                    </div>
                </div>

            </div>

            <div class="card-pengumuman">
                <div class="pengumuman-header">
                    <div class="pengumuman-icon-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M22 8.01V16a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h1" />
                            <path d="m22 8-10 5L2 8" />
                            <path d="M6 4h12a2 2 0 0 1 2 2v.5" />
                        </svg>
                    </div>
                    <div class="pengumuman-header-text">
                        <h3>Pengumuman Madrasah</h3>
                        <p>Warta akademik dan agenda kesiswaan resmi</p>
                    </div>
                    <span class="pengumuman-badge">Papan Informasi</span>
                </div>

                @include('shared.announcement-controls', [
                    'announcementStats' => [
                        [
                            'key' => 'total',
                            'label' => 'Total Pengumuman',
                            'value' => $statistikPengumuman['total'] ?? 0,
                        ],
                        [
                            'key' => 'active',
                            'label' => 'Pengumuman Aktif',
                            'value' => $statistikPengumuman['active'] ?? 0,
                        ],
                        [
                            'key' => 'finance',
                            'label' => 'Informasi Keuangan',
                            'value' => $statistikPengumuman['finance'] ?? 0,
                        ],
                        [
                            'key' => 'archive',
                            'label' => 'Arsip Pengumuman',
                            'value' => $statistikPengumuman['archive'] ?? 0,
                        ],
                    ],
                    'announcementTabs' => [
                        [
                            'value' => 'all',
                            'label' => 'Semua Warta',
                            'count' => $statistikPengumuman['total'] ?? 0,
                        ],
                        [
                            'value' => 'academic',
                            'label' => 'Akademik',
                            'count' => $statistikPengumuman['academic'] ?? 0,
                        ],
                        [
                            'value' => 'student',
                            'label' => 'Kesiswaan',
                            'count' => $statistikPengumuman['student'] ?? 0,
                        ],
                        [
                            'value' => 'finance',
                            'label' => 'Keuangan',
                            'count' => $statistikPengumuman['finance'] ?? 0,
                        ],
                    ],
                    'announcementCategories' => ['Akademik', 'Kesiswaan', 'Keuangan', 'Informasi Umum'],
                    'announcementSearch' => 'Cari pengumuman madrasah',
                ])

                <div class="student-finance-announcements" data-finance-announcements>
                    @foreach ($daftarPengumuman as $item)
                        <article class="shared-announcement-item">
                            <div>
                                <small>{{ $item->kategori?->nama ?? ($item->kategori_nama ?? 'Informasi Umum') }}
                                    &bull;
                                    {{ !empty($item->tanggal_terbit) ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') : '-' }}</small>
                                <h4>{{ $item->judul }}</h4>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) ($item->isi ?? '')), 180) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pengumuman-empty shared-announcement-empty"
                    @if ($daftarPengumuman->isNotEmpty()) hidden @endif>
                    <div class="empty-icon-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                    </div>
                    <h4 class="empty-title">Belum Ada Pengumuman Diterbitkan</h4>
                    <p class="empty-desc">
                        Pengumuman resmi dari madrasah akan ditampilkan di sini. Silakan periksa kembali secara berkala
                        untuk pembaruan agenda.
                    </p>
                    <div class="empty-time-note">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        Terakhir diperiksa: {{ now()->translatedFormat('d M Y') }}
                    </div>
                </div>

                <div class="pengumuman-footer">
                    <span class="arsip-label">Arsip pengumuman semester lalu</span>
                    <a href="{{ $dashboardUrl }}?status=arsip" class="arsip-link">
                        Buka Arsip Dokumen
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('siswaSidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
            });
        }
    </script>

</body>

</html>
