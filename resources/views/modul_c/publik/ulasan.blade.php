@extends('layouts.public')
@section('title', 'Ulasan')
@section('content')
    <h2 class="mb-1">Ulasan Pengunjung</h2>
    <p class="text-muted">Rata-rata <strong>{{ $rataRata }}</strong> / 5 dari {{ $total }} ulasan.</p>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Tulis ulasan</h5>
                    @include('modul_c._errors')
                    <form method="POST" action="{{ route('ulasan.store') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input name="nama_pengunjung" value="{{ old('nama_pengunjung') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="">Pilih rating</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected((int) old('rating') === $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Komentar (boleh kosong)</label>
                            <textarea name="komentar" rows="3" maxlength="500" class="form-control">{{ old('komentar') }}</textarea>
                        </div>
                        <button class="btn btn-danger">Kirim ulasan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            @forelse ($daftar as $u)
                <div class="card shadow-sm mb-2">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $u->nama_pengunjung }}</strong>
                            <span class="text-muted small">{{ $u->tanggal_ulasan->format('d-m-Y') }}</span>
                        </div>
                        <div class="text-warning">{{ str_repeat('★', $u->rating) }}<span class="text-muted">{{ str_repeat('★', 5 - $u->rating) }}</span></div>
                        @if ($u->komentar)<div>{{ $u->komentar }}</div>@endif
                    </div>
                </div>
            @empty
                <div class="alert alert-secondary">Belum ada ulasan. Jadilah yang pertama.</div>
            @endforelse
            {{ $daftar->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
