<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'pemilik@cotomakassar.test'], [
            'name' => 'Pemilik Coto Makassar',
            'password' => 'pemilik123',
            'no_hp' => '081234567890',
            'role' => 'pemilik',
        ]);

        User::updateOrCreate(['email' => 'staf@cotomakassar.test'], [
            'name' => 'Staf Kasir',
            'password' => 'staf123',
            'no_hp' => '081298765432',
            'role' => 'staf',
        ]);

        $this->call([
            ShiftSeeder::class,
            MenuSeeder::class,
            MejaSeeder::class,
        ]);
    }
}

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('kategori_menus') || ! Schema::hasTable('menus')) {
            return;
        }

        $kategoriKolomNama = Schema::hasColumn('kategori_menus', 'nama_kategori')
            ? 'nama_kategori'
            : (Schema::hasColumn('kategori_menus', 'nama') ? 'nama' : 'name');

        $kategori = KategoriMenu::query()->firstOrCreate([
            $kategoriKolomNama => 'Makanan',
        ]);

        $menuKolomNama = Schema::hasColumn('menus', 'nama_menu')
            ? 'nama_menu'
            : (Schema::hasColumn('menus', 'nama') ? 'nama' : 'name');

        $menuKolomKategori = Schema::hasColumn('menus', 'kategori_menu_id')
            ? 'kategori_menu_id'
            : (Schema::hasColumn('menus', 'kategori_id') ? 'kategori_id' : 'category_id');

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

        foreach ($items as $namaItem) {
            $lookup = [
                $menuKolomKategori => $kategori->getKey(),
                $menuKolomNama => $namaItem,
            ];

            $defaults = [];

            if (Schema::hasColumn('menus', 'harga')) {
                $defaults['harga'] = 0;
            }

            if (Schema::hasColumn('menus', 'deskripsi')) {
                $defaults['deskripsi'] = null;
            }

            if (Schema::hasColumn('menus', 'foto')) {
                $defaults['foto'] = null;
            }

            if (Schema::hasColumn('menus', 'status_menu')) {
                $defaults['status_menu'] = 'tersedia';
            } elseif (Schema::hasColumn('menus', 'tersedia')) {
                $defaults['tersedia'] = true;
            }

            Menu::query()->firstOrCreate($lookup, $defaults);
        }
    }
}
