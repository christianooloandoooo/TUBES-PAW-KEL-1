@extends('layouts.admin')
@php $edit = $user->exists; @endphp
@section('title', $edit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} Pengguna</h3>
    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            <form method="POST" action="{{ $edit ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password {{ $edit ? '(kosongkan jika tidak diubah)' : '' }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $edit ? '' : 'required' }}>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        @foreach (['staf' => 'Staf', 'pemilik' => 'Pemilik'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('role', $user->role ?? 'staf') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
