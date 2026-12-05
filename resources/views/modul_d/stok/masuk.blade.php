@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h4>Stok Masuk Bahan Baku</h4>
    @include('modul_d.nav_admin')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @include('modul_d._errors')

    <form method="POST" action="{{ route('admin.stok-masuk.store') }}" class="card card-body mb-4">
        @csrf
        <div class="mb-2">
            <label class="form-label">Bahan Baku</label>
            <select name="bahan_baku_id" class="form-select" required>
                <option value="">-- Pilih Bahan --</option>
                @foreach ($bahanList as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_bahan }} (Stok: {{ $b->stok_tersedia }} {{ $b->satuan }})</option>
                @endforeach
            </select>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <label class="form-label">Jumlah Masuk</label>
                <input type="number" step="0.01" min="0.01" name="jumlah" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" step="0.01" min="0" name="harga_satuan" value="0" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>
        </div>
        <div class="mb-2">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="catat_pengeluaran" value="1" class="form-check-input" id="catatPengeluaran">
            <label class="form-check-label" for="catatPengeluaran">Catat ke Pengeluaran Operasional</label>
        </div>
        <button type="submit" class="btn btn-success">Simpan Stok Masuk</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Bahan</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatMasuk as $row)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_masuk)->format('Y-m-d') }}</td>
                        <td>{{ $row->bahanBaku->nama_bahan ?? '-' }}</td>
                        <td>+{{ $row->jumlah }}</td>
                        <td>Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $row->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada riwayat stok masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $riwayatMasuk->links() }}
</div>
@endsection