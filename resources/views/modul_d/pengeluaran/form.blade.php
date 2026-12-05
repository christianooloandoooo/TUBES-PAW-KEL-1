@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h4>{{ $pengeluaran->exists ? 'Edit Pengeluaran' : 'Tambah Pengeluaran' }}</h4>
    @include('modul_d.nav_admin')
    @include('modul_d._errors')

    <form method="POST" action="{{ $pengeluaran->exists ? route('admin.pengeluaran.update', $pengeluaran->id) : route('admin.pengeluaran.store') }}" class="card card-body">
        @csrf
        @if ($pengeluaran->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Judul Pengeluaran</label>
            <input type="text" name="judul_pengeluaran" value="{{ old('judul_pengeluaran', $pengeluaran->judul_pengeluaran) }}" class="form-control" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $pengeluaran->kategori ?? 'Operasional Harian') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" step="0.01" min="0.01" name="nominal" value="{{ old('nominal', $pengeluaran->nominal) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Pengeluaran</label>
                <input type="date" name="tanggal_pengeluaran" value="{{ old('tanggal_pengeluaran', $pengeluaran->tanggal_pengeluaran ? \Illuminate\Support\Carbon::parse($pengeluaran->tanggal_pengeluaran)->format('Y-m-d') : date('Y-m-d')) }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <input type="text" name="catatan" value="{{ old('catatan', $pengeluaran->catatan) }}" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection