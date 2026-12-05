@extends('layouts.admin')
@php $edit = $pengeluaran->exists; @endphp
@section('title', $edit ? 'Edit Pengeluaran' : 'Catat Pengeluaran')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Catat' }} Pengeluaran</h3>
    <div class="card shadow-sm" style="max-width: 520px">
        <div class="card-body">
            @include('modul_d._errors')
            <form method="POST" action="{{ $edit ? route('admin.pengeluaran.update', $pengeluaran) : route('admin.pengeluaran.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_pengeluaran" max="{{ today()->toDateString() }}" value="{{ old('tanggal_pengeluaran', optional($pengeluaran->tanggal_pengeluaran)->toDateString()) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_pengeluaran" class="form-select" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $k)
                            <option @selected(old('kategori_pengeluaran', $pengeluaran->kategori_pengeluaran) === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" min="1" step="1" name="nominal" value="{{ old('nominal', $edit ? (int) $pengeluaran->nominal : '') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input name="keterangan" value="{{ old('keterangan', $pengeluaran->keterangan) }}" class="form-control" maxlength="255">
                </div>
                <button class="btn btn-danger">Simpan</button>
                <a href="{{ route('admin.pengeluaran.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
