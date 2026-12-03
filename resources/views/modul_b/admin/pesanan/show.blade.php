@extends('layouts.admin')
@section('title', 'Pesanan #'.$pesanan->id)
@use('App\Support\StatusPesanan')
@php
    $berikutnya = StatusPesanan::berikutnya($pesanan->status_pesanan);
    $bisaBatal = StatusPesanan::bisaDibatalkan($pesanan->status_pesanan);
@endphp
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h3 class="mb-0">Pesanan #{{ $pesanan->id }}
            <span class="badge fs-6 {{ StatusPesanan::badge($pesanan->status_pesanan) }}">{{ StatusPesanan::label($pesanan->status_pesanan) }}</span>
        </h3>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary">Kembali ke daftar</a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Menu</th><th class="text-end">Harga</th><th class="text-end">Jumlah</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($pesanan->detail as $d)
                            <tr>
                                <td>{{ $d->menu->nama_menu ?? '(menu dihapus)' }}</td>
                                <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $d->jumlah }}</td>
                                <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Meja</dt><dd class="col-7">{{ $pesanan->meja->nomor_meja ?? '-' }}</dd>
                        <dt class="col-5">Pelanggan</dt><dd class="col-7">{{ $pesanan->nama_pelanggan ?? '-' }}</dd>
                        <dt class="col-5">Waktu pesan</dt><dd class="col-7 mb-0">{{ $pesanan->waktu_pesan->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>

            @if ($berikutnya || $bisaBatal)
                <div class="card shadow-sm">
                    <div class="card-body d-grid gap-2">
                        @if ($berikutnya)
                            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status_pesanan" value="{{ $berikutnya }}">
                                <button class="btn btn-danger w-100">{{ StatusPesanan::teksTombol($berikutnya) }}</button>
                            </form>
                        @endif
                        @if ($bisaBatal)
                            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status_pesanan" value="{{ StatusPesanan::DIBATALKAN }}">
                                <button class="btn btn-outline-danger w-100">Batalkan pesanan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <div class="text-muted small">Pesanan ini sudah final, statusnya tidak bisa diubah lagi.</div>
            @endif
        </div>
    </div>
@endsection
