@php
    $keuangan = auth()->user();
    $namaKeuangan = $keuangan?->nama_tampil ?? ($keuangan?->nama_lengkap ?? ($keuangan?->nama ?? 'Keuangan'));
    $nipKeuangan = $keuangan?->pegawai?->nip;
    $tahunAjaranKeuangan = \App\Models\TahunAjaran::query()->aktif()->latest('tanggal_mulai')->value('kode');
@endphp

<header class="siswa-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" title="Buka menu keuangan"
            aria-label="Buka menu keuangan" aria-controls="keuanganSidebar" aria-expanded="false">
            <span class="keuangan-menu-open"><x-landing-icon name="menu" :size="20" /></span>
            <span class="keuangan-menu-close"><x-landing-icon name="close" :size="20" /></span>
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
        <div class="topbar-semester-box">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                <path d="M6 12v5c3 3 9 3 12 0v-5" />
            </svg>
            <span class="topbar-semester-label">Tahun Ajaran</span>
            <span class="semester-badge">{{ $tahunAjaranKeuangan ?? '—' }}</span>
        </div>

        <div class="topbar-divider"></div>

        <div class="topbar-user-info">
            <span class="topbar-user-role" title="{{ $namaKeuangan }}">{{ $namaKeuangan }}</span>
            <span class="topbar-user-nip" title="{{ $nipKeuangan ? 'NIP ' . $nipKeuangan : 'NIP belum diatur' }}">
                {{ $nipKeuangan ? 'NIP. ' . $nipKeuangan : 'NIP belum diatur' }}
            </span>
        </div>

        <div class="topbar-avatar-box" title="Profil Keuangan">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
            </svg>
        </div>
    </div>
</header>