<header class="siswa-topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle-btn" id="sidebarToggle" title="Buka/Tutup Sidebar"
            aria-label="Buka atau tutup sidebar">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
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
        <div class="topbar-semester-box">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
            </svg>
            <span>Tahun Ajaran</span><span class="semester-badge">{{ $tahunAjaranAktif ?? '2026/2027' }}</span>
        </div>
        <div class="topbar-divider"></div>
        @php
            $pengguna = auth()->user();
            $pegawaiAktif = $pegawai ?? $pengguna?->pegawai;
            $identitasPegawai = filled($pegawaiAktif?->nip)
                ? 'NIP ' . $pegawaiAktif->nip
                : (filled($pegawaiAktif?->nuptk) ? 'NUPTK ' . $pegawaiAktif->nuptk : '');
        @endphp
        <div class="topbar-user-info">
            <span class="topbar-user-role">{{ $pengguna?->nama_tampil ?? 'Operator' }}</span>
            <span class="topbar-user-nip">Operator{{ $identitasPegawai !== '' ? ' · ' . $identitasPegawai : '' }}</span>
        </div>
        <div class="topbar-avatar-box" title="Profil Operator">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
            </svg>
        </div>
    </div>
</header>
