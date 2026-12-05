@extends('layouts.public')
@section('title', 'Reservasi Terkirim')
@section('content')
    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            <h3 class="mb-3">Reservasi terkirim</h3>
            <p>Terima kasih, <strong>{{ $reservasi->nama_pelanggan }}</strong>. Reservasimu sudah kami terima dan menunggu konfirmasi dari staf.</p>
            <table class="table table-sm mb-3">
                <tr><th style="width:40%">Kode</th><td>#{{ $reservasi->id }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $reservasi->tanggal_reservasi->format('d-m-Y') }}</td></tr>
                <tr><th>Jam</th><td>{{ substr($reservasi->waktu_reservasi, 0, 5) }}</td></tr>
                <tr><th>Jumlah orang</th><td>{{ $reservasi->jumlah_orang }}</td></tr>
                <tr><th>Meja</th><td>{{ $reservasi->meja->nomor_meja }}</td></tr>
                <tr><th>Status</th><td><span class="badge {{ \App\Support\ReservasiMeja::badge($reservasi->status_reservasi) }}">{{ ucfirst($reservasi->status_reservasi) }}</span></td></tr>
            </table>
            <p class="text-muted small">Simpan halaman ini. Meja ditahan maksimal {{ \App\Support\ReservasiMeja::DURASI_MENIT / 60 }} jam dari jam reservasi.</p>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke beranda</a>
        </div>
    </div>
@endsection
