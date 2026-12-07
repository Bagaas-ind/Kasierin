# Kasierin

<p align="center">
  <strong>Kelola Toko, Lebih Mudah.</strong><br>
  Aplikasi Point of Sale (POS) dan manajemen inventori berbasis web untuk UMKM Indonesia.
</p>

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><img src="https://img.shields.io/badge/Demo%20Live-Buka%20Kasierin-16a34a?style=for-the-badge" alt="Demo Kasierin"></a>
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/Database-MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green.svg">
</p>

**Kasierin** adalah aplikasi fullstack berbasis Laravel untuk membantu pemilik usaha mengelola operasional toko dalam satu tempat. Mulai dari transaksi kasir, produk, stok, pelanggan, supplier, hingga laporan penjualan. Bisa diakses melalui desktop maupun browser HP.

## Demo Online

**Akses aplikasi:** https://kasierin.ethiodeploy.app/

Pengguna baru dapat membuat toko dan akun Owner melalui halaman registrasi. Gunakan data toko dan akun milik sendiri saat mendaftar. Jangan gunakan data atau password penting yang sama dengan akun pribadi lainnya.

> Aplikasi sudah dipublikasikan dan telah diuji secara langsung pada desktop dan perangkat mobile. Pengujian otomatis terakhir: **18 test lulus dengan 74 assertions**. Tetap lakukan backup data dan pemeriksaan konfigurasi sebelum menjadikannya sistem operasional utama bisnis.

## Fitur Utama

| Modul | Fitur |
|---|---|
| Registrasi & autentikasi | Registrasi toko, akun Owner, login, dan logout |
| Multi-toko | Data operasional dipisahkan berdasarkan toko |
| Role pengguna | Owner, Admin, dan Kasir dengan pembatasan akses |
| Dashboard | Ringkasan informasi dan aktivitas toko |
| Kasir / POS | Proses transaksi penjualan |
| Produk & kategori | Pengelolaan katalog produk |
| Inventori | Penyesuaian stok dan pencatatan pergerakan stok |
| Transaksi | Riwayat transaksi dan detail penjualan |
| Struk | Tampilan dan cetak struk transaksi |
| Pelanggan | Pengelolaan data pelanggan |
| Supplier & pembelian | Data supplier dan pencatatan pembelian stok |
| Laporan | Ringkasan penjualan dan ekspor Excel |
| Pengaturan akun | Profil akun dan pengaturan PIN POS |
| Tampilan responsif | Antarmuka untuk desktop, tablet, dan smartphone |
| PWA | Dapat dipasang dari browser yang mendukung; tersedia halaman fallback offline |

### Hak akses

- **Owner:** mengelola toko, akun pengguna, dan seluruh fitur operasional sesuai otorisasi.
- **Admin:** membantu pengelolaan operasional toko sesuai hak akses.
- **Kasir:** menjalankan aktivitas kasir dan transaksi sesuai hak akses.

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Laravel Blade, Livewire 4, Bootstrap 5, JavaScript
- **Build tools:** Vite, Node.js, npm
- **Database:** MySQL / MariaDB
- **Export laporan:** PhpSpreadsheet

## Menjalankan Secara Lokal

### Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi yang dibutuhkan Laravel
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Git

### Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/Bagaas-ind/Kasierin.git
   cd Kasierin
   ```

2. Install dependency:

   ```bash
   composer install
   npm install
   ```

3. Buat file environment.

   **Windows PowerShell:**
   ```powershell
   Copy-Item .env.example .env
   ```

   **macOS / Linux / Git Bash:**
   ```bash
   cp .env.example .env
   ```

4. Buat database MySQL/MariaDB, misalnya `kasierin`, lalu sesuaikan konfigurasi database di file `.env`:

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

5. Generate key dan jalankan migration serta seeder:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

6. Build asset:

   ```bash
   npm run build
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan optimize:clear
   php artisan serve
   ```

8. Buka http://127.0.0.1:8000 melalui browser.

> **Penting:** jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel.

## Pengujian

Jalankan seluruh automated test:

```bash
php artisan test
```

Hasil pengujian terakhir pada environment pengembangan: **18 passed (74 assertions)**.

Pengujian mencakup fitur utama dan pemeriksaan akses berdasarkan role. Jalankan kembali test setelah melakukan perubahan kode agar hasilnya sesuai dengan versi yang sedang digunakan.

## PWA dan Penggunaan di HP

Kasierin dapat diakses melalui browser smartphone dan memiliki dukungan dasar Progressive Web App (PWA).

1. Buka https://kasierin.ethiodeploy.app/ melalui Chrome Android.
2. Buka menu browser.
3. Pilih **Install app** atau **Tambahkan ke layar utama** jika opsi tersedia.
4. Jalankan Kasierin melalui ikon yang muncul di layar utama.

Pada iPhone/iPad, buka melalui Safari, pilih **Bagikan**, lalu **Tambahkan ke Layar Utama**.

**Catatan offline:** halaman fallback dapat ditampilkan ketika jaringan terputus, tetapi proses login, transaksi, penyimpanan data, dan sinkronisasi tetap membutuhkan koneksi internet ke server. PWA ini bukan sistem POS offline-first.

## Deployment

Kasierin memerlukan hosting yang mendukung PHP/Laravel dan database MySQL/MariaDB. Untuk deployment production:

- Atur `APP_ENV=production` dan `APP_DEBUG=false`.
- Gunakan `APP_KEY` yang aman dan konfigurasi `APP_URL` sesuai domain.
- Gunakan database production yang persisten.
- Aktifkan HTTPS.
- Jalankan migration melalui proses deployment setelah memastikan koneksi database benar.
- Jangan unggah file `.env`, password, token, atau data pelanggan ke repository.

Aplikasi demo saat ini di-host melalui EthioDeploy: https://kasierin.ethiodeploy.app/

## Catatan Fitur

- Fitur **Backup & Restore database** saat ini dinonaktifkan sementara demi keamanan isolasi data antar toko.
- Halaman offline hanya merupakan fallback; transaksi tidak dapat dilakukan tanpa koneksi.
- Sebelum penggunaan operasional jangka panjang, siapkan backup database terjadwal dan uji prosedur pemulihan data pada salinan database.

## Kontribusi

Ide, laporan bug, dan kontribusi pengembangan sangat terbuka. Silakan buat issue dengan langkah reproduksi, hasil yang diharapkan, hasil aktual, serta screenshot atau log yang sudah dibersihkan dari informasi rahasia.

## Lisensi

Kasierin menggunakan [MIT License](LICENSE).

---

<p align="center">
  Dibangun untuk membantu UMKM Indonesia mengelola usaha dengan lebih praktis.
</p>
