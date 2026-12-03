@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h3 class="mb-3">Dashboard</h3>
    <div class="alert alert-info">
        Halo, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }}).
        Ringkasan penjualan, reservasi, dan stok akan ditambahkan oleh Modul D.
    </div>
@endsection
