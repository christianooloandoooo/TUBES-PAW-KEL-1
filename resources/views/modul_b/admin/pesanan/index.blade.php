@extends('layouts.admin')
@section('title', 'Pesanan')
@use('App\Support\StatusPesanan')
@section('content')
    <h3 class="mb-3">Pesanan</h3>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.pesanan.index', request()->except(['status', 'page'])) }}"
           class="btn btn-sm {{ request('status') ? 'btn-outline-dark' : 'btn-dark' }}">
            Semua <span class="badge text-bg-light">{{ $jumlahPerStatus->sum() }}</span>
        </a>
        @foreach (StatusPesanan::LABEL as $kode => $label)
            <a href="{{ route('admin.pesanan.index', array_merge(request()->except('page'), ['status' => $kode])) }}"
               class="btn btn-sm {{ request('status') === $kode ? 'btn-dark' : 'btn-outline-dark' }}">
                {{ $label }} <span class="badge text-bg-light">{{ $jumlahPerStatus[$kode] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <form method="GET" class="card card-body shadow-sm mb-3">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1" for="q">Cari nama pelanggan atau nomor meja</label>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1" for="tanggal">Tanggal pesan</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small mb-1" for="urut">Urutkan</label>
                <select id="urut" name="urut" class="form-select">
                    <option value="">Terbaru</option>
                    <option value="terlama" @selected(request('urut') === 'terlama')>Terlama</option>
                    <option value="total_desc" @selected(request('urut') === 'total_desc')>Total terbesar</option>
                    <option value="total_asc" @selected(request('urut') === 'total_asc')>Total terkecil</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-dark flex-grow-1">Terapkan</button>
                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>No. pesanan</th><th>Waktu</th><th>Meja</th><th>Pelanggan</th><th class="text-end">Item</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($daftar as $p)
                    <tr>
                        <td>#{{ $p->id }}</td>
                        <td class="text-nowrap">{{ $p->waktu_pesan->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->meja->nomor_meja ?? '-' }}</td>
                        <td>{{ $p->nama_pelanggan ?? '-' }}</td>
                        <td class="text-end">{{ $p->detail_count }}</td>
                        <td class="text-end text-nowrap">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td><span class="badge {{ StatusPesanan::badge($p->status_pesanan) }}">{{ StatusPesanan::label($p->status_pesanan) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pesanan.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <form method="POST" action="{{ route('admin.pesanan.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pesanan #{{ $p->id }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan yang cocok dengan filter ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
