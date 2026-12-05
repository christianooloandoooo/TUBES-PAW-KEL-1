@extends('layouts.admin')
@section('title', 'Input Reservasi')
@section('content')
    <h3 class="mb-3">Input Reservasi</h3>
    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            @include('modul_c._errors')
            <form method="POST" action="{{ route('admin.reservasi.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="081234567890" required>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_reservasi" min="{{ today()->toDateString() }}" value="{{ old('tanggal_reservasi', today()->toDateString()) }}" class="form-control" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Jam</label>
                        <input type="time" name="waktu_reservasi" value="{{ old('waktu_reservasi') }}" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Jumlah Orang</label>
                        <input type="number" min="1" max="50" name="jumlah_orang" value="{{ old('jumlah_orang', 2) }}" class="form-control" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Meja</label>
                        <select name="meja_id" class="form-select" required>
                            <option value="">Pilih meja</option>
                            @foreach ($daftarMeja as $m)
                                <option value="{{ $m->id }}" @selected(old('meja_id') == $m->id)>Meja {{ $m->nomor_meja }} ({{ $m->kapasitas }} orang)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.reservasi.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
