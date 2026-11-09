# Portal UMKM Desa Kemusu

Aplikasi web berbasis Laravel untuk menampilkan informasi UMKM dan mengelola konten publik. Repository ini juga memuat modul artikel, paket perjalanan, galeri, kategori, serta panel administrasi.

## Fitur dan rute

- `/`: halaman utama.
- `/umkm`: daftar UMKM.
- `/posts` dan `/posts/{slug}`: artikel publik.
- `/paket-travel` dan `/detail/{slug}`: paket perjalanan.
- `/kontak-kami`: halaman dan pengiriman formulir kontak.
- `/admin/*`: pengelolaan artikel, kategori, paket perjalanan, galeri, dan kendaraan; dilindungi autentikasi serta middleware `isAdmin`.

## Stack

Laravel 8, PHP, Blade, Eloquent ORM, Laravel UI authentication, Composer, serta aset frontend yang dibangun melalui npm/Laravel Mix.

## Persiapan lokal

Sediakan PHP dan ekstensi yang sesuai dengan `composer.json`, Composer, Node.js/npm, serta database yang terhubung melalui environment.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev
```

Sesuaikan koneksi database dan mail di `.env`. Setelah database siap:

```bash
php artisan migrate
php artisan serve
```

Seeder tersedia pada `database/seeders/`; periksa isinya sebelum dijalankan, terutama pada database berisi data nyata.

## Struktur utama

```text
app/Http/Controllers/     Controller publik dan admin
app/Models/               Entitas UMKM, Post, Category, TravelPackage, dll.
database/migrations/      Skema database
database/seeders/         Data awal
resources/views/          Blade templates
routes/web.php            Rute HTTP dan middleware
public/                   Aset statis
```

## Pengujian

```bash
php artisan test
```

**Catatan:** Ini codebase Laravel versi lama. Audit dependency, akses admin, upload media, serta konfigurasi email sebelum deployment baru.
