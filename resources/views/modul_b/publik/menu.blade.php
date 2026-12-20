@extends('layouts.public')

@section('title', 'Menu')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Menu</h2>
            <p class="text-muted mb-0">Pilih menu favoritmu dan pesan langsung dari katalog.</p>
        </div>
    </div>

    {{-- Pencarian, kategori, dan sorting harga --}}
    <form method="GET" action="{{ route('menu.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-sm-6 col-md-4">
            <label class="visually-hidden" for="q">Cari menu</label>
            <input id="q" name="q" value="{{ request('q') }}"
                class="form-control" placeholder="Cari menu, mis. coto">
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <label class="visually-hidden" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id }}"
                        @selected((string) request('kategori') === (string) $k->id)>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <label class="visually-hidden" for="sort">Urutkan</label>
            <select id="sort" name="sort" class="form-select" onchange="this.form.submit()">
                <option value="" @selected(request('sort') === null || request('sort') === '')>Urutkan harga</option>
                <option value="harga_asc" @selected(request('sort') === 'harga_asc')>Harga Terendah</option>
                <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga Tertinggi</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1">Cari</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pesanan belum bisa dikirim:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($daftarMeja->isEmpty())
        <div class="alert alert-warning">
            Data meja belum tersedia. Silakan hubungi staf.
        </div>
    @endif

    {{-- Form pemesanan --}}
    <form id="form-pemesanan" method="POST" action="{{ route('pesan.store') }}">
        @csrf

        @forelse ($kelompok as $kat)
            <h4 class="mt-4 mb-3">{{ $kat->nama_kategori }}</h4>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                @foreach ($kat->menu as $m)
                    @php
                        $habis = $m->status_menu === 'habis';
                        $jumlah = $habis ? 0 : old('items.'.$m->id, 0);
                    @endphp

                    <div class="col">
                        <div class="card h-100 shadow-sm {{ $habis ? 'opacity-75' : '' }}">

                            @if ($m->foto)
                                <img src="{{ asset('storage/'.$m->foto) }}"
                                    alt="{{ $m->nama_menu }}"
                                    class="card-img-top"
                                    style="height:180px;object-fit:cover">
                            @else
                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center"
                                    style="height:180px">
                                    Foto belum tersedia
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h5 class="card-title mb-1">{{ $m->nama_menu }}</h5>

                                    @if ($habis)
                                        <span class="badge bg-secondary">Habis</span>
                                    @endif
                                </div>

                                @if ($m->deskripsi)
                                    <p class="card-text text-muted small">
                                        {{ $m->deskripsi }}
                                    </p>
                                @endif

                                <div class="mt-auto">
                                    <div class="fw-bold text-danger fs-5 mb-3">
                                        Rp {{ number_format($m->harga, 0, ',', '.') }}
                                    </div>

                                    <label class="form-label small fw-semibold">
                                        Jumlah pesanan
                                    </label>

                                    <div class="input-group">
                                        <button type="button"
                                            class="btn btn-outline-danger"
                                            data-target="qty-{{ $m->id }}"
                                            data-step="-1"
                                            @disabled($habis)>
                                            -
                                        </button>

                                        <input
                                            id="qty-{{ $m->id }}"
                                            type="number"
                                            name="items[{{ $m->id }}]"
                                            class="form-control text-center qty"
                                            value="{{ $jumlah }}"
                                            min="0"
                                            max="50"
                                            data-nama="{{ $m->nama_menu }}"
                                            data-harga="{{ (float) $m->harga }}"
                                            @disabled($habis)
                                        >

                                        <button type="button"
                                            class="btn btn-outline-danger"
                                            data-target="qty-{{ $m->id }}"
                                            data-step="1"
                                            @disabled($habis)>
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="alert alert-info">
                Tidak ada menu yang cocok.
            </div>
        @endforelse

        {{-- Informasi pelanggan --}}
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Informasi Pemesanan</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_pelanggan" class="form-label">
                            Nama Pelanggan
                        </label>

                        <input type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            class="form-control"
                            value="{{ old('nama_pelanggan') }}"
                            maxlength="100"
                            placeholder="Masukkan nama pelanggan">
                    </div>

                    <div class="col-md-6">
                        <label for="meja_id" class="form-label">
                            Nomor Meja
                        </label>

                        <select name="meja_id" id="meja_id"
                            class="form-select" required>
                            <option value="">Pilih nomor meja</option>

                            @foreach ($daftarMeja as $meja)
                                <option value="{{ $meja->id }}"
                                    @selected((string) old('meja_id') === (string) $meja->id)>
                                    Meja {{ $meja->nomor_meja }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan pesanan --}}
        <div class="position-sticky bottom-0 bg-white border rounded shadow p-3 mt-4"
            style="z-index:10">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="text-muted small">
                        Jumlah item: <span id="jumlah-item">0</span>
                    </div>

                    <div class="fw-bold fs-4 text-danger" id="total">
                        Rp 0
                    </div>
                </div>

                <button type="submit"
                    class="btn btn-danger btn-lg"
                    id="btn-pesan"
                    @disabled($daftarMeja->isEmpty() || $kelompok->isEmpty())>
                    <i class="bi bi-cart-check"></i>
                    Buat Pesanan
                </button>
            </div>
        </div>
    </form>

    {{-- Modal Konfirmasi Pesanan --}}
    <div class="modal fade" id="modalKonfirmasiPesanan" tabindex="-1" aria-labelledby="modalKonfirmasiPesananLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header text-white" style="background: #a80024;">
                    <h5 class="modal-title text-white fw-bold" id="modalKonfirmasiPesananLabel">
                        <i class="bi bi-receipt-cutoff me-1"></i>
                        Konfirmasi Pesanan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Periksa kembali daftar menu dan informasi meja sebelum pesanan dikirim ke dapur.
                    </p>

                    <div class="bg-light rounded-3 p-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nama Pelanggan</span>
                            <span class="fw-semibold" id="konfirmasi-nama">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nomor Meja</span>
                            <span class="fw-semibold" id="konfirmasi-meja">-</span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Daftar Menu yang Dipesan</h6>
                    <ul class="list-group mb-3" id="konfirmasi-daftar-menu"></ul>

                    <div class="d-flex justify-content-between align-items-center border-top pt-2">
                        <span class="text-muted small">
                            Total (<span id="konfirmasi-jumlah-item">0</span> item)
                        </span>
                        <span class="fw-bold fs-5 text-danger" id="konfirmasi-total">Rp 0</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Ubah Pesanan
                    </button>
                    <button type="button" class="btn btn-danger" id="btn-konfirmasi-pesan">
                        <i class="bi bi-check2-circle me-1"></i>
                        Konfirmasi &amp; Kirim Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formPemesanan = document.getElementById('form-pemesanan');
    const inputs = document.querySelectorAll('.qty');
    const totalEl = document.getElementById('total');
    const itemEl = document.getElementById('jumlah-item');
    const tombolPesan = document.getElementById('btn-pesan');

    const modalEl = document.getElementById('modalKonfirmasiPesanan');
    const konfirmasiNamaEl = document.getElementById('konfirmasi-nama');
    const konfirmasiMejaEl = document.getElementById('konfirmasi-meja');
    const konfirmasiDaftarEl = document.getElementById('konfirmasi-daftar-menu');
    const konfirmasiJumlahItemEl = document.getElementById('konfirmasi-jumlah-item');
    const konfirmasiTotalEl = document.getElementById('konfirmasi-total');
    const tombolKonfirmasi = document.getElementById('btn-konfirmasi-pesan');
    const namaInput = document.getElementById('nama_pelanggan');
    const mejaSelect = document.getElementById('meja_id');

    let sudahKonfirmasi = false;
    const modalKonfirmasi = (modalEl && typeof bootstrap !== 'undefined')
        ? new bootstrap.Modal(modalEl)
        : null;

    function jumlahAman(input) {
        const nilai = parseInt(input.value, 10) || 0;
        return Math.max(0, Math.min(50, nilai));
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function kumpulkanPesanan() {
        const items = [];
        let total = 0;
        let jumlahItem = 0;

        inputs.forEach(function (input) {
            const jumlah = jumlahAman(input);
            const harga = parseFloat(input.dataset.harga) || 0;
            const subtotal = jumlah * harga;

            if (jumlah > 0) {
                items.push({
                    nama: input.dataset.nama || 'Menu',
                    jumlah: jumlah,
                    harga: harga,
                    subtotal: subtotal
                });
            }

            total += subtotal;
            jumlahItem += jumlah;
        });

        return { items: items, total: total, jumlahItem: jumlahItem };
    }

    function hitungTotal() {
        const ringkasan = kumpulkanPesanan();

        totalEl.textContent = formatRupiah(ringkasan.total);
        itemEl.textContent = ringkasan.jumlahItem;

        tombolPesan.disabled = ringkasan.jumlahItem === 0;
    }

    function isiModalKonfirmasi(ringkasan) {
        const nama = namaInput ? namaInput.value.trim() : '';
        const mejaText = mejaSelect && mejaSelect.selectedIndex >= 0
            ? mejaSelect.options[mejaSelect.selectedIndex].text.trim()
            : '-';

        konfirmasiNamaEl.textContent = nama !== '' ? nama : 'Tidak diisi';
        konfirmasiMejaEl.textContent = mejaText || '-';
        konfirmasiJumlahItemEl.textContent = ringkasan.jumlahItem;
        konfirmasiTotalEl.textContent = formatRupiah(ringkasan.total);

        konfirmasiDaftarEl.innerHTML = '';
        ringkasan.items.forEach(function (item) {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-start gap-2';

            const kiri = document.createElement('div');
            const judul = document.createElement('div');
            judul.className = 'fw-semibold';
            judul.textContent = item.nama;

            const rincian = document.createElement('div');
            rincian.className = 'small text-muted';
            rincian.textContent = item.jumlah + ' x ' + formatRupiah(item.harga);

            kiri.appendChild(judul);
            kiri.appendChild(rincian);

            const kanan = document.createElement('span');
            kanan.className = 'fw-semibold text-nowrap';
            kanan.textContent = formatRupiah(item.subtotal);

            li.appendChild(kiri);
            li.appendChild(kanan);
            konfirmasiDaftarEl.appendChild(li);
        });
    }

    document.querySelectorAll('[data-step]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.target);
            const perubahan = parseInt(button.dataset.step, 10);

            input.value = Math.max(
                0,
                Math.min(50, jumlahAman(input) + perubahan)
            );

            hitungTotal();
        });
    });

    inputs.forEach(function (input) {
        input.addEventListener('input', hitungTotal);
    });

    if (formPemesanan) {
        formPemesanan.addEventListener('submit', function (e) {
            if (sudahKonfirmasi) {
                return;
            }

            const ringkasan = kumpulkanPesanan();
            if (ringkasan.jumlahItem === 0) {
                e.preventDefault();
                return;
            }

            e.preventDefault();

            if (modalKonfirmasi) {
                isiModalKonfirmasi(ringkasan);
                modalKonfirmasi.show();
            } else {
                const daftarTeks = ringkasan.items
                    .map(function (item) {
                        return '- ' + item.jumlah + 'x ' + item.nama + ' (' + formatRupiah(item.subtotal) + ')';
                    })
                    .join('\n');

                if (window.confirm('Konfirmasi Pesanan:\n' + daftarTeks + '\n\nTotal: ' + formatRupiah(ringkasan.total))) {
                    sudahKonfirmasi = true;
                    formPemesanan.submit();
                }
            }
        });
    }

    if (tombolKonfirmasi && formPemesanan) {
        tombolKonfirmasi.addEventListener('click', function () {
            tombolKonfirmasi.disabled = true;
            sudahKonfirmasi = true;
            formPemesanan.submit();
        });
    }

    hitungTotal();
});
</script>
@endpush