@extends('layouts.admin')
@section('title', 'Menu')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Menu</h3>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-danger">+ Tambah menu</a>
    </div>

    <form method="GET" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small mb-1" for="q">Cari nama menu</label>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="mis. coto">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1" for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k->id }}" @selected((string) request('kategori') === (string) $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="habis" @selected(request('status') === 'habis')>Habis</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="urut">Urutkan</label>
                <select id="urut" name="urut" class="form-select">
                    <option value="">Nama A-Z</option>
                    <option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga termurah</option>
                    <option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga termahal</option>
                    <option value="terbaru" @selected(request('urut') === 'terbaru')>Terbaru</option>
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button class="btn btn-dark flex-grow-1">Terapkan</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th style="width:72px">Foto</th><th>Nama menu</th><th>Kategori</th><th class="text-end">Harga</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($menus as $m)
                    <tr>
                        <td>
                            @if ($m->foto)
                                <img src="{{ asset('storage/'.$m->foto) }}" alt="Foto {{ $m->nama_menu }}" class="rounded" style="width:56px;height:56px;object-fit:cover">
                            @else
                                <div class="rounded bg-secondary-subtle text-secondary small d-flex align-items-center justify-content-center" style="width:56px;height:56px">-</div>
                            @endif
                        </td>
                        <td>{{ $m->nama_menu }}</td>
                        <td>{{ $m->kategori->nama_kategori ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $m->status_menu === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($m->status_menu) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.menu.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada menu yang cocok. Ubah filter atau tambahkan menu baru.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection
