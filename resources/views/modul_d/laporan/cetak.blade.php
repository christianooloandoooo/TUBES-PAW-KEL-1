<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Modul D — Coto Makassar Gowa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()" class="p-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4 class="mb-0">Laporan Modul D — Coto Makassar Gowa</h4>
            <small class="text-muted">Inventori Bahan Baku, Stok & Pengeluaran Operasional</small>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark no-print">Cetak Ulang</button>
    </div>

    @include('modul_d.laporan._isi')
</body>
</html>