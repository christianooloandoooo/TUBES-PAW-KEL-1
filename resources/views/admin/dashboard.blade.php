@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h3 class="mb-1">Dashboard</h3>
    <p class="text-muted">Halo, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }}). Ringkasan hari ini, {{ today()->format('d-m-Y') }}.</p>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Pesanan hari ini</div><div class="fs-3 fw-bold">{{ $pesananHariIni }}</div><div class="small text-muted">{{ $pesananAktif }} masih berjalan</div></div></div></div>
        @if (auth()->user()->isPemilik())
            <div class="col-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Pendapatan hari ini</div><div class="fs-3 fw-bold">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div><div class="small text-muted">dari pesanan selesai</div></div></div></div>
        @endif
        <div class="col-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Reservasi hari ini</div><div class="fs-3 fw-bold">{{ $reservasiHariIni }}</div><a href="{{ route('admin.reservasi.index', ['tanggal' => today()->toDateString()]) }}" class="small">Lihat</a></div></div></div>
        <div class="col-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Staf hadir hari ini</div><div class="fs-3 fw-bold">{{ $presensiHariIni }}</div></div></div></div>
    </div>

    @if (auth()->user()->isPemilik())
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Pendapatan bulan ini</div><div class="fs-4 fw-bold">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div></div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Pengeluaran bulan ini</div><div class="fs-4 fw-bold">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</div></div></div></div>
            <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Selisih bulan ini</div>@php $selisih = $pendapatanBulanIni - $pengeluaranBulanIni; @endphp<div class="fs-4 fw-bold {{ $selisih < 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($selisih, 0, ',', '.') }}</div></div></div></div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold">Bahan baku menipis</div>
        @if ($bahanMenipis->isEmpty())
            <div class="card-body text-muted">Semua stok masih aman.</div>
        @else
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Bahan</th><th>Sisa</th><th>Minimum</th></tr></thead>
                <tbody>
                @foreach ($bahanMenipis as $b)
                    <tr><td>{{ $b->nama_bahan }}</td><td class="text-danger fw-semibold">{{ rtrim(rtrim($b->stok, '0'), '.') ?: 0 }} {{ $b->satuan }}</td><td>{{ rtrim(rtrim($b->stok_minimum, '0'), '.') ?: 0 }} {{ $b->satuan }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
