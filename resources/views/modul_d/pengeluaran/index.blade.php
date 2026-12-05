@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Pengeluaran Operasional</h4>
        <a href="{{ route('admin.pengeluaran.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengeluaran</a>
    </div>

    @include('modul_d.nav_admin')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="alert alert-info">
        Total Pengeluaran: <strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
    </div>

    <form method="GET" action="{{ route('admin.pengeluaran.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="kategori" value="{{ request('kategori') }}" class="form-control" placeholder="Kategori (Gas, Bahan Baku...)">
        </div>
        <div class="col-md-3">
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">Filter</button>
            <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Judul Pengeluaran</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengeluaran as $i => $item)
                    <tr>
                        <td>{{ $pengeluaran->firstItem() + $i }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_pengeluaran)->format('Y-m-d') }}</td>
                        <td>{{ $item->judul_pengeluaran }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('admin.pengeluaran.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.pengeluaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data pengeluaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengeluaran->links() }}
</div>
@endsection