<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('menu')) {
            return;
        }

        $hargaMenu = [
            'Barongko' => 13500,
            'Coto Makassar' => 34500,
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
            'Nasi' => 10000,
            'Nasi Putih' => 10000,
            'Tambahan' => 8000,
            'Jeruk Nipis (Es/Hangat)' => 20000,
            'Teh Manis (Es/Hangat)' => 8000,
            'Jeruk (Es/Hangat)' => 18000,
        ];

        $hasKategoriId = Schema::hasColumn('menu', 'kategori_menu_id');
        $hasStatusMenu = Schema::hasColumn('menu', 'status_menu');
        $pendamping = ['Buras', 'Ketupat', 'Nasi', 'Nasi Putih', 'Kerupuk', 'Telur', 'Kacang', 'Peyek Kacang', 'Tambahan'];

        $kategoriIds = [];
        if ($hasKategoriId && Schema::hasTable('kategori_menu')) {
            $kategoriTable = 'kategori_menu';
            $namaCol = Schema::hasColumn($kategoriTable, 'nama_kategori') ? 'nama_kategori' : 'nama';

            foreach (['Makanan', 'Minuman', 'Pendamping'] as $kat) {
                $id = DB::table($kategoriTable)->where($namaCol, $kat)->value('id');
                if (! $id) {
                    $id = DB::table($kategoriTable)->insertGetId([$namaCol => $kat]);
                }
                $kategoriIds[$kat] = $id;
            }
        }

        $fallbackKatId = $kategoriIds['Makanan'] ?? (Schema::hasTable('kategori_menu') ? DB::table('kategori_menu')->min('id') : null);

        foreach ($hargaMenu as $nama => $harga) {
            $data = ['harga' => $harga];

            if ($hasKategoriId && $fallbackKatId) {
                $katNama = str_contains($nama, 'Teh') || str_contains($nama, 'Jeruk')
                    ? 'Minuman'
                    : (in_array($nama, $pendamping, true) ? 'Pendamping' : 'Makanan');
                $data['kategori_menu_id'] = $kategoriIds[$katNama] ?? $fallbackKatId;
            }

            if ($hasStatusMenu) {
                $data['status_menu'] = 'tersedia';
            }

            Menu::updateOrCreate(['nama_menu' => $nama], $data);
        }
    }
}