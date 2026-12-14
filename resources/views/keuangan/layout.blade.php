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
            --keuangan-topbar-height: 60px;
            --portal-heading: #123c70;
            background: var(--portal-surface);
        }

        .keuangan-page .keuangan-main :is(h3, h4, h5, h6, [role="heading"], .keuangan-card-title) {
            color: var(--portal-heading);
        }

        .keuangan-page .keuangan-main .keuangan-page-back .action-button {
            --action-text: var(--portal-heading);
        }

        .keuangan-page .siswa-topbar {
            position: sticky;
            top: 0;
            z-index: 52;
            height: var(--keuangan-topbar-height);
            min-height: var(--keuangan-topbar-height);
            flex-shrink: 0;
        }

        .keuangan-page .siswa-topbar :is(.topbar-left, .topbar-right, .topbar-brand-wrap, .topbar-brand-text, .topbar-user-info) {
            min-width: 0;
        }

        .keuangan-page .siswa-topbar .sidebar-toggle-btn {
            display: none;
        }

        .keuangan-page .sidebar-toggle-btn:focus-visible {
            outline: 2px solid #206bc7;
            outline-offset: 2px;
        }

        .keuangan-page .sidebar-toggle-btn .keuangan-menu-close,
        .keuangan-page .sidebar-toggle-btn[aria-expanded="true"] .keuangan-menu-open {
            display: none;
        }

        .keuangan-page .sidebar-toggle-btn[aria-expanded="true"] .keuangan-menu-close {
            display: flex;
        }

        .keuangan-page .siswa-topbar :is(.topbar-school-name, .topbar-system-name, .topbar-semester-label, .semester-badge, .topbar-user-role, .topbar-user-nip),
        .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item),
        .keuangan-page .siswa-sidebar .sidebar-footer .action-button {
            font-weight: 600;
        }

        .keuangan-page .siswa-topbar .topbar-user-info .topbar-user-nip {
            display: block;
        }

        .keuangan-page .siswa-topbar :is(.topbar-school-name, .topbar-system-name, .topbar-user-role, .topbar-user-nip) {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .keuangan-page .siswa-topbar :is(.topbar-semester-box, .topbar-divider, .topbar-avatar-box) {
            flex-shrink: 0;
        }

        .keuangan-page .siswa-layout {
            width: 100%;
            min-width: 0;
            min-height: calc(100dvh - var(--keuangan-topbar-height));
        }

        .keuangan-page .siswa-sidebar {
            top: var(--keuangan-topbar-height);
            height: calc(100dvh - var(--keuangan-topbar-height));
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

        @media (width < 1024px) {
            .keuangan-page:has(.siswa-sidebar.is-open) {
                overflow: hidden;
            }

            .keuangan-page .siswa-topbar {
                padding-inline: 16px;
            }

            .keuangan-page .siswa-topbar .sidebar-toggle-btn {
                display: inline-flex;
                width: 44px;
                height: 44px;
            }

            .keuangan-page .siswa-sidebar {
                position: fixed;
                inset: var(--keuangan-topbar-height) auto 0 0;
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
                inset: var(--keuangan-topbar-height) 0 0;
                z-index: 50;
                background: rgba(15, 23, 42, .38);
            }

            .keuangan-page .siswa-sidebar :is(.sidebar-home-link, .sidebar-nav-item, .keuangan-logout-button) {
                min-height: 44px;
            }
        }

        @media (max-width: 900px) {
            .keuangan-page .siswa-topbar .topbar-system-name {
                display: none;
            }
        }

        @media (max-width: 640px) {
            body.keuangan-page {
                --portal-gutter: clamp(12px, 4vw, 20px);
            }

            .keuangan-page .keuangan-main .keuangan-page-back .action-button {
                min-height: 44px;
            }

            .keuangan-page .siswa-topbar {
                padding-inline: var(--portal-gutter);
            }

            .keuangan-page .siswa-topbar :is(.topbar-left, .topbar-right) {
                gap: 8px;
            }

            .keuangan-page .siswa-topbar :is(.topbar-semester-box, .topbar-divider) {
                display: none;
            }

            .keuangan-page .siswa-topbar .topbar-right {
                flex: 1 1 0;
                justify-content: flex-end;
            }

            .keuangan-page .siswa-topbar .topbar-user-info {
                max-width: 100%;
            }

            .keuangan-page .siswa-topbar .topbar-avatar-box {
                flex: 0 0 34px;
                height: 34px;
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

        @media (max-width: 480px) {
            .keuangan-page .siswa-topbar .topbar-brand-text {
                display: none;
            }

            .keuangan-page .siswa-topbar .topbar-logo-slot {
                width: 42px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .keuangan-page .siswa-sidebar {
                transition: none;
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
