<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_bahan' => 'Daging Sapi', 'satuan' => 'kg', 'stok_tersedia' => 25, 'batas_minimum' => 8],
            ['nama_bahan' => 'Jeroan Sapi', 'satuan' => 'kg', 'stok_tersedia' => 15, 'batas_minimum' => 5],
            ['nama_bahan' => 'Kacang Tanah Sangrai', 'satuan' => 'kg', 'stok_tersedia' => 10, 'batas_minimum' => 3],
            ['nama_bahan' => 'Bumbu Rempah Coto', 'satuan' => 'kg', 'stok_tersedia' => 6, 'batas_minimum' => 2],
            ['nama_bahan' => 'Buras', 'satuan' => 'pcs', 'stok_tersedia' => 40, 'batas_minimum' => 15],
            ['nama_bahan' => 'Jalangkote', 'satuan' => 'pcs', 'stok_tersedia' => 30, 'batas_minimum' => 10],
        ];

        foreach ($items as $item) {
            BahanBaku::updateOrCreate(
                ['nama_bahan' => $item['nama_bahan']],
                $item
            );
        }
    }
}