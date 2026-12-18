<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Support\StatusPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class PesananPublikController extends Controller
{
    public function create(Request $request)
    {
        $daftarMeja = Meja::orderBy('nomor_meja')->get();

        // ?meja=<nomor_meja> dipakai oleh QR di meja
        $mejaDipilih = $daftarMeja->firstWhere('nomor_meja', (string) $request->query('meja'));

        return view('modul_b.publik.pesan', [
            'kelompok' => KategoriMenu::with(['menu' => fn ($m) => $m->orderBy('nama_menu')])
                ->orderBy('nama_kategori')
                ->get()
                ->filter(fn ($k) => $k->menu->isNotEmpty()),
            'daftarMeja' => $daftarMeja,
            'mejaDipilihId' => $mejaDipilih?->id,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'meja_id' => 'required|exists:meja,id',
            'nama_pelanggan' => 'nullable|string|max:100',
            'items' => 'required|array',
            'items.*' => 'nullable|integer|min:0|max:50',
        ], [
            'meja_id.required' => 'Pilih nomor meja dulu.',
            'meja_id.exists' => 'Nomor meja tidak ditemukan.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.*.integer' => 'Jumlah harus berupa angka bulat.',
            'items.*.max' => 'Jumlah per menu maksimal 50.',
        ]);

        // Ambil hanya menu dengan jumlah > 0
        $items = [];
        foreach ($request->input('items') as $menuId => $jumlah) {
            if ((int) $jumlah > 0) {
                $items[(int) $menuId] = (int) $jumlah;
            }
        }

        if (empty($items)) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu menu.']);
        }

        // Harga selalu diambil dari database, bukan dari input pelanggan
        $menus = Menu::whereIn('id', array_keys($items))
            ->where('status_menu', 'tersedia')
            ->get()
            ->keyBy('id');

        if ($menus->count() !== count($items)) {
            return back()->withInput()->withErrors([
                'items' => 'Ada menu yang sudah habis atau tidak tersedia. Muat ulang halaman lalu pilih lagi.',
            ]);
        }

        $pesanan = DB::transaction(function () use ($request, $items, $menus) {
            $pesanan = Pesanan::create([
                'meja_id' => $request->input('meja_id'),
                'nama_pelanggan' => $request->filled('nama_pelanggan') ? trim($request->input('nama_pelanggan')) : null,
                'status_pesanan' => StatusPesanan::MENUNGGU,
                'total' => 0,
                'waktu_pesan' => now(),
            ]);

            $total = 0;
            foreach ($items as $menuId => $jumlah) {
                $harga = (float) $menus[$menuId]->harga;
                $subtotal = round($harga * $jumlah, 2);

                $pesanan->detail()->create([
                    'menu_id' => $menuId,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $pesanan->update(['total' => $total]);

            return $pesanan;
        });

        // Simpan pesanan terakhir supaya ikon "Pesan" bisa kembali ke statusnya
        session(['pesanan_terakhir' => $pesanan->id]);

        // Link bertanda tangan: hanya pemesan yang memegang link ini yang bisa melihat statusnya
        return redirect()->to(URL::signedRoute('pesan.sukses', ['pesanan' => $pesanan->id]));
        // Link bertanda tangan: hanya pemesan yang memegang link ini yang bisa melihat statusnya
        return redirect()->to(URL::signedRoute('pesan.sukses', ['pesanan' => $pesanan->id]));
    }

    public function sukses(Pesanan $pesanan)
    {
        $pesanan->load(['meja', 'detail.menu']);

        return view('modul_b.publik.sukses', compact('pesanan'));
    }
}
