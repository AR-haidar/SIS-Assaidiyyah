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
    <style>
        .humas-user-dropdown {
            position: relative;
        }

        body.humas-page .siswa-topbar .humas-user-trigger,
        body.humas-page .siswa-topbar .humas-user-trigger:hover,
        body.humas-page .siswa-topbar .humas-user-trigger:focus,
        body.humas-page .siswa-topbar .humas-user-trigger:focus-visible,
        body.humas-page .siswa-topbar .humas-user-trigger:active {
            all: unset;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 4px 6px;
            border-radius: 8px;
            background: transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
            color: inherit !important;
            cursor: pointer;
        }

        body.humas-page .siswa-topbar .humas-user-trigger:hover *,
        body.humas-page .siswa-topbar .humas-user-trigger:focus-visible * {
            background-color: transparent !important;
        }

        body.humas-page .siswa-topbar .humas-avatar-plain,
        body.humas-page .siswa-topbar .humas-avatar-plain:hover {
            background: transparent !important;
            background-color: transparent !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            font-weight: 700;
        }

        .humas-user-trigger .topbar-user-info {
            text-align: right;
        }

        .humas-caret-icon {
            color: #64748b !important;
            flex-shrink: 0;
            transition: transform 0.15s ease;
        }

        .humas-user-dropdown.is-open .humas-caret-icon {
            transform: rotate(180deg);
        }

        .humas-user-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 210px;
            padding: 8px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            z-index: 60;
        }

        .humas-user-dropdown.is-open .humas-user-menu {
            display: block;
        }

        .humas-user-menu-header {
            padding: 6px 10px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .humas-user-menu-header strong {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .humas-user-menu-header span {
            font-size: 11px;
            color: #64748b;
        }

        .humas-user-menu-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 6px 0;
        }

        body.humas-page .siswa-topbar .humas-logout-item {
            all: unset;
            box-sizing: border-box;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 8px;
            background: transparent !important;
            background-color: transparent !important;
            color: #b91c1c !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        body.humas-page .siswa-topbar .humas-logout-item:hover,
        body.humas-page .siswa-topbar .humas-logout-item:focus-visible {
            background: rgba(220, 38, 38, 0.08) !important;
            background-color: rgba(220, 38, 38, 0.08) !important;
        }
    </style>
    @stack('styles')
</head>

<body class="siswa-page operator-page humas-page font-sans antialiased text-slate-900">
    @include('humas.partials.topbar')
    <div class="siswa-layout">
        @include('humas.partials.sidebar')
        <main class="siswa-main operator-main humas-main">
            @yield('content')
        </main>
    </div>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('humasSidebar')?.classList.toggle('collapsed');
        });

        (function() {
            const dropdown = document.getElementById('humasUserDropdown');
            const trigger = document.getElementById('humasUserMenuBtn');
            if (!dropdown || !trigger) return;

            function setOpen(open) {
                dropdown.classList.toggle('is-open', open);
                trigger.setAttribute('aria-expanded', String(open));
            }

            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                setOpen(!dropdown.classList.contains('is-open'));
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    setOpen(false);
                }
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
