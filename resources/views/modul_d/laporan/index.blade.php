@extends('layouts.admin')
@section('title', 'Laporan')
@section('content')
    <h3 class="mb-3">Laporan</h3>
    @include('modul_d._errors')
    <form method="GET" class="row g-2 mb-3 align-items-end">
        <div class="col-md-3"><label class="form-label small mb-0">Dari</label><input type="date" name="dari" value="{{ $dari->toDateString() }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label small mb-0">Sampai</label><input type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="form-control"></div>
        <div class="col-md-6">
            <button class="btn btn-secondary">Tampilkan</button>
            <a class="btn btn-outline-success" href="{{ route('admin.laporan.csv', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}">Export CSV</a>
            <a class="btn btn-outline-danger" target="_blank" href="{{ route('admin.laporan.cetak', ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]) }}">Cetak / Simpan PDF</a>
        </div>
    </form>
    <p class="text-muted">Periode {{ $dari->format('d-m-Y') }} s.d. {{ $sampai->format('d-m-Y') }}. Penjualan dihitung dari pesanan berstatus selesai.</p>
    @include('modul_d.laporan._isi')
@endsection
