<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Reservasi;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiDanUlasanTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservasi_menampilkan_slot_jam_durasi_catatan_dan_normalisasi_no_hp(): void
    {
        Meja::create([
            'nomor_meja' => 'M01',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $getResponse = $this->get(route('reservasi.create'));
        $getResponse->assertStatus(200);
        $getResponse->assertSee('Slot Jam Kedatangan');
        $getResponse->assertSee('08:00 WIB');
        $getResponse->assertSee('21:00 WIB');
        $getResponse->assertSee('Perkiraan Durasi Kunjungan');
        $getResponse->assertSee('Catatan Khusus');

        $besok = today()->addDay()->toDateString();

        $postResponse = $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Andi Pratama',
            'no_hp' => '+62 812-3456-7890',
            'tanggal_reservasi' => $besok,
            'waktu_reservasi' => '12:00',
            'jumlah_orang' => 3,
            'durasi_menit' => 90,
            'catatan' => 'Butuh kursi anak',
        ]);

        $postResponse->assertRedirect();

        $this->assertDatabaseHas('reservasi', [
            'nama_pelanggan' => 'Andi Pratama',
            'no_hp' => '081234567890',
            'waktu_reservasi' => '12:00',
            'durasi_menit' => 90,
            'catatan' => 'Butuh kursi anak',
            'status_reservasi' => 'menunggu',
        ]);

        $suksesResponse = $this->get($postResponse->headers->get('Location'));
        $suksesResponse->assertStatus(200);
        $suksesResponse->assertSee('Menunggu Konfirmasi Staf');
        $suksesResponse->assertSee('Meja M01');
        $suksesResponse->assertSee('Butuh kursi anak');
        $suksesResponse->assertSee('12:00 WIB');
    }

    public function test_reservasi_menolak_slot_di_luar_jam_buka_tanggal_lampau_dan_double_booking(): void
    {
        Meja::create([
            'nomor_meja' => 'M01',
            'kapasitas' => 4,
            'status_meja' => 'kosong',
        ]);

        $besok = today()->addDay()->toDateString();

        $badTime = $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Budi',
            'no_hp' => '081234567890',
            'tanggal_reservasi' => $besok,
            'waktu_reservasi' => '21:30',
            'jumlah_orang' => 2,
            'durasi_menit' => 120,
        ]);
        $badTime->assertSessionHasErrors('waktu_reservasi');

        $pastDate = $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Budi',
            'no_hp' => '081234567890',
            'tanggal_reservasi' => today()->subDay()->toDateString(),
            'waktu_reservasi' => '12:00',
            'jumlah_orang' => 2,
            'durasi_menit' => 120,
        ]);
        $pastDate->assertSessionHasErrors('tanggal_reservasi');

        // Booking pertama 12:00 selama 90 menit (12:00 - 13:30)
        $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Tamu 1',
            'no_hp' => '081234567890',
            'tanggal_reservasi' => $besok,
            'waktu_reservasi' => '12:00',
            'jumlah_orang' => 2,
            'durasi_menit' => 90,
        ])->assertRedirect();

        // Booking kedua jam 13:00 bentrok karena meja M01 masih dipakai sampai 13:30
        $bentrok = $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Tamu 2',
            'no_hp' => '081298765432',
            'tanggal_reservasi' => $besok,
            'waktu_reservasi' => '13:00',
            'jumlah_orang' => 2,
            'durasi_menit' => 60,
        ]);
        $bentrok->assertSessionHasErrors('jumlah_orang');

        // Booking jam 13:30 tidak bentrok dan berhasil
        $aman = $this->post(route('reservasi.store'), [
            'nama_pelanggan' => 'Tamu 3',
            'no_hp' => '081298765433',
            'tanggal_reservasi' => $besok,
            'waktu_reservasi' => '13:30',
            'jumlah_orang' => 2,
            'durasi_menit' => 60,
        ]);
        $aman->assertRedirect();

        $this->assertSame(2, Reservasi::count());
    }

    public function test_ulasan_empty_state_bintang_interaktif_konteks_sorting_dan_moderasi(): void
    {
        $emptyResponse = $this->get(route('ulasan.index'));
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Belum ada ulasan pengunjung');
        $emptyResponse->assertSee('Tulis Ulasan Pertama');
        $emptyResponse->assertSee('star-rating-group');

        // Honeypot menolak bot
        $botResponse = $this->post(route('ulasan.store'), [
            'nama_pengunjung' => 'Spam Bot',
            'rating' => 5,
            'website' => 'https://spam.example',
        ]);
        $botResponse->assertSessionHasErrors('nama_pengunjung');

        $this->assertSame(0, Ulasan::count());

        // Ulasan dengan kata terlarang atau link masuk antrian moderasi
        $flaggedResponse = $this->post(route('ulasan.store'), [
            'nama_pengunjung' => 'User Link',
            'rating' => 1,
            'komentar' => 'Cek promo di https://promo.example',
        ]);
        $flaggedResponse->assertRedirect(route('ulasan.index'));

        $this->assertDatabaseHas('ulasan', [
            'nama_pengunjung' => 'User Link',
            'status_moderasi' => Ulasan::STATUS_MENUNGGU,
        ]);

        // Ulasan bersih langsung tampil dengan konteks kunjungan
        $clean1 = $this->post(route('ulasan.store'), [
            'nama_pengunjung' => 'Siti',
            'rating' => 5,
            'jenis_kunjungan' => 'dine_in',
            'menu_favorit' => 'Coto Makassar',
            'komentar' => 'Kuahnya mantap sekali.',
        ]);
        $clean1->assertRedirect(route('ulasan.index'));

        $clean2 = $this->post(route('ulasan.store'), [
            'nama_pengunjung' => 'Budi',
            'rating' => 3,
            'jenis_kunjungan' => 'takeaway',
            'komentar' => 'Cukup enak.',
        ]);
        $clean2->assertRedirect(route('ulasan.index'));

        $listResponse = $this->get(route('ulasan.index', ['urut' => 'rating_desc']));
        $listResponse->assertStatus(200);
        $listResponse->assertSee('Siti');
        $listResponse->assertSee('Dine-in');
        $listResponse->assertSee('Favorit: Coto Makassar');
        $listResponse->assertDontSee('User Link');

        // Pemilik dapat memoderasi ulasan di admin
        $pemilik = User::factory()->create(['role' => 'pemilik']);

        $ulasanFlagged = Ulasan::where('nama_pengunjung', 'User Link')->firstOrFail();

        $this->actingAs($pemilik)
            ->patch(route('admin.ulasan.moderasi', $ulasanFlagged), [
                'status_moderasi' => Ulasan::STATUS_TAMPIL,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ulasan', [
            'id' => $ulasanFlagged->id,
            'status_moderasi' => Ulasan::STATUS_TAMPIL,
        ]);
    }
}
