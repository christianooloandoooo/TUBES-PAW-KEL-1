@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h4>Laporan Stok & Pengeluaran</h4>
    @include('modul_d.nav_admin')

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="date" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div class="col-md-3">
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        <div class="col-md-6 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
            <a href="{{ route('admin.laporan.cetak', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank" class="btn btn-secondary">Cetak</a>
            <a href="{{ route('admin.laporan.csv', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-success">Export CSV</a>
        </div>
    </form>

    @include('modul_d.laporan._isi')
</div>
@endsection