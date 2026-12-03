@extends('layouts.public')
@section('title', 'Menu')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="fw-bold mb-1">Menu</h2>
            <p class="text-muted mb-0">Pilih menu favoritmu, lalu pesan langsung dari meja.</p>
        </div>
        <a href="{{ route('pesan.create') }}" class="btn btn-danger">Pesan sekarang</a>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-12 col-sm-6 col-md-5">
            <label class="visually-hidden" for="q">Cari menu</label>
            <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari menu, mis. coto">
        </div>
        <div class="col-8 col-sm-4 col-md-4">
            <label class="visually-hidden" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id }}" @selected((string) request('kategori') === (string) $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-sm-2 col-md-3 d-flex gap-2">
            <button class="btn btn-dark flex-grow-1">Cari</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    @forelse ($kelompok as $kat)
        <h4 class="mt-4 mb-3">{{ $kat->nama_kategori }}</h4>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            @foreach ($kat->menu as $m)
                <div class="col">
                    <div class="card h-100 shadow-sm {{ $m->status_menu === 'habis' ? 'opacity-75' : '' }}">
                        @if ($m->foto)
                            <img src="{{ asset('storage/'.$m->foto) }}" alt="{{ $m->nama_menu }}" class="card-img-top" style="height:180px;object-fit:cover">
                        @else
                            <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height:180px">Foto belum tersedia</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h5 class="card-title mb-1">{{ $m->nama_menu }}</h5>
                                @if ($m->status_menu === 'habis')
                                    <span class="badge bg-secondary">Habis</span>
                                @endif
                            </div>
                            @if ($m->deskripsi)
                                <p class="card-text text-muted small">{{ $m->deskripsi }}</p>
                            @endif
                            <div class="mt-auto fw-bold text-danger">Rp {{ number_format($m->harga, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="alert alert-info">Tidak ada menu yang cocok. Coba kata kunci lain atau pilih semua kategori.</div>
    @endforelse
@endsection
