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

    public function test_halaman_menu_menampilkan_kontrol_catatan_dan_modal_konfirmasi(): void
    {
        $meja = Meja::create([
            'nomor_meja' => '9',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create(['nama_kategori' => 'Makanan Utama']);

        $coto = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Coto Makassar',
            'harga' => 34500,
            'status_menu' => 'tersedia',
        ]);

        $response = $this->get(route('menu.index'));

        $response->assertStatus(200);
        $response->assertSee('no-spinner', false);
        $response->assertSee('item-note-input', false);
        $response->assertDontSee('quick-note-btn', false);
        $response->assertSee('id="modalKonfirmasiPesanan"', false);
        $response->assertSee('Ubah Lagi');
        $response->assertSee('Ya, Pesan Sekarang');
        $response->assertSee('id="qty-'.$coto->id.'"', false);
        $response->assertSee('Meja '.$meja->nomor_meja);
    }

    public function test_payload_items_dengan_catatan_berbeda_dihitung_di_server_dan_tampil_di_sukses(): void
    {
        $meja = Meja::create([
            'nomor_meja' => '9',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create(['nama_kategori' => 'Makanan Utama']);

        $coto = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Coto Makassar',
            'harga' => 34500,
            'status_menu' => 'tersedia',
        ]);

        $response = $this->post(route('pesan.store'), [
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Budi',
            'items' => [
                [
                    'menu_id' => $coto->id,
                    'qty' => 2,
                    'note' => 'extra sambal, kuah dipisah',
                ],
                [
                    'menu_id' => $coto->id,
                    'qty' => 1,
                    'note' => 'no sambal',
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('pesanan', [
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Budi',
            'total' => 103500,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'menu_id' => $coto->id,
            'jumlah' => 2,
            'note' => 'extra sambal, kuah dipisah',
            'harga_satuan' => 34500,
            'subtotal' => 69000,
        ]);

        $this->assertDatabaseHas('detail_pesanan', [
            'menu_id' => $coto->id,
            'jumlah' => 1,
            'note' => 'no sambal',
            'harga_satuan' => 34500,
            'subtotal' => 34500,
        ]);

        $sukses = $this->get($response->headers->get('Location'));
        $sukses->assertStatus(200);
        $sukses->assertSee('extra sambal, kuah dipisah');
        $sukses->assertSee('no sambal');
        $sukses->assertSee('Rp 103.500');
    }

    public function test_qty_kurang_dari_satu_ditolak(): void
    {
        $meja = Meja::create([
            'nomor_meja' => '9',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create(['nama_kategori' => 'Makanan Utama']);

        $coto = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Coto Makassar',
            'harga' => 34500,
            'status_menu' => 'tersedia',
        ]);

        $response = $this->post(route('pesan.store'), [
            'meja_id' => $meja->id,
            'items' => [
                [
                    'menu_id' => $coto->id,
                    'qty' => 0,
                    'note' => 'no sambal',
                ],
            ],
        ]);

        $response->assertSessionHasErrors(['items.0.qty']);
    }
}
