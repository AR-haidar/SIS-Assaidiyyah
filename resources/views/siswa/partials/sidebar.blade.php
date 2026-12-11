@php
    $siswa = $siswa ?? null;
    $namaLengkap = $siswa->nama_lengkap ?? (auth()->user()?->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa'));
    $nisn = $siswa->nisn ?? '-';
    $rombelAktif = $siswa?->keanggotaanRombel?->first()?->rombel;
    $kelasNama = $kelasNama ?? ($rombelAktif->nama ?? 'Kelas -');

    $dashboardUrl = \Illuminate\Support\Facades\Route::has('siswa.dashboard')
        ? route('siswa.dashboard')
        : url('/siswa/dashboard');
    $profilUrl = \Illuminate\Support\Facades\Route::has('siswa.profil.show')
        ? route('siswa.profil.show')
        : url('/siswa/data-diri');
    $absensiUrl = \Illuminate\Support\Facades\Route::has('siswa.absensi.index')
        ? route('siswa.absensi.index')
        : url('/siswa/absensi');
    $tagihanUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.index')
        ? route('siswa.tagihan.index')
        : url('/siswa/tagihan-spp');
@endphp

<style>
    @media (max-width: 1023px) {
        .siswa-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            width: min(272px, 84vw);
            max-width: 100%;
            transform: translateX(-100%);
            transition: transform 0.2s ease;
            overflow-y: auto;
        }

        .siswa-sidebar.is-open {
            transform: translateX(0);
        }
    }
</style>

<aside class="siswa-sidebar" id="siswaSidebar" aria-label="Sidebar navigasi siswa">
    <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
            <path d="M20 12H9" />
            <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <nav class="sidebar-nav" aria-label="Menu siswa">
        <a href="{{ $dashboardUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.dashboard') || request()->is('siswa/dashboard') || request()->is('siswa') ? 'active' : '' }}">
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

        <a href="{{ $profilUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.profil.*') || request()->is('siswa/data-diri*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <circle cx="12" cy="11" r="2" />
                <path d="M8.5 15a4 4 0 0 1 7 0" />
            </svg>
            Data Diri
        </a>

        <a href="{{ $absensiUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.absensi.*') || request()->is('siswa/absensi*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
            Absensi
        </a>

        <a href="{{ $tagihanUrl }}"
            class="sidebar-nav-item {{ request()->routeIs('siswa.tagihan.*') || request()->is('siswa/tagihan-spp*') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <rect x="2" y="5" width="20" height="14" rx="2" />
                <line x1="2" y1="10" x2="22" y2="10" />
            </svg>
            Tagihan
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user-card">
            <div class="sidebar-user-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                </svg>
            </div>
            <div style="min-width:0; flex:1 1 auto;">
                <div class="sidebar-user-name" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    {{ $namaLengkap }}
                </div>
                <div class="sidebar-user-meta" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    {{ $kelasNama }} &bull; {{ $nisn }}
                </div>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST" class="shrink-0"
                    onsubmit="return confirm('Yakin ingin keluar dari sistem?')">
                    @csrf
                    <button type="submit" title="Keluar dari sistem" aria-label="Keluar"
                        class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-current opacity-65 transition-all duration-150 hover:bg-red-500/15 hover:text-red-500 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" class="h-4 w-4"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </button>
                </form>
            @endif
        </div>
    </div>
</aside>
