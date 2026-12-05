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

        if ($request->filled('cari')) {
            $query->where('nama_bahan', 'like', '%' . $request->input('cari') . '%');
        }

        if ($request->input('status') === 'menipis') {
            $query->whereColumn('stok_tersedia', '<=', 'batas_minimum');
        }

        $sort = in_array($request->input('sort'), ['nama_bahan', 'stok_tersedia', 'batas_minimum'], true)
            ? $request->input('sort')
            : 'nama_bahan';

        $bahanBaku = $query->orderBy($sort)->paginate(10)->withQueryString();

        return view('modul_d.bahan.index', compact('bahanBaku'));
    }

    public function create()
    {
        return view('modul_d.bahan.form', ['bahan' => new BahanBaku()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100', 'unique:bahan_baku,nama_bahan'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_tersedia' => ['required', 'numeric', 'min:0'],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
        ]);

        BahanBaku::create($validated);

        return redirect()->route('admin.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('modul_d.bahan.form', ['bahan' => $bahanBaku]);
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100', 'unique:bahan_baku,nama_bahan,' . $bahanBaku->id],
            'satuan' => ['required', 'string', 'max:30'],
            'stok_tersedia' => ['required', 'numeric', 'min:0'],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
        ]);

        $bahanBaku->update($validated);

        return redirect()->route('admin.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        $bahanBaku->delete();

        return redirect()->route('admin.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    public function apiIndex()
    {
        return response()->json([
            'status' => 'success',
            'data' => BahanBaku::orderBy('nama_bahan')->get(),
        ]);
    }

    public function apiShow($id)
    {
        $bahan = BahanBaku::find($id);

        if (! $bahan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bahan baku tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $bahan,
        ]);
    }
}