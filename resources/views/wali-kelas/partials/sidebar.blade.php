@php
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard')
        ? route('wali_kelas.dashboard')
        : url('/wali-kelas');
    $dataSiswaUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
        ? route('wali_kelas.siswa.index')
        : url('/wali-kelas/data-siswa');
    $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
        ? route('wali_kelas.presensi.index')
        : url('/wali-kelas/presensi-absensi');
    $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.spp.index')
        ? route('wali_kelas.spp.index')
        : (\Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
            ? route('wali_kelas.keuangan.index')
            : url('/wali-kelas/keuangan-spp'));

    $isDashboard =
        request()->routeIs('wali_kelas.dashboard') ||
        request()->is('wali-kelas') ||
        request()->is('wali-kelas/dashboard');
    $isSiswa =
        request()->routeIs('wali_kelas.siswa.*') ||
        request()->routeIs('wali_kelas.data_siswa.*') ||
        request()->is('wali-kelas/data-siswa*');
    $isPresensi =
        request()->routeIs('wali_kelas.presensi.*') ||
        request()->routeIs('wali_kelas.presensi-absensi.*') ||
        request()->is('wali-kelas/presensi*');
    $isKeuangan =
        request()->routeIs('wali_kelas.spp.*') ||
        request()->routeIs('wali_kelas.keuangan.*') ||
        request()->is('wali-kelas/keuangan-spp*');
@endphp

<aside class="siswa-sidebar" id="waliSidebar">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <nav class="sidebar-nav" aria-label="Navigasi Wali Kelas">
        <a href="{{ $dashboardUrl }}" class="sidebar-nav-item {{ $isDashboard ? 'active' : '' }}"
            @if ($isDashboard) aria-current="page" @endif>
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

        <a href="{{ $dataSiswaUrl }}" class="sidebar-nav-item {{ $isSiswa ? 'active' : '' }}"
            @if ($isSiswa) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="9" cy="8" r="4" />
                <path d="M3 21v-2a6 6 0 0 1 12 0v2M17 11a4 4 0 1 0 0-8" />
            </svg>
            Data Siswa
        </a>

        <a href="{{ $presensiUrl }}" class="sidebar-nav-item {{ $isPresensi ? 'active' : '' }}"
            @if ($isPresensi) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
                <path d="m9 16 2 2 4-4" />
            </svg>
            Presensi &amp; Absensi
        </a>

        <a href="{{ $keuanganUrl }}" class="sidebar-nav-item {{ $isKeuangan ? 'active' : '' }}"
            @if ($isKeuangan) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <line x1="2" y1="10" x2="22" y2="10" />
                <path d="M16 15h2" />
            </svg>
            Keuangan &amp; Tagihan
        </a>

        <x-sidebar-profil peran="wali_kelas" />
    </nav>

    <div class="sidebar-footer wali-logout">
        <x-sidebar-logout-button />
    </div>
</aside>
