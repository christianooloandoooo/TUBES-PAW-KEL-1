<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

/** Data contoh shift. Sesuaikan jam dengan jam operasional asli rumah makan. */
class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pagi', '08:00', '15:00'],
            ['Sore', '15:00', '22:00'],
        ] as [$nama, $mulai, $selesai]) {
            Shift::updateOrCreate(['nama_shift' => $nama], ['jam_mulai' => $mulai, 'jam_selesai' => $selesai]);
        }
    }
}
