@extends('layouts.admin')
@php $edit = $meja->exists; @endphp
@section('title', $edit ? 'Edit Meja' : 'Tambah Meja')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} Meja</h3>
    <div class="card shadow-sm" style="max-width: 480px">
        <div class="card-body">
            @include('modul_c._errors')
            <form method="POST" action="{{ $edit ? route('admin.meja.update', $meja) : route('admin.meja.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Nomor Meja</label>
                    <input name="nomor_meja" value="{{ old('nomor_meja', $meja->nomor_meja) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas (orang)</label>
                    <input type="number" min="1" max="50" name="kapasitas" value="{{ old('kapasitas', $meja->kapasitas) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status_meja" class="form-select">
                        @foreach ($daftarStatus as $v => $l)
                            <option value="{{ $v }}" @selected(old('status_meja', $meja->status_meja) === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.meja.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
