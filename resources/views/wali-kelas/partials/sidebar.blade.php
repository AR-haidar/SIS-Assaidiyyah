@php
    $penggunaAktif = auth()->user();
    if ($penggunaAktif !== null && method_exists($penggunaAktif, 'loadMissing')) {
        $penggunaAktif->loadMissing(['pegawai', 'siswa']);
    }

    $waliNama =
        $waliNama ??
        ($penggunaAktif?->nama_tampil ?? ($penggunaAktif?->nama_lengkap ?? ($penggunaAktif?->nama ?? 'Wali Kelas')));

    $rombelDariVariabel = $rombelTerpilih ?? ($rombel ?? null);
    $rombelNamaVariabel = is_object($rombelDariVariabel)
        ? $rombelDariVariabel->nama ?? null
        : (is_array($rombelDariVariabel)
            ? $rombelDariVariabel['nama'] ?? null
            : null);

    if (!isset($rombelLabel) || trim((string) $rombelLabel) === '' || $rombelLabel === '-') {
        if (!empty($rombelNamaVariabel)) {
            $rombelLabel = (string) $rombelNamaVariabel;
        } elseif ($penggunaAktif !== null && class_exists(\App\Models\Rombel::class)) {
            $rombelLabel =
                \App\Models\Rombel::query()
                    ->whereHas('waliKelas', fn($q) => $q->where('pengguna_id', $penggunaAktif->getKey()))
                    ->orderByDesc('id')
                    ->value('nama') ?? '-';
        } else {
            $rombelLabel = '-';
        }
    }

    $teksKelasSidebar =
        $rombelLabel !== '-' && !str_starts_with((string) $rombelLabel, 'Kelas ')
            ? 'Kelas ' . $rombelLabel
            : (string) $rombelLabel;

    $inisial = mb_strtoupper(mb_substr(trim((string) $waliNama), 0, 1));

    $dashboardUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard')
        ? route('wali_kelas.dashboard')
        : url('/wali-kelas/dashboard');
    $dataSiswaUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
        ? route('wali_kelas.siswa.index')
        : (\Illuminate\Support\Facades\Route::has('wali_kelas.data_siswa.index')
            ? route('wali_kelas.data_siswa.index')
            : url('/wali-kelas/data-siswa'));
    $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
        ? route('wali_kelas.presensi.index')
        : url('/wali-kelas/presensi-absensi');
    $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
        ? route('wali_kelas.keuangan.index')
        : url('/wali-kelas/keuangan-spp');
    $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');

    $isDashboard =
        request()->routeIs('wali_kelas.dashboard') ||
        request()->is('wali-kelas') ||
        request()->is('wali-kelas/dashboard');
    $isSiswa =
        request()->routeIs('wali_kelas.siswa.*') ||
        request()->routeIs('wali_kelas.data_siswa.*') ||
        request()->is('wali-kelas/data-siswa*');
    $isPresensi = request()->routeIs('wali_kelas.presensi.*') || request()->is('wali-kelas/presensi-absensi*');
    $isKeuangan = request()->routeIs('wali_kelas.keuangan.*') || request()->is('wali-kelas/keuangan-spp*');
@endphp

<style>
    #waliSidebar .sidebar-footer {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    #waliSidebar .wali-sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    #waliSidebar .wali-sidebar-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 13.5px;
        font-weight: 700;
        flex-shrink: 0;
    }

    #waliSidebar .wali-sidebar-meta {
        min-width: 0;
        flex: 1;
    }

    #waliSidebar .wali-sidebar-name,
    #waliSidebar .wali-sidebar-sub {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #waliSidebar .wali-logout-form {
        margin: 0;
        width: 100%;
    }

    #waliSidebar .wali-logout-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid rgba(220, 38, 38, 0.24);
        background-color: rgba(220, 38, 38, 0.08);
        color: #b91c1c;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.25;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    #waliSidebar .wali-logout-btn:hover {
        background-color: rgba(220, 38, 38, 0.15);
        border-color: rgba(220, 38, 38, 0.38);
        color: #991b1b;
    }

    #waliSidebar .wali-logout-btn:focus-visible {
        outline: 2px solid #dc2626;
        outline-offset: 2px;
    }
</style>

<aside class="siswa-sidebar" id="waliSidebar">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <nav class="sidebar-nav" aria-label="Navigasi wali kelas">
        <a href="{{ $dashboardUrl }}" class="sidebar-nav-item {{ $isDashboard ? 'active' : '' }}"
            @if ($isDashboard) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            Dashboard
        </a>

        <a href="{{ $dataSiswaUrl }}" class="sidebar-nav-item {{ $isSiswa ? 'active' : '' }}"
            @if ($isSiswa) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="10" cy="7" r="4" />
                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            Data Siswa
        </a>

        <a href="{{ $presensiUrl }}" class="sidebar-nav-item {{ $isPresensi ? 'active' : '' }}"
            @if ($isPresensi) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
                <path d="m9 16 2 2 4-4" />
            </svg>
            Presensi &amp; Absensi
        </a>

        <a href="{{ $keuanganUrl }}" class="sidebar-nav-item {{ $isKeuangan ? 'active' : '' }}"
            @if ($isKeuangan) aria-current="page" @endif>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <line x1="2" y1="10" x2="22" y2="10" />
                <path d="M16 15h2" />
            </svg>
            Keuangan &amp; Tagihan
        </a>
        <x-sidebar-profil peran="wali_kelas" />
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user-card wali-sidebar-user">
            <div class="wali-sidebar-avatar">{{ $inisial !== '' ? $inisial : 'W' }}</div>
            <div class="wali-sidebar-meta">
                <div class="sidebar-user-name wali-sidebar-name" title="{{ $waliNama }}">{{ $waliNama }}
                </div>
                <div class="sidebar-user-meta wali-sidebar-sub">
                    {{ $teksKelasSidebar }}
                </div>
            </div>
        </div>

        <form action="{{ $logoutUrl }}" method="POST" class="wali-logout-form"
            onsubmit="return confirm('Yakin ingin keluar dari sistem?')">
            @csrf
            <button type="submit" class="wali-logout-btn">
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
    </div>
</aside>
