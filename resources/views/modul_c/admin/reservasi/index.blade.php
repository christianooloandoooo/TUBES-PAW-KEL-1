@extends('layouts.admin')
@section('title', 'Reservasi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Reservasi</h3>
        <a href="{{ route('admin.reservasi.create') }}" class="btn btn-danger">+ Input Reservasi</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau no HP"></div>
        <div class="col-md-2"><input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"></div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="urut" class="form-select">
                <option value="">Terbaru</option>
                <option value="terlama" @selected(request('urut') === 'terlama')>Terlama</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary">Filter</button>
            <a href="{{ route('admin.reservasi.index') }}" class="btn btn-link">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Jam</th><th>Nama</th><th>No HP</th><th>Orang</th><th>Meja</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($daftar as $r)
                <tr>
                    <td>{{ $r->tanggal_reservasi->format('d-m-Y') }}</td>
                    <td>{{ substr($r->waktu_reservasi, 0, 5) }} <span class="text-muted small">({{ $r->durasi_menit ?? 120 }}m)</span></td>
                    <td>
                        <div>{{ $r->nama_pelanggan }}</div>
                        @if ($r->catatan)
                            <div class="small text-muted">{{ $r->catatan }}</div>
                        @endif
                    </td>
                    <td>{{ $r->no_hp }}</td>
                    <td>{{ $r->jumlah_orang }}</td>
                    <td>{{ $r->meja->nomor_meja }}</td>
                    <td><span class="badge {{ \App\Support\ReservasiMeja::badge($r->status_reservasi) }}">{{ ucfirst($r->status_reservasi) }}</span></td>
                    <td class="text-end">
                        @foreach (\App\Support\ReservasiMeja::ALUR[$r->status_reservasi] as $ke)
                            <form method="POST" action="{{ route('admin.reservasi.status', $r) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status_reservasi" value="{{ $ke }}">
                                <button class="btn btn-sm {{ $ke === 'dibatalkan' ? 'btn-outline-danger' : 'btn-outline-success' }}" @if ($ke === 'dibatalkan') onclick="return confirm('Batalkan reservasi ini?')" @endif>{{ ['dikonfirmasi' => 'Konfirmasi', 'selesai' => 'Selesai', 'dibatalkan' => 'Batalkan'][$ke] }}</button>
                            </form>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
