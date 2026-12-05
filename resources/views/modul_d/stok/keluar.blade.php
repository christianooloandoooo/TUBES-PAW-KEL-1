@extends('layouts.admin')
@section('title', 'Stok Keluar')
@section('content')
    <h3 class="mb-3">Stok Keluar</h3>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Catat Stok Keluar</h5>
                    @include('modul_d._errors')
                    <form method="POST" action="{{ route('admin.stok-keluar.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Bahan</label>
                            <select name="bahan_baku_id" class="form-select" required>
                                <option value="">Pilih bahan</option>
                                @foreach ($daftarBahan as $b)
                                    <option value="{{ $b->id }}" @selected(old('bahan_baku_id') == $b->id)>{{ $b->nama_bahan }} (sisa {{ rtrim(rtrim($b->stok, '0'), '.') ?: 0 }} {{ $b->satuan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" step="0.01" min="0.01" name="jumlah" value="{{ old('jumlah') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal_keluar" max="{{ today()->toDateString() }}" value="{{ old('tanggal_keluar', today()->toDateString()) }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input name="keterangan" value="{{ old('keterangan') }}" class="form-control" maxlength="255">
                        </div>
                        <button class="btn btn-danger">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <select name="bahan" class="form-select">
                        <option value="">Semua bahan</option>
                        @foreach ($daftarBahan as $b)
                            <option value="{{ $b->id }}" @selected(request('bahan') == $b->id)>{{ $b->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div>
                <div class="col-md-3"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-secondary">Filter</button></div>
            </form>
            <div class="card shadow-sm">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light"><tr><th>Tanggal</th><th>Bahan</th><th>Jumlah</th><th>Keterangan</th><th>Dicatat oleh</th></tr></thead>
                    <tbody>
                    @forelse ($daftar as $s)
                        <tr>
                            <td>{{ $s->tanggal_keluar->format('d-m-Y') }}</td>
                            <td>{{ $s->bahanBaku->nama_bahan }}</td>
                            <td>{{ rtrim(rtrim($s->jumlah, '0'), '.') }} {{ $s->bahanBaku->satuan }}</td>
                            <td>{{ $s->keterangan ?: '-' }}</td>
                            <td>{{ $s->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
