# TUBES PAW Kelompok 1 - Coto Makassar Gowa

Sistem informasi Rumah Makan Coto Makassar Gowa (Laravel 12, MySQL, Blade, Bootstrap 5).
Pelanggan **tidak perlu login**. Hanya Pemilik dan Staf yang punya akun.

## Cara menjalankan (sekali di awal)

1. Install dependency: `composer install`
2. Salin env: `copy .env.example .env` (Windows) lalu `php artisan key:generate`
3. Buat database kosong `coto_makassar` di phpMyAdmin
4. Migrasi + data awal: `php artisan migrate --seed`
5. **Wajib, sekali per laptop:** `php artisan storage:link`
   Foto menu disimpan di disk `public` (`storage/app/public`). Tanpa perintah ini foto menu tidak muncul
   (gambar rusak atau kosong). Folder `public/storage` tidak ikut di Git, jadi tiap anggota harus menjalankannya sendiri setelah clone.
6. Jalankan: `php artisan serve` (atau lewat Laragon: http://tubes-paw-kel-1.test)

Akun awal:

| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Pemilik | pemilik@cotomakassar.test  | pemilik123 |
| Staf  | staf@cotomakassar.test   | staf123  |

Login di `/login`, panel admin di `/admin`.

## Pembagian modul

| Modul | Isi | Route | View |
|-------|-----|-------|------|
| A | Fondasi, login, role, kelola pengguna | `routes/web.php` | `layouts`, `auth`, `admin/pengguna` |
| B | Menu + Pesanan | `routes/modul_b.php` | `resources/views/modul_b/` |
| C | Reservasi + Meja + Ulasan | `routes/modul_c.php` | `resources/views/modul_c/` |
| D | Stok + Pengeluaran + Laporan + Dashboard | `routes/modul_d.php` | `resources/views/modul_d/` |

Biar tidak bentrok saat merge, tiap modul punya file sendiri:

- **Route**: tulis di `routes/modul_x.php` (sudah otomatis ke-load).
- **Menu navbar publik**: buat `resources/views/modul_x/nav_public.blade.php` berisi `<li class="nav-item"><a class="nav-link" href="...">Menu</a></li>`.
- **Menu sidebar admin**: buat `resources/views/modul_x/nav_admin.blade.php` berisi `<li><a class="nav-link" href="...">Pesanan</a></li>`.
- **Layout**: halaman publik `@extends('layouts.public')`, halaman admin `@extends('layouts.admin')`.
- **Proteksi route admin**: `Route::middleware(['auth', 'role:pemilik,staf'])`. Khusus Pemilik: `role:pemilik`.
- **Migration/Model/Controller**: file baru per fitur, jangan edit file milik modul lain.
- **Seeder**: bikin seeder sendiri, lalu daftarkan di `DatabaseSeeder` (satu baris saja).

## Catatan Modul B (Menu dan Pesanan)

Controller Modul B ada di namespace `App\Http\Controllers\ModulB` supaya namanya tidak kembar dengan modul lain.

**Data meja untuk testing.** Tabel `meja` milik Modul C. Sebelum Modul C jadi, form pesan (`/pesan`) butuh minimal satu meja.
Buat manual lewat tinker (tidak ada seeder meja di Modul B):

```
php artisan tinker
App\Models\Meja::create(['nomor_meja'=>'1','kapasitas'=>4,'status_meja'=>'kosong']);
```

Setelah itu buka `/pesan?meja=1` (meja langsung terpilih) atau `/menu`.
Kalau `migrate:fresh` dijalankan lagi, data meja ikut hilang dan perlu dibuat ulang.

**Kalau conflict di `database/seeders/DatabaseSeeder.php`.** Tiap modul menambah satu baris `$this->call([...])`.
Saat conflict, jangan pilih salah satu sisi. Satukan semua isinya, contoh:

```php
$this->call([
    MenuSeeder::class,      // Modul B
    // MejaSeeder::class,   // Modul C (kalau ada)
    // BahanBakuSeeder::class, // Modul D (kalau ada)
]);
```

Hapus penanda `<<<<<<<`, `=======`, `>>>>>>>`, jangan ubah bagian pembuatan user pemilik dan staf di atasnya, lalu `git add` dan lanjutkan merge.

## Alur Git

```
git checkout main
git pull
git checkout -b modul-b-menu-pesanan     # nama branch sesuai modul
# ... kerja, lalu:
git add .
git commit -m "Tambah CRUD menu"
git push -u origin modul-b-menu-pesanan
```

Lalu buka Pull Request ke `main` di GitHub, minta satu teman review, baru merge.
Sebelum mulai kerja lagi: `git checkout main` lalu `git pull`.

**Jangan pernah** push `.env` dan folder `vendor`.
