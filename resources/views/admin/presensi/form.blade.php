@extends('layouts.admin')
@php $edit = $presensi->exists; @endphp
@section('title', $edit ? 'Edit Presensi' : 'Input Presensi')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Input' }} Presensi</h3>
    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            <form method="POST" action="{{ $edit ? route('admin.presensi.update', $presensi) : route('admin.presensi.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Pengguna</label>
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        @foreach ($daftarUser as $u)
                            <option value="{{ $u->id }}" @selected(old('user_id', $presensi->user_id) == $u->id)>{{ $u->name }} ({{ ucfirst($u->role) }})</option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', optional($presensi->tanggal)->format('Y-m-d')) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Shift</label>
                        <select name="shift_id" class="form-select @error('shift_id') is-invalid @enderror" required>
                            @foreach ($daftarShift as $s)
                                <option value="{{ $s->id }}" @selected(old('shift_id', $presensi->shift_id) == $s->id)>{{ $s->nama_shift }}</option>
                            @endforeach
                        </select>
                        @error('shift_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status_kehadiran" class="form-select">
                        @foreach ($daftarStatus as $s)
                            <option value="{{ $s }}" @selected(old('status_kehadiran', $presensi->status_kehadiran) === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Jam Masuk</label>
                        <input type="time" name="jam_masuk" value="{{ old('jam_masuk', substr($presensi->jam_masuk ?? '', 0, 5)) }}" class="form-control @error('jam_masuk') is-invalid @enderror">
                        @error('jam_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Jam Pulang</label>
                        <input type="time" name="jam_pulang" value="{{ old('jam_pulang', substr($presensi->jam_pulang ?? '', 0, 5)) }}" class="form-control @error('jam_pulang') is-invalid @enderror">
                        @error('jam_pulang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-text mb-3">Jam diabaikan untuk status izin, sakit, dan alpa.</div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.presensi.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
