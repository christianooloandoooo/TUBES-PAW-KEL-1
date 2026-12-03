@extends('layouts.admin')
@php $edit = $shift->exists; @endphp
@section('title', $edit ? 'Edit Shift' : 'Tambah Shift')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} Shift</h3>
    <div class="card shadow-sm" style="max-width: 480px">
        <div class="card-body">
            <form method="POST" action="{{ $edit ? route('admin.shift.update', $shift) : route('admin.shift.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Nama Shift</label>
                    <input name="nama_shift" value="{{ old('nama_shift', $shift->nama_shift) }}" class="form-control @error('nama_shift') is-invalid @enderror" required>
                    @error('nama_shift')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="{{ old('jam_mulai', substr($shift->jam_mulai ?? '', 0, 5)) }}" class="form-control @error('jam_mulai') is-invalid @enderror" required>
                        @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="{{ old('jam_selesai', substr($shift->jam_selesai ?? '', 0, 5)) }}" class="form-control @error('jam_selesai') is-invalid @enderror" required>
                        @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.shift.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
