<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Sidebar: tetap di kiri pada layar besar (>= 992px) */
        @media (min-width: 992px) {
            .sidebar {
                width: 240px;
                height: 100vh;
                position: sticky;
                top: 0;
                overflow-y: auto;
                overflow-x: hidden;
                background: #212529;
                transition: width .2s ease, opacity .2s ease;
            }
            .sidebar .offcanvas-lg {
                min-width: 240px;
            }
            body.sidebar-collapsed .sidebar {
                width: 0;
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }
            body.sidebar-collapsed #sidebarShowBar {
                display: block !important;
            }
        }

        /* Lebar panel menu saat dibuka di HP/tablet */
        .sidebar-offcanvas { --bs-offcanvas-width: 270px; }

        .sidebar .nav-link { color: #ddd; padding: .6rem .75rem; }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.12);
            border-radius: .375rem;
        }

        /* Konten: tabel lebar bisa digeser ke samping, tidak merusak halaman */
        .content-area { min-width: 0; overflow-x: auto; }
    </style>
    @stack('styles')
</head>
<body>
<script>
    try {
        if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
    } catch (e) {}
</script>

{{-- Topbar: hanya muncul di HP/tablet --}}
<header class="navbar navbar-dark bg-dark sticky-top d-lg-none px-3">
    <button class="btn btn-outline-light btn-sm" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
            aria-controls="sidebarMenu" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold ms-2 me-auto">{{ config('app.name') }}</a>
</header>

<div class="d-lg-flex">

    <aside class="sidebar flex-shrink-0">
        <div class="offcanvas-lg offcanvas-start sidebar-offcanvas bg-dark text-white"
             tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">

            <div class="offcanvas-header d-lg-none">
                <a href="{{ route('admin.dashboard') }}" id="sidebarMenuLabel"
                   class="text-white fw-bold fs-5 text-decoration-none">{{ config('app.name') }}</a>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"
                        aria-label="Tutup menu"></button>
            </div>

            <div class="offcanvas-body">
                <div class="w-100 p-3">

                    <div class="d-none d-lg-flex align-items-start justify-content-between gap-2 mb-3">
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-white fw-bold fs-5 text-decoration-none lh-sm">{{ config('app.name') }}</a>
                        <button type="button"
                                id="toggleSidebarDesktopHide"
                                class="btn btn-outline-secondary text-white border-secondary btn-sm px-2 py-1 flex-shrink-0"
                                title="Sembunyikan menu"
                                aria-label="Sembunyikan menu">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8.354 1.646a.5.5 0 0 1 0 .708L2.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
                                <path fill-rule="evenodd" d="M12.354 1.646a.5.5 0 0 1 0 .708L6.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
                            </svg>
                        </button>
                    </div>

                    <ul class="nav flex-column gap-1">
                        <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li><a class="nav-link {{ request()->routeIs('admin.presensi-saya.*') ? 'active' : '' }}" href="{{ route('admin.presensi-saya.index') }}">Presensi Saya</a></li>

                        {{-- Menu admin tiap modul (B/C/D) cukup bikin file ini, tidak perlu edit layout --}}
                        @includeIf('modul_b.nav_admin')
                        @includeIf('modul_c.nav_admin')
                        @includeIf('modul_d.nav_admin')

                        @if (auth()->user()->isPemilik())
                            <li class="text-uppercase small text-secondary mt-3 px-2">Pemilik</li>
                            <li><a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}" href="{{ route('admin.pengguna.index') }}">Kelola Pengguna</a></li>
                            <li><a class="nav-link {{ request()->routeIs('admin.shift.*') ? 'active' : '' }}" href="{{ route('admin.shift.index') }}">Kelola Shift</a></li>
                            <li><a class="nav-link {{ request()->routeIs('admin.presensi.*') ? 'active' : '' }}" href="{{ route('admin.presensi.index') }}">Data Presensi</a></li>
                        @endif
                    </ul>

                    <hr class="border-secondary">

                    <div class="text-white-50 small mb-2">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm w-100">Logout</button>
                    </form>

                </div>
            </div>
        </div>
    </aside>

    <main class="content-area flex-grow-1 bg-light p-3 p-md-4">
        <div id="sidebarShowBar" class="d-none mb-3">
            <button type="button"
                    id="toggleSidebarDesktopShow"
                    class="btn btn-dark btn-sm d-inline-flex align-items-center gap-2 shadow-sm"
                    aria-label="Tampilkan menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                </svg>
                <span>Menu</span>
            </button>
        </div>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const storageKey = 'admin_sidebar_collapsed';
        const btnHide = document.getElementById('toggleSidebarDesktopHide');
        const btnShow = document.getElementById('toggleSidebarDesktopShow');

        const setCollapsed = (collapsed) => {
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            if (btnHide) btnHide.setAttribute('aria-expanded', String(!collapsed));
            if (btnShow) btnShow.setAttribute('aria-expanded', String(!collapsed));
            try {
                localStorage.setItem(storageKey, collapsed ? '1' : '0');
            } catch (e) {}
            setTimeout(() => window.dispatchEvent(new Event('resize')), 220);
        };

        const isCollapsedInitially = document.body.classList.contains('sidebar-collapsed');
        if (btnHide) {
            btnHide.setAttribute('aria-expanded', String(!isCollapsedInitially));
            btnHide.addEventListener('click', () => setCollapsed(true));
        }
        if (btnShow) {
            btnShow.setAttribute('aria-expanded', String(!isCollapsedInitially));
            btnShow.addEventListener('click', () => setCollapsed(false));
        }
    })();
</script>
@stack('scripts')
</body>
</html>