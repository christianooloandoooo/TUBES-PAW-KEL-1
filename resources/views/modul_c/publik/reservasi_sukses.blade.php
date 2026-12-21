
@extends('layouts.public')
@section('title', 'Reservasi Terkirim')
@section('content')
    <div class="mx-auto" style="max-width: 620px">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Reservasi Terkirim</h2>
            <p class="text-muted mb-0">
                Terima kasih, <strong>{{ $reservasi->nama_pelanggan }}</strong>. Kode reservasi Anda <strong>#{{ $reservasi->id }}</strong>.
            </p>
        </div>

        {{-- Preview Meja & Status Konfirmasi --}}
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="small text-muted">Status Konfirmasi</div>
                        @if ($reservasi->status_reservasi === 'menunggu')
                            <div class="fw-bold">Menunggu Konfirmasi Staf</div>
                        @elseif ($reservasi->status_reservasi === 'dikonfirmasi')
                            <div class="fw-bold text-primary">Terkonfirmasi &amp; Meja Terassign</div>
                        @else
                            <div class="fw-bold">{{ ucfirst($reservasi->status_reservasi) }}</div>
                        @endif
                    </div>
                    <span class="badge fs-6 {{ \App\Support\ReservasiMeja::badge($reservasi->status_reservasi) }}">
                        {{ $reservasi->status_reservasi === 'menunggu' ? 'Menunggu Konfirmasi' : ucfirst($reservasi->status_reservasi) }}
                    </span>
                </div>

                <div class="bg-light rounded-3 p-3 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Alokasi Meja</span>
                        <span class="fw-semibold">
                            Meja {{ $reservasi->meja->nomor_meja }} (kapasitas {{ $reservasi->meja->kapasitas }} orang)
                        </span>
                    </div>
                    <div class="text-muted">
                        @if ($reservasi->status_reservasi === 'menunggu')
                            Meja sementara sudah dialokasikan untuk jadwal Anda. Staf kami akan menghubungi nomor <strong>{{ $reservasi->no_hp }}</strong> untuk konfirmasi final.
                        @elseif ($reservasi->status_reservasi === 'dikonfirmasi')
                            Meja sudah terassign dan siap menyambut kedatangan Anda sesuai jadwal.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <th style="width:40%">Kode Reservasi</th>
                        <td>#{{ $reservasi->id }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $reservasi->tanggal_reservasi->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jam Kedatangan</th>
                        <td>{{ substr($reservasi->waktu_reservasi, 0, 5) }} WIB</td>
                    </tr>
                    <tr>
                        <th>Perkiraan Durasi</th>
                        <td>{{ \App\Support\ReservasiMeja::DURASI_PILIHAN[$reservasi->durasi_menit] ?? (($reservasi->durasi_menit ?: 120).' menit') }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Orang</th>
                        <td>{{ $reservasi->jumlah_orang }} orang</td>
                    </tr>
                    <tr>
                        <th>No HP / WhatsApp</th>
                        <td>{{ $reservasi->no_hp }}</td>
                    </tr>
                    @if ($reservasi->catatan)
                        <tr>
                            <th>Catatan Khusus</th>
                            <td>{{ $reservasi->catatan }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ request()->fullUrl() }}" class="btn btn-danger">Muat Ulang Status</a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
        </div>

        <p class="text-muted small text-center mt-3">
            Simpan halaman ini untuk memantau status konfirmasi reservasi Anda.
        </p>
    </div>
@endsection
