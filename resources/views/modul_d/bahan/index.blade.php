@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Bahan Baku</h4>
        <a href="{{ route('admin.bahan-baku.create') }}" class="btn btn-primary btn-sm">+ Tambah Bahan</a>
    </div>

    @include('modul_d.nav_admin')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @include('modul_d._errors')

    <form method="GET" action="{{ route('admin.bahan-baku.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama bahan...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Stok</option>
                <option value="menipis" {{ request('status') === 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="nama_bahan" {{ request('sort') === 'nama_bahan' ? 'selected' : '' }}>Urut: Nama</option>
                <option value="stok_tersedia" {{ request('sort') === 'stok_tersedia' ? 'selected' : '' }}>Urut: Stok</option>
                <option value="batas_minimum" {{ request('sort') === 'batas_minimum' ? 'selected' : '' }}>Urut: Batas Minimum</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">Filter</button>
            <a href="{{ route('admin.bahan-baku.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Bahan</th>
                    <th>Satuan</th>
                    <th>Stok Tersedia</th>
                    <th>Batas Min</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahanBaku as $i => $item)
                    <tr>
                        <td>{{ $bahanBaku->firstItem() + $i }}</td>
                        <td>{{ $item->nama_bahan }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>{{ number_format($item->stok_tersedia, 2) }}</td>
                        <td>{{ number_format($item->batas_minimum, 2) }}</td>
                        <td>
                            @if ((float) $item->stok_tersedia <= (float) $item->batas_minimum)
                                <span class="badge bg-danger">Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('admin.bahan-baku.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.bahan-baku.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Belum ada data bahan baku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bahanBaku->links() }}
</div>
@endsection