<?php

namespace App\Http\Controllers\ModulC\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Ulasan::query()
            ->when($request->integer('rating') >= 1 && $request->integer('rating') <= 5, fn ($q) => $q->where('rating', $request->integer('rating')))
            ->orderByDesc('tanggal_ulasan')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('modul_c.admin.ulasan.index', [
            'daftar' => $daftar,
            'rataRata' => round((float) Ulasan::avg('rating'), 1),
            'total' => Ulasan::count(),
        ]);
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
