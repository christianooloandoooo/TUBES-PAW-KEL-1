<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; width: 240px; }
        .sidebar .nav-link { color: #ddd; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.12); border-radius: .375rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar bg-dark p-3 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="d-block text-white fw-bold fs-5 text-decoration-none mb-3">{{ config('app.name') }}</a>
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
    </aside>

    <main class="flex-grow-1 bg-light p-4">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
