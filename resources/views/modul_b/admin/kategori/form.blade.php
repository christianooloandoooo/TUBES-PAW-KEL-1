@extends('layouts.admin')
@php $edit = $kategori->exists; @endphp
@section('title', $edit ? 'Edit kategori' : 'Tambah kategori')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} kategori</h3>
    @include('modul_b._errors')
    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            <form method="POST" action="{{ $edit ? route('admin.kategori-menu.update', $kategori) : route('admin.kategori-menu.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label" for="nama_kategori">Nama kategori</label>
                    <input id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control @error('nama_kategori') is-invalid @enderror" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="deskripsi">Deskripsi (boleh kosong)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" maxlength="500">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                </div>
                <button class="btn btn-danger">Simpan kategori</button>
                <a href="{{ route('admin.kategori-menu.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
