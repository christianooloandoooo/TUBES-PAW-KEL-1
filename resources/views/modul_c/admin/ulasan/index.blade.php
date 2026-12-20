@extends('layouts.admin')
@section('title', 'Ulasan')
@use('App\Models\Ulasan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Ulasan Pengunjung</h3>
        <div class="text-muted">Rata-rata <strong>{{ $rataRata }}</strong> / 5 dari {{ $total }} ulasan tampil</div>
    </div>
    <form method="GET" class="row g-2 mb-3" style="max-width: 520px">
        <div class="col">
            <select name="rating" class="form-select">
                <option value="">Semua rating</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected((int) request('rating') === $i)>{{ $i }} bintang</option>
                @endfor
            </select>
        </div>
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="{{ Ulasan::STATUS_TAMPIL }}" @selected(request('status') === Ulasan::STATUS_TAMPIL)>Tampil</option>
                <option value="{{ Ulasan::STATUS_MENUNGGU }}" @selected(request('status') === Ulasan::STATUS_MENUNGGU)>Menunggu Moderasi</option>
                <option value="{{ Ulasan::STATUS_DISEMBUNYIKAN }}" @selected(request('status') === Ulasan::STATUS_DISEMBUNYIKAN)>Disembunyikan</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Filter</button></div>
    </form>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Nama</th><th>Rating</th><th>Komentar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @forelse ($daftar as $u)
                    <tr>
                        <td class="text-nowrap">{{ $u->tanggal_ulasan->format('d-m-Y') }}</td>
                        <td>
                            <div>{{ $u->nama_pengunjung }}</div>
                            @if ($u->labelJenisKunjungan() || $u->menu_favorit)
                                <div class="small text-muted">
                                    {{ $u->labelJenisKunjungan() }}{{ $u->labelJenisKunjungan() && $u->menu_favorit ? ' · ' : '' }}{{ $u->menu_favorit }}
                                </div>
                            @endif
                        </td>
                        <td class="text-warning text-nowrap">{{ str_repeat('★', $u->rating) }}<span class="text-muted">{{ str_repeat('★', 5 - $u->rating) }}</span></td>
                        <td>{{ $u->komentar ?: '-' }}</td>
                        <td>
                            @php
                                $badgeMod = match ($u->status_moderasi) {
                                    Ulasan::STATUS_MENUNGGU => 'bg-warning text-dark',
                                    Ulasan::STATUS_DISEMBUNYIKAN => 'bg-secondary',
                                    default => 'bg-success',
                                };
                            @endphp
                            <span class="badge {{ $badgeMod }}">{{ ucfirst($u->status_moderasi ?? 'tampil') }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if (auth()->user()->isPemilik())
                                @if ($u->status_moderasi !== Ulasan::STATUS_TAMPIL)
                                    <form method="POST" action="{{ route('admin.ulasan.moderasi', $u) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_moderasi" value="{{ Ulasan::STATUS_TAMPIL }}">
                                        <button class="btn btn-sm btn-outline-success">Tampilkan</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.ulasan.moderasi', $u) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_moderasi" value="{{ Ulasan::STATUS_DISEMBUNYIKAN }}">
                                        <button class="btn btn-sm btn-outline-secondary">Sembunyikan</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.ulasan.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada ulasan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
