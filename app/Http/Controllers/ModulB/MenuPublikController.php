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
        $kategoriRaw = trim((string) $request->input('kategori'));
        $sort = trim((string) $request->input('sort'));

        $kategoriDipilih = null;
        if ($kategoriRaw !== '') {
            $kategoriDipilih = is_numeric($kategoriRaw)
                ? KategoriMenu::find((int) $kategoriRaw)
                : KategoriMenu::where('nama_kategori', $kategoriRaw)->first();
        }

        $kelompok = KategoriMenu::query()
            ->when($kategoriDipilih, fn ($x) => $x->whereKey($kategoriDipilih->id))
            ->with(['menu' => function ($m) use ($q, $sort) {
                $m->when($q !== '', fn ($x) => $x->where('nama_menu', 'like', "%{$q}%"));

                match ($sort) {
                    'harga_asc'  => $m->orderBy('harga', 'asc'),
                    'harga_desc' => $m->orderBy('harga', 'desc'),
                    default      => $m->orderBy('nama_menu', 'asc'),
                };
            }])
            ->orderBy('nama_kategori')
            ->get()
            ->filter(fn ($k) => $k->menu->isNotEmpty());

        return view('modul_b.publik.menu', [
            'kelompok' => $kelompok,
            'daftarKategori' => KategoriMenu::orderBy('nama_kategori')->get(),
            'daftarMeja' => Meja::orderBy('nomor_meja')->get(),
            'q' => $q,
            'kategoriAktif' => $kategoriDipilih?->id,
            'sort' => $sort,
        ]);
    }
}