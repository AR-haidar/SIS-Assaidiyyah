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
        .humas-page {
            --humas-button-blue: var(--portal-button-primary);
        }

        body.humas-page .humas-main :is(
            a.hm-btn-add,
            button.hm-btn-filter,
            button.hm-btn-publish,
            button.hm-btn-save,
            .action-button--primary,
            .hm-live-btn
        ) {
            border-color: var(--portal-button-primary) !important;
            background-color: var(--portal-button-primary) !important;
            color: #fff !important;
        }

        body.humas-page .humas-main :is(
            a.hm-btn-add,
            button.hm-btn-filter,
            button.hm-btn-publish,
            button.hm-btn-save,
            .action-button--primary,
            .hm-live-btn
        ):hover {
            border-color: var(--portal-button-primary-hover) !important;
            background-color: var(--portal-button-primary-hover) !important;
        }

        .humas-page .humas-main :where(p, span, a, button, label, th, td, li, small, strong, b, em, legend, summary, dt, dd, input, textarea, select, time, [class*="label"]) {
            font-weight: 500 !important;
        }

        .humas-page .humas-main :where([class*="title"], [class*="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]) *,
        .humas-page .humas-main :is(strong, b, th, legend) {
            font-weight: 700 !important;
        }

        /* Samakan warna judul portal, termasuk judul kartu yang memakai strong atau span. */
        .humas-page .humas-main :is(
            h1, h2, h3, h4, h5, h6, [role="heading"], caption, th, legend,
            .hm-role-tag,
            .hm-stat-card > :is(span, strong),
            :is(.hm-card-title-wrap, .hm-panel-head, .hm-preview-card, .hm-ann-item, .hm-empty-box) strong,
            .hm-guru-page .hm-notice p > strong:first-child,
            :is(.hm-breadcrumb, .humas-breadcrumb, .ks-payment-table-heading, .ks-empty-state) strong,
            :is(.ks-attendance-kpis, .ks-payment-kpis) article > span,
            .ks-filter-heading > span,
            .hm-vision-preview > small,
            :is(.hm-dropzone, .hm-upload-box) strong,
            .profil-pegawai-placeholder > strong,
            table td > strong,
            [data-announcement-rows] summary
        ),
        .humas-page :is(.topbar-school-name, .topbar-user-role, .humas-nav-label, .confirmation-dialog h2) {
            color: #123C70 !important;
        }

        .humas-page .humas-main :is(.hm-badge-pub, .hm-badge-ok) {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 5px;
            background-color: #e8f2ff;
            color: #145eb8;
            font-size: 13px;
            line-height: 1.35;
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
            --action-text: #1b61b4;
            --action-hover: var(--portal-button-light);
            --action-focus: var(--action-text);
            flex: none;
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 6px;
        }

        .humas-page .humas-main table .hm-row-action--delete {
            --action-text: #c91616;
            --action-hover: #fef0f0;
        }

        .humas-page .humas-main .hm-row-action svg {
            width: 18px;
            height: 18px;
            stroke-width: 2.15;
        }

        @media (max-width: 640px), (pointer: coarse) {
            .humas-page .humas-main table .hm-row-action {
                width: 44px;
                height: 44px;
            }
        }
    </style>
</head>

<body class="siswa-page operator-page humas-page font-sans antialiased text-slate-900 @yield('page-class')">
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
