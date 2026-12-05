<?php

namespace Database\Seeders;

use App\Models\Meja;
use Illuminate\Database\Seeder;

/** Data contoh meja. Sesuaikan jumlah dan kapasitas dengan kondisi rumah makan. */
class MejaSeeder extends Seeder
{
    public function run(): void
    {
        $kapasitas = [1 => 2, 2 => 2, 3 => 4, 4 => 4, 5 => 4, 6 => 4, 7 => 6, 8 => 6, 9 => 8, 10 => 10];
        foreach ($kapasitas as $nomor => $kap) {
            Meja::updateOrCreate(['nomor_meja' => (string) $nomor], ['kapasitas' => $kap, 'status_meja' => 'kosong']);
        }
    }
}
