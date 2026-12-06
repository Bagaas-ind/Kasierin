# Kasierin

**Kelola Toko, Lebih Mudah.**  
Aplikasi POS dan manajemen toko berbasis Laravel untuk membantu UMKM mencatat penjualan dan mengelola operasional harian.

> **Status proyek: pengembangan aktif.** Kasierin belum dinyatakan siap produksi. Lihat tabel status fitur sebelum mencoba atau menggunakannya untuk data toko sungguhan.

## Tentang Kasierin

Kasierin dibangun sebagai aplikasi fullstack, bukan template dashboard statis. Backend menggunakan Laravel dan MySQL; halaman dirender dengan Blade. Karena membutuhkan server PHP dan database, repository ini tidak dapat dipublikasikan sebagai GitHub Pages atau deploy static-site biasa.

## Tampilan

Tangkapan layar aplikasi akan ditambahkan setelah alur utama selesai diuji pada instalasi lokal. Untuk saat ini, jangan menganggap gambar mockup atau angka demo sebagai bukti fitur backend telah berfungsi.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL / MariaDB
- Blade, Bootstrap 5, Bootstrap Icons
- Vite untuk asset frontend
- Livewire tersedia sebagai dependency proyek

## Status fitur

| Modul | Status saat ini |
|---|---|
| Login, logout, role dasar | Fondasi tersedia; perlu pengujian akses tiap role |
| Dashboard | Angka utama dan transaksi terbaru diambil dari database |
| Produk | CRUD dasar |
| Kasir / POS | Keranjang dan endpoint checkout tersedia; perlu pengujian alur menyeluruh |
| Stok otomatis saat penjualan | Logika transaksi dan pergerakan stok tersedia; perlu pengujian integrasi |
| Inventori | Penyesuaian stok masuk/keluar dan riwayat |
| Riwayat transaksi | Daftar transaksi |
| Laporan | Ringkasan dan produk terlaris |
| Pelanggan dan supplier | Tambah dan daftar data; edit/hapus belum lengkap |
| Pengaturan | Pembaruan nama dan email akun |
| Struk, void/refund, ekspor laporan, pembelian supplier | Belum selesai |

**Penting:** status “tersedia” bukan klaim sudah lolos pengujian produksi. Gunakan database uji sampai seluruh skenario transaksi, stok, otorisasi, dan pemulihan data selesai diuji.

## Menjalankan secara lokal (Windows + XAMPP)

### 1. Persiapan

Pastikan sudah terpasang:
- PHP 8.3 atau lebih baru beserta ekstensi Laravel yang diperlukan
- Composer
- Node.js dan npm
- MySQL dari XAMPP

Jalankan Apache dan MySQL dari XAMPP. Buat database bernama `kasierin` melalui phpMyAdmin.

### 2. Instalasi

Buka PowerShell pada folder proyek:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Atur konfigurasi database pada file `.env`:

```env
APP_NAME=Kasierin
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasierin
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```powershell
php artisan migrate --seed
npm run build
php artisan optimize:clear
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Jika database sudah berisi data penting, jangan menjalankan `php artisan migrate:fresh`; perintah itu menghapus tabel dan data.

## Cara membagikan demo online

Kasierin adalah aplikasi Laravel + MySQL, jadi perlu hosting aplikasi PHP dan database yang selalu dapat diakses. **GitHub menyimpan kode, bukan menjalankan aplikasi.** Pilihan yang dapat digunakan adalah platform seperti Railway atau server hosting PHP/MySQL yang mendukung Laravel.

### Opsi praktis: Railway

Panduan resmi Laravel di Railway: https://railway.com/guides/laravel

Gambaran prosesnya:

1. Push repository ke GitHub dan hubungkan akun GitHub ke Railway.
2. Buat project baru, lalu deploy dari repository `Bagaas-ind/Kasierin`.
3. Tambahkan layanan MySQL pada project Railway.
4. Isi environment variables aplikasi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, serta konfigurasi koneksi database dari layanan MySQL.
5. Atur build asset dengan `npm run build` dan jalankan migrasi produksi menggunakan `php artisan migrate --force` setelah database terhubung.
6. Generate domain publik dari pengaturan Networking Railway.
7. Periksa log deployment dan uji login, produk, checkout, serta laporan sebelum membagikan tautan demo.

Railway menggunakan model pemakaian/biaya sesuai paket dan resource. Periksa harga dan batas pemakaian terbaru sebelum deploy. Jangan menganggap hosting database produksi gratis atau menyimpan data toko sungguhan pada demo publik tanpa pengamanan dan backup.

### Kredensial demo

Akun seeder lokal yang tersedia:
- Owner: `owner@kasierin.test`
- Admin: `admin@kasierin.test`
- Kasir: `kasir@kasierin.test`

Password demo: `password`. Kredensial ini hanya untuk lingkungan lokal. **Jangan gunakan akun dan password tersebut pada deployment publik.** Buat akun demo terpisah dengan password baru, batasi aksesnya, dan jangan menaruh kredensial produksi di README.

## Keamanan

- Jangan commit file `.env`, APP_KEY, password, atau data pelanggan.
- Gunakan `APP_DEBUG=false` pada deployment.
- Gunakan database terpisah untuk demo dan produksi.
- Buat backup sebelum pembaruan skema database.
- Uji role Owner, Admin, dan Kasir secara terpisah.

## Kontribusi

Issue dan pull request dipersilakan. Sertakan langkah reproduksi dan hasil pengujian untuk setiap laporan bug.

---

Dibuat untuk membantu operasional UMKM Indonesia.
