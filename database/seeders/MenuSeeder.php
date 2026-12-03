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
        if (! Schema::hasTable('kategori_menu') || ! Schema::hasTable('menu')) {
            return;
        }

        $kategori = KategoriMenu::query()->firstOrCreate(
            ['nama_kategori' => 'Makanan'],
            ['deskripsi' => 'Menu makanan utama, pelengkap, dan camilan']
        );

        $items = [
            'Barongko',
            'Coto Lidah',
            'Peyek Kacang',
            'Sop Konro',
            'Tambahan',
            'Kerupuk',
            'Telur',
            'Jalangkote',
            'Es Pisang Ijo',
            'Kacang',
            'Buras',
            'Ketupat',
            'Nasi Putih',
            'Coto Makassar',
        ];

        $hasStatusMenu = Schema::hasColumn('menu', 'status_menu');

        foreach ($items as $namaItem) {
            $defaults = [
                'deskripsi' => null,
                'harga' => 0,
                'foto' => null,
            ];

            if ($hasStatusMenu) {
                $defaults['status_menu'] = 'tersedia';
            }

            Menu::query()->firstOrCreate(
                [
                    'kategori_menu_id' => $kategori->id,
                    'nama_menu' => $namaItem,
                ],
                $defaults
            );
        }
    }
}