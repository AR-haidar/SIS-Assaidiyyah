<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Wali Kelas') - SIS MI Assa'idiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/operator/operator.css', 'resources/js/app.js'])
</head>

<body class="siswa-page wali-page @yield('page-class')">
    @include('wali-kelas.partials.topbar')
    <div class="siswa-layout">
        @include('wali-kelas.partials.sidebar')
        <main class="siswa-main wali-main @yield('main-class')">
            <div class="wali-content">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
