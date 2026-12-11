@php
    $user = auth()->user();
    $namaTampil = $user?->nama_tampil ?? ($user?->nama_lengkap ?? 'Humas');
    $inisial = mb_strtoupper(mb_substr(trim((string) $namaTampil), 0, 1));
@endphp

<header class="siswa-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" title="Buka/Tutup Sidebar"
            aria-label="Buka atau tutup sidebar" aria-controls="humasSidebar">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
        </button>
        <a href="{{ url('/') }}" class="topbar-brand-wrap">
            <div class="topbar-logo-slot" title="Logo MI Assa'idiyyah">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="m2 10 10-5 10 5-10 5z" />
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
        <div class="humas-user-dropdown" id="humasUserDropdown">
            <button type="button" class="humas-user-trigger" id="humasUserMenuBtn" aria-haspopup="menu"
                aria-expanded="false" aria-controls="humasUserMenu" title="{{ $namaTampil }}">
                <span class="topbar-user-info">
                    <span class="topbar-user-role">Humas</span>
                    <span class="topbar-user-nip">Pengelolaan Landing Page</span>
                </span>
                <span class="topbar-avatar-box humas-avatar-plain" aria-hidden="true">
                    {{ $inisial !== '' ? $inisial : 'H' }}
                </span>
                <svg class="humas-caret-icon" xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div class="humas-user-menu" id="humasUserMenu" role="menu" aria-labelledby="humasUserMenuBtn">
                <div class="humas-user-menu-header">
                    <strong>{{ $namaTampil }}</strong>
                    <span>Humas &bull; MI Assaidiyyah</span>
                </div>
                <div class="humas-user-menu-divider"></div>
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST"
                        onsubmit="return confirm('Yakin ingin keluar dari sistem?')">
                        @csrf
                        <button type="submit" class="humas-logout-item" role="menuitem">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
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
        </div>
    </div>
</header>
