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
                background: #212529;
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

                    <a href="{{ route('admin.dashboard') }}"
                       class="d-none d-lg-block text-white fw-bold fs-5 text-decoration-none mb-3">{{ config('app.name') }}</a>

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
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>