<?php

namespace App\Http\Controllers\ModulC\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Ulasan::query()
            ->when($request->integer('rating') >= 1 && $request->integer('rating') <= 5, fn ($q) => $q->where('rating', $request->integer('rating')))
            ->when(
                in_array($request->input('status'), [Ulasan::STATUS_TAMPIL, Ulasan::STATUS_MENUNGGU, Ulasan::STATUS_DISEMBUNYIKAN], true),
                fn ($q) => $q->where('status_moderasi', $request->input('status'))
            )
            ->orderByDesc('tanggal_ulasan')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('modul_c.admin.ulasan.index', [
            'daftar' => $daftar,
            'rataRata' => round((float) Ulasan::tampil()->avg('rating'), 1),
            'total' => Ulasan::tampil()->count(),
        ]);
    }

    public function moderasi(Request $request, Ulasan $ulasan)
    {
        $data = $request->validate([
            'status_moderasi' => ['required', Rule::in([Ulasan::STATUS_TAMPIL, Ulasan::STATUS_DISEMBUNYIKAN])],
        ]);

        $ulasan->update($data);

        return back()->with('success', 'Status ulasan diperbarui menjadi '.($data['status_moderasi'] === Ulasan::STATUS_TAMPIL ? 'Tampil' : 'Disembunyikan').'.');
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
