<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

/**
 * Data contoh Modul B. Daftar menu mengikuti laporan (Bab I).
 * Harga hanya contoh, sesuaikan dengan harga asli dari pemilik.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Makanan utama' => [
                'deskripsi' => 'Hidangan khas Makassar',
                'menu' => [
                    ['Coto Makassar', 'Sup daging khas Makassar dengan kuah rempah.', 35000],
                    ['Sop Konro', 'Sup iga sapi berkuah bening beraroma rempah.', 55000],
                ],
            ],
            'Pelengkap' => [
                'deskripsi' => 'Teman makan coto dan konro',
                'menu' => [
                    ['Buras', 'Lontong santan dibungkus daun pisang.', 5000],
                    ['Ketupat', 'Ketupat beras, cocok disantap dengan coto.', 5000],
                    ['Nasi putih', 'Nasi putih hangat.', 6000],
                ],
            ],
            'Camilan' => [
                'deskripsi' => 'Jajanan khas Sulawesi Selatan',
                'menu' => [
                    ['Jalangkote', 'Pastel goreng isi sayur dan bihun dengan sambal cuka.', 4000],
                ],
            ],
            'Minuman' => [
                'deskripsi' => 'Minuman dan penutup',
                'menu' => [
                    ['Es pisang ijo', 'Pisang berbalut adonan hijau dengan sirup dan es serut.', 18000],
                ],
            ],
        ];

        foreach ($data as $namaKategori => $isi) {
            $kategori = KategoriMenu::updateOrCreate(
                ['nama_kategori' => $namaKategori],
                ['deskripsi' => $isi['deskripsi']]
            );

            foreach ($isi['menu'] as [$nama, $deskripsi, $harga]) {
                Menu::updateOrCreate(
                    ['nama_menu' => $nama],
                    [
                        'kategori_menu_id' => $kategori->id,
                        'deskripsi' => $deskripsi,
                        'harga' => $harga,
                        'status_menu' => 'tersedia',
                    ]
                );
            }
        }
    }
}
