# Kasierin — Studi Kasus Portofolio

## Ringkasan

**Kasierin** adalah aplikasi Point of Sale (POS) berbasis web untuk membantu UMKM Indonesia mengelola operasional toko dalam satu workspace. Aplikasi mencakup transaksi penjualan, produk, persediaan, pembelian, anggota tim, dan laporan.

- **Demo:** https://kasierin.ethiodeploy.app/
- **Repository:** https://github.com/Bagaas-ind/Kasierin
- **Rilis stabil awal:** [v1.0.0](https://github.com/Bagaas-ind/Kasierin/releases/tag/v1.0.0)
- **Maintainer:** [Bagaas-ind](https://github.com/Bagaas-ind)
- **Lisensi:** MIT

## Masalah yang ingin diselesaikan

Operasional toko kecil sering tersebar di pencatatan manual dan beberapa alat terpisah. Kasierin menyatukan alur dasar toko—mulai dari pengelolaan katalog dan stok hingga checkout dan laporan—dengan pembagian hak akses agar aktivitas staf lebih teratur.

## Fitur yang dibangun

- Dashboard ringkasan operasional.
- POS untuk memilih produk, mengelola keranjang, dan mencatat transaksi.
- PIN khusus untuk membuka alur kasir.
- Manajemen produk, kategori, harga, dan stok.
- Pencatatan pembelian dan supplier.
- Riwayat transaksi, struk, dan proses refund sesuai role.
- Role Owner, Admin, dan Kasir.
- Isolasi data antar-toko (multi-tenant).
- Laporan dan ekspor spreadsheet.
- PWA installable dengan tampilan responsif.
- Mode terang dan gelap dengan sistem visual navy-biru.

## Stack teknologi

| Area | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Interaksi UI | Livewire 4, Blade |
| Styling | Bootstrap 5, CSS |
| Database | MySQL / MariaDB |
| Frontend build | Vite 7, Node.js |
| Spreadsheet | PhpSpreadsheet |
| Testing | PHPUnit 12 |
| CI | GitHub Actions |

## Arsitektur dan keputusan teknis

### 1. Isolasi data toko

Data operasional dikaitkan dengan konteks toko. Pemeriksaan kepemilikan resource dan pembatasan query harus dilakukan di backend, bukan mengandalkan ID yang dikirim dari browser. Area ini juga didukung oleh feature test untuk mencegah akses lintas tenant.

### 2. Role-based access control

Owner, Admin, dan Kasir memiliki ruang lingkup akses berbeda. Route dan middleware menjadi lapisan utama pemeriksaan hak akses. Menyembunyikan menu pada UI hanya membantu pengalaman pengguna dan bukan pengganti otorisasi server.

### 3. Perlindungan akses POS

Alur POS memiliki verifikasi PIN. PIN disimpan sebagai hash dan diverifikasi melalui backend. Pengujian fitur memeriksa alur verifikasi dan pembatasan akses.

### 4. PWA dengan batasan yang dinyatakan jelas

PWA menyediakan manifest, service worker, cache aset dasar, dan fallback saat navigasi tidak tersedia. Pencatatan transaksi offline dan sinkronisasi otomatis belum diimplementasikan; transaksi tetap membutuhkan koneksi ke server.

### 5. UI yang konsisten dan responsif

Workspace menggunakan palet navy dan biru, permukaan konten yang terstruktur, serta penyesuaian untuk desktop dan smartphone. Mode terang dan gelap disediakan agar tampilan tetap nyaman pada kondisi penggunaan berbeda.

## Pengujian dan quality checks

Workflow GitHub Actions pada repository menjalankan tahapan berikut:

1. Pemeriksaan sintaks PHP.
2. Instalasi dependency Composer.
3. Instalasi dependency frontend.
4. Build asset menggunakan Vite.
5. Persiapan environment pengujian.
6. Migrasi database MySQL.
7. Automated test menggunakan PHPUnit.

**Status pemeriksaan pada merge UI terbaru:** GitHub Actions berhasil pada commit `c625769b616d0933a7ee064df4a92be3665805a6`. Ini membuktikan pipeline tersebut selesai tanpa kegagalan pada commit itu; bukan klaim bahwa seluruh skenario produksi atau audit keamanan independen telah dilakukan.

## Tantangan dan pembelajaran

- Menjaga data antar-toko agar tidak saling terbaca atau tertukar.
- Memisahkan otorisasi backend dari sekadar tampilan menu.
- Menjaga alur POS tetap sederhana untuk penggunaan kasir.
- Membuat layout konsisten pada desktop dan layar smartphone.
- Menyusun batasan PWA secara jujur agar cache halaman tidak disalahartikan sebagai transaksi offline.
- Menambahkan automated checks agar perubahan dapat diperiksa sebelum digabungkan ke branch utama.

## Batasan yang diketahui

- POS belum mendukung pencatatan transaksi offline dan sinkronisasi otomatis.
- Backup dan restore database yang aman untuk skenario multi-tenant belum diaktifkan pada route aplikasi.
- Audit keamanan independen belum dilakukan.
- Ketersediaan demo bergantung pada layanan hosting dan konfigurasi deployment.

## Cara menjalankan secara lokal

Ikuti panduan instalasi lengkap pada [README utama](../README.md#instalasi-lokal). Secara ringkas, proyek memerlukan PHP 8.3+, Composer, Node.js/npm, serta MySQL atau MariaDB.

Setelah konfigurasi environment dan database selesai:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan test
php artisan serve
```

Gunakan hanya akun demo lokal yang disediakan oleh seeder. Jangan gunakan kredensial demo untuk deployment publik.

## Deskripsi singkat untuk CV / portofolio

> Mengembangkan Kasierin, aplikasi Point of Sale berbasis web untuk UMKM menggunakan Laravel 13, Livewire 4, dan MySQL. Membangun modul transaksi, manajemen produk dan stok, pembelian, laporan, role-based access control, serta isolasi data multi-tenant. Menambahkan proteksi PIN pada POS, PWA installable, UI responsif dengan mode terang/gelap, dan pipeline CI GitHub Actions untuk pemeriksaan sintaks, build frontend, migration, serta automated testing.

## Status proyek

Kasierin merupakan proyek open-source yang memiliki demo online dan rilis stabil awal. Pengembangan berlanjut melalui perbaikan UI, dokumentasi, pengujian, dan peningkatan kualitas. Fitur yang belum tersedia dicantumkan secara terbuka pada README agar ekspektasi pengguna tetap akurat.
