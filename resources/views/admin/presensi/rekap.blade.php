@extends('layouts.admin')
@section('title', 'Rekap Presensi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Rekap Presensi {{ $awal->translatedFormat('F Y') }}</h3>
        <a href="{{ route('admin.presensi.index') }}" class="btn btn-outline-secondary">Lihat Data</a>
    </div>
    <form method="GET" class="row g-2 mb-3" style="max-width: 360px">
        <div class="col"><input type="month" name="bulan" value="{{ $bulan }}" class="form-control"></div>
        <div class="col-auto"><button class="btn btn-secondary">Tampilkan</button></div>
    </form>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Nama</th><th>Role</th><th class="text-center">Hadir</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Alpa</th></tr>
            </thead>
            <tbody>
            @foreach ($baris as $b)
                <tr>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ ucfirst($b->user->role) }}</td>
                    <td class="text-center">{{ $b->hadir }}</td>
                    <td class="text-center">{{ $b->izin }}</td>
                    <td class="text-center">{{ $b->sakit }}</td>
                    <td class="text-center">{{ $b->alpa }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
