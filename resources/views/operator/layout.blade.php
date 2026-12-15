<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Operator') - SIS MI Assa'idiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/operator/operator.css', 'resources/js/app.js'])
</head>

<body class="siswa-page operator-page">
    @include('operator.partials.topbar')
    <div class="siswa-layout">
        @include('operator.partials.sidebar')
        <main class="siswa-main operator-main @yield('page-class')">
            <div class="op-content">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
