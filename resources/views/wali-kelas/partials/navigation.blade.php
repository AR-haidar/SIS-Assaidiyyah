<nav class="sidebar-nav" aria-label="Navigasi wali kelas">
    <a href="{{ route('wali_kelas.dashboard') }}"
        @class(['sidebar-nav-item', 'active' => request()->routeIs('wali_kelas.dashboard')])
        @if (request()->routeIs('wali_kelas.dashboard')) aria-current="page" @endif>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        Dashboard
    </a>
    <a href="{{ route('wali_kelas.siswa.index') }}"
        @class(['sidebar-nav-item', 'active' => request()->routeIs('wali_kelas.siswa.index')])
        @if (request()->routeIs('wali_kelas.siswa.index')) aria-current="page" @endif>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Data Siswa
    </a>
    <a href="{{ route('wali_kelas.presensi.index') }}"
        @class(['sidebar-nav-item', 'active' => request()->routeIs('wali_kelas.presensi.index')])
        @if (request()->routeIs('wali_kelas.presensi.index')) aria-current="page" @endif>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/>
        </svg>
        Presensi &amp; Absensi
    </a>
    <a href="{{ route('wali_kelas.spp.index') }}"
        @class(['sidebar-nav-item', 'active' => request()->routeIs('wali_kelas.spp.index')])
        @if (request()->routeIs('wali_kelas.spp.index')) aria-current="page" @endif>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><path d="M16 15h2"/>
        </svg>
        Keuangan &amp; Tagihan
    </a>
    <x-sidebar-profil peran="wali_kelas" />
</nav>
