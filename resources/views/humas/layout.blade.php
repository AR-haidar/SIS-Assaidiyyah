<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Humas') - SIS MI Assa'idiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/operator/operator.css', 'resources/css/humas/humas.css', 'resources/css/humas/dashboard.css', 'resources/css/humas/layout.css', 'resources/css/humas/beranda.css', 'resources/css/humas/beranda-tweaks.css', 'resources/css/humas/profil.css', 'resources/css/humas/guru.css', 'resources/css/humas/guru-tweaks.css', 'resources/css/humas/guru-create.css', 'resources/css/humas/program.css', 'resources/css/humas/prestasi.css', 'resources/css/humas/prestasi-tweaks.css', 'resources/css/humas/kontak.css', 'resources/js/app.js', 'resources/js/humas.js'])
    <style>
        .humas-page {
            padding-top: 60px;
        }

        .humas-page .siswa-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 40;
            display: flex !important;
            min-height: 60px;
            height: 60px;
            padding: 0 24px;
        }

        .humas-page .topbar-user-info .topbar-user-nip {
            display: block !important;
        }

        .humas-page .topbar-school-name,
        .humas-page .topbar-system-name,
        .humas-page .topbar-user-role,
        .humas-page .topbar-user-nip,
        .humas-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item, .humas-nav-label),
        .humas-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        .humas-page .siswa-layout {
            display: flex;
            min-height: calc(100vh - 60px);
            padding-top: 0;
        }

        .humas-page .siswa-sidebar {
            position: sticky;
            inset: auto;
            top: 60px;
            flex: 0 0 248px;
            width: 248px;
            min-width: 248px;
            height: calc(100vh - 60px);
            padding: 0;
            transform: none;
            box-shadow: none;
        }

        .humas-page .siswa-sidebar .sidebar-home-link {
            display: flex;
        }

        .humas-page .siswa-sidebar .sidebar-nav-item.active {
            border-color: #206BC7 !important;
            background: #206BC7 !important;
            color: #fff !important;
            font-weight: 600;
        }

        .humas-page .siswa-sidebar .humas-logout-button {
            --action-hover: var(--action-danger-hover);
            --action-hover-text: #fff;
            --action-focus: var(--action-danger-hover);
        }

        .humas-page .siswa-sidebar.collapsed {
            flex: 0 0 0;
            width: 0;
            min-width: 0;
            padding: 0;
            overflow: hidden;
            border: 0;
        }

        .humas-page .siswa-main.humas-main {
            flex: 1 1 auto;
            width: auto;
            min-width: 0;
            min-height: calc(100vh - 60px);
            margin-left: 0;
            padding: 28px;
            background: #edf3fa;
            transition: padding 0.22s ease;
        }

        .humas-sidebar-toggle {
            position: fixed;
            top: 60px;
            left: 248px;
            z-index: 55;
            display: inline-flex;
            width: 24px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border: 1px solid #dfe7f1;
            border-left: 0;
            border-radius: 0 9px 9px 0;
            background: #fff;
            color: #536b89;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.12);
            cursor: pointer;
            transition: left 0.22s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .humas-sidebar-toggle:hover {
            background: #edf3fa;
            color: #206BC7;
        }

        .humas-page #humasSidebar.collapsed + .humas-sidebar-toggle {
            left: 0;
        }

        .humas-sidebar-backdrop {
            display: none;
        }

        @media (max-width: 1023px) {
            .humas-sidebar-toggle {
                height: 20px;
            }

            .humas-page .siswa-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 50;
                flex: 0 0 min(272px, 84vw);
                width: min(272px, 84vw);
                min-width: 0;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
                overflow-y: auto;
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
            }

            .humas-page .siswa-sidebar.is-open {
                transform: translateX(0);
            }

            .humas-page .siswa-sidebar.collapsed {
                flex-basis: min(272px, 84vw);
                width: min(272px, 84vw);
                min-width: 0;
                padding: 0;
                overflow-y: auto;
                border-right: 1px solid #dfe7f1;
                transform: translateX(-100%);
            }

            .humas-page #humasSidebar.is-open + .humas-sidebar-toggle {
                left: min(272px, 84vw);
            }

            .humas-page #humasSidebar:not(.is-open) + .humas-sidebar-toggle {
                left: 0;
            }

            .humas-page .humas-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(15, 23, 42, 0.45);
            }

            .humas-page .siswa-main.humas-main {
                width: 100%;
                padding: 20px 16px;
            }
        }

        @media (max-width: 900px) {
            .humas-page .siswa-topbar .topbar-system-name {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .humas-page .siswa-topbar {
                padding: 0 12px;
                gap: 8px;
            }

            .humas-page .siswa-topbar .topbar-school-name,
            .humas-page .siswa-topbar .topbar-system-name {
                display: none;
            }

            .humas-page .siswa-topbar .topbar-user-info {
                flex: 0 1 auto;
                max-width: clamp(7rem, 35vw, 11rem);
            }
        }
    </style>
    @stack('styles')
    <style>
        .humas-page .humas-main :where(p, span, a, button, label, th, td, li, small, strong, b, em, legend, summary, dt, dd, input, textarea, select, time, [class*="label"]) {
            font-weight: 500 !important;
        }

        .humas-page .humas-main :where([class*="title"], [class*="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]) *,
        .humas-page .humas-main :is(strong, b, th, legend) {
            font-weight: 700 !important;
        }
    </style>
</head>

<body class="siswa-page operator-page humas-page font-sans antialiased text-slate-900">
    @include('humas.partials.topbar')
    <div class="siswa-layout">
        @include('humas.partials.sidebar')
        <button type="button" class="humas-sidebar-toggle" id="sidebarToggle"
            title="Buka atau tutup sidebar" aria-label="Buka sidebar" aria-controls="humasSidebar"
            aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
        </button>
        <div class="humas-sidebar-backdrop" id="humasSidebarBackdrop" aria-hidden="true"></div>
        <main class="siswa-main operator-main humas-main">
            @yield('content')
        </main>
    </div>
    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('humasSidebar');
            const backdrop = document.getElementById('humasSidebarBackdrop');

            if (!toggleBtn || !sidebar) {
                return;
            }

            const isMobileViewport = () => window.matchMedia('(max-width: 1023px)').matches;

            function syncAriaExpanded() {
                const expanded = isMobileViewport() ? sidebar.classList.contains('is-open') : !sidebar.classList.contains('collapsed');
                toggleBtn.setAttribute('aria-expanded', String(expanded));
                toggleBtn.setAttribute('aria-label', expanded ? 'Tutup sidebar' : 'Buka sidebar');
                toggleBtn.title = expanded ? 'Tutup sidebar' : 'Buka sidebar';
            }

            function closeMobileSidebar() {
                sidebar.classList.remove('is-open');
                if (backdrop) {
                    backdrop.classList.remove('is-open');
                }
                syncAriaExpanded();
            }

            toggleBtn.addEventListener('click', function() {
                if (isMobileViewport()) {
                    const willOpen = !sidebar.classList.contains('is-open');
                    sidebar.classList.toggle('is-open', willOpen);
                    if (backdrop) {
                        backdrop.classList.toggle('is-open', willOpen);
                    }
                } else {
                    sidebar.classList.toggle('collapsed');
                }
                syncAriaExpanded();
            });

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileSidebar);
            }

            window.addEventListener('resize', function() {
                if (isMobileViewport()) {
                    sidebar.classList.remove('collapsed');
                    syncAriaExpanded();
                } else {
                    closeMobileSidebar();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && isMobileViewport() && sidebar.classList.contains('is-open')) {
                    closeMobileSidebar();
                }
            });

            syncAriaExpanded();
        })();
    </script>
    @stack('scripts')
    <x-page-feedback confirmation-class="confirmation-dialog--compact" :show-flash="false" />
    <x-confirmation-dialog
        id="konfirmasi-keluar-humas"
        class="confirmation-dialog--compact"
        title="Keluar dari sistem?"
        message="Sesi akan diakhiri. Anda dapat masuk kembali melalui halaman login."
        confirm-label="Keluar"
        cancel-label="Batal"
        tone="danger"
        icon="logout"
    />
</body>

</html>
