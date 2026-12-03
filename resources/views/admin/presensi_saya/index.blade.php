@extends('layouts.admin')
@section('title', 'Presensi Saya')
@php
    $badge = ['hadir' => 'bg-success', 'izin' => 'bg-info text-dark', 'sakit' => 'bg-warning text-dark', 'alpa' => 'bg-danger'];
@endphp
@section('content')
    <h3 class="mb-3">Presensi Saya</h3>

    <div class="card shadow-sm mb-4" style="max-width: 640px">
        <div class="card-body">
            <div class="text-muted small mb-1">{{ now()->translatedFormat('l, d F Y') }}</div>

            @if (! $hariIni)
                <p class="mb-3">Kamu belum mengisi presensi hari ini.</p>
                @if ($daftarShift->isEmpty())
                    <div class="alert alert-warning mb-0">Belum ada shift. Minta Pemilik menambahkan shift terlebih dahulu.</div>
                @else
                    <form method="POST" action="{{ route('admin.presensi-saya.masuk') }}" class="row g-2 align-items-end mb-3">
                        @csrf
                        <div class="col">
                            <label class="form-label">Shift</label>
                            <select name="shift_id" class="form-select" required>
                                @foreach ($daftarShift as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_shift }} ({{ substr($s->jam_mulai, 0, 5) }}-{{ substr($s->jam_selesai, 0, 5) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto"><button class="btn btn-danger">Absen Masuk</button></div>
                    </form>
                    <form method="POST" action="{{ route('admin.presensi-saya.izin') }}" class="row g-2 align-items-end">
                        @csrf
                        <input type="hidden" name="shift_id" value="{{ $daftarShift->first()->id }}">
                        <div class="col">
                            <label class="form-label">Tidak masuk hari ini?</label>
                            <select name="status_kehadiran" class="form-select">
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                            </select>
                        </div>
                        <div class="col-auto"><button class="btn btn-outline-secondary">Kirim keterangan</button></div>
                    </form>
                @endif
            @else
                <p class="mb-2">
                    Status hari ini:
                    <span class="badge {{ $badge[$hariIni->status_kehadiran] ?? 'bg-secondary' }}">{{ ucfirst($hariIni->status_kehadiran) }}</span>
                    <span class="text-muted">&middot; {{ $hariIni->shift->nama_shift }}</span>
                </p>
                @if ($hariIni->status_kehadiran === 'hadir')
                    <p class="mb-3">
                        Masuk: <strong>{{ substr($hariIni->jam_masuk, 0, 5) }}</strong>
                        &middot; Pulang: <strong>{{ $hariIni->jam_pulang ? substr($hariIni->jam_pulang, 0, 5) : '-' }}</strong>
                    </p>
                    @unless ($hariIni->jam_pulang)
                        <form method="POST" action="{{ route('admin.presensi-saya.pulang') }}">
                            @csrf
                            <button class="btn btn-danger">Absen Pulang</button>
                        </form>
                    @endunless
                @endif
            @endif
        </div>
    </div>

    <h5>Riwayat 30 presensi terakhir</h5>
    <div class="card shadow-sm">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light"><tr><th>Tanggal</th><th>Shift</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($riwayat as $r)
                <tr>
                    <td>{{ $r->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $r->shift->nama_shift }}</td>
                    <td>{{ $r->jam_masuk ? substr($r->jam_masuk, 0, 5) : '-' }}</td>
                    <td>{{ $r->jam_pulang ? substr($r->jam_pulang, 0, 5) : '-' }}</td>
                    <td><span class="badge {{ $badge[$r->status_kehadiran] ?? 'bg-secondary' }}">{{ ucfirst($r->status_kehadiran) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
