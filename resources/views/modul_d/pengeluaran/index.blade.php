@extends('layouts.admin')
@section('title', 'Pengeluaran')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Pengeluaran</h3>
        <a href="{{ route('admin.pengeluaran.create') }}" class="btn btn-danger">+ Catat Pengeluaran</a>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $k)
                    <option @selected(request('kategori') === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div>
        <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div>
        <div class="col-md-3">
            <select name="urut" class="form-select">
                <option value="">Terbaru</option>
                <option value="nominal" @selected(request('urut') === 'nominal')>Nominal terbesar</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary">Filter</button></div>
    </form>
    <div class="alert alert-secondary py-2">Total sesuai filter: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light"><tr><th>Tanggal</th><th>Kategori</th><th class="text-end">Nominal</th><th>Keterangan</th><th>Dicatat oleh</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($daftar as $p)
                <tr>
                    <td>{{ $p->tanggal_pengeluaran->format('d-m-Y') }}</td>
                    <td>{{ $p->kategori_pengeluaran }}</td>
                    <td class="text-end">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                    <td>{{ $p->keterangan ?: '-' }}</td>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.pengeluaran.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.pengeluaran.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengeluaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
