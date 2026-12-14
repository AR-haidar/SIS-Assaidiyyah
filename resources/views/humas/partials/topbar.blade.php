@php
    $user = auth()->user();
    $namaTampil = $user?->nama_tampil ?? ($user?->nama_lengkap ?? 'Humas');
    $inisial = mb_strtoupper(mb_substr(trim((string) $namaTampil), 0, 1));
@endphp

<header class="siswa-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" title="Buka menu humas"
            aria-label="Buka menu humas" aria-controls="humasSidebar" aria-expanded="false">
            <span class="humas-menu-open"><x-landing-icon name="menu" :size="20" /></span>
            <span class="humas-menu-close"><x-landing-icon name="close" :size="20" /></span>
        </button>

        <a href="{{ url('/') }}" class="topbar-brand-wrap" aria-label="Beranda MI Assaidiyyah">
            <div class="topbar-logo-slot" title="Logo MI Assa'idiyyah">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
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
        <div class="topbar-user-info">
            <span class="topbar-user-role" title="{{ $namaTampil }}">{{ $namaTampil }}</span>
            <span class="topbar-user-nip">Humas</span>
        </div>
        <div class="topbar-avatar-box" title="Profil Humas" aria-hidden="true">
            <span>{{ $inisial !== '' ? $inisial : 'H' }}</span>
        </div>
    </div>
</header>
