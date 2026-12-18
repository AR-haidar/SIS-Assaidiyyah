<aside class="siswa-sidebar" id="perpustakaanSidebar">

    <a href="{{ url('/') }}" class="sidebar-home-link"
        aria-label="Kembali ke beranda">

        <svg xmlns="http://www.w3.org/2000/svg"
            width="18" height="18" viewBox="0 0 24 24"
            fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">

            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg>

        <span>Kembali ke Beranda</span>
    </a>

    <nav class="sidebar-nav" aria-label="Navigasi Perpustakaan">
        <a href="{{ route('pustakawan.dashboard') }}"
            class="sidebar-nav-item {{ request()->routeIs('pustakawan.dashboard') ? 'active' : '' }}"
            @if (request()->routeIs('pustakawan.dashboard')) aria-current="page" @endif><svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>Dashboard</a>
        <a href="{{ route('pustakawan.data-buku.index') }}"
            class="sidebar-nav-item {{ request()->routeIs('pustakawan.data-buku.*') ? 'active' : '' }}"
            @if (request()->routeIs('pustakawan.data-buku.*')) aria-current="page" @endif>
            <x-perpustakaan.icon name="book-open" size="18" />Data Buku</a>
        <a href="{{ route('pustakawan.kategori-buku.index') }}"
            class="sidebar-nav-item {{ request()->routeIs('pustakawan.kategori-buku.*') ? 'active' : '' }}"
            @if (request()->routeIs('pustakawan.kategori-buku.*')) aria-current="page" @endif>
            <x-perpustakaan.icon name="category" size="18" />Kategori Buku</a>

        <x-sidebar-profil peran="pustakawan" />
    </nav>
    <div class="sidebar-footer">
        <x-portal-sidebar-logout dialog="konfirmasi-keluar-pustakawan" />
    </div>
</aside>
<x-confirmation-dialog
    id="konfirmasi-keluar-pustakawan"
    title="Keluar dari sistem?"
    message="Anda akan kembali ke halaman masuk."
    confirm-label="Keluar"
    cancel-label="Tetap di Sini"
    tone="danger"
    icon="logout"
/>
