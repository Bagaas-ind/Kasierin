# Kasierin

**Kelola Toko, Lebih Mudah.**

Kasierin adalah fondasi aplikasi Point of Sale (POS) dan manajemen inventori untuk UMKM Indonesia. Fokusnya sederhana: transaksi kasir yang cepat, stok yang tercatat rapi, dan laporan yang mudah dipahami.

> Status proyek: tahap fondasi awal. Dashboard saat ini merupakan pratinjau UI dengan data contoh, belum terhubung ke database transaksi.

## Rencana fitur

- [x] Fondasi Laravel 13, Livewire 4, dan Vite
- [x] Arah visual dashboard responsif dan mode gelap
- [x] Interaksi pratinjau transaksi dan grafik periode
- [ ] Autentikasi dan hak akses Owner, Admin, dan Kasir
- [ ] Master produk, kategori, dan supplier
- [ ] POS dengan keranjang dan checkout yang aman
- [ ] Pencatatan pembayaran tunai, QRIS manual, transfer, dan debit
- [ ] Stok masuk, keluar, penyesuaian, dan riwayat mutasi
- [ ] Pembelian barang dari supplier
- [ ] Riwayat transaksi, struk, dan pembatalan dengan audit
- [ ] Laporan penjualan dan laba kotor
- [ ] Pengujian otomatis dan dokumentasi lengkap

## Teknologi

- PHP 8.3+
- Laravel 13
- Livewire 4
- MySQL 8+
- Vite

## Menjalankan proyek

Pastikan PHP, Composer, Node.js, npm, dan MySQL sudah tersedia.

```bash
git clone https://github.com/Bagaas-ind/Kasierin.git
cd Kasierin
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `kasierin`, lalu sesuaikan kredensial database di file `.env`.

```bash
npm install
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Catatan pengembangan

- Angka pada dashboard awal adalah data demonstrasi, bukan data penjualan nyata.
- Form transaksi pada tahap ini hanya memperlihatkan interaksi UI dan belum menyimpan data.
- QRIS dan transfer direncanakan sebagai pencatatan pembayaran manual. Tidak ada klaim integrasi payment gateway.
- Fitur yang belum selesai akan ditandai sebagai belum tersedia, bukan dibuat seolah-olah sudah berfungsi.

## Lisensi

MIT
