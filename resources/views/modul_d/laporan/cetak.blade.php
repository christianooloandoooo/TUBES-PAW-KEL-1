<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $dari->format('d-m-Y') }} - {{ $sampai->format('d-m-Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>@media print { .no-print { display: none; } } body { padding: 24px; }</style>
</head>
<body onload="window.print()">
    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-danger btn-sm">Cetak / Simpan sebagai PDF</button>
        <span class="text-muted small ms-2">Di jendela cetak pilih "Save as PDF" sebagai printer.</span>
    </div>
    <h3 class="mb-0">Laporan Rumah Makan Coto Makassar Gowa</h3>
    <p class="text-muted">Periode {{ $dari->format('d-m-Y') }} s.d. {{ $sampai->format('d-m-Y') }}</p>
    @include('modul_d.laporan._isi')
</body>
</html>
