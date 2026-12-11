@php
    $siswa = $siswa ?? null;
    $nisn = $siswa->nisn ?? '-';
    $rombelAktif = $siswa?->keanggotaanRombel?->first()?->rombel;
    $semesterLabel =
        $semesterLabel ??
        ($rombelAktif?->tahunAjaran?->kode ?? ($rombelAktif?->tahunAjaran?->nama ?? 'Semester Ganjil'));

    $ringkasanTagihan = $ringkasanTagihan ?? [];
    $jumlahTagihanBelumLunas = (int) ($ringkasanTagihan['jumlah_belum_lunas'] ?? 0);

    $tagihanUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.index')
        ? route('siswa.tagihan.index')
        : url('/siswa/tagihan-spp');
@endphp

<style>
    :root {
        --siswa-topbar-height: 60px;
    }

    body {
        padding-top: var(--siswa-topbar-height);
    }

    .siswa-topbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 40;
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

    @media (max-width: 900px) {
        .siswa-topbar .topbar-system-name {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .siswa-topbar {
            padding-left: 12px;
            padding-right: 12px;
            gap: 8px;
        }

        .siswa-topbar .topbar-school-name,
        .siswa-topbar .topbar-system-name,
        .siswa-topbar .topbar-semester-box,
        .siswa-topbar .topbar-user-info,
        .siswa-topbar .topbar-divider {
            display: none;
        }

        .siswa-topbar .topbar-brand-wrap {
            position: static;
        }

        .siswa-topbar .topbar-logo-slot {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
        }
    }
</style>

<header class="siswa-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" title="Buka/Tutup Sidebar"
            aria-label="Buka atau tutup sidebar" aria-controls="siswaSidebar" aria-expanded="false">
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
            <span class="topbar-semester-label">Tahun Ajaran</span>
            <span class="semester-badge">{{ $semesterLabel }}</span>
        </div>

        <div class="topbar-divider"></div>

        <div class="topbar-user-info">
            <span class="topbar-user-role">Siswa</span>
            <span class="topbar-user-nip">NISN. {{ $nisn }}</span>
        </div>

        <a class="student-bell" href="{{ $tagihanUrl }}" aria-label="Notifikasi tagihan">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M10 21h4" />
            </svg>
            <b data-bill-count>{{ $jumlahTagihanBelumLunas }}</b>
        </a>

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
