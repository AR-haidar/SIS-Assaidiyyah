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
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/keuangan/revisi.css', 'resources/js/app.js'])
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

        .siswa-student-page {
            --siswa-topbar-height: 64px;
            --action-primary-background: var(--portal-button-primary);
            --action-primary-hover: var(--portal-button-primary-hover);
            --action-secondary-text: var(--portal-button-primary);
            --action-secondary-hover: var(--portal-button-light);
        }

        .siswa-student-page .confirmation-dialog:not(.confirmation-dialog--danger, [data-tone="danger"]) {
            --dialog-accent: var(--action-primary-background);
            --dialog-hover: var(--action-primary-hover);
        }

        .siswa-student-page :is(button, a):focus-visible {
            outline-color: var(--action-focus, var(--action-primary-background));
        }

        .siswa-student-page .confirmation-dialog button:focus-visible {
            outline-color: var(--dialog-accent);
        }

        .siswa-student-page .siswa-layout {
            min-width: 0;
            min-height: calc(100dvh - var(--siswa-topbar-height));
        }

        .siswa-student-page .siswa-main {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
        }

        .siswa-student-page .siswa-sidebar {
            top: var(--siswa-topbar-height);
            height: calc(100dvh - var(--siswa-topbar-height));
        }

        .siswa-student-page .siswa-main:has(> .siswa-page-back) {
            gap: 12px;
        }

        .tagihan-main > .siswa-page-back {
            width: 100%;
            max-width: 1440px;
            margin-inline: auto;
        }

        .siswa-sidebar-backdrop {
            display: none;
        }

        @media (width < 1024px) {
            .siswa-student-page:has(.siswa-sidebar.is-open) {
                overflow: hidden;
            }

            .siswa-student-page .siswa-sidebar {
                position: fixed;
                inset: var(--siswa-topbar-height) auto 0 0;
                z-index: 51;
                width: min(288px, calc(100% - 48px));
                height: auto;
                padding-bottom: env(safe-area-inset-bottom, 0px);
                overscroll-behavior: contain;
                visibility: hidden;
                transform: translateX(-100%);
                transition: transform .22s ease, visibility .22s;
            }

            .siswa-student-page .siswa-sidebar.is-open {
                visibility: visible;
                transform: translateX(0);
                box-shadow: 12px 0 28px rgba(15, 23, 42, .15);
            }

            .siswa-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: var(--siswa-topbar-height) 0 0;
                z-index: 50;
                background: rgba(15, 23, 42, .38);
            }

            .siswa-student-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item, .siswa-logout-button) {
                min-height: 44px;
            }
        }

        @media (max-width: 640px) {
            body.siswa-student-page {
                --portal-gutter: clamp(12px, 4vw, 20px);
            }

            .siswa-page-back .action-button {
                min-height: 44px;
            }

            .siswa-student-page .confirmation-dialog--compact {
                max-height: calc(100dvh - 24px);
                padding: 20px;
                overflow-y: auto;
            }

            .siswa-student-page .confirmation-dialog--compact .confirmation-dialog__actions button {
                min-height: 44px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .siswa-student-page .siswa-sidebar {
                transition: none;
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

        <main id="siswaMain" class="siswa-main @yield('main-class')">
            @hasSection('back-url')
                <div class="siswa-page-back">
                    <a href="@yield('back-url')" class="action-button">
                        <x-landing-icon name="arrow-left" :size="16" />
                        @yield('back-label', 'Kembali')
                    </a>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @include('shared.portal-sidebar-script', ['menuName' => 'siswa'])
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
