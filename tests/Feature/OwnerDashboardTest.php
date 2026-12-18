<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Models\User;
use App\Support\StatusPesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilik_dapat_melihat_grafik_penjualan_dan_ringkasan_analitik(): void
    {
        $pemilik = User::factory()->create([
            'name' => 'Pemilik Coto',
            'role' => 'pemilik',
        ]);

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

        $pesananSelesai = Pesanan::create([
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Budi',
            'status_pesanan' => StatusPesanan::SELESAI,
            'total' => 69000,
            'waktu_pesan' => now(),
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesananSelesai->id,
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'harga_satuan' => 34500,
            'subtotal' => 69000,
        ]);

        Pesanan::create([
            'meja_id' => $meja->id,
            'nama_pelanggan' => 'Siti',
            'status_pesanan' => StatusPesanan::MENUNGGU,
            'total' => 34500,
            'waktu_pesan' => now(),
        ]);

        Pengeluaran::create([
            'user_id' => $pemilik->id,
            'tanggal_pengeluaran' => today(),
            'kategori_pengeluaran' => 'Bahan baku',
            'nominal' => 25000,
            'keterangan' => 'Daging sapi',
        ]);

        Ulasan::create([
            'nama_pengunjung' => 'Andi',
            'rating' => 5,
            'komentar' => 'Mantap sekali',
            'tanggal_ulasan' => today(),
        ]);

        $response = $this->actingAs($pemilik)->get(route('admin.dashboard', ['periode' => '14']));

        $response->assertStatus(200);
        $response->assertSee('toggleSidebarDesktopHide');
        $response->assertSee('toggleSidebarDesktopShow');
        $response->assertSee('Grafik Penjualan');
        $response->assertSee('salesTrendChart');
        $response->assertSee('categorySalesChart');
        $response->assertSee('Ringkasan Analisis Cepat');
        $response->assertSee('Coto Makassar');
        $response->assertSee('Makanan Utama');
        $response->assertSee('Bahan baku');
        $response->assertSee('Rp 69.000');
        $response->assertSee('Potensi aktif: Rp 34.500');
        $response->assertViewHas('chartTrend', function (array $trend) {
            return count($trend['labels']) === 14
                && count($trend['penjualan']) === 14
                && array_sum($trend['penjualan']) === 69000.0
                && array_sum($trend['pengeluaran']) === 25000.0;
        });
    }

    public function test_staf_tidak_melihat_grafik_dan_metrik_keuangan_pemilik(): void
    {
        $staf = User::factory()->create([
            'name' => 'Staf Kasir',
            'role' => 'staf',
        ]);

        $response = $this->actingAs($staf)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pesanan hari ini');
        $response->assertDontSee('Grafik Penjualan');
        $response->assertDontSee('salesTrendChart');
        $response->assertDontSee('Pendapatan bulan ini');
    }
}
