@php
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
    $perpustakaanUrl = \Illuminate\Support\Facades\Route::has('publik.perpustakaan.index')
        ? route('publik.perpustakaan.index')
        : url('/perpustakaan-digital');
@endphp

<aside class="siswa-sidebar" id="siswaSidebar" aria-label="Sidebar navigasi siswa">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <nav class="sidebar-nav" aria-label="Menu siswa">
        <a href="{{ $dashboardUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.dashboard') || request()->is('siswa/dashboard') || request()->is('siswa') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            Dashboard
        </a>

        <a href="{{ $profilUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.profil.*') || request()->is('siswa/data-diri*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <circle cx="12" cy="11" r="2" />
                <path d="M8.5 15a4 4 0 0 1 7 0" />
            </svg>
            Data Diri
        </a>

        <a href="{{ $absensiUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.absensi.*') || request()->is('siswa/absensi*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
            Absensi
        </a>

        <a href="{{ $tagihanUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.tagihan.*') || request()->is('siswa/tagihan-spp*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <line x1="2" y1="10" x2="22" y2="10" />
            </svg>
            Tagihan
        </a>

        <a href="{{ $perpustakaanUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('publik.perpustakaan.*') || request()->is('perpustakaan-digital*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
            </svg>
            Perpustakaan Digital
        </a>
    </nav>

    <div class="sidebar-footer">
        <x-portal-sidebar-logout dialog="konfirmasi-keluar-siswa" />
    </div>
</aside>
