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
    @stack('styles')
    <style>
        body.humas-page {
            --portal-heading: #173b66;
            --portal-text: #263b53;
            --portal-muted: #60758d;
            --portal-line: #dce5ef;
            --portal-surface: #f5f8fc;
            --portal-primary: #206bc7;
            --portal-primary-hover: #1956a3;
            --portal-button-primary: #206bc7;
            --portal-button-primary-hover: #1956a3;
            --portal-button-light: #edf4fc;
            --action-primary-background: #206bc7;
            --action-primary-hover: #1956a3;
            --action-secondary-background: #fff;
            --action-secondary-border: #cbd8e7;
            --action-secondary-hover: #edf4fc;
            --action-secondary-text: #206bc7;
            --humas-button-blue: #206bc7;
            --portal-topbar-height: 68px;
            background: var(--portal-surface);
            color: var(--portal-text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .humas-page :is(button, a) {
            transition: color .15s ease, background-color .15s ease, border-color .15s ease;
        }

        .humas-page .siswa-topbar.portal-topbar {
            height: 68px;
            padding-inline: 24px;
            border-bottom: 1px solid #dce5ef;
            box-shadow: none;
        }

        .humas-page .portal-topbar-school {
            font-size: 15px;
            font-weight: 700;
        }

        .humas-page .portal-topbar-system,
        .humas-page .portal-topbar-role {
            font-size: 12px;
            color: #60758d;
        }

        .humas-page .portal-topbar-name {
            font-size: 14px;
            font-weight: 600;
        }

        .humas-page .portal-topbar-avatar {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
            border-radius: 8px;
        }

        .humas-page .portal-topbar-year {
            min-height: 40px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .humas-page .siswa-layout {
            width: 100%;
            min-width: 0;
            min-height: calc(100dvh - 68px);
            background: var(--portal-surface);
        }

        .humas-page .siswa-sidebar {
            top: 68px;
            height: calc(100dvh - 68px);
            box-shadow: none;
        }

        @media (width >= 1024px) {
            .humas-page .siswa-sidebar:not(.collapsed) {
                flex: 0 0 244px;
                width: 244px;
            }
        }

        .humas-page .sidebar-nav {
            padding: 18px 12px;
            gap: 6px;
        }

        .humas-page .siswa-sidebar .humas-nav-label {
            margin: 0;
            padding: 12px 10px 4px;
            color: #7185a1 !important;
            font-size: 10.5px !important;
            font-weight: 600;
            letter-spacing: .45px;
            text-transform: uppercase;
        }

        .humas-page .siswa-sidebar .humas-nav-label:first-child {
            padding-top: 2px;
        }

        .humas-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item) {
            min-height: 44px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px !important;
            font-weight: 600;
        }

        .humas-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item):hover {
            background: #edf4fc !important;
            color: #206bc7 !important;
        }

        body.siswa-page.humas-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]) {
            border-color: #206bc7 !important;
            background-color: #206bc7 !important;
            color: #fff !important;
            font-weight: 600;
        }

        body.siswa-page.humas-page .siswa-sidebar .sidebar-nav-item:is(.active, [aria-current="page"]):hover {
            border-color: #1956a3 !important;
            background-color: #1956a3 !important;
            color: #fff !important;
        }

        body.portal-shell.humas-page .sidebar-footer .portal-logout-button:is(:hover, :focus-visible) {
            border-color: #fecaca !important;
            background: #fef2f2 !important;
            color: #dc2626 !important;
        }

        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]):not(.hm-stat-card h2),
        .humas-page .confirmation-dialog h2 {
            color: #173b66 !important;
        }

        body.humas-page .humas-main :is(
            a.hm-btn-add,
            button.hm-btn-filter,
            button.hm-btn-publish,
            button.hm-btn-save,
            .action-button--primary,
            .hm-live-btn,
            a.hm-cta-btn
        ) {
            border-color: #206bc7 !important;
            background-color: #206bc7 !important;
            color: #fff !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        body.humas-page .humas-main :is(
            a.hm-btn-add,
            button.hm-btn-filter,
            button.hm-btn-publish,
            button.hm-btn-save,
            .action-button--primary,
            .hm-live-btn,
            a.hm-cta-btn
        ):is(:hover, :focus-visible):not(:disabled) {
            border-color: #1956a3 !important;
            background-color: #1956a3 !important;
            color: #fff !important;
        }

        .humas-page .humas-main :is(.hm-badge-pub, .hm-badge-ok) {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            background-color: #ecfdf5 !important;
            color: #047857 !important;
            font-size: 11.5px !important;
            font-weight: 600 !important;
            line-height: 1.3;
            white-space: nowrap;
        }

        .humas-page .humas-main .hm-row-actions {
            display: inline-flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 6px;
        }

        .humas-page .humas-main .hm-row-actions form {
            display: flex;
            margin: 0;
        }

        .humas-page .humas-main table .hm-row-action {
            flex: none;
            width: 36px;
            height: 36px;
            min-height: 36px;
            padding: 0;
            border: 1px solid #c8dcf7 !important;
            border-radius: 8px !important;
            background: #f4f9ff !important;
            color: #206bc7 !important;
        }

        .humas-page .humas-main table .hm-row-action:not(.hm-row-action--delete):not(:disabled):is(:hover, :focus-visible) {
            border-color: #206bc7 !important;
            background: #206bc7 !important;
            color: #fff !important;
        }

        .humas-page .humas-main table .hm-row-action--delete {
            border: 1px solid #fecaca !important;
            background: #fef2f2 !important;
            color: #b91c1c !important;
        }

        .humas-page .humas-main table .hm-row-action--delete:not(:disabled):is(:hover, :focus-visible) {
            border-color: #dc2626 !important;
            background: #dc2626 !important;
            color: #fff !important;
        }

        .humas-page .humas-main .hm-row-action svg {
            width: 17px;
            height: 17px;
            stroke-width: 2;
        }

        @media (max-width: 640px), (pointer: coarse) {
            .humas-page .humas-main table .hm-row-action {
                width: 44px;
                height: 44px;
                min-height: 44px;
            }
        }

        @media (max-width: 640px) {
            .humas-page .siswa-topbar.portal-topbar {
                padding-inline: 12px;
            }
        }
    </style>
</head>

<body class="siswa-page portal-shell operator-page humas-page font-sans antialiased text-slate-900 @yield('page-class')">
    @include('humas.partials.topbar')
    <div class="siswa-layout">
        @include('humas.partials.sidebar')
        <div class="humas-sidebar-backdrop" id="humasSidebarBackdrop" aria-hidden="true"></div>
        <main class="siswa-main operator-main humas-main">
            @yield('content')
        </main>
    </div>
    @include('shared.portal-sidebar-script', ['menuName' => 'humas'])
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
