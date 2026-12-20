@extends('layouts.public')
@section('title', 'Pesanan diterima')
@use('App\Support\StatusPesanan')
@section('content')
    <div class="mx-auto" style="max-width: 640px">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Pesanan diterima</h2>
            <p class="text-muted mb-0">Nomor pesanan <strong>#{{ $pesanan->id }}</strong> untuk meja {{ $pesanan->meja->nomor_meja ?? '-' }}.</p>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <span>Status pesanan</span>
                <span class="badge fs-6 {{ StatusPesanan::badge($pesanan->status_pesanan) }}">{{ StatusPesanan::label($pesanan->status_pesanan) }}</span>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <ul class="list-group list-group-flush">
                @foreach ($pesanan->detail as $d)
                    <li class="list-group-item d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold">{{ $d->jumlah }} x {{ $d->menu->nama_menu ?? '(menu dihapus)' }}</div>
                            @if ($d->note)
                                <div class="small text-muted fst-italic">Catatan: "{{ $d->note }}"</div>
                            @endif
                        </div>
                        <span class="text-nowrap">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
                </li>
            </ul>
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ request()->fullUrl() }}" class="btn btn-danger">Muat ulang status</a>
            <a href="{{ url('/menu') }}" class="btn btn-outline-secondary">Pesan lagi</a>
        </div>
        <p class="text-muted small text-center mt-3">Simpan halaman ini untuk memantau status pesananmu. Pembayaran dilakukan di kasir.</p>
    </div>
@endsection
