@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h4>Stok Keluar Bahan Baku</h4>
    @include('modul_d.nav_admin')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @include('modul_d._errors')

    <form method="POST" action="{{ route('admin.stok-keluar.store') }}" class="card card-body mb-4">
        @csrf
        <div class="mb-2">
            <label class="form-label">Bahan Baku</label>
            <select name="bahan_baku_id" class="form-select" required>
                <option value="">-- Pilih Bahan --</option>
                @foreach ($bahanList as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_bahan }} (Sisa: {{ $b->stok_tersedia }} {{ $b->satuan }})</option>
                @endforeach
            </select>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-6">
                <label class="form-label">Jumlah Keluar</label>
                <input type="number" step="0.01" min="0.01" name="jumlah" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Keluar</label>
                <input type="date" name="tanggal_keluar" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Keperluan</label>
            <input type="text" name="keperluan" class="form-control" placeholder="Produksi kuah Coto / jalangkote">
        </div>
        <button type="submit" class="btn btn-warning">Simpan Stok Keluar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Bahan</th>
                    <th>Jumlah</th>
                    <th>Keperluan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatKeluar as $row)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_keluar)->format('Y-m-d') }}</td>
                        <td>{{ $row->bahanBaku->nama_bahan ?? '-' }}</td>
                        <td>-{{ $row->jumlah }}</td>
                        <td>{{ $row->keperluan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Belum ada riwayat stok keluar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $riwayatKeluar->links() }}
</div>
@endsection