<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Meja;
use Illuminate\Http\Request;

class MenuPublikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $kategoriId = $request->integer('kategori');

        $kelompok = KategoriMenu::query()
            ->when($kategoriId > 0, fn ($x) => $x->whereKey($kategoriId))
            ->with(['menu' => function ($m) use ($q) {
                $m->when($q !== '', fn ($x) => $x->where('nama_menu', 'like', "%{$q}%"))
                    ->orderBy('nama_menu');
            }])
            ->orderBy('nama_kategori')
            ->get()
            ->filter(fn ($k) => $k->menu->isNotEmpty());

        return view('modul_b.publik.menu', [
            'kelompok' => $kelompok,
            'daftarKategori' => KategoriMenu::orderBy('nama_kategori')->get(),
            'daftarMeja' => Meja::orderBy('nomor_meja')->get(),
        ]);
    }
}
