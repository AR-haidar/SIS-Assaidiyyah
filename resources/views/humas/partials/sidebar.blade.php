<aside class="siswa-sidebar" id="humasSidebar" aria-label="Sidebar navigasi Humas">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <span aria-hidden="true">←</span>
        <span>Kembali ke Beranda</span>
    </a>
    <nav class="sidebar-nav" aria-label="Navigasi Humas">
        <p class="humas-nav-label">Menu Utama</p>
        <a href="{{ url('/humas/dashboard') }}"
            class="sidebar-nav-item {{ request()->is('humas', 'humas/dashboard') ? 'active' : '' }}"
            @if (request()->is('humas', 'humas/dashboard')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
            </svg>
            Dashboard
        </a>
        <p class="humas-nav-label">Pengelolaan Landing Page</p>
        <a href="{{ url('/humas/beranda') }}"
            class="sidebar-nav-item {{ request()->is('humas/beranda') ? 'active' : '' }}"
            @if (request()->is('humas/beranda')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
            </svg>
            Beranda
        </a>
        <a href="{{ route('humas.profil-sekolah.edit') }}" @class(['sidebar-nav-item', 'active' => request()->routeIs('humas.profil-sekolah.edit')])
            @if (request()->routeIs('humas.profil-sekolah.edit')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M9 13h.01M9 17h.01M15 9h.01M15 13h.01M15 17h.01" />
            </svg>
            Profil &amp; Visi Misi
        </a>
        <a href="{{ url('/humas/program') }}"
            class="sidebar-nav-item {{ request()->is('humas/program', 'humas/program/*') ? 'active' : '' }}"
            @if (request()->is('humas/program', 'humas/program/*')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m12 3 10 6-10 6L2 9zM6 12v5c3 3 9 3 12 0v-5M22 9v6" />
            </svg>
            Program &amp; Ekstrakurikuler
        </a>
        <a href="{{ url('/humas/guru') }}" class="sidebar-nav-item {{ request()->is('humas/guru') ? 'active' : '' }}"
            @if (request()->is('humas/guru')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M20 8v6M23 11h-6" />
            </svg>
            Profil Guru
        </a>
        <a href="{{ url('/humas/prestasi') }}"
            class="sidebar-nav-item {{ request()->is('humas/prestasi') ? 'active' : '' }}"
            @if (request()->is('humas/prestasi')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-7v7M7 4h10v5a5 5 0 0 1-10 0V4Zm0 2H4v1a4 4 0 0 0 3.4 4M17 6h3v1a4 4 0 0 1-3.4 4" />
            </svg>
            Prestasi Siswa
        </a>
        <a href="{{ url('/humas/kontak') }}"
            class="sidebar-nav-item {{ request()->is('humas/kontak') ? 'active' : '' }}"
            @if (request()->is('humas/kontak')) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01" />
            </svg>
            Kontak
        </a>
        <x-sidebar-profil peran="humas" />
    </nav>
    <div class="sidebar-footer">
        @if (\Illuminate\Support\Facades\Route::has('logout'))
            <form action="{{ route('logout') }}" method="POST" data-confirm-dialog="konfirmasi-keluar-humas">
                @csrf
                <button type="submit" class="action-button action-button--quiet humas-logout-button" style="width: 100%;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        @endif
    </div>
</aside>
