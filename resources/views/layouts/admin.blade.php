<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }} | Presensi</title>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-light" id="appBody">
    {{-- Mobile topbar --}}
    <nav class="d-flex d-md-none align-items-center justify-content-between px-3 py-2 bg-white shadow-sm sticky-top"
        style="z-index: 400;">
        @if (!empty($pengaturanApp?->logo))
            <a href="#" class="text-decoration-none">
                <img src="{{ asset('storage/' . $pengaturanApp->logo) }}"
                    alt="{{ $pengaturanApp->nama_kampus ?? 'Presensi' }}"
                    style="height: 32px; width: auto; object-fit: contain;">
            </a>
        @else
            <a href="#" class="text-dark text-decoration-none fw-bold">
                {{ $pengaturanApp->nama_kampus ?? 'Presensi' }}
            </a>
        @endif
        <button class="btn btn-light p-2" type="button" onclick="toggleSidebar()" aria-label="Buka menu"
            style="z-index: 999">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" width="20" height="20">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
    </nav>

    {{-- Backdrop overlay --}}
    <div id="sidebarBackdrop" onclick="toggleSidebar()"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:450;"></div>

    <div class="sidebar py-1 py-md-4 px-md-3 px-1 d-flex flex-column" id="sidebarWrapper">
        @include('components.sidebar')
    </div>

    <div id="contentCol">
        <main>
            <section class="py-4 py-md-5 px-2 px-md-3">
                @yield('content')
            </section>
        </main>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
        // ── Sidebar collapse (desktop) ────────────────────────────────────────
        function toggleCollapse() {
            var body = document.getElementById('appBody');
            var collapsed = body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
        }

        // Apply state dari localStorage sebelum paint
        (function() {
            if (localStorage.getItem('sidebarCollapsed') === '1') {
                document.getElementById('appBody').classList.add('sidebar-collapsed');
            }
            // hapus kelas init supaya body terlihat
            document.documentElement.classList.remove('sidebar-collapsed-init');
        })();

        // ── Sidebar mobile ────────────────────────────────────────────────────
        function toggleSidebar() {
            var sidebar = document.getElementById('sidebarWrapper');
            var backdrop = document.getElementById('sidebarBackdrop');
            var isOpen = sidebar.classList.toggle('sidebar-mobile-open');
            backdrop.style.display = isOpen ? 'block' : 'none';
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }

        // Loading state on every form submit (global)
        document.addEventListener('submit', function(e) {
            const btn = e.target.querySelector('[type="submit"]');
            if (!btn) return;
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Memproses...';
        });
    </script>

    <script>
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
    </script>

    @stack('addon-script')
</body>

</html>
