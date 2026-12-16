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
    @stack('page-styles')
    <style>
        body.keuangan-page {
            --portal-heading: #123c70;
            background: var(--portal-surface);
        }

        .keuangan-page .keuangan-main :is(h3, h4, h5, h6, [role="heading"], .keuangan-card-title) {
            color: var(--portal-heading);
        }

        .keuangan-page .keuangan-main .keuangan-page-back .action-button {
            --action-text: var(--portal-heading);
        }

        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
            font-weight: 600;
        }

        .keuangan-page .siswa-layout {
            width: 100%;
            min-width: 0;
            min-height: calc(100dvh - var(--portal-topbar-height));
        }

        .keuangan-page .siswa-sidebar {
            top: var(--portal-topbar-height);
            height: calc(100dvh - var(--portal-topbar-height));
        }

        .keuangan-page .siswa-sidebar .sidebar-nav-item.active {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .keuangan-page .siswa-sidebar .sidebar-nav-item.active:hover {
            background: #1956a3;
            color: #fff;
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

        @media (width < 1024px) {
            .keuangan-page:has(.siswa-sidebar.is-open) {
                overflow: hidden;
            }

            .keuangan-page .siswa-sidebar {
                position: fixed;
                inset: var(--portal-topbar-height) auto 0 0;
                z-index: 51;
                width: min(288px, calc(100% - 48px));
                height: auto;
                padding-bottom: env(safe-area-inset-bottom, 0px);
                overscroll-behavior: contain;
                visibility: hidden;
                transform: translateX(-100%);
                transition: transform .22s ease, visibility .22s;
            }

            .keuangan-page .siswa-sidebar.is-open {
                visibility: visible;
                transform: translateX(0);
                box-shadow: 12px 0 28px rgba(15, 23, 42, .15);
            }

            .keuangan-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: var(--portal-topbar-height) 0 0;
                z-index: 50;
                background: rgba(15, 23, 42, .38);
            }

            .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
                min-height: 44px;
            }
        }

        @media (max-width: 640px) {
            body.keuangan-page {
                --portal-gutter: clamp(12px, 4vw, 20px);
            }

            .keuangan-page .keuangan-main .keuangan-page-back .action-button {
                min-height: 44px;
            }

            .keuangan-page .confirmation-dialog--compact {
                max-height: calc(100dvh - 24px);
                padding: 20px;
                overflow-y: auto;
            }

            .keuangan-page .confirmation-dialog--compact .confirmation-dialog__actions button {
                min-height: 44px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .keuangan-page .siswa-sidebar {
                transition: none;
            }
        }
    </style>
</head>

<body class="siswa-page portal-shell keuangan-page font-sans antialiased text-slate-900">
    @include('keuangan.partials.topbar')
    <div class="siswa-layout">
        @include('keuangan.partials.sidebar')
        <div class="keuangan-sidebar-backdrop" id="keuanganSidebarBackdrop" aria-hidden="true"></div>
        <main class="siswa-main keuangan-main">
            @yield('content')
        </main>
    </div>
    @include('shared.portal-sidebar-script', ['menuName' => 'keuangan'])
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
