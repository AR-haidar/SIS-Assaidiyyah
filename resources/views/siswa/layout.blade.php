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
        body.siswa-student-page {
            --portal-heading: #173b66;
            --portal-text: #263b53;
            --portal-muted: #60758d;
            --portal-line: #dce5ef;
            --portal-surface: #f5f8fc;
            --portal-primary: #206bc7;
            --portal-primary-hover: #1956a3;
            --portal-topbar-height: 68px;
            --action-primary-background: #206bc7;
            --action-primary-hover: #1956a3;
            --action-secondary-border: #cbd8e7;
            --action-secondary-text: #206bc7;
            --action-secondary-hover: #edf4fc;
            background: var(--portal-surface);
            color: var(--portal-text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .siswa-student-page :is(button, a) {
            transition: color .15s ease, background-color .15s ease, border-color .15s ease;
        }

        .siswa-student-page .siswa-topbar.portal-topbar {
            height: 68px;
            padding-inline: 24px;
            border-bottom: 1px solid #dce5ef;
            box-shadow: none;
        }

        .siswa-student-page .portal-topbar-school {
            font-size: 15px;
            font-weight: 700;
        }

        .siswa-student-page .portal-topbar-system,
        .siswa-student-page .portal-topbar-role {
            font-size: 12px;
            color: #60758d;
        }

        .siswa-student-page .portal-topbar-name {
            font-size: 14px;
            font-weight: 600;
        }

        .siswa-student-page .portal-topbar-avatar {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
            border-radius: 8px;
        }

        .siswa-student-page .portal-topbar-year {
            min-height: 40px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .siswa-student-page .siswa-layout {
            width: 100%;
            min-width: 0;
            min-height: calc(100dvh - 68px);
            background: var(--portal-surface);
        }

        .siswa-student-page .siswa-sidebar {
            top: 68px;
            height: calc(100dvh - 68px);
            box-shadow: none;
        }

        @media (width >= 1024px) {
            .siswa-student-page .siswa-sidebar:not(.collapsed) {
                width: 244px;
            }
        }

        .siswa-student-page .sidebar-nav {
            padding: 18px 12px;
            gap: 6px;
        }

        .siswa-student-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
            min-height: 44px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px !important;
            font-weight: 600;
        }

        .siswa-student-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item):hover {
            background: #edf4fc !important;
            color: #206bc7 !important;
        }

        body.siswa-page.siswa-student-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]) {
            border-color: #206bc7 !important;
            background-color: #206bc7 !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        body.siswa-page.siswa-student-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]):hover {
            border-color: #1956a3 !important;
            background-color: #1956a3 !important;
            color: #ffffff !important;
        }

        .siswa-student-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        body.portal-shell.siswa-student-page .sidebar-footer .portal-logout-button:is(:hover, :focus-visible) {
            border-color: #fecaca !important;
            background: #fef2f2 !important;
            color: #dc2626 !important;
        }

        body.siswa-student-page .siswa-layout > main.siswa-main {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
            overflow-x: clip;
            padding: 28px clamp(16px, 3vw, 36px) 44px;
            background: #f5f8fc;
            color: #263b53;
        }

        .siswa-student-page main.siswa-main > :is(.siswa-dash, .siswa-dd, .siswa-abs, .siswa-spp, .tagihan-detail, .siswa-page-back) {
            width: 100%;
            max-width: 1120px;
            min-width: 0;
            margin-inline: auto;
        }

        .siswa-student-page .siswa-main:has(> .siswa-page-back) {
            gap: 12px;
        }

        .siswa-page-back {
            margin: 0 0 10px;
        }

        .siswa-back-link,
        .siswa-page-back a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #206bc7;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
            text-decoration: none;
        }

        .siswa-back-link:hover,
        .siswa-page-back a:hover {
            color: #173b66;
            text-decoration: underline;
        }

        body.siswa-student-page main.siswa-main h1 {
            margin: 0;
            color: #173b66 !important;
            font-size: clamp(22px, 2.2vw, 26px) !important;
            line-height: 1.25 !important;
            font-weight: 700 !important;
            letter-spacing: -.35px !important;
        }

        body.siswa-student-page main.siswa-main h1 + p {
            margin: 5px 0 0;
            color: #60758d !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            font-weight: 400 !important;
        }

        body.siswa-student-page main.siswa-main :is(h2, h3, h4, h5, h6) {
            color: #173b66;
        }

        .siswa-student-page main.siswa-main :is(input:not([type="hidden"], [type="checkbox"], [type="radio"], [type="file"]), select, textarea) {
            border-color: #cfdbe8;
            border-radius: 8px;
            color: #263b53;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .siswa-student-page main.siswa-main :is(input:not([type="hidden"], [type="checkbox"], [type="radio"], [type="file"]), select, textarea):focus {
            border-color: #206bc7 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgb(32 107 199 / 12%) !important;
        }

        .siswa-status-alert {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 12px 15px;
            border-radius: 9px;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            color: #065f46;
            font-size: 14px;
            line-height: 1.5;
        }

        .siswa-status-alert.is-error {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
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

        .siswa-sidebar-backdrop {
            display: none;
        }

        @media (width < 1024px) {
            .siswa-student-page:has(.siswa-sidebar.is-open) {
                overflow: hidden;
            }

            .siswa-student-page .siswa-sidebar {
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

            .siswa-student-page .siswa-sidebar.is-open {
                visibility: visible;
                transform: translateX(0);
                box-shadow: 12px 0 28px rgba(15, 23, 42, .15);
            }

            .siswa-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: 68px 0 0;
                z-index: 50;
                background: rgba(15, 23, 42, .38);
            }

            .siswa-student-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
                min-height: 44px;
            }
        }

        @media (max-width: 640px) {
            body.siswa-student-page {
                --portal-gutter: clamp(12px, 4vw, 20px);
            }

            .siswa-student-page .siswa-topbar.portal-topbar {
                padding-inline: 12px;
            }

            body.siswa-student-page .siswa-layout > main.siswa-main {
                padding: 20px 14px 32px;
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

<body class="siswa-page portal-shell siswa-student-page font-sans antialiased text-slate-900 @yield('page-class')">

    @include('siswa.partials.topbar')

    <div class="siswa-layout">
        @include('siswa.partials.sidebar')
        <div class="siswa-sidebar-backdrop" id="siswaSidebarBackdrop" aria-hidden="true"></div>

        <main id="siswaMain" class="siswa-main @yield('main-class')">
            @hasSection('back-url')
                <div class="siswa-page-back">
                    <a href="@yield('back-url')" class="siswa-back-link">
                        <x-landing-icon name="arrow-left" :size="15" />
                        <span>@yield('back-label', 'Kembali')</span>
                    </a>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @include('shared.portal-sidebar-script', ['menuName' => 'siswa'])
    @stack('scripts')
    <x-page-feedback confirmation-class="confirmation-dialog--compact" :show-flash="false" />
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
