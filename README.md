# Kasierin
**Kelola Toko, Lebih Mudah.**

Kasierin adalah aplikasi Point of Sale (POS) dan manajemen inventori untuk UMKM Indonesia.

> Status: pengembangan aktif. Fitur yang belum terhubung ke backend belum siap produksi.

## Teknologi
- Laravel 13 · PHP 8.3+
- MySQL / MariaDB
- Livewire 4 (modul interaktif berikutnya)
- Vite

## Fondasi yang tersedia
- Dashboard UI responsif.
- Skema database kategori, produk, pelanggan, supplier, transaksi, item transaksi, dan pergerakan stok.
- Endpoint transaksi dengan validasi server-side dan penyimpanan database.

## Instalasi
1. Clone repository.
2. Jalankan composer install dan npm install.
3. Salin .env.example menjadi .env, lalu isi koneksi MySQL.
4. Jalankan php artisan key:generate.
5. Buat database sesuai DB_DATABASE.
6. Jalankan php artisan migrate.
7. Jalankan npm run dev dan php artisan serve.

## Roadmap
- Autentikasi dan role Owner/Admin/Kasir.
- POS dengan katalog, keranjang, checkout, dan pengurangan stok atomik.
- CRUD master data, pembelian, inventori, laporan, dan pengujian.

## Prinsip
Validasi di server, konsistensi stok, jejak audit, dan tidak mengklaim fitur selesai sebelum diuji. Jangan commit file .env atau kredensial.
