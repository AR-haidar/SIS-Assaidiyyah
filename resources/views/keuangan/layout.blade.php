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
            --portal-heading: #173b66;
            --portal-text: #263b53;
            --portal-muted: #60758d;
            --portal-line: #dce5ef;
            --portal-surface: #f5f8fc;
            --portal-primary: #206bc7;
            --portal-primary-hover: #1956a3;
            --portal-topbar-height: 68px;
            background: var(--portal-surface);
            color: var(--portal-text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .keuangan-page :is(button, a) {
            transition: color .15s ease, background-color .15s ease, border-color .15s ease;
        }

        .keuangan-page .siswa-topbar.portal-topbar {
            height: 68px;
            padding-inline: 24px;
            border-bottom: 1px solid #dce5ef;
            box-shadow: none;
        }

        .keuangan-page .portal-topbar-school {
            font-size: 15px;
            font-weight: 700;
        }

        .keuangan-page .portal-topbar-system,
        .keuangan-page .portal-topbar-role {
            font-size: 12px;
            color: #60758d;
        }

        .keuangan-page .portal-topbar-name {
            font-size: 14px;
            font-weight: 600;
        }

        .keuangan-page .portal-topbar-avatar {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
            border-radius: 8px;
        }

        .keuangan-page .portal-topbar-year {
            min-height: 40px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .keuangan-page .keuangan-main :is(h1, h2, h3, h4, h5, h6, [role="heading"], .keuangan-card-title) {
            color: var(--portal-heading);
        }

        .keuangan-status-alert {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 15px;
            border-radius: 9px;
            border: 1px solid #dce5ef;
            background: #fff;
            color: #263b53;
            font-size: 14px;
            line-height: 1.5;
        }

        .keuangan-status-alert.is-success {
            border-color: #a7f3d0;
            background: #ecfdf5;
            color: #065f46;
        }

        .keuangan-status-alert.is-error {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .keuangan-status-alert small {
            font-size: 13px;
            font-weight: 500;
            opacity: .92;
        }

        .keuangan-page .siswa-layout {
            width: 100%;
            min-width: 0;
            min-height: calc(100dvh - 68px);
            background: var(--portal-surface);
        }

        .keuangan-page .siswa-sidebar {
            top: 68px;
            height: calc(100dvh - 68px);
            box-shadow: none;
        }

        @media (width >= 1024px) {
            .keuangan-page .siswa-sidebar:not(.collapsed) {
                width: 244px;
            }
        }

        .keuangan-page .sidebar-nav {
            padding: 18px 12px;
            gap: 6px;
        }

        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
            min-height: 44px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px !important;
            font-weight: 600;
        }

        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item):hover {
            background: #edf4fc !important;
            color: #206bc7 !important;
        }

        body.siswa-page.keuangan-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]) {
            border-color: #206bc7 !important;
            background-color: #206bc7 !important;
            color: #fff !important;
            font-weight: 600;
        }

        body.siswa-page.keuangan-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]):hover {
            border-color: #1956a3 !important;
            background-color: #1956a3 !important;
            color: #fff !important;
        }

        body.portal-shell.keuangan-page .sidebar-footer .portal-logout-button:is(:hover, :focus-visible) {
            border-color: #fecaca !important;
            background: #fef2f2 !important;
            color: #dc2626 !important;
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
                inset: 68px auto 0 0;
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
                inset: 68px 0 0;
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

            .keuangan-page .siswa-topbar.portal-topbar {
                padding-inline: 12px;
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
    <x-page-feedback confirmation-class="confirmation-dialog--compact" :show-flash="false" />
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
