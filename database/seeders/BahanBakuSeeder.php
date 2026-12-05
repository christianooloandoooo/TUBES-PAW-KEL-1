<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Daging sapi', 'kg', 20, 5],
            ['Jeroan sapi', 'kg', 10, 3],
            ['Beras', 'kg', 50, 10],
            ['Kacang tanah', 'kg', 5, 2],
            ['Bumbu coto (rempah)', 'kg', 4, 1],
            ['Ketupat', 'pcs', 100, 30],
            ['Gas LPG 12 kg', 'tabung', 3, 1],
        ];
        foreach ($data as [$nama, $satuan, $stok, $min]) {
            BahanBaku::firstOrCreate(['nama_bahan' => $nama], ['satuan' => $satuan, 'stok' => $stok, 'stok_minimum' => $min]);
        }
    }
}
