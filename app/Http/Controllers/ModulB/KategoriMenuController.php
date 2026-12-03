<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriMenuController extends Controller
{
    public function index()
    {
        $daftar = KategoriMenu::withCount('menu')->orderBy('nama_kategori')->get();

        return view('modul_b.admin.kategori.index', compact('daftar'));
    }

    public function create()
    {
        return view('modul_b.admin.kategori.form', ['kategori' => new KategoriMenu()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_menu,nama_kategori',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        KategoriMenu::create($data);

        return redirect()->route('admin.kategori-menu.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori)
    {
        return view('modul_b.admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori_menu', 'nama_kategori')->ignore($kategori->id)],
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori-menu.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori)
    {
        if ($kategori->menu()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh menu. Pindahkan atau hapus menunya dulu.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
