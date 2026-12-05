<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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
            BahanBakuSeeder::class,
        ]);
    }
}