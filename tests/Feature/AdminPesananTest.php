<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use App\Support\StatusPesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_melihat_tombol_hapus_dan_menghapus_pesanan(): void
    {
        $staf = User::factory()->create(['role' => 'staf']);

        $meja = Meja::create([
            'nomor_meja' => 'M01',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $kategori = KategoriMenu::create([
            'nama_kategori' => 'Makanan Utama',
        ]);

        $menu = Menu::create([
            'kategori_menu_id' => $kategori->id,
            'nama_menu' => 'Coto Makassar',
            'harga' => 34500,
            'status_menu' => 'tersedia',
        ]);

        $pesanan = Pesanan::create([
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'oolo',
            'status_pesanan' => StatusPesanan::MENUNGGU,
            'total' => 34500,
            'waktu_pesan' => now(),
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'menu_id' => $menu->id,
            'jumlah' => 1,
            'harga_satuan' => 34500,
            'subtotal' => 34500,
        ]);

        $indexResponse = $this->actingAs($staf)->get(route('admin.pesanan.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee(route('admin.pesanan.destroy', $pesanan));
        $indexResponse->assertSee('Hapus');

        $deleteResponse = $this->actingAs($staf)
            ->from(route('admin.pesanan.index'))
            ->delete(route('admin.pesanan.destroy', $pesanan));

        $deleteResponse->assertRedirect(route('admin.pesanan.index'));
        $deleteResponse->assertSessionHas('success', 'Pesanan #'.$pesanan->id.' berhasil dihapus.');

        $this->assertDatabaseMissing('pesanan', ['id' => $pesanan->id]);
        $this->assertDatabaseMissing('detail_pesanan', ['pesanan_id' => $pesanan->id]);
    }
}
