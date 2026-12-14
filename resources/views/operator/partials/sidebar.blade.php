<aside class="siswa-sidebar" id="operatorSidebar">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg><span>Kembali ke Beranda</span>
    </a>
    <nav class="sidebar-nav" aria-label="Navigasi Operator">
        <a href="{{ url('/operator/dashboard') }}"
            class="sidebar-nav-item {{ request()->is('operator/dashboard') ? 'active' : '' }}"
            @if (request()->is('operator/dashboard')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>Dashboard</a>
        <a href="{{ url('/operator/data-siswa') }}"
            class="sidebar-nav-item {{ request()->is('operator/data-siswa*') ? 'active' : '' }} {{ request()->is('operator/siswa*') ? 'active' : '' }}"
            @if (request()->is('operator/data-siswa*')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="8" r="4" />
                <path d="M3 21v-2a6 6 0 0 1 12 0v2M17 11a4 4 0 1 0 0-8" />
            </svg>Data Siswa</a>
        <a href="{{ url('/operator/data-pegawai') }}"
            class="sidebar-nav-item {{ request()->is('operator/data-pegawai*') ? 'active' : '' }} {{ request()->is('operator/pegawai*') ? 'active' : '' }}"
            @if (request()->is('operator/data-pegawai*') || request()->is('operator/pegawai*')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 3 10 5-10 5L2 8z" />
                <path d="M6 10v6c3 3 9 3 12 0v-6M22 8v7" />
            </svg>Data Pegawai</a>
        <a href="{{ url('/operator/data-sekolah') }}"
            class="sidebar-nav-item {{ request()->is('operator/data-sekolah') ? 'active' : '' }}"
            @if (request()->is('operator/data-sekolah')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m3 10 9-7 9 7" />
                <path d="M5 9v12h14V9M9 21v-8h6v8" />
            </svg>Data Sekolah</a>
        <a href="{{ url('/operator/pengumuman') }}"
            class="sidebar-nav-item {{ request()->is('operator/pengumuman*') ? 'active' : '' }}"
            @if (request()->is('operator/pengumuman*')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
            </svg>Pengumuman</a>
        <a href="{{ route('operator.wali-kelas.index') }}"
            class="sidebar-nav-item {{ request()->routeIs('operator.wali-kelas.*') ? 'active' : '' }}"
            @if (request()->routeIs('operator.wali-kelas.*')) aria-current="page" @endif>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M4 4h16v12H4zm8 12v4m-5 0h10M8 8h8m-8 4h4" />
            </svg>
            Penugasan Wali Kelas
        </a>
        <a href="{{ route('operator.presensi-pegawai.index') }}"
            class="sidebar-nav-item {{ request()->routeIs('operator.presensi-pegawai.*') ? 'active' : '' }}"
            @if (request()->routeIs('operator.presensi-pegawai.*')) aria-current="page" @endif>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <rect x="4" y="5" width="16" height="16" rx="2" />
                <path d="M8 3v4m8-4v4M4 10h16m-12 5 2 2 5-5" />
            </svg>
            Presensi Pegawai
        </a>
        <a href="{{ \Illuminate\Support\Facades\Route::has('operator.pesan-kontak.index') ? route('operator.pesan-kontak.index') : url('/operator/pesan-kontak') }}"
            class="sidebar-nav-item {{ request()->is('operator/pesan-kontak*') || request()->routeIs('operator.pesan-kontak.*') ? 'active' : '' }}"
            @if (request()->is('operator/pesan-kontak*') || request()->routeIs('operator.pesan-kontak.*')) aria-current="page" @endif>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
            </svg>
            Pesan Kontak
        </a>
        <x-sidebar-profil peran="operator" />
    </nav>
    <x-sidebar-account peran="Operator" />

</aside>
