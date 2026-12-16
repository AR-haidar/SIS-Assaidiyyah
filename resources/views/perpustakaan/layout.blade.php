
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIS MI Assa'idiyyah</title>

    <link rel="icon"
        href="{{ asset('images/logo-assaidiyyah.png') }}"
        type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/css/siswa/siswa.css',
        'resources/css/perpustakaan/perpustakaan.css',
        'resources/js/app.js'
    ])
</head>

<body class="siswa-page portal-shell perpustakaan-page">

    @include('perpustakaan.partials.topbar')

    <div class="siswa-layout">

        @include('perpustakaan.partials.sidebar')

        <div class="perpustakaan-sidebar-backdrop"
            id="perpustakaanSidebarBackdrop"
            aria-hidden="true">
        </div>

        <main class="siswa-main perpustakaan-main">

            {{-- Pesan sukses --}}
            @if (!$errors->any() && (session('status') || session('success')))
                <div class="perpustakaan-success-alert"
                    role="status">

                    {{ session('status') ?? session('success') }}

                </div>
            @endif

            @yield('content')

        </main>

    </div>

    {{-- Pesan error tetap menggunakan komponen sebelumnya --}}
    @if ($errors->any())
        <x-feedback-toast
            :message="session('error_title', 'Gagal memproses data')"
            :detail="$errors->first('simpan') ?: $errors->first()"
            tone="error"
            :timeout="7000" />
    @endif

    @include('shared.portal-sidebar-script', [
        'menuName' => 'perpustakaan'
    ])

</body>

</html>