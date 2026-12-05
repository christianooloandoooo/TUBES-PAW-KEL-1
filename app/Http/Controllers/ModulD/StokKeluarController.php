<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller
{
    public function index()
    {
        $bahanList = BahanBaku::orderBy('nama_bahan')->get();
        $riwayatKeluar = StokKeluar::with('bahanBaku')->latest('tanggal_keluar')->paginate(10);

        return view('modul_d.stok.keluar', compact('bahanList', 'riwayatKeluar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'tanggal_keluar' => ['required', 'date'],
            'keperluan' => ['nullable', 'string', 'max:150'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $bahan = BahanBaku::lockForUpdate()->findOrFail($validated['bahan_baku_id']);

                if ((float) $bahan->stok_tersedia < (float) $validated['jumlah']) {
                    throw new \RuntimeException('Stok keluar melebihi sisa stok (' . $bahan->stok_tersedia . ' ' . $bahan->satuan . ').');
                }

                StokKeluar::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => auth()->id(),
                    'jumlah' => $validated['jumlah'],
                    'tanggal_keluar' => $validated['tanggal_keluar'],
                    'keperluan' => $validated['keperluan'] ?? 'Pemakaian dapur Coto Makassar Gowa',
                ]);

                $bahan->decrement('stok_tersedia', $validated['jumlah']);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('admin.stok-keluar.index')
            ->with('success', 'Stok keluar berhasil dicatat.');
    }
}