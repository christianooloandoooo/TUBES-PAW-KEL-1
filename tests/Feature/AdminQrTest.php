<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_qr_admin_dapat_dirender_tanpa_error(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        Meja::create([
            'nomor_meja' => 'M01',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $response = $this->actingAs($pemilik)->get(route('admin.qr.index'));

        $response->assertStatus(200);
        $response->assertSee('QR code menu dan meja');
        $response->assertSee('Meja M01');
        $response->assertSee('?meja=M01');
    }
}
