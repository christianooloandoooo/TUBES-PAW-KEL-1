<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Pengeluaran;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $bahanList = BahanBaku::orderBy('nama_bahan')->get();
        $riwayatMasuk = StokMasuk::with('bahanBaku')->latest('tanggal_masuk')->paginate(10);

        return view('modul_d.stok.masuk', compact('bahanList', 'riwayatMasuk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'harga_satuan' => ['nullable', 'numeric', 'min:0'],
            'tanggal_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'catat_pengeluaran' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($validated['bahan_baku_id']);
            $hargaSatuan = (float) ($validated['harga_satuan'] ?? 0);

            StokMasuk::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => auth()->id(),
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $hargaSatuan,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $bahan->increment('stok_tersedia', $validated['jumlah']);

            if ($request->boolean('catat_pengeluaran') && $hargaSatuan > 0) {
                Pengeluaran::create([
                    'user_id' => auth()->id(),
                    'judul_pengeluaran' => 'Pembelian ' . $bahan->nama_bahan . ' (' . $validated['jumlah'] . ' ' . $bahan->satuan . ')',
                    'kategori' => 'Bahan Baku',
                    'nominal' => (float) $validated['jumlah'] * $hargaSatuan,
                    'tanggal_pengeluaran' => $validated['tanggal_masuk'],
                    'catatan' => $validated['keterangan'] ?? 'Otomatis dari stok masuk',
                ]);
            }
        });

        return redirect()->route('admin.stok-masuk.index')
            ->with('success', 'Stok masuk berhasil dicatat.');
    }
}