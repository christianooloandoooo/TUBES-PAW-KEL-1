@extends('layouts.admin')
@section('title', 'Bahan Baku')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Bahan Baku</h3>
        @if (auth()->user()->isPemilik())
            <a href="{{ route('admin.bahan.create') }}" class="btn btn-danger">+ Tambah Bahan</a>
        @endif
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama bahan"></div>
        <div class="col-md-3">
            <select name="filter" class="form-select">
                <option value="">Semua stok</option>
                <option value="menipis" @selected(request('filter') === 'menipis')>Hanya yang menipis</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="urut" class="form-select">
                <option value="">Urut nama</option>
                <option value="stok" @selected(request('urut') === 'stok')>Urut stok terkecil</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary">Terapkan</button></div>
    </form>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light"><tr><th>Bahan</th><th>Stok</th><th>Minimum</th><th>Status</th>@if (auth()->user()->isPemilik())<th class="text-end">Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse ($daftar as $b)
                <tr>
                    <td>{{ $b->nama_bahan }}</td>
                    <td>{{ rtrim(rtrim($b->stok, '0'), '.') }} {{ $b->satuan }}</td>
                    <td>{{ rtrim(rtrim($b->stok_minimum, '0'), '.') ?: 0 }} {{ $b->satuan }}</td>
                    <td>@if ($b->menipis())<span class="badge bg-danger">Menipis</span>@else<span class="badge bg-success">Aman</span>@endif</td>
                    @if (auth()->user()->isPemilik())
                        <td class="text-end">
                            <a href="{{ route('admin.bahan.edit', $b) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.bahan.destroy', $b) }}" class="d-inline" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada bahan baku.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
