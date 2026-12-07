# Kasierin

<p align="center">
  <strong>Sistem Kasir dan Manajemen Toko untuk UMKM Indonesia</strong><br>
  Kelola produk, transaksi, stok, dan operasional toko dalam satu aplikasi.
</p>

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><img src="https://img.shields.io/badge/DEMO-ONLINE-16a34a?style=for-the-badge" alt="Demo Kasierin"></a>
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green.svg">
</p>

Kasierin merupakan aplikasi **Point of Sale (POS) berbasis web** yang membantu pemilik usaha dan staf toko menjalankan kegiatan operasional sehari-hari. Aplikasi ini mendukung pengelolaan beberapa toko secara terpisah melalui konsep multi-tenant, dengan hak akses Owner, Admin, dan Kasir.

## Demo

**[Buka Kasierin](https://kasierin.ethiodeploy.app/)**

Demo dapat diakses melalui browser desktop maupun smartphone. Pengguna baru dapat mendaftarkan toko dan akun Owner melalui halaman registrasi.

> Demo berjalan pada layanan hosting pihak ketiga. Ketersediaan dan performanya mengikuti kondisi layanan tersebut. Jangan gunakan data bisnis atau informasi sensitif pada lingkungan demo publik.

## Fitur

| Modul | Fitur |
|---|---|
| Autentikasi | Registrasi toko, login, dan manajemen sesi |
| Multi-tenant | Pemisahan data berdasarkan toko |
| Dashboard | Ringkasan penjualan, transaksi, dan stok |
| POS / Kasir | Katalog produk, keranjang, checkout, dan metode pembayaran |
| Produk | Pengelolaan produk, kategori, SKU, barcode, harga, dan stok |
| Transaksi | Riwayat penjualan, invoice, detail transaksi, dan struk |
| Refund | Pembatalan transaksi melalui proses refund dan pengembalian stok |
| Inventori | Penyesuaian stok dan riwayat pergerakan barang |
| Pembelian | Pencatatan pembelian stok dari supplier |
| Pelanggan & Supplier | Penyimpanan data pelanggan dan supplier |
| Laporan | Ringkasan penjualan dan ekspor Excel |
| Tim Toko | Pengelolaan akun Owner, Admin, dan Kasir |
| Keamanan POS | PIN POS enam digit dengan penyimpanan hash |
| PWA | Manifest, service worker, dan halaman fallback offline |

## Hak Akses

Kasierin menyediakan tiga role utama:

| Fitur | Owner | Admin | Kasir |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| POS dan checkout | ✓ | ✓ | ✓ |
| Melihat transaksi | Semua | Semua | Milik sendiri |
| Produk dan inventori | ✓ | ✓ | — |
| Refund | ✓ | ✓ | — |
| Pembelian supplier | ✓ | ✓ | — |
| Pelanggan dan supplier | ✓ | ✓ | — |
| Laporan dan ekspor | ✓ | ✓ | — |
| Mengelola anggota tim | ✓ | — | — |
| Pengaturan PIN POS sendiri | ✓ | ✓ | ✓ |

Pembatasan akses diterapkan di sisi backend melalui middleware dan pemeriksaan otorisasi. Hak akses tidak hanya bergantung pada tampilan antarmuka.

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13
- **Interaktivitas:** Livewire 4
- **Frontend:** Blade, Bootstrap 5, JavaScript
- **Build tools:** Vite
- **Database:** MySQL / MariaDB
- **Ekspor laporan:** PhpSpreadsheet
- **Testing:** PHPUnit

## Menjalankan Secara Lokal

### Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Git

Pastikan ekstensi PHP yang dibutuhkan Laravel dan dependency proyek sudah aktif, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, dan `gd`.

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

3. Salin file environment:

**Windows CMD**
```cmd
copy .env.example .env
```

**PowerShell**
```powershell
Copy-Item .env.example .env
```

**macOS / Linux**
```bash
cp .env.example .env
```

4. Buat database MySQL/MariaDB, misalnya:

```sql
CREATE DATABASE kasierin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Atur koneksi database di file `.env`:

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

Sesuaikan username dan password dengan konfigurasi database lokal.

6. Generate application key dan jalankan migration:

```bash
php artisan key:generate
php artisan migrate --seed
```

7. Build asset dan jalankan aplikasi:

```bash
npm run build
php artisan serve
```

Buka **http://127.0.0.1:8000** melalui browser.

> Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus tabel beserta datanya.

### Mode Pengembangan

Untuk menjalankan Vite selama pengembangan, buka terminal terpisah dan jalankan:

```bash
npm run dev
```

### Pengujian

Jalankan automated test dengan:

```bash
php artisan test
```

Hasil pengujian terakhir yang dilaporkan pada environment pengembangan adalah **18 test passed (74 assertions)**. Jalankan kembali test pada versi kode yang sedang digunakan untuk mendapatkan hasil terbaru.

## PWA dan Mobile

Kasierin menyediakan komponen dasar Progressive Web App (PWA), yaitu:

- `public/manifest.webmanifest` — metadata aplikasi.
- `public/sw.js` — service worker.
- `public/offline.html` — halaman fallback ketika jaringan terputus.
- `public/icons/` — ikon aplikasi.

Pada browser yang mendukung, aplikasi dapat ditambahkan ke layar utama melalui menu **Install app** atau **Add to Home Screen**.

**Catatan:** PWA tidak berarti POS dapat digunakan sepenuhnya tanpa internet. Login, pengambilan data, checkout, dan penyimpanan transaksi tetap membutuhkan koneksi ke server. Transaksi offline dan sinkronisasi otomatis belum tersedia.

## Keamanan dan Batasan

- Data operasional dipisahkan berdasarkan toko. Perubahan fitur yang menyentuh data harus tetap mempertahankan pemeriksaan kepemilikan toko.
- Password dan PIN POS disimpan menggunakan mekanisme hashing.
- Route backup/restore database-wide saat ini tidak diaktifkan karena implementasi yang aman untuk multi-tenant masih perlu disiapkan.
- Fitur transaksi membutuhkan koneksi aktif ke server.
- Gunakan HTTPS untuk deployment publik.
- Jangan pernah mengunggah file `.env`, kredensial, token, application key, atau data pelanggan ke repository.
- Hasil automated test bukan pengganti audit keamanan dan pengujian operasional pada lingkungan produksi.

## Deployment

Untuk menjalankan Kasierin pada server production:

1. Siapkan PHP yang kompatibel, Composer, Node.js untuk proses build, dan database MySQL/MariaDB.
2. Arahkan document root web server ke direktori `public`.
3. Atur environment production, termasuk `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan kredensial database.
4. Install dependency production dan build asset.
5. Jalankan migration dengan prosedur deployment yang aman.
6. Pastikan permission direktori `storage` dan `bootstrap/cache` sesuai.
7. Uji registrasi, login, POS, transaksi, laporan, dan pembatasan role setelah deployment.

Dokumentasi resmi: [Laravel Deployment](https://laravel.com/docs/13.x/deployment).

## Struktur Proyek

Berikut struktur direktori utama Kasierin beserta fungsi masing-masing bagian:

```text
Kasierin/
├── .github/
│   └── workflows/
│       └── ci.yml                 # Workflow pemeriksaan otomatis
├── app/
│   ├── Http/
│   │   ├── Controllers/           # Proses autentikasi, POS, produk, transaksi,
│   │   │                           # pembelian, dashboard, dan manajemen toko
│   │   └── Middleware/            # Pemeriksaan role dan verifikasi PIN POS
│   ├── Models/                    # Model Eloquent dan relasi data
│   │   └── Concerns/              # Trait pendukung model, termasuk isolasi toko
│   ├── Providers/                 # Service provider Laravel
│   └── Services/                  # Logika layanan, termasuk layanan backup
├── bootstrap/                     # Inisialisasi dan bootstrap Laravel
├── config/                        # Konfigurasi aplikasi dan database
├── database/
│   ├── migrations/                # Struktur tabel dan perubahan skema database
│   └── seeders/                   # Data awal aplikasi
├── docs/                          # Dokumentasi tambahan, termasuk role akun
├── public/
│   ├── icons/                     # Ikon aplikasi
│   ├── manifest.webmanifest       # Konfigurasi instalasi PWA
│   ├── sw.js                      # Service worker
│   └── offline.html               # Halaman fallback saat offline
├── resources/
│   ├── css/                       # Styling aplikasi
│   ├── js/                        # JavaScript frontend
│   └── views/                     # Tampilan Blade untuk setiap halaman/modul
├── routes/
│   ├── console.php                # Definisi perintah console
│   └── web.php                    # Route halaman dan fitur aplikasi
├── storage/                       # File runtime, cache, session, dan log
├── tests/
│   └── Feature/                   # Pengujian alur fitur dan hak akses
├── artisan                        # CLI Laravel
├── composer.json                  # Dependency PHP
├── package.json                   # Script dan dependency frontend
├── phpunit.xml.dist               # Konfigurasi PHPUnit
├── vite.config.js                 # Konfigurasi build asset
└── README.md                      # Dokumentasi proyek
```

### Penjelasan Bagian Utama

| Direktori / File | Penjelasan |
|---|---|
| `app/Http/Controllers` | Mengatur alur request dan proses bisnis seperti login, dashboard, POS, produk, penjualan, pembelian, serta pengelolaan anggota toko. |
| `app/Http/Middleware` | Memeriksa hak akses pengguna berdasarkan role dan memastikan PIN POS sudah diverifikasi sebelum kasir digunakan. |
| `app/Models` | Merepresentasikan data seperti User, Store, Product, Sale, SaleItem, dan Category beserta relasinya. |
| `app/Models/Concerns` | Berisi trait model untuk kebutuhan bersama, termasuk pembatasan data agar setiap toko hanya mengakses data miliknya. |
| `app/Services` | Menampung proses layanan yang dipisahkan dari controller, misalnya layanan terkait database backup. |
| `database/migrations` | Mendefinisikan tabel, kolom, relasi, indeks, dan perubahan struktur database. |
| `database/seeders` | Menyediakan data awal yang diperlukan aplikasi. |
| `resources/views` | Berisi antarmuka Blade seperti halaman autentikasi, dashboard, POS, produk, pembelian, transaksi, dan modul toko. |
| `resources/css` dan `resources/js` | Berisi styling dan JavaScript untuk interaksi antarmuka. |
| `routes/web.php` | Menentukan URL aplikasi, controller tujuan, serta middleware yang melindungi route. |
| `public/` | Folder publik yang menjadi document root aplikasi; juga menyimpan manifest, service worker, ikon, dan halaman offline PWA. |
| `tests/Feature` | Menguji alur penting seperti registrasi toko, transaksi, stok, PIN POS, role, dan isolasi data antar-toko. |
| `.github/workflows/ci.yml` | Konfigurasi workflow CI untuk menjalankan pemeriksaan otomatis pada repository. |
| `docs/` | Dokumentasi tambahan untuk membantu memahami konfigurasi dan penggunaan aplikasi. |

### Gambaran Arsitektur

Kasierin menggunakan pola aplikasi Laravel berbasis MVC:

1. **Route** menerima request dari browser dan mengarahkannya ke proses yang sesuai.
2. **Middleware** memeriksa autentikasi, role, serta syarat akses seperti verifikasi PIN POS.
3. **Controller** mengatur alur proses aplikasi dan berinteraksi dengan model atau service.
4. **Model** mengelola data dan relasi melalui Eloquent ORM.
5. **Database** menyimpan data toko, pengguna, produk, stok, pembelian, dan transaksi.
6. **Blade, CSS, dan JavaScript** menyajikan antarmuka yang digunakan melalui browser desktop maupun smartphone.

Pada fitur multi-tenant, data operasional dikaitkan dengan toko. Pemeriksaan kepemilikan toko diterapkan agar data satu toko tidak dapat diakses oleh toko lain.


## Kontribusi

Ide, laporan bug, dan pull request dipersilakan. Untuk laporan bug, sertakan langkah reproduksi, perilaku yang diharapkan, perilaku aktual, serta versi PHP dan database. Pastikan informasi rahasia sudah dihapus dari log atau screenshot.

## Lisensi

Kasierin menggunakan [MIT License](LICENSE).

---

<p align="center">
  Dibangun untuk membantu UMKM Indonesia mengelola operasional toko.
  <br><br>
  <a href="https://kasierin.ethiodeploy.app/"><strong>Coba Demo Kasierin</strong></a>
</p>
