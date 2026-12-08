# Kasierin

<p align="center">
  <strong>Aplikasi Kasir dan Manajemen Toko untuk UMKM Indonesia</strong><br>
  Kelola penjualan, produk, persediaan, pembelian, dan operasional toko dalam satu aplikasi.
</p>

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><img src="https://img.shields.io/badge/DEMO-ONLINE-16a34a?style=for-the-badge" alt="Demo Kasierin"></a>
  <a href="https://github.com/Bagaas-ind/Kasierin/actions/workflows/ci.yml"><img src="https://github.com/Bagaas-ind/Kasierin/actions/workflows/ci.yml/badge.svg?branch=main" alt="Laravel CI"></a>
  <a href="https://github.com/Bagaas-ind/Kasierin/releases/latest"><img src="https://img.shields.io/github/v/release/Bagaas-ind/Kasierin?display_name=tag&sort=semver" alt="Latest Release"></a>
</p>

<p align="center">
  <img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire 4" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap 5" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="License MIT" src="https://img.shields.io/badge/License-MIT-green.svg">
</p>

Kasierin adalah aplikasi **Point of Sale (POS) berbasis web** untuk membantu pemilik usaha dan staf toko menjalankan operasional harian. Aplikasi ini dibangun menggunakan Laravel 13 dan Livewire 4, dengan dukungan multi-tenant agar data setiap toko terpisah.

**Demo:** https://kasierin.ethiodeploy.app/  
**Repository:** https://github.com/Bagaas-ind/Kasierin  
**Rilis stabil awal:** [Kasierin v1.0.0](https://github.com/Bagaas-ind/Kasierin/releases/tag/v1.0.0) · **Studi kasus portofolio:** [Dokumentasi proyek](docs/PORTFOLIO.md)

---

## Daftar Isi

- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Highlight Engineering](#highlight-engineering)
- [Role dan Hak Akses](#role-dan-hak-akses)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi Lokal](#instalasi-lokal)
- [Akun Demo Lokal](#akun-demo-lokal)
- [Menjalankan dan Menguji](#menjalankan-dan-menguji)
- [PWA dan Penggunaan di HP](#pwa-dan-penggunaan-di-hp)
- [Arsitektur Aplikasi](#arsitektur-aplikasi)
- [Struktur Direktori](#struktur-direktori)
- [Database dan Isolasi Data](#database-dan-isolasi-data)
- [Deployment Production](#deployment-production)
- [Keamanan dan Batasan](#keamanan-dan-batasan)
- [Checklist Status Proyek](#checklist-status-proyek)
- [Roadmap](#roadmap)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)
- [Kebijakan Keamanan](#kebijakan-keamanan)

## Tampilan Aplikasi

Berikut beberapa tampilan Kasierin, mulai dari halaman publik hingga antarmuka kasir.

<p align="center">
  <img src="docs/screenshots/01-landing-page.webp" alt="Landing page Kasierin" width="100%">
  <br>
  <em>Landing Page — halaman informasi aplikasi Kasierin.</em>
</p>

<p align="center">
  <img src="docs/screenshots/02-login.webp" alt="Halaman login Kasierin" width="100%">
  <br>
  <em>Login — autentikasi dan akses pengguna.</em>
</p>

<p align="center">
  <img src="docs/screenshots/03-dashboard.webp" alt="Dashboard Kasierin" width="100%">
  <br>
  <em>Dashboard — ringkasan operasional toko.</em>
</p>

<p align="center">
  <img src="docs/screenshots/04-kasir-pos.webp" alt="Verifikasi PIN kasir Kasierin" width="100%">
  <br>
  <em>Kasir POS — verifikasi PIN sebelum mengakses transaksi.</em>
</p>

## Fitur Utama

### Dashboard
- Ringkasan operasional toko.
- Informasi penjualan dan transaksi untuk membantu pemantauan usaha.

### Point of Sale (POS)
- Antarmuka kasir untuk memilih produk dan memproses penjualan.
- Keranjang belanja dan proses checkout.
- Akses POS dilindungi PIN.
- Riwayat transaksi dan tampilan struk.

### Produk dan Inventori
- Pengelolaan produk dan kategori.
- Pengelolaan harga dan stok produk.
- Penyesuaian persediaan melalui modul inventori.
- Informasi stok untuk kebutuhan operasional.

### Transaksi dan Pembelian
- Pencatatan transaksi penjualan.
- Detail transaksi dan struk.
- Proses refund untuk role yang memiliki izin.
- Pencatatan pembelian barang dari supplier.

### Manajemen Toko
- Role Owner, Admin, dan Kasir.
- Pengelolaan anggota tim oleh Owner.
- Data operasional dipisahkan berdasarkan toko (multi-tenant).

### Founder Control Center
- Akses Founder terpisah dari akun Owner/Admin/Kasir dan tidak membuat akun toko tambahan.
- Ringkasan jumlah toko terdaftar, pendaftaran hari ini/bulan ini, serta akun pengguna.
- Ringkasan transaksi selesai dan omzet lintas toko, dengan transaksi refund dikecualikan.
- Statistik status toko, inventori, tren pendaftaran, tren omzet, dan daftar aktivitas terbaru.
- Dashboard hanya dapat dibuka melalui sesi Founder yang diautentikasi.

### Laporan
- Ringkasan laporan operasional/penjualan.
- Ekspor laporan ke Excel untuk role yang diizinkan.

### Progressive Web App
- Dapat dipasang ke layar utama perangkat yang mendukung PWA.
- Tampilan responsif untuk desktop dan smartphone.
- Halaman fallback ketika browser tidak dapat mengakses jaringan.

## Highlight Engineering

- **Isolasi tenant:** data operasional dikaitkan dengan toko dan diuji melalui feature test.
- **Otorisasi backend:** akses modul diperiksa menggunakan middleware dan kebijakan route, bukan sekadar menyembunyikan elemen UI.
- **Alur POS:** proses transaksi, proteksi PIN, dan pengelolaan stok memiliki pengujian otomatis.
- **UI responsif:** workspace memakai palet navy-biru yang konsisten, dengan dukungan mode terang/gelap dan penyesuaian layar mobile.
- **PWA:** aplikasi dapat dipasang pada perangkat yang mendukung; kemampuan transaksi offline belum diklaim tersedia.
- **CI:** GitHub Actions memeriksa sintaks PHP, dependency, build frontend, migration MySQL, dan PHPUnit pada push/pull request.

Lihat [studi kasus portofolio](docs/PORTFOLIO.md) untuk ringkasan tujuan, keputusan teknis, tantangan, dan batasan proyek.

## Role dan Hak Akses

Kasierin memiliki tiga role utama:

| Role | Tanggung jawab dan akses |
|---|---|
| **Owner** | Pemilik toko, memiliki akses pengelolaan toko dan anggota tim. |
| **Admin** | Membantu pengelolaan operasional, termasuk produk, inventori, pembelian, dan laporan. |
| **Kasir** | Mengakses POS untuk memproses transaksi sesuai izin akun. |

Hak akses diperiksa di sisi server menggunakan middleware dan otorisasi route. Menyembunyikan menu di antarmuka bukan satu-satunya mekanisme keamanan.

Dokumentasi tambahan: [Akun dan Hak Akses](docs/ACCOUNT-ROLES.md).

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa backend | PHP 8.3+ |
| Framework backend | Laravel 13 |
| UI interaktif | Livewire 4 |
| Template | Blade |
| Styling | Bootstrap 5 dan CSS |
| JavaScript | JavaScript |
| Asset bundler | Vite 7 |
| Database | MySQL / MariaDB |
| Ekspor spreadsheet | PhpSpreadsheet |
| Automated testing | PHPUnit 12 |
| CI | GitHub Actions |

## Persyaratan Sistem

Sebelum instalasi, siapkan:

- PHP **8.3 atau lebih baru**.
- Composer.
- Node.js dan npm.
- MySQL 8+ atau MariaDB yang kompatibel.
- Git.
- Ekstensi PHP yang dibutuhkan Laravel dan dependency proyek, termasuk gd, pdo_mysql, mbstring, openssl, fileinfo, xml, dan zip.

Pastikan PHP CLI yang digunakan Composer dan Artisan adalah versi yang sesuai.

## Instalasi Lokal

### 1. Clone repository

~~~bash
git clone https://github.com/Bagaas-ind/Kasierin.git
cd Kasierin
~~~

### 2. Install dependency

~~~bash
composer install
npm install
~~~

### 3. Siapkan file environment

**Windows CMD:**
~~~cmd
copy .env.example .env
~~~

**PowerShell:**
~~~powershell
Copy-Item .env.example .env
~~~

**Linux / macOS:**
~~~bash
cp .env.example .env
~~~

### 4. Buat database

Buat database MySQL/MariaDB, misalnya:

~~~sql
CREATE DATABASE kasierin
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
~~~

### 5. Atur koneksi database

Buka file .env, lalu sesuaikan konfigurasi berikut:

~~~env
APP_NAME=Kasierin
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasierin
DB_USERNAME=root
DB_PASSWORD=
~~~

Ganti nama database, username, dan password sesuai konfigurasi lokal masing-masing.

### 6. Generate key dan migrasi database

~~~bash
php artisan key:generate
php artisan migrate --seed
~~~

Seeder menyiapkan akun demo untuk pengembangan lokal. Lihat bagian [Akun Demo Lokal](#akun-demo-lokal).

### 7. Build asset frontend

~~~bash
npm run build
~~~

### 8. Jalankan aplikasi

~~~bash
php artisan serve
~~~

Buka alamat **http://127.0.0.1:8000** di browser.

> **Catatan:** Jangan menjalankan php artisan migrate:fresh pada database yang sudah berisi data penting. Perintah tersebut akan menghapus tabel dan data.

## Akun Demo Lokal

Setelah menjalankan php artisan migrate --seed, gunakan akun berikut untuk pengujian lokal:

| Role | Email | Password awal |
|---|---|---|
| Owner | owner@kasierin.test | password |
| Admin | admin@kasierin.test | password |
| Kasir | kasir@kasierin.test | password |

**Penting:** Akun tersebut hanya untuk pengembangan lokal. Segera ganti password sebelum aplikasi digunakan di lingkungan publik atau produksi. Jangan memakai kredensial demo untuk toko sungguhan.

Pendaftaran toko baru dapat diaktifkan atau dinonaktifkan melalui konfigurasi `KASIERIN_REGISTRATION_ENABLED`. Akses Founder menggunakan kredensial khusus dari environment server, terpisah dari tabel akun pengguna toko:

~~~env
KASIERIN_REGISTRATION_ENABLED=true
KASIERIN_FOUNDER_EMAIL=alamat-founder@example.com
KASIERIN_FOUNDER_PASSWORD=gunakan-password-kuat-dan-unik
~~~

Isi kedua variabel Founder langsung pada pengaturan environment hosting. Jangan masukkan kredensial asli ke repository, README, issue, atau chat. Setelah deployment dan konfigurasi environment, buka `/platform/login` lalu masuk menggunakan kredensial tersebut. Dashboard tersedia di `/platform/store-registrations` dan `/platform` akan mengarah ke dashboard setelah login. Sesi Founder terpisah dari sesi akun toko biasa; pengguna Owner/Admin/Kasir tidak otomatis memperoleh akses. Toko legacy hasil migrasi dikecualikan dari angka registrasi.

## Menjalankan dan Menguji

### Mode development

Jalankan server Laravel:

~~~bash
php artisan serve
~~~

Jalankan Vite di terminal terpisah:

~~~bash
npm run dev
~~~

### Automated test

Jalankan seluruh pengujian:

~~~bash
php artisan test
~~~

Pengujian yang tersedia mencakup autentikasi, registrasi toko, isolasi tenant, role access, PIN POS, transaksi, inventori, dan akses Founder. Untuk hasil terbaru, lihat status workflow GitHub Actions pada branch `main`; jalankan kembali perintah di atas setelah melakukan perubahan lokal.

### GitHub Actions

Repository memiliki workflow CI di .github/workflows/ci.yml. Workflow berjalan pada push dan pull request ke branch main, dengan tahapan:
1. Checkout repository.
2. Menyiapkan PHP 8.3 dan ekstensi yang dibutuhkan.
3. Memeriksa sintaks file PHP.
4. Menginstal dependency Composer.
5. Menyiapkan Node.js dan dependency frontend.
6. Build asset dengan Vite.
7. Menyiapkan environment dan database MySQL.
8. Menjalankan migration dan automated test.

## PWA dan Penggunaan di HP

Kasierin memiliki komponen PWA berikut:

| File | Fungsi |
|---|---|
| public/manifest.webmanifest | Nama, ikon, warna, dan konfigurasi instalasi aplikasi. |
| public/sw.js | Service worker untuk cache shell aplikasi dan fallback navigasi. |
| public/offline.html | Halaman yang ditampilkan ketika navigasi gagal karena jaringan. |
| public/icons/ | Ikon aplikasi. |

Untuk memasang di smartphone:
1. Buka URL demo atau URL deployment Kasierin melalui browser yang mendukung PWA.
2. Pastikan website menggunakan HTTPS.
3. Buka menu browser.
4. Pilih **Install app** atau **Tambahkan ke Layar Utama** jika opsi tersedia.
5. Jalankan Kasierin melalui ikon yang sudah ditambahkan.

**Batasan offline:** PWA saat ini menyediakan instalasi aplikasi, cache aset dasar, dan halaman fallback. POS belum mendukung pencatatan transaksi offline maupun sinkronisasi transaksi otomatis setelah internet kembali. Proses login, pengambilan data, dan transaksi tetap membutuhkan koneksi ke server.

## Arsitektur Aplikasi

Kasierin menggunakan pola aplikasi Laravel dengan pemisahan tanggung jawab:

1. **Route** menerima request dan menentukan endpoint yang dipanggil.
2. **Middleware** memeriksa autentikasi, role, dan status verifikasi PIN POS.
3. **Controller** mengatur alur request dan proses bisnis.
4. **Model Eloquent** merepresentasikan data dan relasi database.
5. **Service** menampung proses yang dipisahkan dari controller.
6. **Database** menyimpan data pengguna, toko, produk, stok, pembelian, dan transaksi.
7. **Blade / Livewire / CSS / JavaScript** menyajikan antarmuka untuk browser desktop dan mobile.

## Struktur Direktori

Gambaran struktur utama repository:

~~~text
Kasierin/
├── .github/
│   └── workflows/
│       └── ci.yml                 # Pipeline CI GitHub Actions
├── app/
│   ├── Http/
│   │   ├── Controllers/           # Controller autentikasi dan fitur aplikasi
│   │   └── Middleware/            # Middleware role dan proteksi POS
│   ├── Models/                    # Model Eloquent
│   │   └── Concerns/              # Trait/concern model
│   ├── Providers/                 # Service provider
│   └── Services/                  # Layanan aplikasi
├── bootstrap/                     # Bootstrap Laravel
├── config/                        # Konfigurasi aplikasi
├── database/
│   ├── factories/                 # Factory untuk data pengujian
│   ├── migrations/                # Struktur dan perubahan database
│   └── seeders/                   # Data awal/demo
├── docs/
│   ├── ACCOUNT-ROLES.md           # Dokumentasi role dan akun lokal
│   └── PORTFOLIO.md               # Studi kasus dan ringkasan proyek
├── public/
│   ├── icons/                     # Ikon PWA
│   ├── manifest.webmanifest       # Manifest PWA
│   ├── offline.html               # Fallback offline
│   └── sw.js                      # Service worker
├── resources/
│   ├── css/                       # Styling aplikasi
│   ├── js/                        # JavaScript frontend
│   └── views/                     # Template Blade
├── routes/
│   ├── console.php                # Route/perintah console
│   └── web.php                    # Route web aplikasi
├── storage/                       # Log, cache, session, dan file runtime
├── tests/
│   ├── Feature/                   # Pengujian fitur aplikasi
│   └── TestCase.php               # Base test case
├── artisan                        # Laravel CLI
├── composer.json                  # Dependency dan script PHP
├── package.json                   # Dependency dan script frontend
├── phpunit.xml.dist               # Konfigurasi PHPUnit
├── vite.config.js                 # Konfigurasi Vite
├── LICENSE                        # Lisensi MIT
└── README.md                      # Dokumentasi utama
~~~

### Penjelasan direktori penting

| Lokasi | Kegunaan |
|---|---|
| app/Http/Controllers | Mengatur request untuk dashboard, POS, transaksi, produk, pembelian, autentikasi, dan modul toko. |
| app/Http/Middleware | Mengatur akses berdasarkan autentikasi, role, dan verifikasi PIN. |
| app/Models | Model data dan relasi Eloquent. |
| app/Models/Concerns | Komponen reusable untuk perilaku model, termasuk kebutuhan isolasi data. |
| app/Services | Logika layanan yang dipisahkan dari controller. |
| database/migrations | Definisi tabel dan perubahan skema database. |
| database/seeders | Pembuatan data awal dan akun demo. |
| resources/views | Halaman antarmuka berbasis Blade dan Livewire. |
| resources/css dan resources/js | Styling dan interaksi frontend. |
| routes/web.php | Definisi URL, controller, dan middleware route. |
| public | Document root aplikasi serta aset publik/PWA. |
| tests | Automated test untuk memeriksa perilaku aplikasi. |
| .github/workflows | Konfigurasi pemeriksaan otomatis melalui GitHub Actions. |
| docs | Dokumentasi tambahan proyek. |

## Database dan Isolasi Data

Kasierin menggunakan database relasional melalui Eloquent ORM. Data operasional dikaitkan dengan toko agar penggunaan beberapa toko tidak mencampur data.

Prinsip yang harus dipertahankan ketika mengembangkan fitur:
- Setiap query data operasional harus berada dalam konteks toko pengguna.
- Validasi kepemilikan data harus dilakukan di backend.
- Jangan mempercayai ID toko atau ID resource yang dikirim langsung oleh browser tanpa pemeriksaan.
- Perubahan migration harus mempertimbangkan foreign key dan konsistensi relasi.
- Tambahkan automated test ketika membuat fitur yang membaca atau mengubah data antar-toko.

## Deployment Production

Kasierin telah memiliki demo online. Untuk deployment pada server sendiri, siapkan environment PHP/Laravel, database MySQL/MariaDB, web server, dan HTTPS.

Checklist deployment dasar:

1. Siapkan server dengan PHP 8.3+ dan ekstensi yang dibutuhkan.
2. Clone repository pada server.
3. Jalankan composer install --no-dev --optimize-autoloader.
4. Jalankan npm ci lalu npm run build untuk menghasilkan asset.
5. Buat file environment production dan isi kredensial database.
6. Atur APP_ENV=production, APP_DEBUG=false, serta APP_URL yang benar.
7. Jalankan php artisan key:generate hanya untuk instalasi baru yang belum memiliki application key.
8. Jalankan migration dengan prosedur backup dan maintenance yang sesuai.
9. Pastikan direktori storage dan bootstrap/cache dapat ditulis oleh user web server.
10. Arahkan document root web server ke folder public, bukan root repository.
11. Aktifkan HTTPS.
12. Uji login, role, PIN POS, checkout, refund, pembelian, laporan, dan akses antar-toko.

Dokumentasi resmi: [Laravel Deployment](https://laravel.com/docs/13.x/deployment).

## Keamanan dan Batasan

- Password dan PIN POS disimpan dalam bentuk hash, bukan teks biasa.
- Endpoint POS dilindungi oleh verifikasi PIN sesuai konfigurasi akun.
- Endpoint tertentu dibatasi menggunakan middleware role di sisi server.
- Registrasi memiliki konfigurasi untuk mengaktifkan atau menonaktifkan pendaftaran.
- Data toko harus tetap terisolasi pada setiap fitur dan query.
- Gunakan HTTPS untuk deployment publik.
- Jangan commit file .env, application key, password, token, backup database, atau data pelanggan.
- Backup dan restore database-wide **belum diaktifkan** pada route aplikasi karena implementasi yang aman untuk multi-tenant masih perlu diselesaikan.
- PWA tidak sama dengan aplikasi POS offline. Transaksi tetap memerlukan koneksi internet.
- Automated test membantu menjaga kualitas, tetapi bukan pengganti audit keamanan dan pengujian operasional.

## Checklist Status Proyek

Checklist ini merangkum fitur yang tersedia pada branch `main` saat dokumentasi diperbarui. Tanda centang menunjukkan fitur yang sudah diimplementasikan, bukan klaim bahwa seluruh kemungkinan pengujian produksi telah dilakukan.

### Fitur aplikasi

- [x] Autentikasi pengguna.
- [x] Registrasi toko dengan konfigurasi aktivasi.
- [x] Role Owner, Admin, dan Kasir.
- [x] Founder Control Center dengan autentikasi terpisah.
- [x] Analitik lintas toko untuk pertumbuhan, transaksi, omzet, dan inventori.
- [x] Pemisahan data berdasarkan toko (multi-tenant).
- [x] Dashboard.
- [x] Modul POS dan checkout.
- [x] Proteksi POS menggunakan PIN.
- [x] Penyimpanan PIN dalam bentuk hash.
- [x] Pengelolaan produk dan kategori.
- [x] Pengelolaan inventori/stok.
- [x] Pencatatan pembelian.
- [x] Riwayat transaksi dan struk.
- [x] Proses refund dengan pembatasan role.
- [x] Data pelanggan dan supplier melalui modul toko.
- [x] Laporan dan ekspor Excel.
- [x] PWA manifest dan service worker.
- [x] Tampilan responsif desktop dan smartphone.

### Engineering dan rilis

- [x] Repository GitHub tersedia.
- [x] Dokumentasi akun dan role.
- [x] Automated test PHPUnit.
- [x] Workflow CI GitHub Actions.
- [x] Build asset frontend menggunakan Vite.
- [x] Demo online tersedia.
- [x] Rilis stabil awal v1.0.0 tersedia (rilis awal; branch `main` memiliki pengembangan setelah tag tersebut).
- [x] Studi kasus portofolio tersedia di `docs/PORTFOLIO.md`.
- [x] Lisensi MIT tersedia.

### Batasan yang diketahui

- [ ] Transaksi POS offline.
- [ ] Sinkronisasi transaksi setelah koneksi kembali.
- [ ] Backup dan restore database yang aman untuk multi-tenant.
- [ ] Audit keamanan independen untuk deployment produksi.

## Roadmap

Rencana pengembangan berikutnya dapat mencakup:
- [ ] Mode offline POS dengan antrean transaksi dan sinkronisasi.
- [ ] Backup/restore per toko dengan validasi isolasi tenant.
- [ ] Penyempurnaan laporan dan analisis bisnis.
- [ ] Peningkatan cakupan automated test.
- [ ] Dokumentasi operasional dan deployment yang lebih rinci.

Roadmap dapat berubah mengikuti kebutuhan dan hasil evaluasi penggunaan.

## Kontribusi

Kontribusi berupa laporan bug, saran fitur, dokumentasi, maupun pull request sangat terbuka.

Sebelum mengirim pull request:
1. Buat branch baru untuk perubahan.
2. Jelaskan tujuan dan dampak perubahan.
3. Pastikan perubahan tidak merusak isolasi data antar-toko.
4. Jalankan php artisan test.
5. Jalankan npm run build jika mengubah asset frontend.
6. Jangan sertakan credential atau data pribadi dalam commit.

Untuk laporan bug, sertakan langkah reproduksi, hasil yang diharapkan, hasil aktual, serta versi PHP/database yang digunakan.

## Kebijakan Keamanan

Jika menemukan potensi kerentanan, jangan publikasikan detail yang dapat dieksploitasi melalui issue publik. Gunakan fitur **Report a vulnerability** pada tab Security repository jika tersedia. Jika fitur tersebut tidak tersedia, hubungi maintainer melalui profil GitHub repository. Lihat [SECURITY.md](SECURITY.md) untuk panduan pelaporan.

## Lisensi

Kasierin dirilis di bawah [MIT License](LICENSE).

---

<p align="center">
  Dibangun untuk membantu UMKM Indonesia mengelola operasional toko.
  <br><br>
  <a href="https://kasierin.ethiodeploy.app/"><strong>Buka Demo Kasierin</strong></a>
  ·
  <a href="https://github.com/Bagaas-ind/Kasierin/releases/latest"><strong>Lihat Rilis Terbaru</strong></a>
</p>
