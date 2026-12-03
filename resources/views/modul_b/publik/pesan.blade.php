@extends('layouts.public')
@section('title', 'Pesan dari meja')
@section('content')
    <h2 class="fw-bold mb-1">Pesan dari meja</h2>
    <p class="text-muted">Pilih nomor meja dan jumlah tiap menu. Pesananmu langsung masuk ke dapur.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Pesanan belum bisa dikirim:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach
            </ul>
        </div>
    @endif

    @if ($daftarMeja->isEmpty())
        <div class="alert alert-warning">Data meja belum tersedia, jadi pesanan belum bisa dikirim. Mohon hubungi staf.</div>
    @endif

    <form method="POST" action="{{ route('pesan.store') }}" novalidate>
        @csrf
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label" for="meja_id">Nomor meja</label>
                <select id="meja_id" name="meja_id" class="form-select @error('meja_id') is-invalid @enderror" required>
                    <option value="">Pilih meja</option>
                    @foreach ($daftarMeja as $meja)
                        <option value="{{ $meja->id }}" @selected((string) old('meja_id', $mejaDipilihId) === (string) $meja->id)>Meja {{ $meja->nomor_meja }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label" for="nama_pelanggan">Nama (boleh kosong)</label>
                <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="form-control @error('nama_pelanggan') is-invalid @enderror" maxlength="100">
            </div>
        </div>

        @foreach ($kelompok as $kat)
            <h5 class="mt-4 mb-2">{{ $kat->nama_kategori }}</h5>
            <div class="list-group shadow-sm">
                @foreach ($kat->menu as $m)
                    @php $habis = $m->status_menu === 'habis'; @endphp
                    <div class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-auto">
                            <div class="fw-semibold">{{ $m->nama_menu }}
                                @if ($habis)<span class="badge bg-secondary ms-1">Habis</span>@endif
                            </div>
                            <div class="text-danger small">Rp {{ number_format($m->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="input-group" style="width:150px">
                            <button type="button" class="btn btn-outline-secondary" data-target="qty-{{ $m->id }}" data-step="-1" aria-label="Kurangi {{ $m->nama_menu }}" @disabled($habis)>-</button>
                            <input id="qty-{{ $m->id }}" class="form-control text-center qty" type="number" inputmode="numeric" min="0" max="50"
                                   name="items[{{ $m->id }}]" value="{{ $habis ? 0 : old('items.'.$m->id, 0) }}"
                                   data-harga="{{ (int) $m->harga }}" aria-label="Jumlah {{ $m->nama_menu }}" @disabled($habis)>
                            <button type="button" class="btn btn-outline-secondary" data-target="qty-{{ $m->id }}" data-step="1" aria-label="Tambah {{ $m->nama_menu }}" @disabled($habis)>+</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        @if ($kelompok->isEmpty())
            <div class="alert alert-info">Belum ada menu yang bisa dipesan.</div>
        @endif

        <div class="position-sticky bottom-0 bg-white border rounded shadow p-3 mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted"><span id="jumlah-item">0</span> item</div>
                <div class="fs-5 fw-bold" id="total">Rp 0</div>
            </div>
            <button class="btn btn-danger btn-lg" @disabled($daftarMeja->isEmpty() || $kelompok->isEmpty())>Kirim pesanan</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const inputs = document.querySelectorAll('.qty');
    const totalEl = document.getElementById('total');
    const itemEl = document.getElementById('jumlah-item');

    function jumlahAman(el) {
        const n = parseInt(el.value, 10) || 0;
        return Math.max(0, Math.min(50, n));
    }

    function hitung() {
        let total = 0, item = 0;
        inputs.forEach(function (el) {
            const q = jumlahAman(el);
            total += q * parseFloat(el.dataset.harga);
            item += q;
        });
        totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        itemEl.textContent = item;
    }

    document.querySelectorAll('[data-step]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const el = document.getElementById(tombol.dataset.target);
            el.value = Math.max(0, Math.min(50, jumlahAman(el) + parseInt(tombol.dataset.step, 10)));
            hitung();
        });
    });

    inputs.forEach(function (el) { el.addEventListener('input', hitung); });
    hitung();
})();
</script>
@endpush
