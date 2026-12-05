
@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

<style>
    :root {
        --maroon: #800000;
        --maroon-dark: #600000;
    }

    /* HERO SECTION */
    .hero-section {
        background:
            linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
            url('https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1600&q=80');

        background-size: cover;
        background-position: center;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        border-radius: 12px;
        padding: 40px 20px;
    }

    .hero-section h1 {
        font-size: 42px;
        font-weight: bold;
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

    /* TOMBOL */
    .btn-danger {
        background-color: var(--maroon) !important;
        border-color: var(--maroon) !important;
        color: white !important;
    }

    .btn-danger:hover {
        background-color: var(--maroon-dark) !important;
        border-color: var(--maroon-dark) !important;
    }

    /* SEJARAH */
    .history-section {
        padding: 65px 0;
    }

    .history-image {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 12px;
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
        box-shadow: 0 3px 15px rgba(0,0,0,.08);
        transition: .3s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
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
        .hero-section {
            min-height: 320px;
        }

        .hero-section h1 {
            font-size: 30px;
        }

        .history-image {
            height: 250px;
        }
    }
</style>

<div class="container">

    <!-- HERO SECTION -->
    <section class="hero-section mb-5">
        <div>
            <h1>Coto Makassar Gowa</h1>

            <p class="lead">
                Menyajikan Cita Rasa Kuliner Tradisional Khas Sulawesi Selatan
            </p>

            <a href="{{ url('/menu') }}"
               class="btn btn-danger btn-lg mt-3">
                Lihat Menu Kami
            </a>
        </div>
    </section>

    <!-- SEJARAH COTO MAKASSAR -->
    <section class="history-section">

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
                <img
                    src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=80"
                    alt="Hidangan tradisional"
                    class="history-image"
                >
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
    <section class="text-center py-5 my-4 bg-light rounded">

        <h2 class="fw-bold">
            Nikmati Coto Makassar Favorit Anda!
        </h2>

        <p class="text-muted mt-2">
            Temukan berbagai pilihan menu makanan dan minuman kami.
        </p>

        <a href="{{ url('/menu') }}"
           class="btn btn-danger px-4 py-2 mt-2">
            Lihat Daftar Menu
        </a>

    </section>

</div>

@endsection
