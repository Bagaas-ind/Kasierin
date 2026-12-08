# Kasierin — Studi Kasus Portofolio

## Ringkasan

**Kasierin** adalah aplikasi Point of Sale (POS) berbasis web untuk membantu UMKM Indonesia mengelola operasional toko dalam satu workspace. Aplikasi mencakup transaksi penjualan, produk, persediaan, pembelian, anggota tim, dan laporan.

- **Demo:** https://kasierin.ethiodeploy.app/
- **Repository:** https://github.com/Bagaas-ind/Kasierin
- **Rilis stabil awal:** [v1.0.0](https://github.com/Bagaas-ind/Kasierin/releases/tag/v1.0.0) (rilis awal; fitur terbaru berada di branch `main`)
- **Founder dashboard:** `/platform/login` (akses privat, bukan akun demo publik)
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
- Founder Control Center dengan autentikasi terpisah dari akun toko.
- Analitik lintas toko: registrasi, akun, status toko, inventori, transaksi selesai, dan omzet.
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

## Founder Control Center

Founder memiliki jalur autentikasi privat tersendiri menggunakan kredensial dari environment hosting (`KASIERIN_FOUNDER_EMAIL` dan `KASIERIN_FOUNDER_PASSWORD`). Akun Founder tidak dibuat sebagai pengguna tenant dan tidak menambah jumlah pendaftaran toko. Middleware khusus melindungi dashboard lintas tenant. Ringkasan omzet hanya menghitung transaksi berstatus selesai dan mengecualikan transaksi yang telah direfund. Kredensial Founder tidak disediakan sebagai akun demo dan tidak boleh dipublikasikan.

Dashboard menampilkan metrik pertumbuhan toko, jumlah akun dan role, status toko, inventori, tren registrasi, tren omzet, serta daftar pendaftaran dan transaksi terbaru. Data yang terlihat bergantung pada aktivitas nyata yang tersimpan di database production.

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

**Status pemeriksaan pada merge Founder Control Center:** GitHub Actions berhasil pada commit `0922f4576ac74f59d864613e542868ffa294003b` (merge PR #15, 8 Desember 2026). Pipeline menyelesaikan pemeriksaan sintaks PHP, instalasi dependency, build frontend, migrasi MySQL, dan automated test. Ini membuktikan workflow berhasil pada commit tersebut; bukan klaim bahwa seluruh skenario produksi atau audit keamanan independen telah dilakukan. [Lihat workflow](https://github.com/Bagaas-ind/Kasierin/actions/runs/48120876133).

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
- Dashboard Founder memerlukan konfigurasi rahasia `KASIERIN_FOUNDER_EMAIL` dan `KASIERIN_FOUNDER_PASSWORD` pada environment server; kredensial tidak tersedia untuk pengunjung demo umum.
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

Kasierin merupakan proyek open-source dengan demo online, rilis stabil awal, dan pengembangan lanjutan pada branch `main`. Founder Control Center telah ditambahkan setelah rilis awal v1.0.0. Status workflow CI terbaru yang dirujuk di atas berhasil; deployment production tetap bergantung pada hosting dan konfigurasi environment.
