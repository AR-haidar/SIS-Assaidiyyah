<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIS MI Assa'idiyyah</title>
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/js/app.js'])
</head>
<body class="siswa-page wali-page">
    @include('wali-kelas.partials.topbar')
    <div class="siswa-layout">
        <aside class="siswa-sidebar" id="waliSidebar">
            <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6M20 12H9M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            @include('wali-kelas.partials.navigation')
            <x-sidebar-account peran="Wali Kelas" />
        </aside>

        <main class="siswa-main wali-main">
            @yield('content')
        </main>
    </div>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.getElementById('waliSidebar').classList.toggle('collapsed');
        });
    </script>
    <x-page-feedback />
</body>
</html>
