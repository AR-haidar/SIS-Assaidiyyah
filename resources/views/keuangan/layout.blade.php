<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIS MI Assa'idiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/keuangan/keuangan.css', 'resources/css/keuangan/revisi.css', 'resources/js/app.js'])
    <style>
        body.keuangan-page {
            padding-top: 60px;
            background: var(--portal-surface);
        }

        .keuangan-page .siswa-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            min-height: 60px;
            height: 60px;
            padding: 0 24px;
            box-sizing: border-box;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }

        .keuangan-page .siswa-topbar .topbar-left,
        .keuangan-page .siswa-topbar .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            z-index: 1;
        }

        .keuangan-page .siswa-topbar .topbar-brand-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            text-decoration: none;
        }

        .keuangan-page .siswa-topbar .topbar-brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .keuangan-page .siswa-topbar :is(.topbar-school-name, .topbar-system-name, .topbar-semester-label, .semester-badge, .topbar-user-role, .topbar-user-nip),
        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item),
        .keuangan-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        .keuangan-page .siswa-topbar .topbar-user-info .topbar-user-nip {
            display: block;
        }

        .keuangan-page .siswa-topbar .topbar-user-role,
        .keuangan-page .siswa-topbar .topbar-user-nip {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .keuangan-page .siswa-layout {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-width: 0;
            min-height: calc(100vh - 60px);
        }

        .keuangan-page .siswa-sidebar {
            position: sticky;
            top: 60px;
            height: calc(100vh - 60px);
        }

        .keuangan-page .siswa-sidebar.collapsed {
            flex: 0 0 0;
            width: 0;
            min-width: 0;
            padding: 0;
            overflow: hidden;
            border: 0;
        }

        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item),
        .keuangan-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        .keuangan-page .siswa-sidebar .sidebar-nav-item.active {
            border-color: #206BC7;
            background: #206BC7;
            color: #fff;
        }

        .keuangan-page .siswa-sidebar .sidebar-nav-item.active:hover {
            background: #1956a3;
            color: #fff;
        }

        .keuangan-page .siswa-sidebar .keuangan-logout-button {
            --action-hover: var(--action-danger-hover);
            --action-hover-text: #fff;
            --action-focus: var(--action-danger-hover);
        }

        .keuangan-page .keuangan-main {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
            overflow-x: clip;
            background: var(--portal-surface);
        }

        .keuangan-sidebar-backdrop {
            display: none;
        }

        @media (max-width: 1023px) {
            .keuangan-page .siswa-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 50;
                width: min(272px, 84vw);
                max-width: 100%;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
                overflow-y: auto;
                box-shadow: 4px 0 20px rgba(15, 23, 42, 0.08);
            }

            .keuangan-page .siswa-sidebar.is-open {
                transform: translateX(0);
            }

            .keuangan-page .keuangan-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(15, 23, 42, 0.45);
            }

            .keuangan-page .keuangan-main {
                width: 100%;
            }
        }

        @media (max-width: 900px) {
            .keuangan-page .siswa-topbar .topbar-system-name {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .keuangan-page .siswa-topbar {
                padding-left: 12px;
                padding-right: 12px;
                gap: 8px;
            }

            .keuangan-page .siswa-topbar :is(.topbar-school-name, .topbar-system-name, .topbar-semester-box, .topbar-divider) {
                display: none;
            }

            .keuangan-page .siswa-topbar .topbar-user-info {
                flex: 0 1 auto;
                max-width: clamp(7rem, 30vw, 10rem);
            }

            .keuangan-page .siswa-topbar .topbar-user-role {
                max-width: 100%;
            }
        }
    </style>
</head>

<body class="siswa-page keuangan-page font-sans antialiased text-slate-900">
    @include('keuangan.partials.topbar')
    <div class="siswa-layout">
        @include('keuangan.partials.sidebar')
        <div class="keuangan-sidebar-backdrop" id="keuanganSidebarBackdrop" aria-hidden="true"></div>
        <main class="siswa-main keuangan-main">
            @yield('content')
        </main>
    </div>
    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('keuanganSidebar');
            const backdrop = document.getElementById('keuanganSidebarBackdrop');

            if (!toggleBtn || !sidebar) {
                return;
            }

            const isMobileViewport = () => window.matchMedia('(max-width: 1023px)').matches;

            function syncAriaExpanded() {
                if (isMobileViewport()) {
                    toggleBtn.setAttribute('aria-expanded', String(sidebar.classList.contains('is-open')));
                } else {
                    toggleBtn.setAttribute('aria-expanded', String(!sidebar.classList.contains('collapsed')));
                }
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
    <x-page-feedback confirmation-class="confirmation-dialog--compact" />
    <x-confirmation-dialog
        id="konfirmasi-keluar-keuangan"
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