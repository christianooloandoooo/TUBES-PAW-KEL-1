<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = StokMasuk::with('bahanBaku', 'user');

        if ($request->filled('bahan')) {
            $query->where('bahan_baku_id', $request->bahan);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_masuk', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_masuk', '<=', $request->sampai);
        }

        return view('modul_d.stok.masuk', [
            'daftar' => $query->latest('tanggal_masuk')->latest('id')->paginate(10)->withQueryString(),
            'daftarBahan' => BahanBaku::orderBy('nama_bahan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah' => 'required|numeric|gt:0|max:9999999',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jumlah.gt' => 'Jumlah harus lebih dari 0.',
            'tanggal_masuk.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ]);

        DB::transaction(function () use ($data, $request) {
            StokMasuk::create($data + ['user_id' => $request->user()->id]);
            // stok bertambah otomatis
            BahanBaku::whereKey($data['bahan_baku_id'])->increment('stok', $data['jumlah']);
        });

        return back()->with('success', 'Stok masuk tercatat, stok bahan bertambah.');
    }
}
