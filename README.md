# Kasierin

<p align="center">
  <strong>Sistem Kasir dan Manajemen Toko untuk UMKM Indonesia</strong><br>
  Kelola produk, transaksi penjualan, stok, pembelian, dan operasional toko dalam satu aplikasi.
</p>

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><img src="https://img.shields.io/badge/DEMO-ONLINE-16a34a?style=for-the-badge" alt="Demo Kasierin"></a>
  <a href="https://github.com/Bagaas-ind/Kasierin/releases/latest"><img src="https://img.shields.io/github/v/release/Bagaas-ind/Kasierin?style=for-the-badge&color=2563eb" alt="Latest Release"></a>
  <a href="https://github.com/Bagaas-ind/Kasierin/blob/main/LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="MIT License"></a>
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="Vite" src="https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white">
</p>

Kasierin adalah aplikasi **Point of Sale (POS) berbasis web** untuk membantu UMKM dan toko mengelola kegiatan operasional sehari-hari. Aplikasi menyediakan pencatatan penjualan, pengelolaan produk, pemantauan stok, pembelian barang, data pelanggan dan supplier, serta laporan penjualan.

Kasierin menggunakan pendekatan **multi-tenant**, sehingga data operasional setiap toko dipisahkan. Aplikasi memiliki tiga jenis pengguna: Owner, Admin, dan Kasir.

## Daftar Isi

- [Demo](#demo)
- [Fitur Utama](#fitur-utama)
- [Alur Penggunaan](#alur-penggunaan)
- [Hak Akses Pengguna](#hak-akses-pengguna)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi Lokal](#instalasi-lokal)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Pengujian](#pengujian)
- [PWA dan Instalasi di Smartphone](#pwa-dan-instalasi-di-smartphone)
- [Struktur Proyek](#struktur-proyek)
- [Arsitektur Aplikasi](#arsitektur-aplikasi)
- [Keamanan dan Isolasi Data](#keamanan-dan-isolasi-data)
- [Deployment Production](#deployment-production)
- [Batasan Saat Ini](#batasan-saat-ini)
- [Troubleshooting](#troubleshooting)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Demo

**Aplikasi:** https://kasierin.ethiodeploy.app/  
**Source code:** https://github.com/Bagaas-ind/Kasierin  
**Rilis terbaru:** https://github.com/Bagaas-ind/Kasierin/releases/latest

Demo dapat dibuka melalui browser desktop maupun smartphone. Jika registrasi publik sedang diaktifkan, pengguna baru dapat membuat toko dan akun Owner melalui halaman registrasi.

> Demo berjalan pada layanan hosting pihak ketiga. Ketersediaan aplikasi bergantung pada layanan hosting tersebut. Gunakan data percobaan dan hindari memasukkan informasi bisnis, pelanggan, atau kredensial yang bersifat sensitif.

## Fitur Utama

| Modul | Keterangan |
|---|---|
| Autentikasi | Registrasi toko, login, logout, dan pengelolaan sesi pengguna. |
| Multi-tenant | Memisahkan data operasional berdasarkan toko. |
| Dashboard | Menampilkan ringkasan aktivitas penjualan dan informasi operasional toko. |
| POS / Kasir | Menampilkan katalog produk, mengelola keranjang, dan memproses checkout. |
| Produk | Mengelola nama produk, kategori, SKU/barcode, harga, dan informasi stok. |
| Kategori | Mengelompokkan produk agar katalog lebih mudah dikelola. |
| Transaksi | Menyimpan penjualan, menampilkan riwayat, detail transaksi, dan bukti/struk. |
| Refund | Memproses pengembalian transaksi melalui akses Owner atau Admin, termasuk penyesuaian stok sesuai alur aplikasi. |
| Inventori | Memantau dan menyesuaikan stok serta mencatat pergerakan barang. |
| Pembelian | Mencatat pembelian atau penambahan persediaan dari supplier. |
| Pelanggan | Menyimpan informasi pelanggan toko. |
| Supplier | Menyimpan informasi pemasok barang. |
| Laporan | Melihat ringkasan penjualan dan mengekspor laporan ke Excel. |
| Manajemen Tim | Owner dapat mengelola anggota dan peran pengguna dalam toko. |
| PIN POS | Penguncian akses POS menggunakan PIN enam digit yang disimpan dalam bentuk hash. |
| PWA | Menyediakan manifest, service worker, ikon aplikasi, dan halaman fallback offline. |
| Tampilan Responsif | Antarmuka dapat digunakan melalui layar desktop maupun smartphone. |

## Alur Penggunaan

Gambaran alur umum penggunaan Kasierin:

1. **Buat toko dan akun Owner** melalui proses registrasi apabila registrasi publik tersedia, atau gunakan akun yang telah disiapkan.
2. **Masuk ke aplikasi** menggunakan akun terdaftar.
3. **Siapkan data toko**, seperti produk, kategori, harga, stok awal, pelanggan, dan supplier.
4. **Kelola anggota tim** jika toko membutuhkan Admin atau Kasir tambahan.
5. **Atur PIN POS** untuk akun yang akan mengakses halaman kasir.
6. **Buka halaman POS**, masukkan PIN jika diminta, lalu pilih produk dan jumlah pembelian.
7. **Proses checkout** dan simpan transaksi.
8. **Periksa riwayat transaksi**, struk, stok, serta laporan untuk memantau aktivitas toko.

Alur dapat berbeda sesuai role dan konfigurasi aplikasi.

## Hak Akses Pengguna

Kasierin menyediakan tiga role utama:

| Hak Akses / Modul | Owner | Admin | Kasir |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| Menggunakan POS | ✓ | ✓ | ✓ |
| Melakukan checkout | ✓ | ✓ | ✓ |
| Melihat riwayat transaksi | Semua transaksi toko | Semua transaksi toko | Transaksi milik sendiri |
| Melihat struk transaksi | ✓ | ✓ | Sesuai transaksi yang dapat diakses |
| Mengelola produk | ✓ | ✓ | — |
| Mengelola inventori | ✓ | ✓ | — |
| Mencatat pembelian supplier | ✓ | ✓ | — |
| Mengelola pelanggan dan supplier | ✓ | ✓ | — |
| Memproses refund | ✓ | ✓ | — |
| Melihat laporan | ✓ | ✓ | — |
| Ekspor laporan | ✓ | ✓ | — |
| Mengelola anggota tim | ✓ | — | — |
| Mengatur PIN POS sendiri | ✓ | ✓ | ✓ |

**Catatan:** Hak akses diperiksa melalui backend dan middleware, bukan hanya dengan menyembunyikan menu pada antarmuka. Detail implementasi dapat berubah mengikuti versi aplikasi.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa backend | PHP 8.3+ |
| Framework backend | Laravel 13 |
| Komponen interaktif | Livewire 4 |
| Template UI | Blade |
| CSS framework | Bootstrap 5 |
| JavaScript | JavaScript |
| Asset bundler | Vite 7 |
| Database | MySQL / MariaDB |
| ORM | Laravel Eloquent |
| Ekspor Excel | PhpSpreadsheet |
| Automated testing | PHPUnit |
| Progressive Web App | Web App Manifest dan Service Worker |

## Persyaratan Sistem

Sebelum instalasi, siapkan:

- PHP **8.3 atau lebih baru**.
- Composer.
- Node.js dan npm.
- MySQL atau MariaDB.
- Git.
- Web browser modern.

Ekstensi PHP yang diperlukan oleh Laravel dan dependency proyek harus tersedia. Pastikan setidaknya ekstensi berikut aktif sesuai kebutuhan aplikasi:

- `pdo_mysql`
- `mbstring`
- `openssl`
- `fileinfo`
- `xml`
- `gd`

Periksa versi instalasi:

```bash
php -v
composer --version
node -v
npm -v
```

## Instalasi Lokal

### 1. Clone repository

```bash
git clone https://github.com/Bagaas-ind/Kasierin.git
cd Kasierin
```

### 2. Install dependency

```bash
composer install
npm install
```

### 3. Buat file environment

**Windows CMD:**

```cmd
copy .env.example .env
```

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**macOS / Linux:**

```bash
cp .env.example .env
```

### 4. Buat database

Buat database MySQL/MariaDB. Contoh:

```sql
CREATE DATABASE kasierin
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 5. Atur koneksi database

Buka file `.env`, lalu sesuaikan konfigurasi berikut dengan database lokal:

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

Jika database menggunakan password, isi `DB_PASSWORD` sesuai konfigurasi lokal.

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Jalankan migration

```bash
php artisan migrate --seed
```

Perintah tersebut membuat struktur database dan menjalankan seeder yang tersedia.

### 8. Build asset frontend

```bash
npm run build
```

### 9. Jalankan server lokal

```bash
php artisan serve
```

Buka alamat berikut melalui browser:

```text
http://127.0.0.1:8000
```

> **Penting:** Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting. Perintah tersebut menghapus seluruh tabel sebelum membuat ulang struktur database.

## Konfigurasi Environment

Variabel berikut merupakan konfigurasi dasar Laravel yang umum digunakan:

| Variabel | Fungsi |
|---|---|
| `APP_NAME` | Nama aplikasi. |
| `APP_ENV` | Lingkungan aplikasi, misalnya `local` atau `production`. |
| `APP_KEY` | Kunci enkripsi aplikasi yang dibuat melalui Artisan. |
| `APP_DEBUG` | Mengaktifkan detail debug. Gunakan `false` di production. |
| `APP_URL` | URL utama aplikasi. |
| `DB_CONNECTION` | Driver database, umumnya `mysql`. |
| `DB_HOST` | Host database. |
| `DB_PORT` | Port database. |
| `DB_DATABASE` | Nama database. |
| `DB_USERNAME` | Username database. |
| `DB_PASSWORD` | Password database. |

Jangan membagikan file `.env` atau mengunggahnya ke repository publik.

## Menjalankan Aplikasi

### Mode pengembangan

Untuk menjalankan Vite agar perubahan asset dapat dipantau selama pengembangan, buka terminal terpisah:

```bash
npm run dev
```

Kemudian jalankan server Laravel:

```bash
php artisan serve
```

### Build untuk production

```bash
npm run build
```

### Membersihkan cache konfigurasi

Jika perubahan konfigurasi tidak terbaca, jalankan:

```bash
php artisan optimize:clear
```

## Pengujian

Kasierin menggunakan PHPUnit melalui test runner Laravel.

Jalankan seluruh automated test:

```bash
php artisan test
```

Atau gunakan script Composer:

```bash
composer test
```

Hasil pengujian yang tercatat pada proses rilis **v1.0.0** adalah:

- **18 test passed**
- **74 assertions**

Hasil tersebut merupakan catatan pengujian pada saat rilis, bukan jaminan bahwa semua lingkungan deployment memiliki hasil identik. Jalankan kembali test pada kode dan konfigurasi yang sedang digunakan sebelum melakukan perubahan atau deployment.

## PWA dan Instalasi di Smartphone

Kasierin menyediakan komponen Progressive Web App (PWA) agar aplikasi dapat ditambahkan ke layar utama perangkat yang mendukung.

Komponen PWA:

| File / Direktori | Fungsi |
|---|---|
| `public/manifest.webmanifest` | Metadata nama aplikasi, ikon, warna tema, dan mode tampilan. |
| `public/sw.js` | Service worker untuk dukungan fitur PWA. |
| `public/offline.html` | Halaman fallback saat perangkat tidak terhubung ke jaringan. |
| `public/icons/` | Ikon aplikasi untuk perangkat yang mendukung instalasi. |

### Android

1. Buka alamat demo atau deployment Kasierin melalui Google Chrome.
2. Login ke aplikasi.
3. Buka menu Chrome.
4. Pilih **Install app / Instal aplikasi** atau **Add to Home screen / Tambahkan ke layar utama** jika tersedia.
5. Ikuti petunjuk instalasi.

### iPhone

1. Buka aplikasi melalui Safari.
2. Tekan tombol **Share / Bagikan**.
3. Pilih **Add to Home Screen / Tambahkan ke Layar Utama** jika tersedia.
4. Konfirmasi penambahan aplikasi.

Ketersediaan opsi instalasi dapat bergantung pada browser, sistem operasi, HTTPS, dan konfigurasi PWA pada deployment.

> **Penting:** PWA bukan berarti seluruh fitur POS dapat berjalan tanpa internet. Login, pemuatan data, checkout, dan penyimpanan transaksi tetap memerlukan koneksi ke server. Transaksi offline dan sinkronisasi transaksi otomatis belum didukung.

## Struktur Proyek

Struktur berikut menggambarkan direktori utama repository:

```text
Kasierin/
├── .github/
│   └── workflows/
│       └── ci.yml                 # Workflow pemeriksaan otomatis
├── app/
│   ├── Http/
│   │   ├── Controllers/           # Alur request dan proses fitur aplikasi
│   │   │   └── Auth/               # Controller autentikasi
│   │   └── Middleware/            # Pemeriksaan role dan PIN POS
│   ├── Models/                    # Model Eloquent dan relasi data
│   │   └── Concerns/              # Trait pendukung model dan isolasi toko
│   ├── Providers/                 # Service provider Laravel
│   └── Services/                  # Logika layanan aplikasi
├── bootstrap/                     # Inisialisasi aplikasi Laravel
├── config/                        # Konfigurasi aplikasi
├── database/
│   ├── factories/                 # Factory untuk kebutuhan data pengujian
│   ├── migrations/                # Definisi dan perubahan skema database
│   └── seeders/                   # Data awal aplikasi
├── docs/                          # Dokumentasi tambahan
├── public/
│   ├── icons/                     # Ikon PWA
│   ├── manifest.webmanifest       # Metadata PWA
│   ├── sw.js                      # Service worker
│   └── offline.html               # Halaman fallback offline
├── resources/
│   ├── css/                       # Styling aplikasi
│   ├── js/                        # JavaScript frontend
│   └── views/                     # Tampilan Blade
├── routes/
│   ├── console.php                # Definisi perintah console
│   └── web.php                    # Route aplikasi web
├── storage/                       # Log, cache, session, dan file runtime
├── tests/
│   └── Feature/                   # Pengujian fitur dan hak akses
├── artisan                        # CLI Laravel
├── composer.json                  # Dependency dan script PHP
├── package.json                   # Dependency dan script frontend
├── phpunit.xml.dist               # Konfigurasi PHPUnit
├── vite.config.js                 # Konfigurasi Vite
└── README.md                      # Dokumentasi proyek
```

### Penjelasan Direktori Penting

| Lokasi | Tanggung Jawab |
|---|---|
| `app/Http/Controllers` | Mengatur proses request dan alur fitur seperti autentikasi, dashboard, POS, produk, transaksi, pembelian, serta pengelolaan toko. |
| `app/Http/Controllers/Auth` | Menangani proses autentikasi dan registrasi sesuai konfigurasi aplikasi. |
| `app/Http/Middleware` | Memeriksa autentikasi, role pengguna, dan status verifikasi PIN POS. |
| `app/Models` | Merepresentasikan entitas database dan relasi menggunakan Eloquent ORM. |
| `app/Models/Concerns` | Menyediakan trait yang digunakan bersama oleh model, termasuk kebutuhan isolasi data toko. |
| `app/Services` | Menempatkan logika layanan agar proses tertentu tidak menumpuk di controller. |
| `database/migrations` | Mendefinisikan tabel, kolom, indeks, foreign key, dan perubahan skema database. |
| `database/factories` | Membantu membuat data contoh untuk automated test. |
| `database/seeders` | Menjalankan data awal yang disediakan oleh aplikasi. |
| `resources/views` | Menyimpan halaman Blade untuk autentikasi, dashboard, POS, dan modul lainnya. |
| `resources/css` dan `resources/js` | Menyimpan asset styling dan interaksi frontend. |
| `routes/web.php` | Mendefinisikan endpoint web beserta controller dan middleware yang digunakan. |
| `public` | Direktori publik yang menjadi document root web server dan menyimpan asset publik serta file PWA. |
| `tests/Feature` | Menguji perilaku aplikasi dari sisi fitur, termasuk alur transaksi dan pembatasan akses. |
| `.github/workflows` | Menyimpan konfigurasi workflow otomatis pada GitHub Actions. |
| `docs` | Menyimpan dokumentasi tambahan yang membantu pengembang memahami aplikasi. |

## Arsitektur Aplikasi

Kasierin menggunakan pola **Model-View-Controller (MVC)** dari Laravel, dengan Livewire untuk bagian antarmuka yang interaktif.

Gambaran alur request:

```text
Browser / Smartphone
        |
        v
   routes/web.php
        |
        v
 Middleware
 (Auth, Role, POS PIN)
        |
        v
    Controller
        |
        +------> Service
        |
        v
      Model
   (Eloquent ORM)
        |
        v
     Database
        |
        v
 Blade / Livewire View
        |
        v
 Browser / Smartphone
```

Ringkasan tanggung jawab:

1. **Route** menerima request dan menentukan endpoint yang dijalankan.
2. **Middleware** memeriksa autentikasi, role, dan persyaratan akses.
3. **Controller** mengatur alur proses aplikasi.
4. **Service** menangani logika layanan yang dipisahkan dari controller.
5. **Model** mengelola data dan relasi database.
6. **Database** menyimpan data pengguna, toko, produk, persediaan, dan transaksi.
7. **Blade dan Livewire** menyajikan antarmuka dan interaksi aplikasi.

### Konsep Multi-Tenant

Setiap toko memiliki ruang data operasional sendiri. Pengguna yang terhubung ke suatu toko hanya boleh mengakses data sesuai kepemilikan dan hak aksesnya.

Secara konseptual:

```text
Kasierin
├── Toko A
│   ├── Owner / Admin / Kasir
│   ├── Produk dan stok
│   ├── Pembelian
│   └── Transaksi
│
└── Toko B
    ├── Owner / Admin / Kasir
    ├── Produk dan stok
    ├── Pembelian
    └── Transaksi
```

Pemisahan ini harus tetap dijaga pada setiap fitur baru, query, relasi model, proses ekspor, dan endpoint yang mengakses data toko.

## Keamanan dan Isolasi Data

Beberapa prinsip keamanan yang diterapkan atau perlu dijaga dalam pengembangan Kasierin:

- **Autentikasi:** halaman dan proses yang membutuhkan akun dilindungi oleh middleware autentikasi.
- **Otorisasi role:** akses fitur dibatasi berdasarkan Owner, Admin, dan Kasir.
- **Isolasi tenant:** data operasional harus dibatasi berdasarkan toko pengguna.
- **PIN POS:** PIN enam digit disimpan dalam bentuk hash, bukan teks biasa.
- **Rate limiting:** beberapa endpoint sensitif seperti login, registrasi, dan verifikasi PIN memiliki pembatasan percobaan.
- **Environment secret:** kredensial dan application key disimpan di environment server, bukan di repository.
- **HTTPS:** deployment publik harus menggunakan koneksi HTTPS.
- **Debug production:** nonaktifkan `APP_DEBUG` pada production.

Sebelum menambahkan fitur baru, pastikan akses langsung melalui URL maupun request backend tetap menjalankan pemeriksaan role dan kepemilikan data.

## Deployment Production

Langkah umum untuk menjalankan Kasierin pada server production:

1. Siapkan server yang mendukung versi PHP dan dependency proyek.
2. Siapkan database MySQL/MariaDB.
3. Clone repository pada server.
4. Install dependency PHP dan build asset frontend.
5. Siapkan file environment production.
6. Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan koneksi database.
7. Generate atau siapkan `APP_KEY` dengan aman.
8. Pastikan document root web server mengarah ke direktori `public`, bukan root repository.
9. Atur permission direktori `storage` dan `bootstrap/cache`.
10. Jalankan migration dengan prosedur deployment yang aman.
11. Uji login, POS, checkout, transaksi, stok, laporan, PWA, dan pembatasan role.

Contoh perintah build dan optimasi setelah konfigurasi production siap:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize
```

Sesuaikan urutan dan strategi deployment dengan platform hosting yang digunakan. Buat backup database sebelum perubahan skema pada sistem yang sudah memiliki data penting.

Dokumentasi deployment Laravel: https://laravel.com/docs/13.x/deployment

## Batasan Saat Ini

Transparansi fitur dan batasan:

- POS dan transaksi membutuhkan koneksi internet aktif ke server.
- PWA menyediakan pengalaman instalasi aplikasi, tetapi belum menyediakan transaksi offline dan sinkronisasi otomatis.
- Fitur backup dan restore database-wide belum diaktifkan karena membutuhkan implementasi yang aman untuk lingkungan multi-tenant.
- Demo publik bukan lingkungan yang disarankan untuk menyimpan data bisnis atau data pelanggan sungguhan.
- Ketersediaan demo bergantung pada layanan hosting pihak ketiga.
- Automated test mencakup skenario yang telah dibuat, tetapi tidak menggantikan pengujian manual, audit keamanan, dan validasi pada server production.

## Troubleshooting

| Kendala | Pemeriksaan / Solusi |
|---|---|
| Halaman menampilkan error koneksi database | Periksa service MySQL/MariaDB, nama database, host, port, username, dan password di `.env`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan optimize:clear`. |
| Halaman menampilkan error application key | Pastikan `APP_KEY` tersedia; pada instalasi lokal jalankan `php artisan key:generate`. |
| Asset CSS/JS tidak tampil | Jalankan `npm install` dan `npm run build`, lalu periksa konfigurasi Vite. |
| Migration gagal | Periksa koneksi database, versi PHP, ekstensi PHP, dan status migration. Jangan langsung menghapus database berisi data penting. |
| Tidak dapat membuka POS | Pastikan pengguna sudah login dan menyelesaikan verifikasi PIN POS jika diminta. |
| Menu tidak tersedia | Periksa role akun. Beberapa modul hanya tersedia untuk Owner dan Admin. |
| Opsi instalasi PWA tidak muncul | Pastikan deployment menggunakan HTTPS dan file manifest, ikon, serta service worker dapat diakses dengan benar. Periksa dukungan browser. |
| Perubahan kode tidak terlihat | Bersihkan cache aplikasi dan pastikan asset sudah dibangun ulang. |

Jika melaporkan bug, sertakan langkah untuk mereproduksi masalah, hasil yang diharapkan, hasil aktual, versi aplikasi, versi PHP, dan informasi error yang relevan. Hapus kredensial atau data sensitif sebelum membagikan log.

## Kontribusi

Kontribusi, ide pengembangan, laporan bug, dan pull request sangat dipersilakan.

Sebelum mengirim pull request:

1. Gunakan branch terpisah untuk perubahan.
2. Jelaskan tujuan dan dampak perubahan.
3. Pastikan perubahan tidak merusak isolasi data antar-toko.
4. Pastikan pemeriksaan role tetap diterapkan pada backend.
5. Jalankan automated test:

   ```bash
   php artisan test
   ```

6. Sertakan informasi pengujian pada deskripsi pull request.

Untuk laporan bug, jelaskan langkah reproduksi dan sertakan screenshot atau log yang sudah dibersihkan dari informasi rahasia.

## Lisensi

Kasierin menggunakan **MIT License**. Lihat file [LICENSE](LICENSE) untuk ketentuan lengkap.

---

<p align="center">
  <strong>Kasierin</strong><br>
  Sistem kasir dan manajemen toko berbasis web untuk UMKM Indonesia.
  <br><br>
  <a href="https://kasierin.ethiodeploy.app/"><strong>Buka Demo</strong></a>
  &nbsp;·&nbsp;
  <a href="https://github.com/Bagaas-ind/Kasierin/releases/latest"><strong>Latest Release</strong></a>
  &nbsp;·&nbsp;
  <a href="https://github.com/Bagaas-ind/Kasierin/issues"><strong>Laporkan Bug</strong></a>
</p>
