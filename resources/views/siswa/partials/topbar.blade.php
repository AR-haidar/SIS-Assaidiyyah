@php
    $siswa = $siswa ?? null;
    $namaLengkap = $siswa->nama_lengkap ?? (auth()->user()?->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa'));
    $nisn = $siswa?->nisn ?? auth()->user()?->siswa?->nisn ?? '-';
    $keanggotaan = $siswa?->keanggotaanRombel;
    $rombelAktif = ($keanggotaan?->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
        ?? $keanggotaan?->first())?->rombel;
    $semesterLabel = $semesterLabel ?? $rombelAktif?->tahunAjaran?->kode ?? '—';

@endphp

<style>
    .siswa-student-page .siswa-topbar .topbar-user-info .topbar-user-nip {
        display: block !important;
    }

    .siswa-student-page .siswa-topbar {
        position: sticky;
        top: 0;
        z-index: 52;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-height: var(--siswa-topbar-height);
        width: 100%;
        max-width: 100%;
        min-width: 0;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        box-sizing: border-box;
    }

    .siswa-topbar .topbar-left,
    .siswa-topbar .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        z-index: 1;
    }

    .siswa-topbar .sidebar-toggle-btn {
        display: none;
    }

    .siswa-topbar .sidebar-toggle-btn:focus-visible {
        outline: 2px solid #206bc7;
        outline-offset: 2px;
    }

    .siswa-topbar .sidebar-toggle-btn .siswa-menu-close,
    .siswa-topbar .sidebar-toggle-btn[aria-expanded="true"] .siswa-menu-open {
        display: none;
    }

    .siswa-topbar .sidebar-toggle-btn[aria-expanded="true"] .siswa-menu-close {
        display: block;
    }

    .siswa-topbar .topbar-brand-wrap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        text-decoration: none;
    }

    .siswa-topbar .topbar-logo-slot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .siswa-topbar .topbar-brand-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .siswa-topbar .topbar-school-name,
    .siswa-topbar .topbar-system-name,
    .siswa-topbar .topbar-user-role,
    .siswa-topbar .topbar-user-nip {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .siswa-topbar .topbar-semester-box {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        white-space: nowrap;
    }

    @media (width < 1024px) {
        .siswa-student-page .siswa-topbar {
            padding-inline: 16px;
        }

        .siswa-student-page .siswa-topbar .sidebar-toggle-btn {
            display: inline-flex;
            width: 44px;
            height: 44px;
        }
    }

    @media (max-width: 900px) {
        .siswa-topbar .topbar-system-name {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .siswa-student-page .siswa-topbar {
            padding-inline: var(--portal-gutter);
            gap: 8px;
        }

        .siswa-topbar :is(.topbar-left, .topbar-right) {
            gap: 8px;
        }

        .siswa-topbar .topbar-semester-box,
        .siswa-topbar .topbar-divider {
            display: none;
        }

        .siswa-topbar .topbar-logo-slot {
            width: 48px;
        }

        .siswa-student-page .siswa-topbar .topbar-right {
            flex: 1 1 0;
            justify-content: flex-end;
        }

        .siswa-student-page .siswa-topbar .topbar-user-info {
            min-width: 0;
            max-width: 100%;
        }

        .siswa-topbar .topbar-user-info > span {
            max-width: 100%;
        }

        .siswa-topbar .topbar-avatar-box {
            flex: 0 0 34px;
            height: 34px;
        }
    }

    @media (max-width: 480px) {
        .siswa-topbar .topbar-brand-text {
            display: none;
        }

        .siswa-topbar .topbar-logo-slot {
            width: 42px;
        }
    }
</style>

<header class="siswa-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" title="Buka menu siswa"
            aria-label="Buka menu siswa" aria-controls="siswaSidebar" aria-expanded="false">
            <svg class="siswa-menu-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
            <svg class="siswa-menu-close" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18" />
            </svg>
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
            <span class="semester-badge">{{ $semesterLabel }}</span>
        </div>

        <div class="topbar-divider"></div>

        <div class="topbar-user-info">
            <span class="topbar-user-role" title="{{ $namaLengkap }}">{{ $namaLengkap }}</span>
            <span class="topbar-user-nip" title="NISN {{ $nisn }}">NISN. {{ $nisn }}</span>
        </div>

        <div class="topbar-avatar-box" title="Profil Saya">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
            </svg>
        </div>
    </div>
</header>
