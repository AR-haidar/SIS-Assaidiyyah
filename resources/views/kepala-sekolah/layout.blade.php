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
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/js/app.js'])
    <style>
        :root {
            --kepala-topbar-height: 60px;
            --kepala-sidebar-width: 256px;
        }

        body.kepala-sekolah-page {
            margin: 0;
            padding-top: var(--kepala-topbar-height);
            overflow-x: clip;
            background: #f8fafc;
        }

        .kepala-sekolah-page .kepala-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: var(--kepala-topbar-height);
            width: 100%;
            max-width: 100%;
            min-width: 0;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-sizing: border-box;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-left,
        .kepala-sekolah-page .kepala-topbar .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            z-index: 1;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-brand-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            text-decoration: none;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-logo-slot {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-school-name,
        .kepala-sekolah-page .kepala-topbar .topbar-system-name,
        .kepala-sekolah-page .kepala-topbar .topbar-user-role,
        .kepala-sekolah-page .kepala-topbar .topbar-user-nip {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kepala-sekolah-page .kepala-topbar .topbar-semester-box {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .kepala-sekolah-page .siswa-layout.kepala-layout {
            display: flex;
            align-items: flex-start;
            width: 100%;
            min-height: calc(100vh - var(--kepala-topbar-height));
            min-width: 0;
        }

        .kepala-sekolah-page .kepala-sidebar {
            width: var(--kepala-sidebar-width);
            flex-shrink: 0;
            transition: width 0.2s ease, transform 0.22s ease;
        }

        .kepala-sekolah-page .kepala-sidebar.collapsed {
            width: 0;
            min-width: 0;
            overflow: hidden;
            padding-left: 0;
            padding-right: 0;
            border-right-width: 0;
        }

        .kepala-sekolah-page .kepala-main.siswa-main {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
            box-sizing: border-box;
        }

        .kepala-sekolah-page .kepala-sidebar-backdrop {
            display: none;
        }

        @media (max-width: 1024px) {
            .kepala-sekolah-page .kepala-topbar .topbar-system-name {
                display: none;
            }
        }

        @media (max-width: 900px) {
            .kepala-sekolah-page .kepala-sidebar {
                position: fixed;
                top: var(--kepala-topbar-height);
                left: 0;
                bottom: 0;
                z-index: 45;
                width: min(272px, 82vw);
                max-width: 280px;
                overflow-y: auto;
                transform: translateX(-100%);
                box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
            }

            .kepala-sekolah-page .kepala-sidebar.collapsed {
                width: min(272px, 82vw);
                overflow-y: auto;
                padding-left: revert;
                padding-right: revert;
                border-right-width: revert;
                transform: translateX(-100%);
            }

            .kepala-sekolah-page .kepala-sidebar.is-mobile-open {
                transform: translateX(0);
            }

            .kepala-sekolah-page .kepala-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                top: var(--kepala-topbar-height);
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 42;
                background: rgba(15, 23, 42, 0.45);
            }
        }

        @media (max-width: 640px) {
            .kepala-sekolah-page .kepala-topbar {
                padding-left: 12px;
                padding-right: 12px;
                gap: 8px;
            }

            .kepala-sekolah-page .kepala-topbar .topbar-school-name,
            .kepala-sekolah-page .kepala-topbar .topbar-system-name,
            .kepala-sekolah-page .kepala-topbar .topbar-semester-box,
            .kepala-sekolah-page .kepala-topbar .topbar-user-info,
            .kepala-sekolah-page .kepala-topbar .topbar-divider {
                display: none;
            }

            .kepala-sekolah-page .kepala-topbar .topbar-brand-wrap {
                position: static;
            }

            .kepala-sekolah-page .kepala-topbar .topbar-logo-slot {
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                z-index: 2;
            }
        }
    </style>
</head>

<body class="siswa-page kepala-sekolah-page">
    @include('kepala-sekolah.partials.topbar')

    <div class="siswa-layout kepala-layout">
        @include('kepala-sekolah.partials.sidebar')

        <main class="siswa-main kepala-main @yield('page-class')">
            @yield('content')
        </main>
    </div>

    <script>
        (function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('kepalaSidebar');
            const backdrop = document.getElementById('kepalaSidebarBackdrop');
            const mobileMq = window.matchMedia('(max-width: 900px)');

            if (!toggleBtn || !sidebar) {
                return;
            }

            function closeMobileDrawer() {
                sidebar.classList.remove('is-mobile-open');
                if (backdrop) {
                    backdrop.classList.remove('is-open');
                }
                toggleBtn.setAttribute('aria-expanded', 'false');
            }

            function openMobileDrawer() {
                sidebar.classList.add('is-mobile-open');
                if (backdrop) {
                    backdrop.classList.add('is-open');
                }
                toggleBtn.setAttribute('aria-expanded', 'true');
            }

            toggleBtn.addEventListener('click', function() {
                if (mobileMq.matches) {
                    if (sidebar.classList.contains('is-mobile-open')) {
                        closeMobileDrawer();
                    } else {
                        openMobileDrawer();
                    }
                    return;
                }

                sidebar.classList.toggle('collapsed');
                const expanded = !sidebar.classList.contains('collapsed');
                toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileDrawer);
            }

            sidebar.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (mobileMq.matches) {
                        closeMobileDrawer();
                    }
                });
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && mobileMq.matches && sidebar.classList.contains(
                        'is-mobile-open')) {
                    closeMobileDrawer();
                }
            });

            if (mobileMq.addEventListener) {
                mobileMq.addEventListener('change', function(e) {
                    if (!e.matches) {
                        closeMobileDrawer();
                    }
                });
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>
