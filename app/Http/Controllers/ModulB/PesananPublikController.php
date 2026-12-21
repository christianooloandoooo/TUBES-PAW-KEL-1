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
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menu,id',
            'items.*.qty' => 'required|integer|min:1|max:50',
            'items.*.note' => 'nullable|string|max:150',
        ], [
            'meja_id.required' => 'Pilih nomor meja dulu.',
            'meja_id.exists' => 'Nomor meja tidak ditemukan.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.*.qty.min' => 'Jumlah per item minimal 1.',
            'items.*.qty.max' => 'Jumlah per menu maksimal 50.',
            'items.*.note.max' => 'Catatan per item maksimal 150 karakter.',
        ]);

        $lineItems = [];
        foreach ($request->input('items', []) as $row) {
            $qty = (int) ($row['qty'] ?? 0);
            if ($qty < 1) {
                continue;
            }
            $note = isset($row['note']) ? trim((string) $row['note']) : '';
            $lineItems[] = [
                'menu_id' => (int) $row['menu_id'],
                'qty' => $qty,
                'note' => $note !== '' ? $note : null,
            ];
        }

        if (empty($lineItems)) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu menu.']);
        }

        $menuIds = array_values(array_unique(array_column($lineItems, 'menu_id')));

        // Harga selalu diambil dan dihitung ulang di server dari database
        $menus = Menu::whereIn('id', $menuIds)
            ->where('status_menu', 'tersedia')
            ->get()
            ->keyBy('id');

        if ($menus->count() !== count($menuIds)) {
            return back()->withInput()->withErrors([
                'items' => 'Ada menu yang sudah habis atau tidak tersedia. Muat ulang halaman lalu pilih lagi.',
            ]);
        }

        $pesanan = DB::transaction(function () use ($request, $lineItems, $menus) {
            $pesanan = Pesanan::create([
                'meja_id' => $request->input('meja_id'),
                'nama_pelanggan' => $request->filled('nama_pelanggan') ? trim($request->input('nama_pelanggan')) : null,
                'status_pesanan' => StatusPesanan::MENUNGGU,
                'total' => 0,
                'waktu_pesan' => now(),
            ]);

            // Meja otomatis jadi "Terpakai" begitu pelanggan memesan
            Meja::whereKey($request->input('meja_id'))->update(['status_meja' => 'terpakai']);

            $total = 0;
            foreach ($lineItems as $item) {
                $harga = (float) $menus[$item['menu_id']]->harga;
                $subtotal = round($harga * $item['qty'], 2);

                $pesanan->detail()->create([
                    'menu_id' => $item['menu_id'],
                    'jumlah' => $item['qty'],
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                    'note' => $item['note'],
                ]);

                $total += $subtotal;
            }

            $pesanan->update(['total' => $total]);

            return $pesanan;
        });

        session(['pesanan_terakhir' => $pesanan->id]);

        return redirect()->to(URL::signedRoute('pesan.sukses', ['pesanan' => $pesanan->id]));
    }

    public function sukses(Pesanan $pesanan)
    {
        $pesanan->load(['meja', 'detail.menu']);

        return view('modul_b.publik.sukses', compact('pesanan'));
    }
}