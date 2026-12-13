<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Siswa') — SIS MI Assa'idiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/keuangan/revisi.css', 'resources/js/app.js', 'resources/js/frontend-demo.js'])
    <style>
        .siswa-student-page .siswa-topbar :is(.topbar-school-name, .topbar-system-name, .topbar-semester-label, .semester-badge, .topbar-user-role, .topbar-user-nip),
        .siswa-student-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item),
        .siswa-student-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        .siswa-student-page .siswa-sidebar .siswa-logout-button {
            --action-hover: var(--action-danger-hover);
            --action-hover-text: #fff;
            --action-focus: var(--action-danger-hover);
        }

        .siswa-layout {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-width: 0;
            max-width: 100%;
        }

        .siswa-main {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
            overflow-x: clip;
        }

        .siswa-sidebar-backdrop {
            display: none;
        }

        @media (max-width: 1023px) {
            .siswa-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 40;
                background: rgba(15, 23, 42, 0.45);
            }

            .siswa-main {
                padding: 16px;
            }
        }

        @media (max-width: 640px) {
            .siswa-main {
                padding: 12px;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="siswa-page siswa-student-page font-sans antialiased text-slate-900 @yield('page-class')">

    @include('siswa.partials.topbar')

    <div class="siswa-layout">
        @include('siswa.partials.sidebar')
        <div class="siswa-sidebar-backdrop" id="siswaSidebarBackdrop" aria-hidden="true"></div>

        <main class="siswa-main @yield('main-class')">
            @yield('content')
        </main>
    </div>

    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('siswaSidebar');
            const backdrop = document.getElementById('siswaSidebarBackdrop');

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
                if (!isMobileViewport()) {
                    closeMobileSidebar();
                } else {
                    syncAriaExpanded();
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
        id="konfirmasi-keluar-siswa"
        class="confirmation-dialog--compact"
        title="Keluar dari sistem?"
        message="Sesi akan diakhiri. Anda dapat masuk kembali melalui halaman login."
        confirm-label="Keluar"
        cancel-label="Batal"
        tone="danger"
        icon="logout"
    />
    @stack('dialogs')
</body>

</html>
