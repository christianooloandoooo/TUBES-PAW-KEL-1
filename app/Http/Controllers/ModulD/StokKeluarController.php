<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = StokKeluar::with('bahanBaku', 'user');

        if ($request->filled('bahan')) {
            $query->where('bahan_baku_id', $request->bahan);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_keluar', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_keluar', '<=', $request->sampai);
        }

        return view('modul_d.stok.keluar', [
            'daftar' => $query->latest('tanggal_keluar')->latest('id')->paginate(10)->withQueryString(),
            'daftarBahan' => BahanBaku::orderBy('nama_bahan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah' => 'required|numeric|gt:0|max:9999999',
            'tanggal_keluar' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jumlah.gt' => 'Jumlah harus lebih dari 0.',
            'tanggal_keluar.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ]);

        $error = null;
        DB::transaction(function () use ($data, $request, &$error) {
            // kunci baris supaya dua pengeluaran bersamaan tidak bikin stok minus
            $bahan = BahanBaku::whereKey($data['bahan_baku_id'])->lockForUpdate()->first();
            if ((float) $data['jumlah'] > (float) $bahan->stok) {
                $error = 'Stok '.$bahan->nama_bahan.' tidak cukup (sisa '.(float) $bahan->stok.' '.$bahan->satuan.').';

                return;
            }
            StokKeluar::create($data + ['user_id' => $request->user()->id]);
            $bahan->decrement('stok', $data['jumlah']);
        });

        if ($error) {
            return back()->withInput()->withErrors(['jumlah' => $error]);
        }

        return back()->with('success', 'Stok keluar tercatat, stok bahan berkurang.');
    }
}
