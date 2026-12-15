<aside class="siswa-sidebar" id="perpustakaanSidebar">
    <button type="button" class="sidebar-toggle-btn action-button action-button--quiet" id="sidebarToggle"
        aria-controls="perpustakaanSidebarMenu" aria-label="Menu perpustakaan" aria-expanded="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M3 6h18M3 12h18M3 18h18" />
        </svg>
    </button>
    <div id="perpustakaanSidebarMenu" class="perpustakaan-sidebar-menu">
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
    <a href="{{ url('/') }}" class="sidebar-home-link action-button action-button--quiet"><svg
            xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg><span>Kembali ke Beranda</span></a>
    <div class="sidebar-footer space-y-3">
        <div class="sidebar-user-card flex items-center gap-3">
            <div class="sidebar-user-avatar shrink-0">
                {{ mb_strtoupper(mb_substr(auth()->user()?->nama_tampil ?? 'O', 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <div class="sidebar-user-name truncate">
                    {{ auth()->user()?->nama_tampil ?? 'Operator' }}
                </div>
                <div class="sidebar-user-meta truncate">MI Assaidiyyah</div>
            </div>
        </div>
        <x-portal-sidebar-logout dialog="konfirmasi-keluar-pustakawan" />
    </div>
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
