<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $query = BahanBaku::query();

        if ($request->filled('q')) {
            $query->where('nama_bahan', 'like', '%'.$request->q.'%');
        }
        if ($request->input('filter') === 'menipis') {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        }
        $query->orderBy($request->input('urut') === 'stok' ? 'stok' : 'nama_bahan');

        return view('modul_d.bahan.index', ['daftar' => $query->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('modul_d.bahan.form', ['bahan' => new BahanBaku(['stok' => 0, 'stok_minimum' => 0])]);
    }

    public function store(Request $request)
    {
        BahanBaku::create($this->validasi($request));

        return redirect()->route('admin.bahan.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahan)
    {
        return view('modul_d.bahan.form', compact('bahan'));
    }

    public function update(Request $request, BahanBaku $bahan)
    {
        // stok tidak diubah di sini, hanya lewat stok masuk/keluar supaya riwayatnya tercatat
        $bahan->update($this->validasi($request, $bahan));

        return redirect()->route('admin.bahan.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahan)
    {
        if ($bahan->stokMasuk()->exists() || $bahan->stokKeluar()->exists()) {
            return back()->with('error', 'Bahan ini sudah punya riwayat stok, jadi tidak bisa dihapus.');
        }
        $bahan->delete();

        return back()->with('success', 'Bahan baku dihapus.');
    }

    private function validasi(Request $request, ?BahanBaku $bahan = null): array
    {
        $rules = [
            'nama_bahan' => 'required|string|max:100|unique:bahan_baku,nama_bahan'.($bahan ? ','.$bahan->id : ''),
            'satuan' => 'required|string|max:20',
            'stok_minimum' => 'required|numeric|min:0|max:9999999',
        ];
        if (! $bahan) {
            $rules['stok'] = 'required|numeric|min:0|max:9999999';
        }

        return $request->validate($rules);
    }
}
