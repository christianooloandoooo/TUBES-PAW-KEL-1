<?php

namespace App\Http\Controllers\ModulC\Publik;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanPublikController extends Controller
{
    public function index()
    {
        return view('modul_c.publik.ulasan', [
            'daftar' => Ulasan::orderByDesc('tanggal_ulasan')->orderByDesc('id')->paginate(10),
            'rataRata' => round((float) Ulasan::avg('rating'), 1),
            'total' => Ulasan::count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pengunjung' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:500',
        ], [
            'rating.required' => 'Pilih rating 1 sampai 5.',
            'rating.between' => 'Rating harus antara 1 sampai 5.',
        ]);

        Ulasan::create($data + ['tanggal_ulasan' => today()->toDateString()]);

        return redirect()->route('ulasan.index')->with('success', 'Terima kasih, ulasan kamu sudah tersimpan.');
    }
}
