@extends('layouts.admin')
@section('title', 'Kelola Meja')
@php
    $badge = ['kosong' => 'bg-success', 'terpakai' => 'bg-danger', 'perlu_dibersihkan' => 'bg-warning text-dark'];
@endphp
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Meja</h3>
        @if (auth()->user()->isPemilik())
            <a href="{{ route('admin.meja.create') }}" class="btn btn-danger">+ Tambah Meja</a>
        @endif
    </div>

    <form method="GET" class="row g-2 mb-3" style="max-width: 420px">
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach ($daftarStatus as $v => $l)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Filter</button></div>
    </form>

    <div class="row g-3">
        @forelse ($meja as $m)
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-1">Meja {{ $m->nomor_meja }}</h5>
                            <span class="badge {{ $badge[$m->status_meja] ?? 'bg-secondary' }} align-self-start">{{ $daftarStatus[$m->status_meja] ?? $m->status_meja }}</span>
                        </div>
                        <div class="text-muted small mb-3">Kapasitas {{ $m->kapasitas }} orang</div>
                        <form method="POST" action="{{ route('admin.meja.status', $m) }}" class="d-flex gap-1 mb-2">
                            @csrf @method('PATCH')
                            <select name="status_meja" class="form-select form-select-sm">
                                @foreach ($daftarStatus as $v => $l)
                                    <option value="{{ $v }}" @selected($m->status_meja === $v)>{{ $l }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-outline-secondary">Ubah</button>
                        </form>
                        @if (auth()->user()->isPemilik())
                            <a href="{{ route('admin.meja.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.meja.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus meja ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-secondary">Belum ada data meja.</div></div>
        @endforelse
    </div>
@endsection
