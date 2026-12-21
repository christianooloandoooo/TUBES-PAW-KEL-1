
@extends('layouts.admin')

@section('title', 'Kelola Meja')

@php
    $badge = [
        'kosong' => 'bg-success',
        'dipesan' => 'bg-primary',
        'terpakai' => 'bg-danger',
        'perlu_dibersihkan' => 'bg-warning text-dark',
    ];

    $labelStatus = [
        'kosong' => 'Kosong',
        'dipesan' => 'Dipesan',
        'terpakai' => 'Terpakai',
        'perlu_dibersihkan' => 'Perlu dibersihkan',
    ];

    $statusManual = [
        'kosong' => 'Kosong',
        'terpakai' => 'Terpakai',
        'perlu_dibersihkan' => 'Perlu dibersihkan',
    ];
@endphp

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Meja</h3>

        @if (auth()->user()->isPemilik())
            <a href="{{ route('admin.meja.create') }}" class="btn btn-danger">
                + Tambah Meja
            </a>
        @endif
    </div>

    {{-- Keterangan status --}}
    <div class="alert alert-light border mb-3">
        <div class="fw-semibold mb-2">Keterangan Status Meja</div>

        <div class="d-flex flex-wrap gap-3 small">
            <span><span class="badge bg-success">Kosong</span> Siap digunakan</span>
            <span><span class="badge bg-primary">Dipesan</span> Memiliki reservasi hari ini</span>
            <span><span class="badge bg-danger">Terpakai</span> Sedang digunakan pelanggan</span>
            <span><span class="badge bg-warning text-dark">Perlu dibersihkan</span> Menunggu dibersihkan</span>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="row g-2 mb-3" style="max-width: 420px">
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Semua status</option>

                @foreach ($labelStatus as $v => $l)
                    <option value="{{ $v }}" @selected(request('status') === $v)>
                        {{ $l }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <button class="btn btn-secondary">Filter</button>
        </div>
    </form>

    {{-- Daftar meja --}}
    <div class="row g-3">

        @forelse ($meja as $m)

            @php
                $statusTampilan = $m->status_tampilan;
            @endphp

            <div class="col-6 col-md-4 col-xl-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="mb-1">
                                Meja {{ $m->nomor_meja }}
                            </h5>

                            <span class="badge {{ $badge[$statusTampilan] ?? 'bg-secondary' }}">
                                {{ $labelStatus[$statusTampilan] ?? $statusTampilan }}
                            </span>
                        </div>

                        <div class="text-muted small mb-3">
                            Kapasitas {{ $m->kapasitas }} orang
                        </div>

                        {{-- Informasi sesuai status --}}
                        @if ($statusTampilan === 'dipesan')
                            <div class="alert alert-primary py-2 px-2 small mb-2">
                                <strong>Ada reservasi hari ini.</strong>
                                Ubah menjadi Terpakai saat pelanggan datang.
                            </div>
                        @elseif ($statusTampilan === 'terpakai')
                            <div class="alert alert-danger py-2 px-2 small mb-2">
                                Meja sedang digunakan pelanggan.
                            </div>
                        @elseif ($statusTampilan === 'perlu_dibersihkan')
                            <div class="alert alert-warning py-2 px-2 small mb-2">
                                Bersihkan meja sebelum mengubah status menjadi Kosong.
                            </div>
                        @else
                            <div class="alert alert-success py-2 px-2 small mb-2">
                                Meja siap digunakan.
                            </div>
                        @endif

                        {{-- Status operasional --}}
                        <form
                            method="POST"
                            action="{{ route('admin.meja.status', $m) }}"
                            class="mb-2"
                        >
                            @csrf
                            @method('PATCH')

                            <label class="form-label small fw-semibold mb-1">
                                Status Operasional
                            </label>

                            <div class="d-flex gap-1">
                                <select
                                    name="status_meja"
                                    class="form-select form-select-sm"
                                >
                                    @foreach ($statusManual as $v => $l)
                                        <option
                                            value="{{ $v }}"
                                            @selected($m->status_meja === $v)
                                        >
                                            {{ $l }}
                                        </option>
                                    @endforeach
                                </select>

                                <button class="btn btn-sm btn-outline-secondary">
                                    Ubah
                                </button>
                            </div>
                        </form>

                        @if (auth()->user()->isPemilik())

                            <a
                                href="{{ route('admin.meja.edit', $m) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.meja.destroy', $m) }}"
                                class="d-inline"
                                onsubmit="return confirm('Hapus meja ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>

                        @endif

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-secondary">
                    Belum ada data meja.
                </div>
            </div>

        @endforelse

    </div>

@endsection
