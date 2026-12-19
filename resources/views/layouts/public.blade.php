<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Beranda') - Coto Makassar Gowa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --maroon: #800000;
            --maroon-dark: #600000;
            --merah-utama: #a80024;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #fff5f5, #ffe3e6);
        }

        main.container {
            flex: 1;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        /* NAVBAR (berlaku di semua halaman) */
        .navbar {
            background-color: var(--maroon) !important;
            background-image:
                repeating-linear-gradient(90deg, rgba(255,255,255,.04) 0px, transparent 2px, transparent 4px),
                repeating-linear-gradient(0deg, rgba(0,0,0,.04) 0px, transparent 2px, transparent 4px);
        }

        .navbar-brand,
        .navbar .nav-link {
            color: #fff !important;
        }

        .navbar-brand {
            font-weight: 700;
            transition: transform .2s ease, opacity .2s ease;
        }

        .navbar-brand:hover,
        .navbar-brand:focus-visible {
            transform: translateY(-1px);
            opacity: .96;
        }

        .navbar-brand .brand-badge {
            width: 34px;
            height: 34px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 214, 214, .45);
            transition: background .2s ease, border-color .2s ease;
        }

        .navbar-brand:hover .brand-badge,
        .navbar-brand:focus-visible .brand-badge {
            background: rgba(255, 255, 255, .24);
            border-color: rgba(255, 214, 214, .75);
        }

        .navbar .nav-link:hover {
            color: #ffd6d6 !important;
        }

        .navbar .nav-icon {
            font-size: 1.4rem;
            padding: .5rem .75rem;
            border-radius: 8px;
            transition: background .2s;
        }

        .navbar .nav-icon:hover,
        .navbar .nav-icon.active {
            background: rgba(255, 255, 255, .18);
        }

        .navbar .nav-label {
            font-size: 1rem;
            margin-left: .5rem;
        }

        /* TOMBOL */
        .btn-danger {
            background: linear-gradient(135deg, #a80024, #d7193f) !important;
            border: none !important;
            color: white !important;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-danger:hover {
            background: #680018 !important;
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            color: var(--merah-utama) !important;
            border-color: var(--merah-utama) !important;
        }

        .btn-outline-danger:hover {
            background: var(--merah-utama) !important;
            color: white !important;
        }

        /* CARD */
        .card {
            border: 1px solid #f0c5ce;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(104, 0, 24, 0.08);
            overflow: hidden;
        }

        .card-header {
            background: #a80024;
            color: white;
            border-bottom: none;
        }

        .card-title {
            color: #680018;
            font-weight: 700;
        }

        /* FORM */
        .form-control,
        .form-select {
            border: 1px solid #e4b5bf;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #a80024;
            box-shadow: 0 0 0 0.2rem rgba(168, 0, 36, 0.15);
        }

        /* JUDUL */
        h1, h2, h3, h4, h5 {
            color: #680018;
        }

        /* HARGA DAN TEKS MERAH */
        .text-danger {
            color: #a80024 !important;
        }

        /* BADGE */
        .bg-danger {
            background-color: #a80024 !important;
        }

        /* TABEL */
        .table thead {
            background: #a80024;
            color: white;
        }

        .table thead th {
            background: #a80024;
            color: white;
        }

        /* ALERT */
        .alert-success {
            border-left: 5px solid #198754;
        }

        .alert-danger {
            border-left: 5px solid #a80024;
        }

        /* FOOTER */
        footer {
            color: #680018 !important;
            font-weight: 500;
        }

        footer a {
            color: #680018;
        }

        footer a:hover {
            color: var(--merah-utama);
            text-decoration: underline;
        }

        /* LINK */
        a {
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            main.container {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>

    @stack('styles')
    @yield('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="{{ url('/') }}">
                <span class="brand-badge d-inline-flex align-items-center justify-content-center rounded-circle text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                        <path d="M7 2v20"></path>
                        <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                    </svg>
                </span>
                <span>Coto Makassar <span style="color: #ffd6d6;">Gowa</span></span>
                <span class="d-none d-lg-inline-block small fw-normal px-2 py-0 rounded-pill"
                      style="background: rgba(255, 255, 255, .14); color: #ffd6d6;">
                    Halal
                </span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                    <li class="nav-item">
                        <a class="nav-link nav-icon {{ request()->is('/') ? 'active' : '' }}"
                           href="{{ url('/') }}" title="Beranda" aria-label="Beranda">
                            <i class="bi bi-house-door-fill"></i>
                            <span class="nav-label d-lg-none">Beranda</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-icon {{ request()->is('menu*') ? 'active' : '' }}"
                           href="{{ url('/menu') }}" title="Menu &amp; Pesan" aria-label="Menu &amp; Pesan">
                            <i class="bi bi-book-fill"></i>
                            <span class="nav-label d-lg-none">Menu &amp; Pesan</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-icon {{ request()->is('reservasi*') ? 'active' : '' }}"
                           href="{{ url('/reservasi') }}" title="Reservasi" aria-label="Reservasi">
                            <i class="bi bi-calendar-check-fill"></i>
                            <span class="nav-label d-lg-none">Reservasi</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-icon {{ request()->is('ulasan*') ? 'active' : '' }}"
                           href="{{ url('/ulasan') }}" title="Ulasan" aria-label="Ulasan">
                            <i class="bi bi-star-fill"></i>
                            <span class="nav-label d-lg-none">Ulasan</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-icon {{ request()->is('login*') ? 'active' : '' }}"
                           href="{{ url('/login') }}" title="Login Staf" aria-label="Login Staf">
                            <i class="bi bi-person-badge-fill"></i>
                            <span class="nav-label d-lg-none">Login Staf</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ISI HALAMAN -->
    <main class="container">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="text-center py-3">
        <div>&copy; {{ date('Y') }} Coto Makassar Gowa</div>
        <div class="small mt-1">
            <a href="{{ url('/menu') }}">Menu</a>
            <span class="mx-1">&middot;</span>
            <a href="{{ url('/reservasi') }}">Reservasi</a>
            <span class="mx-1">&middot;</span>
            <a href="{{ url('/ulasan') }}">Ulasan</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @yield('scripts')
</body>
</html>