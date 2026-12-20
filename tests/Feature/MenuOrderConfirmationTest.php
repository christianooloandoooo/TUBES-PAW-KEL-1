<?php

namespace Tests\Feature;

use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuOrderConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_menu_menampilkan_popup_konfirmasi_dan_atribut_nama_menu(): void
    {
        $meja = Meja::create([
            'nomor_meja' => '9',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create([
            'nama_kategori' => 'Tambahan',
        ]);

        $menu = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Telur',
            'harga' => 6000,
            'status_menu' => 'tersedia',
        ]);

        $response = $this->get(route('menu.index'));

        $response->assertStatus(200);
        $response->assertSee('id="form-pemesanan"', false);
        $response->assertSee('id="modalKonfirmasiPesanan"', false);
        $response->assertSee('id="konfirmasi-daftar-menu"', false);
        $response->assertSee('id="btn-konfirmasi-pesan"', false);
        $response->assertSee('data-nama="Telur"', false);
        $response->assertSee('Meja '.$meja->nomor_meja);
        $response->assertSee('items['.$menu->id.']');
    }

    public function test_pelanggan_tetap_dapat_membuat_pesanan_setelah_konfirmasi(): void
    {
        $meja = Meja::create([
            'nomor_meja' => '9',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create([
            'nama_kategori' => 'Tambahan',
        ]);

        $menu = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Telur',
            'harga' => 6000,
            'status_menu' => 'tersedia',
        ]);

        $response = $this->post(route('pesan.store'), [
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Budi',
            'items' => [
                $menu->id => 2,
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pesanan', [
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Budi',
            'total' => 12000,
        ]);
        $this->assertDatabaseHas('detail_pesanan', [
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'subtotal' => 12000,
        ]);
    }
}
