@php
    $waliNama = $waliNama ?? auth()->user()?->nama ?? 'Wali Kelas';
    $waliNip = $waliNip ?? ($pegawai->nip ?? $pegawai->nuptk ?? '-');
    $rombelLabel = $rombelLabel ?? ($rombel->nama ?? '-');
    $tahunAjaranLabel = $tahunAjaranLabel ?? ($tahunAjaran->nama ?? '-');
    $semesterLabel = $semesterLabel ?? ($semester->nama ?? 'Semester Ganjil');

    $statistik = $statistik ?? [];
    $daftarPengumuman = $daftarPengumuman ?? collect();
    $statistikPengumuman = $statistikPengumuman ?? [
        'total' => $daftarPengumuman->count(),
        'active' => $daftarPengumuman->count(),
        'class' => 0,
        'archive' => 0,
    ];

    $dataSiswaUrl = route('wali_kelas.siswa.index');
    $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
        ? route('wali_kelas.presensi.index')
        : url('/wali-kelas/presensi-absensi');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Wali Kelas - SIS MI Assa'idiyyah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/js/app.js'])
</head>
<body class="siswa-page wali-page">
    @include('wali-kelas.partials.topbar')

    <div class="siswa-layout">
        <aside class="siswa-sidebar" id="waliSidebar">
            <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"/><path d="M20 12H9"/><path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            @include('wali-kelas.partials.navigation')
            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="sidebar-user-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="sidebar-user-name truncate">{{ $waliNama }}</div>
                        <div class="sidebar-user-meta truncate">{{ $rombelLabel !== '-' ? $rombelLabel : 'Kelas -' }}</div>
                    </div>
                    <x-sidebar-logout />
                </div>
            </div>
        </aside>

        <main class="siswa-main wali-main">
            <header class="wali-page-heading">
                <h1>Dashboard Wali Kelas</h1>
                <p>Pengelolaan presensi, rekapitulasi akademik, dan aktivitas kelas binaan</p>
            </header>

            <section class="wali-class-summary" aria-label="Identitas wali kelas">
                <div class="wali-class-title">
                    <span>IDENTITAS WALI KELAS</span>
                    <h2>Ringkasan Kelas Binaan</h2>
                </div>
                <div class="wali-class-meta">
                    <span>Kelas: <strong>{{ $rombelLabel }}</strong></span>
                    <span>Tahun Pelajaran: <strong>{{ $tahunAjaranLabel }}</strong></span>
                    <span>Semester: <strong>{{ $semesterLabel }}</strong></span>
                </div>
            </section>

            <section class="wali-stat-grid" aria-label="Ringkasan siswa dan kehadiran">
                <article class="wali-stat-card"><h2>Total Siswa Terdaftar</h2><p>{{ $statistik['total_siswa'] ?? $statistik['jumlah_siswa'] ?? '-' }}</p></article>
                <article class="wali-stat-card"><h2>Hadir Hari Ini</h2><p>{{ $statistik['hadir_hari_ini'] ?? '-' }}</p></article>
                <article class="wali-stat-card"><h2>Izin / Sakit</h2><p>{{ $statistik['izin_sakit'] ?? '-' }}</p></article>
                <article class="wali-stat-card"><h2>Tanpa Keterangan</h2><p>{{ $statistik['alpa'] ?? '-' }}</p></article>
            </section>

            <section class="dashboard-announcement-panel" data-announcement-panel aria-labelledby="waliAnnouncementsTitle">
                <h2 id="waliAnnouncementsTitle">Pengumuman Madrasah</h2>
                @include('shared.dashboard-announcement-controls', ['announcements' => $daftarPengumuman])
                <p class="p-4 text-sm text-slate-600" data-announcement-no-match role="status" hidden>Tidak ada pengumuman yang cocok dengan filter.</p>

                @if ($daftarPengumuman->isNotEmpty())
                    <div class="shared-announcement-list">
                        @foreach ($daftarPengumuman as $item)
                            <article class="shared-announcement-item" data-announcement-card="{{ $item->kategori?->label ?? $item->kategori?->nama ?? $item->kategori_nama ?? 'Informasi Umum' }}">
                                <div>
                                    <small>{{ $item->kategori?->nama ?? $item->kategori_nama ?? 'Informasi Umum' }} &bull; {{ !empty($item->tanggal_terbit) ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') : '-' }}</small>
                                    <h3>{{ $item->judul }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) ($item->isi ?? '')), 180) }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="shared-announcement-empty" @if ($daftarPengumuman->isNotEmpty()) hidden @endif>
                    <span class="shared-announcement-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z"/><path d="M18 9a4 4 0 0 1 0 6"/></svg></span>
                    <strong>Belum Ada Pengumuman Diterbitkan</strong>
                    <p>Pengumuman resmi untuk siswa dan wali kelas akan ditampilkan di sini jika tersedia.</p>
                </div>
            </section>

            <section class="wali-students-card" aria-labelledby="waliStudentsTitle">
                <div class="wali-table-toolbar">
                    <div class="wali-table-heading">
                        <h2 id="waliStudentsTitle">Daftar Siswa Kelas Binaan</h2>
                        <p>Kelola rekap administratif, nilai, dan rekam presensi peserta didik</p>
                    </div>
                    <form method="GET" action="{{ $dataSiswaUrl }}" class="wali-search-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                        </svg>
                        <input type="search" name="search" value="{{ request('search', '') }}" placeholder="Cari siswa atau NISN..." aria-label="Cari siswa atau NISN">
                        <button type="submit" class="action-button">Cari</button>
                    </form>
                    <a class="wali-export-button" href="{{ $presensiUrl }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Lihat Rekap Presensi
                    </a>
                </div>

                @isset($daftarSiswa)
                <div class="wali-table-scroll">
                    <table class="wali-students-table">
                        <thead>
                            <tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>Jenis Kelamin</th><th>Kehadiran (%)</th><th>Status Tagihan</th></tr>
                        </thead>
                        <tbody>
                                @forelse ($daftarSiswa as $index => $siswa)
                                    @php
                                        $nomor = method_exists($daftarSiswa, 'firstItem')
                                            ? ($daftarSiswa->firstItem() + $index)
                                            : ($index + 1);
                                        $persenHadirSiswa = $siswa->persentase_kehadiran ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $nomor }}</td>
                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                        <td>{{ $siswa->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $siswa->jenis_kelamin?->label() ?? '-' }}</td>
                                        <td>{{ $persenHadirSiswa !== null ? number_format((float) $persenHadirSiswa, 1) . ' %' : '- %' }}</td>
                                        <td>{{ $siswa->status_tagihan ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">Belum ada data siswa pada kelas binaan.</td>
                                    </tr>
                                @endforelse
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                        <p class="text-sm text-slate-600">Cari siswa di atas atau buka daftar lengkap kelas binaan.</p>
                        <a class="action-button action-button--primary" href="{{ $dataSiswaUrl }}">Lihat Daftar Siswa</a>
                    </div>
                @endisset
            </section>
        </main>
    </div>

    <script>
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('waliSidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
            });
        }
    </script>
<x-page-feedback />
</body>
</html>
