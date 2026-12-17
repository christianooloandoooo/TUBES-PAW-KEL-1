<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('kategori_menu') || !Schema::hasTable('menu')) {
            return;
        }

        $hargaMenu = [
            'Barongko' => 13500,
            'Coto Lidah' => 43500,
            'Peyek Kacang' => 15000,
            'Sop Konro' => 100000,
            'Kerupuk' => 4000,
            'Telur' => 6000,
            'Jalangkote' => 9000,
            'Es Pisang Ijo' => 30500,
            'Kacang' => 4500,
            'Buras' => 7000,
            'Ketupat' => 5000,
        ];

        $hasStatusMenu = Schema::hasColumn('menu', 'status_menu');

        foreach ($hargaMenu as $nama => $harga) {
            $menu = Menu::where('nama_menu', $nama)->first();

            if (!$menu) {
                continue;
            }

            $menu->update([
                'harga' => $harga,
            ]);

            if ($hasStatusMenu && !$menu->status_menu) {
                $menu->update(['status_menu' => 'tersedia']);
            }
        }

        $hargaLainnya = [
            'Jeruk Nipis (Es/Hangat)' => 20000,
            'Teh Manis (Es/Hangat)' => 8000,
            'Jeruk (Es/Hangat)' => 18000,
        ];

        foreach ($hargaLainnya as $nama => $harga) {
            Menu::where('nama_menu', $nama)
                ->update(['harga' => $harga]);
        }
    }
}
