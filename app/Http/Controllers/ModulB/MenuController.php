<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));

        $query = Menu::with('kategori')
            ->when($q !== '', fn ($x) => $x->where('nama_menu', 'like', "%{$q}%"))
            ->when($request->filled('kategori'), fn ($x) => $x->where('kategori_menu_id', $request->integer('kategori')))
            ->when(in_array($request->input('status'), ['tersedia', 'habis'], true), fn ($x) => $x->where('status_menu', $request->input('status')));

        match ($request->input('urut')) {
            'harga_asc' => $query->orderBy('harga'),
            'harga_desc' => $query->orderByDesc('harga'),
            'terbaru' => $query->orderByDesc('id'),
            default => $query->orderBy('nama_menu'),
        };

        return view('modul_b.admin.menu.index', [
            'menus' => $query->paginate(10)->withQueryString(),
            'daftarKategori' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function create()
    {
        return view('modul_b.admin.menu.form', [
            'menu' => new Menu(['status_menu' => 'tersedia']),
            'daftarKategori' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['foto'] = $request->hasFile('foto')
            ? $request->file('foto')->store('menu', 'public')
            : null;

        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('modul_b.admin.menu.form', [
            'menu' => $menu,
            'daftarKategori' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validasi($request);
        unset($data['foto'], $data['hapus_foto']);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($menu);
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFoto($menu);
            $data['foto'] = null;
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanan()->exists()) {
            return back()->with('error', 'Menu ini sudah pernah dipesan, jadi tidak bisa dihapus. Ubah statusnya menjadi Habis.');
        }

        $this->hapusFoto($menu);
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_menu_id' => 'required|exists:kategori_menu,id',
            'nama_menu' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|numeric|min:0|max:99999999',
            'status_menu' => ['required', Rule::in(['tersedia', 'habis'])],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_foto' => 'nullable|boolean',
        ]);
    }

    private function hapusFoto(Menu $menu): void
    {
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }
    }
}
