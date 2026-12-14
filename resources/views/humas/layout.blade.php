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
        .humas-page .humas-main :where(p, span, a, button, label, th, td, li, small, strong, b, em, legend, summary, dt, dd, input, textarea, select, time, [class*="label"]) {
            font-weight: 500 !important;
        }

        .humas-page .humas-main :where([class*="title"], [class*="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]),
        .humas-page .humas-main :is(h1, h2, h3, h4, h5, h6, [role="heading"]) *,
        .humas-page .humas-main :is(strong, b, th, legend) {
            font-weight: 700 !important;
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
