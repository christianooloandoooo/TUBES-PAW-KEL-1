@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

<style>
    :root {
        --maroon: #800000;
        --maroon-dark: #600000;
        --red-text: #b3001b;
        --shadow-float: 0 10px 25px rgba(104, 0, 24, .15), 0 3px 8px rgba(104, 0, 24, .10);
        --shadow-float-hover: 0 18px 40px rgba(104, 0, 24, .22), 0 6px 14px rgba(104, 0, 24, .12);
    }

    /* EFEK NGAMBANG (dipakai bersama) */
    .floating {
        box-shadow: var(--shadow-float);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    @media (hover: hover) {
        .floating:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-float-hover);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .floating { transition: none; }
        .floating:hover { transform: none; }
    }

    /* HERO SECTION */
    .hero-section {
        background: url('{{ asset('image/hero-coto.jpg') }}') center / cover no-repeat;
        aspect-ratio: 1920 / 600;
        min-height: 0;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        text-align: center;
        color: white;
        border-radius: 14px;
        padding: 0 20px clamp(10px, 3vw, 28px);
    }

    /* NAVBAR MAROON */
    .navbar {
        background-color: var(--maroon) !important;
        background-image:
            repeating-linear-gradient(
                90deg,
                rgba(255,255,255,.04) 0px,
                transparent 2px,
                transparent 4px
            ),
            repeating-linear-gradient(
                0deg,
                rgba(0,0,0,.04) 0px,
                transparent 2px,
                transparent 4px
            );
    }

    .navbar-brand,
    .navbar .nav-link {
        color: white !important;
    }

    .navbar .nav-link:hover {
        color: #ffd6d6 !important;
    }

    /* TOMBOL MENU (responsif) */
    .btn-menu {
        display: inline-block;
        background-color: var(--maroon);
        border: 2px solid var(--maroon);
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        font-size: clamp(.85rem, 1.6vw, 1.1rem);
        padding: clamp(.4rem, 1.2vw, .7rem) clamp(1rem, 3vw, 1.75rem);
        min-height: 40px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .25);
        transition: background-color .2s, color .2s, border-color .2s, transform .1s;
    }

    /* saat disentuh / diklik: putih, teks merah */
    .btn-menu:hover,
    .btn-menu:focus-visible,
    .btn-menu:active {
        background-color: #fff !important;
        color: var(--red-text) !important;
        border-color: var(--red-text) !important;
    }

    .btn-menu:active {
        transform: scale(.97);
    }

    /* TOMBOL LAMA (dipakai halaman lain) */
    .btn-danger {
        background-color: var(--maroon) !important;
        border-color: var(--maroon) !important;
        color: white !important;
    }

    .btn-danger:hover {
        background-color: var(--maroon-dark) !important;
        border-color: var(--maroon-dark) !important;
    }

    /* SEJARAH (kartu putih yang melayang) */
    .history-section {
        background: #fff;
        border-radius: 16px;
        padding: clamp(24px, 4vw, 48px);
        margin: 70px 0 40px;
    }

    .history-image {
        width: 100%;
        height: 350px;
        border-radius: 12px;
        background: url('{{ asset('image/sejarah-coto.jpg') }}') center / cover no-repeat;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
    }

    .history-text {
        line-height: 1.9;
        text-align: justify;
    }

    /* KEUNGGULAN */
    .feature-card {
        border: none;
        border-radius: 12px;
        padding: 30px 20px;
        height: 100%;
        box-shadow: var(--shadow-float);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    @media (hover: hover) {
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-float-hover);
        }
    }

    .feature-icon {
        font-size: 40px;
        margin-bottom: 15px;
    }

    /* JUDUL */
    .section-heading {
        color: var(--maroon) !important;
        font-weight: bold;
    }

    /* AJAKAN */
    .container > section.bg-light {
        background-color: #fffaf5 !important;
        border: 1px solid #eee0d8;
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
        .history-image {
            height: 250px;
        }

        .history-section {
            margin: 40px 0 24px;
        }

        .history-text {
            text-align: left;
        }
    }
</style>

<div class="container">

    <!-- HERO SECTION -->
    <section class="hero-section floating mb-5">
        <div>
            <a href="{{ url('/menu') }}" class="btn-menu">
                Lihat Menu Kami
            </a>
        </div>
    </section>

    <!-- SEJARAH COTO MAKASSAR -->
    <section class="history-section floating">

        <div class="text-center mb-5">
            <h2 class="section-heading">
                Sejarah Coto Makassar Gowa
            </h2>

            <p class="text-muted">
                Mengenal kekayaan kuliner tradisional Sulawesi Selatan
            </p>
        </div>

        <div class="row align-items-center g-4">

            <div class="col-md-6">
                <div class="history-image" role="img" aria-label="Hidangan Coto Makassar"></div>
            </div>

            <div class="col-md-6">
                <h3 class="fw-bold mb-3">
                    Warisan Kuliner Khas Makassar
                </h3>

                <div class="history-text">
                    <p>
                        Coto Makassar merupakan salah satu makanan
                        tradisional khas Sulawesi Selatan yang terkenal
                        dengan cita rasanya yang gurih dan kaya akan
                        rempah-rempah.
                    </p>

                    <p>
                        Hidangan ini menggunakan bahan utama berupa
                        daging sapi dan jeroan yang dimasak bersama
                        berbagai bumbu tradisional. Perpaduan rempah
                        tersebut menghasilkan kuah khas yang menjadi
                        daya tarik utama Coto Makassar.
                    </p>

                    <p>
                        Coto Makassar biasanya disajikan bersama
                        ketupat atau buras sebagai pelengkap.
                        Hidangan ini tidak hanya menjadi makanan,
                        tetapi juga merupakan bagian dari kekayaan
                        budaya dan tradisi masyarakat Sulawesi Selatan.
                    </p>

                    <p>
                        Coto Makassar Gowa hadir untuk memperkenalkan
                        dan menyajikan kuliner khas tersebut kepada
                        masyarakat dengan tetap mengangkat cita rasa
                        tradisional Makassar.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="py-5">

        <div class="text-center mb-5">
            <h2 class="section-heading">
                Mengapa Memilih Kami?
            </h2>

            <p class="text-muted">
                Kenikmatan kuliner khas Makassar dalam setiap hidangan
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card feature-card text-center">
                    <div class="feature-icon">🍲</div>

                    <h5 class="fw-bold">
                        Cita Rasa Tradisional
                    </h5>

                    <p class="text-muted">
                        Menghadirkan cita rasa khas Coto Makassar
                        dengan perpaduan bumbu dan rempah tradisional.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center">
                    <div class="feature-icon">🥩</div>

                    <h5 class="fw-bold">
                        Bahan Berkualitas
                    </h5>

                    <p class="text-muted">
                        Mengutamakan bahan makanan berkualitas
                        untuk menghasilkan hidangan terbaik.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center">
                    <div class="feature-icon">❤️</div>

                    <h5 class="fw-bold">
                        Pelayanan Ramah
                    </h5>

                    <p class="text-muted">
                        Memberikan pelayanan yang nyaman dan
                        ramah kepada setiap pelanggan.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- AJAKAN MELIHAT MENU -->
    <section class="text-center py-5 my-4 bg-light rounded px-3 floating">

        <h2 class="fw-bold">
            Nikmati Coto Makassar Favorit Anda!
        </h2>

        <p class="text-muted mt-2">
            Temukan berbagai pilihan menu makanan dan minuman kami.
        </p>

        <a href="{{ url('/menu') }}" class="btn-menu mt-2">
            Lihat Daftar Menu
        </a>

    </section>

</div>

@endsection