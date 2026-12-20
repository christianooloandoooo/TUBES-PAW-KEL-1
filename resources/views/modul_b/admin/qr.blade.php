@extends('layouts.admin')
@section('title', 'QR code')
@section('content')
    <style>
        @media print {
            .sidebar, .no-print { display: none !important; }
            main { padding: 0 !important; background: #fff !important; }
        }
        .qr-box canvas, .qr-box img { max-width: 100%; height: auto; }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
        <h3 class="mb-0">QR code menu dan meja</h3>
        <button type="button" class="btn btn-danger" onclick="window.print()">Cetak halaman</button>
    </div>

    <div class="card card-body shadow-sm mb-3 no-print">
        <label class="form-label" for="basis">Alamat aplikasi yang dibuka pelanggan</label>
        <input id="basis" class="form-control" value="{{ rtrim(url('/'), '/') }}">
        <div class="form-text">
            Di localhost, HP pelanggan tidak bisa membuka alamat <code>localhost</code>. Ganti dengan alamat jaringan,
            misalnya <code>http://192.168.1.10:8000</code>, lalu QR akan dibuat ulang otomatis.
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <div class="qr-box d-flex justify-content-center mb-2" data-path="{{ parse_url(route('menu.index'), PHP_URL_PATH) ?? '/menu' }}"></div>
                    <div class="fw-semibold">Menu digital</div>
                    <div class="small text-muted">Lihat menu tanpa memesan</div>
                </div>
            </div>
        </div>

        @forelse ($daftarMeja as $meja)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
<<<<<<< Updated upstream
                        <div class="qr-box d-flex justify-content-center mb-2" data-path="{{ (parse_url(route('menu.index'), PHP_URL_PATH) ?? '/menu') . '?meja=' . urlencode($meja->nomor_meja) }}"></div>
=======
                        <div class="qr-box d-flex justify-content-center mb-2" data-path="{{ parse_url(route('menu.index'), PHP_URL_PATH) }}?meja={{ urlencode($meja->nomor_meja) }}"></div>
>>>>>>> Stashed changes
                        <div class="fw-semibold">Meja {{ $meja->nomor_meja }}</div>
                        <div class="small text-muted">Pesan dari meja ini</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 col-md-8">
                <div class="alert alert-info mb-0">Belum ada data meja, jadi baru QR menu digital yang tampil. QR per meja muncul setelah meja ditambahkan.</div>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const basis = document.getElementById('basis');
    const kotak = document.querySelectorAll('.qr-box');

    function gambar() {
        const dasar = basis.value.trim().replace(/\/+$/, '');
        kotak.forEach(function (el) {
            el.innerHTML = '';
            new QRCode(el, { text: dasar + el.dataset.path, width: 160, height: 160 });
        });
    }

    basis.addEventListener('input', gambar);
    gambar();
})();
</script>
@endpush