@extends('layouts.public')
@section('title', 'Reservasi Meja')
@section('content')
    <h2 class="mb-1">Reservasi Meja</h2>
    <p class="text-muted">Isi data berikut, sistem akan memilihkan meja yang sesuai. Jam buka {{ $jamBuka }} sampai {{ $jamTutup }}.</p>

    <div class="card shadow-sm" style="max-width: 560px">
        <div class="card-body">
            @include('modul_c._errors')
            @if ($kapasitasMaks === 0)
                <div class="alert alert-warning">Data meja belum tersedia, reservasi belum bisa dilakukan.</div>
            @endif
            <form method="POST" action="{{ route('reservasi.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No HP / WhatsApp</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="081234567890" required>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_reservasi" min="{{ today()->toDateString() }}" value="{{ old('tanggal_reservasi', today()->toDateString()) }}" class="form-control" required>
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Jam</label>
                        <input type="time" name="waktu_reservasi" min="{{ $jamBuka }}" max="{{ $jamTutup }}" value="{{ old('waktu_reservasi') }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah orang @if ($kapasitasMaks)<span class="text-muted small">(maksimal {{ $kapasitasMaks }})</span>@endif</label>
                    <input type="number" min="1" max="{{ $kapasitasMaks ?: 50 }}" name="jumlah_orang" value="{{ old('jumlah_orang', 2) }}" class="form-control" required>
                </div>
                <button class="btn btn-danger">Kirim reservasi</button>
            </form>
        </div>
    </div>
@endsection
