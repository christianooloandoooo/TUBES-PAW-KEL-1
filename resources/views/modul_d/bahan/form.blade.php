@extends('layouts.admin')
@php $edit = $bahan->exists; @endphp
@section('title', $edit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} Bahan Baku</h3>
    <div class="card shadow-sm" style="max-width: 480px">
        <div class="card-body">
            @include('modul_d._errors')
            <form method="POST" action="{{ $edit ? route('admin.bahan.update', $bahan) : route('admin.bahan.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Nama Bahan</label>
                    <input name="nama_bahan" value="{{ old('nama_bahan', $bahan->nama_bahan) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input name="satuan" value="{{ old('satuan', $bahan->satuan) }}" class="form-control" placeholder="kg, liter, pcs" required>
                </div>
                @unless ($edit)
                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" step="0.01" min="0" name="stok" value="{{ old('stok', 0) }}" class="form-control" required>
                    </div>
                @else
                    <div class="mb-3 text-muted small">Stok saat ini {{ rtrim(rtrim($bahan->stok, '0'), '.') ?: 0 }} {{ $bahan->satuan }}. Ubah lewat menu Stok Masuk / Stok Keluar.</div>
                @endunless
                <div class="mb-3">
                    <label class="form-label">Stok Minimum (batas peringatan)</label>
                    <input type="number" step="0.01" min="0" name="stok_minimum" value="{{ old('stok_minimum', $bahan->stok_minimum) }}" class="form-control" required>
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.bahan.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
