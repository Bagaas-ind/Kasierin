# Kasierin

<p align="center">
  <strong>Kelola Toko, Lebih Mudah.</strong><br>
  Sistem Point of Sale (POS) dan manajemen operasional toko berbasis web untuk UMKM Indonesia.
</p>

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><img src="https://img.shields.io/badge/DEMO%20LIVE-KASIERIN-16a34a?style=for-the-badge" alt="Buka Demo Kasierin"></a>
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="Livewire" src="https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green.svg">
</p>

Kasierin adalah aplikasi **fullstack Point of Sale (POS) dan manajemen toko** yang dibangun menggunakan Laravel. Aplikasi ini dirancang untuk membantu pemilik usaha dan tim toko mengelola aktivitas harian melalui satu sistem: mulai dari katalog produk, transaksi kasir, stok barang, pembelian supplier, pelanggan, sampai laporan penjualan.

Kasierin menggunakan backend Laravel dan database relasional MySQL/MariaDB. Antarmuka web dibangun dengan Blade, Bootstrap, JavaScript, dan Livewire. Aplikasi dapat digunakan melalui browser desktop maupun smartphone, serta menyediakan dukungan instalasi PWA.

---

## Demo Online

<p align="center">
  <a href="https://kasierin.ethiodeploy.app/"><strong>https://kasierin.ethiodeploy.app/</strong></a>
</p>

- **Aplikasi:** https://kasierin.ethiodeploy.app/
- **Repository:** https://github.com/Bagaas-ind/Kasierin
- **Dokumentasi:** README repository ini.

Pengguna baru dapat membuat toko dan akun Owner melalui halaman registrasi. Isi nama toko, nama pemilik, email, nomor telepon (opsional), serta password. Setelah registrasi berhasil, pengguna masuk sebagai Owner toko yang baru dibuat.

> **Status:** Kasierin sudah dipublikasikan dan telah diuji secara manual pada desktop dan perangkat mobile. Pengujian otomatis terakhir yang dijalankan pada environment pengembangan mencatat **18 test passed (74 assertions)**. Status ini merupakan hasil pengujian pada versi saat itu, bukan sertifikasi keamanan atau jaminan bebas bug untuk semua kondisi produksi.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Alur Penggunaan](#alur-penggunaan)
- [Role dan Hak Akses](#role-dan-hak-akses)
- [Struktur Proyek](#struktur-proyek)
- [Penjelasan Komponen Backend](#penjelasan-komponen-backend)
- [Penjelasan Modul Aplikasi](#penjelasan-modul-aplikasi)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi Lokal](#instalasi-lokal)
- [Menjalankan dan Menguji Aplikasi](#menjalankan-dan-menguji-aplikasi)
- [Database dan Isolasi Toko](#database-dan-isolasi-toko)
- [PWA dan Penggunaan Mobile](#pwa-dan-penggunaan-mobile)
- [Deployment](#deployment)
- [Keamanan dan Batasan](#keamanan-dan-batasan)
- [Pengembangan Selanjutnya](#pengembangan-selanjutnya)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

---

## Fitur Utama

### 1. Registrasi toko dan autentikasi
- Pendaftaran toko baru melalui halaman registrasi.
- Akun pendaftar pertama otomatis mendapatkan role **Owner** untuk toko tersebut.
- Login dan logout dengan session Laravel.
- Validasi email dan password.
- Pembatasan percobaan login dan registrasi menggunakan rate limiter.
- Password disimpan menggunakan hashing Laravel, bukan sebagai teks biasa.

### 2. Multi-toko (tenant isolation)
- Setiap toko memiliki identitas dan data operasional sendiri.
- Akun pengguna terhubung ke toko melalui `store_id`.
- Data seperti produk, kategori, transaksi, item transaksi, pembelian, supplier, pelanggan, dan pergerakan stok memiliki relasi kepemilikan toko.
- Query dan validasi penting membatasi data berdasarkan toko pengguna yang sedang login.
- SKU dan barcode dapat digunakan secara unik dalam lingkup toko sesuai constraint database.

### 3. Dashboard operasional
Dashboard menyajikan ringkasan aktivitas toko, antara lain:
- Total penjualan hari ini.
- Jumlah transaksi hari ini.
- Jumlah item terjual.
- Informasi produk dengan stok rendah.
- Ringkasan penjualan mingguan.
- Ringkasan metode pembayaran.
- Daftar transaksi terbaru.

Data dashboard difilter berdasarkan toko pengguna sehingga ringkasan satu toko tidak mencampur data toko lain.

### 4. Kasir / Point of Sale
- Menampilkan daftar produk aktif untuk transaksi.
- Pencarian produk berdasarkan nama, SKU, atau barcode.
- Filter produk berdasarkan kategori.
- Pagination katalog agar daftar produk tetap terkelola.
- Keranjang dan proses checkout pada antarmuka POS.
- Mendukung metode pembayaran Tunai, QRIS, Transfer, dan Debit.
- Input jumlah pembayaran, diskon, dan informasi pelanggan.
- Validasi stok sebelum transaksi disimpan.
- Perhitungan subtotal, total, jumlah dibayar, dan kembalian.
- Pembuatan nomor invoice transaksi.
- Penyimpanan transaksi dan detail item dalam database.

Checkout dijalankan dalam database transaction dan mengunci baris produk yang diproses untuk mengurangi risiko stok menjadi tidak konsisten saat terjadi permintaan bersamaan.

### 5. Produk dan kategori
- Menambah produk.
- Mengubah informasi produk.
- Menonaktifkan produk tanpa harus menghapus riwayat transaksi.
- Mengelola SKU dan barcode.
- Menentukan kategori dan satuan produk.
- Menyimpan harga modal dan harga jual.
- Mengatur stok saat pembuatan produk.
- Menentukan batas minimum stok.
- Validasi SKU/barcode dalam lingkup toko.

### 6. Transaksi dan struk
- Menyimpan nomor invoice, waktu penjualan, kasir, pelanggan, metode pembayaran, subtotal, diskon, total, pembayaran, dan kembalian.
- Menyimpan snapshot nama produk, kuantitas, harga satuan, dan total per item.
- Menampilkan halaman struk transaksi.
- Menyediakan tampilan cetak struk (dirancang untuk kebutuhan printer thermal).
- Akses struk dibatasi: Owner/Admin dapat melihat seluruh struk toko, sedangkan Kasir hanya dapat melihat struk transaksi miliknya.

### 7. Refund transaksi
- Refund tersedia untuk role Owner dan Admin.
- Alasan refund wajib diisi.
- Transaksi yang sudah tidak berstatus selesai tidak dapat direfund kembali.
- Stok produk yang direfund dikembalikan.
- Pergerakan stok dicatat sebagai refund.
- Proses refund menggunakan transaksi database dan penguncian baris untuk mencegah stok dikembalikan dua kali pada permintaan bersamaan.

### 8. Inventori dan pergerakan stok
- Melihat daftar produk beserta jumlah stok.
- Melihat indikator produk dengan stok rendah.
- Penyesuaian stok masuk dan stok keluar.
- Stok keluar ditolak apabila jumlahnya melebihi stok tersedia.
- Mencatat stok sebelum dan sesudah perubahan.
- Mencatat sumber perubahan seperti penjualan, refund, pembelian, atau penyesuaian manual.
- Riwayat pergerakan stok dapat ditelusuri.

### 9. Pembelian supplier
- Melihat daftar pembelian.
- Memilih supplier (opsional).
- Memilih produk dari toko yang sama.
- Mencatat jumlah pembelian dan harga modal per unit.
- Menambahkan catatan pembelian.
- Menambah stok produk setelah pembelian dicatat.
- Memperbarui harga modal produk.
- Membuat referensi pembelian dan mencatat pergerakan stok.

Implementasi saat ini mencatat satu produk untuk setiap transaksi pembelian. Pembelian supplier dibatasi untuk Owner/Admin.

### 10. Pelanggan dan supplier
- Menyimpan nama, nomor telepon, dan catatan pelanggan.
- Menyimpan nama, nomor telepon, email, dan alamat supplier.
- Data pelanggan dan supplier dibatasi dalam lingkup toko.
- Data dapat digunakan sebagai referensi operasional transaksi dan pembelian.

### 11. Laporan dan ekspor Excel
- Ringkasan total penjualan selesai.
- Jumlah transaksi.
- Jumlah item terjual.
- Daftar produk terlaris berdasarkan kuantitas dan pendapatan.
- Ringkasan penjualan harian dalam rentang tujuh hari.
- Ekspor data penjualan ke file Excel (.xlsx).
- File ekspor memuat invoice, pelanggan, metode pembayaran, subtotal, diskon, total, jumlah dibayar, kembalian, dan waktu transaksi.
- Ekspor laporan dibatasi untuk Owner/Admin dan hanya mengambil transaksi toko pengguna.

### 12. Pengaturan akun dan PIN POS
- Memperbarui nama dan email akun.
- Owner dapat membuat akun Admin dan Kasir untuk tokonya.
- Owner dapat memperbarui informasi tim dan status aktif akun.
- PIN POS terdiri dari enam digit.
- Perubahan PIN membutuhkan verifikasi password akun.
- PIN disimpan dalam bentuk hash.
- Verifikasi PIN memiliki pembatasan percobaan.
- POS memiliki mekanisme kunci dan buka kunci melalui session.

### 13. Antarmuka responsif dan PWA
- Antarmuka dapat dibuka melalui browser desktop dan smartphone.
- Manifest PWA tersedia.
- Service worker tersedia.
- Halaman fallback offline tersedia.
- Dapat dipasang melalui fitur instalasi browser yang mendukung.

---

## Alur Penggunaan

Alur dasar penggunaan Kasierin untuk toko baru:

1. Buka demo Kasierin dan pilih menu registrasi.
2. Daftarkan nama toko dan akun pemilik.
3. Login sebagai Owner.
4. Lengkapi profil toko dan pengaturan akun yang diperlukan.
5. Tambahkan kategori dan produk, termasuk harga jual, harga modal, serta stok awal.
6. Buat akun Admin atau Kasir jika toko memiliki staf.
7. Atur PIN POS pada akun yang akan menggunakan halaman kasir.
8. Buka POS, masukkan PIN, lalu pilih produk dan jumlah pembelian.
9. Pilih metode pembayaran dan selesaikan checkout.
10. Buka struk transaksi atau cetak bukti transaksi.
11. Pantau pergerakan stok, transaksi, dan laporan dari menu terkait.

Nama menu atau urutan operasional dapat berkembang mengikuti versi aplikasi.

---

## Role dan Hak Akses

Kasierin menggunakan tiga role utama:

| Fitur | Owner | Admin | Kasir |
|---|:---:|:---:|:---:|
| Dashboard toko | ✓ | ✓ | ✓ |
| POS dan checkout | ✓ | ✓ | ✓ |
| Melihat transaksi | Semua transaksi toko | Semua transaksi toko | Transaksi miliknya |
| Melihat struk | Semua struk toko | Semua struk toko | Struk miliknya |
| Refund | ✓ | ✓ | — |
| Produk | ✓ | ✓ | — |
| Inventori | ✓ | ✓ | — |
| Pelanggan | ✓ | ✓ | — |
| Supplier | ✓ | ✓ | — |
| Pembelian supplier | ✓ | ✓ | — |
| Laporan dan ekspor Excel | ✓ | ✓ | — |
| Mengelola akun tim | ✓ | — | — |
| Mengubah profil sendiri | ✓ | ✓ | ✓ |
| Mengatur PIN POS sendiri | ✓ | ✓ | ✓ |

Akses tetap ditentukan oleh middleware dan pemeriksaan otorisasi di backend, bukan hanya dengan menyembunyikan tombol pada tampilan. Endpoint sensitif harus selalu diuji setelah ada perubahan role atau route.

---

## Struktur Proyek

Berikut struktur direktori utama repository saat ini. Beberapa file pendukung tidak ditampilkan agar struktur tetap mudah dibaca.

```text
Kasierin/
├── .github/
│   └── workflows/              # Otomatisasi GitHub Actions (jika dikonfigurasi)
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   ├── AuthenticatedSessionController.php
│   │       │   └── RegisteredStoreController.php
│   │       ├── Controller.php
│   │       ├── DashboardController.php
│   │       ├── DatabaseBackupController.php
│   │       ├── PosController.php
│   │       ├── PosPinController.php
│   │       ├── ProductController.php
│   │       ├── PurchaseController.php
│   │       ├── SaleController.php
│   │       ├── StoreModuleController.php
│   │       └── StoreUserController.php
│   │
│   └── Models/
│       ├── Concerns/
│       │   └── BelongsToStore.php
│       ├── Category.php
│       ├── Product.php
│       ├── Sale.php
│       ├── SaleItem.php
│       ├── Store.php
│       └── User.php
│
├── bootstrap/                  # Bootstrap dan konfigurasi awal Laravel
├── config/                     # Konfigurasi aplikasi, termasuk Kasierin
│
├── database/
│   ├── factories/              # Factory untuk data pengujian
│   ├── migrations/             # Struktur dan perubahan skema database
│   └── seeders/                # Data awal/demo
│
├── docs/
│   └── ACCOUNT-ROLES.md        # Dokumentasi role dan akun
│
├── public/
│   ├── icons/                  # Ikon aplikasi
│   ├── index.php               # Entry point HTTP Laravel
│   ├── manifest.webmanifest    # Metadata instalasi PWA
│   ├── offline.html            # Halaman fallback offline
│   └── sw.js                   # Service worker
│
├── resources/
│   ├── css/                    # Stylesheet aplikasi
│   ├── js/
│   │   └── app.js              # JavaScript frontend
│   └── views/
│       ├── auth/               # Login, registrasi, dan PIN POS
│       ├── backups/            # View terkait backup (fitur dinonaktifkan)
│       ├── layouts/            # Layout utama aplikasi
│       ├── modules/            # Halaman modul toko
│       ├── pos/                # Antarmuka kasir
│       ├── products/           # Daftar dan formulir produk
│       ├── purchases/          # Halaman pembelian supplier
│       ├── sales/              # Struk transaksi
│       └── dashboard.blade.php # Dashboard utama
│
├── routes/
│   ├── console.php             # Console routes
│   └── web.php                 # Route web dan middleware akses
│
├── storage/                    # Log, cache, dan file runtime Laravel
│
├── tests/
│   ├── Feature/                # Pengujian fitur dan otorisasi
│   └── TestCase.php
│
├── .env.example                # Template environment
├── artisan                     # CLI Laravel
├── composer.json               # Dependency dan script PHP
├── package.json                # Dependency dan script frontend
├── phpunit.xml.dist            # Konfigurasi PHPUnit
├── vite.config.js              # Konfigurasi Vite
├── LICENSE
└── README.md
```

### Tanggung jawab direktori penting

| Direktori/File | Fungsi |
|---|---|
| `app/Http/Controllers` | Menerima request, memvalidasi input, menjalankan alur bisnis, dan mengembalikan response |
| `app/Models` | Model Eloquent untuk user, toko, produk, kategori, dan transaksi |
| `app/Models/Concerns/BelongsToStore.php` | Trait untuk membantu pembatasan data berdasarkan toko aktif |
| `routes/web.php` | Definisi URL, nama route, middleware autentikasi, dan role |
| `database/migrations` | Membuat tabel, kolom, index, foreign key, dan perubahan skema |
| `resources/views` | Template Blade untuk halaman aplikasi |
| `resources/js` dan `resources/css` | Asset frontend |
| `public` | File yang dapat diakses browser, termasuk manifest dan service worker PWA |
| `tests/Feature` | Pengujian alur aplikasi melalui request dan database |
| `docs` | Dokumentasi teknis tambahan |

---

## Penjelasan Komponen Backend

### Controller

| Controller | Tanggung jawab utama |
|---|---|
| `AuthenticatedSessionController` | Menangani proses login dan logout |
| `RegisteredStoreController` | Membuat toko baru dan akun Owner dalam satu database transaction |
| `DashboardController` | Menghitung ringkasan penjualan, transaksi, item, stok rendah, dan aktivitas terbaru |
| `PosController` | Menampilkan katalog produk untuk halaman kasir, pencarian, dan filter kategori |
| `SaleController` | Memproses checkout, menyimpan detail transaksi, mengurangi stok, menampilkan struk, dan refund |
| `ProductController` | CRUD produk, validasi SKU/barcode, kategori, harga, dan stok |
| `PurchaseController` | Mencatat pembelian supplier, menambah stok, dan memperbarui harga modal |
| `StoreModuleController` | Menangani modul transaksi, inventori, laporan, pelanggan, supplier, pengaturan profil, dan ekspor Excel |
| `StoreUserController` | Membuat dan memperbarui akun Admin/Kasir di toko milik Owner |
| `PosPinController` | Mengatur, memverifikasi, mengunci, dan membuka PIN POS |
| `DatabaseBackupController` | Komponen backup/restore yang belum diekspos melalui route aktif |

### Model

| Model | Fungsi |
|---|---|
| `Store` | Identitas toko, slug, nomor telepon, dan status toko |
| `User` | Akun pengguna, role, status aktif, relasi toko, dan autentikasi |
| `Product` | Produk, SKU, barcode, harga, stok, dan kategori |
| `Category` | Kategori produk |
| `Sale` | Header transaksi penjualan, kasir, pembayaran, dan status |
| `SaleItem` | Detail produk dan kuantitas dalam transaksi |
| `BelongsToStore` | Trait untuk scope kepemilikan toko pada model yang menggunakannya |

### Route dan middleware

Route web berada di `routes/web.php`. Route dikelompokkan berdasarkan status autentikasi dan role. Contohnya:
- Guest dapat membuka login dan registrasi (jika registrasi diaktifkan).
- User terautentikasi dapat membuka dashboard dan fitur sesuai hak akses.
- Route manajemen produk dibatasi untuk Owner/Admin.
- POS dan penyimpanan penjualan dilindungi middleware verifikasi PIN POS.
- Refund, pembelian, dan ekspor laporan dibatasi untuk Owner/Admin.
- Pengelolaan anggota tim hanya tersedia untuk Owner.

---

## Penjelasan Modul Aplikasi

### Dashboard
Menampilkan gambaran singkat performa toko sehingga pemilik dan staf dapat memantau aktivitas tanpa membuka laporan satu per satu. Data ringkasan dihitung dari transaksi dan produk milik toko yang sedang aktif.

### POS
POS menjadi titik utama transaksi penjualan. Kasir memilih produk, mengatur kuantitas, memeriksa ringkasan belanja, memilih metode pembayaran, memasukkan nominal uang yang diterima, lalu mengirim checkout. Backend memvalidasi produk dan stok kembali sebelum menyimpan transaksi.

### Produk
Produk menyimpan identitas barang dan informasi perhitungan seperti SKU, barcode, kategori, satuan, harga modal, harga jual, stok, serta batas stok minimum. Produk yang tidak lagi dijual dapat dinonaktifkan agar riwayat transaksi tetap terjaga.

### Inventori
Inventori mencatat perubahan stok dari aktivitas utama. Setiap perubahan memiliki kuantitas, stok sebelum, stok sesudah, tipe pergerakan, referensi, dan catatan. Dengan begitu, perubahan stok tidak hanya mengubah angka pada produk, tetapi juga menghasilkan jejak pergerakan.

### Pembelian supplier
Ketika toko menerima stok dari supplier, Owner/Admin dapat mencatat produk, jumlah, dan harga modal. Sistem menambahkan stok dan memperbarui harga modal produk. Riwayat pembelian serta pergerakan stok ikut dicatat.

### Transaksi, struk, dan refund
Transaksi menyimpan data penjualan beserta snapshot item. Struk menampilkan ringkasan transaksi untuk pemeriksaan atau pencetakan. Jika transaksi perlu dibatalkan melalui mekanisme refund, Owner/Admin dapat mengisi alasan refund; sistem mengubah status dan mengembalikan stok produk terkait.

### Laporan
Laporan mengolah transaksi selesai menjadi ringkasan omzet, jumlah transaksi, item terjual, tren harian, dan produk terlaris. Data penjualan juga dapat diekspor ke Excel untuk pengarsipan atau analisis lanjutan.

### Pengaturan dan tim
Owner dapat membuat akun Admin dan Kasir untuk membantu operasional toko. Setiap anggota tim terhubung ke toko yang sama. Pemilik akun juga dapat mengatur PIN POS miliknya melalui verifikasi password akun.

---

## Teknologi

| Teknologi | Penggunaan |
|---|---|
| PHP 8.3+ | Bahasa backend |
| Laravel 13 | Framework backend, routing, autentikasi, validasi, ORM, session, dan database transaction |
| Laravel Blade | Server-side templating |
| Livewire 4 | Dependency interaktivitas komponen Laravel |
| Bootstrap 5 | Framework UI responsif |
| JavaScript | Interaksi frontend |
| Vite 7 | Build asset frontend |
| MySQL / MariaDB | Penyimpanan data relasional |
| PhpSpreadsheet | Pembuatan file laporan Excel |
| PHPUnit 12 | Automated testing |

---

## Persyaratan Sistem

Untuk menjalankan proyek secara lokal, siapkan:

1. PHP 8.3 atau lebih baru.
2. Composer.
3. Node.js dan npm.
4. MySQL atau MariaDB.
5. Git.
6. Ekstensi PHP yang diperlukan Laravel dan dependency proyek, termasuk `gd`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `tokenizer`, `curl`, `zip`, dan ekstensi lain sesuai environment.

Di Windows, XAMPP dapat digunakan untuk menyediakan PHP dan MySQL. Pastikan ekstensi PHP aktif melalui konfigurasi PHP yang digunakan CLI.

---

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

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**CMD Windows:**

```cmd
copy .env.example .env
```

**macOS / Linux / Git Bash:**

```bash
cp .env.example .env
```

### 4. Buat database

Buat database MySQL/MariaDB, misalnya:

```sql
CREATE DATABASE kasierin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Konfigurasi `.env`

Sesuaikan konfigurasi aplikasi dan database:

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

Jika MySQL menggunakan password, isi `DB_PASSWORD` sesuai konfigurasi lokal.

### 6. Generate application key dan jalankan migration

```bash
php artisan key:generate
php artisan migrate --seed
```

### 7. Build asset frontend

```bash
npm run build
```

### 8. Jalankan aplikasi

```bash
php artisan optimize:clear
php artisan serve
```

Buka http://127.0.0.1:8000.

> **Peringatan database:** jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting. Perintah tersebut menghapus tabel dan data sebelum membuat ulang struktur database.

---

## Menjalankan dan Menguji Aplikasi

### Mode development frontend

Jalankan server Laravel:

```bash
php artisan serve
```

Di terminal terpisah jalankan Vite:

```bash
npm run dev
```

### Automated test

Jalankan:

```bash
php artisan test
```

Hasil terakhir yang dilaporkan dari environment pengembangan:

```text
Tests: 18 passed (74 assertions)
```

File pengujian fitur yang tersedia:

| File test | Area yang diuji |
|---|---|
| `StoreRegistrationTest.php` | Registrasi toko dan akun Owner |
| `TenantIsolationTest.php` | Pemisahan data antar toko |
| `TenantUniqueConstraintsTest.php` | Constraint unik dalam lingkup toko |
| `RoleAccessTest.php` | Pembatasan akses berdasarkan role |
| `PosPinTest.php` | Pengaturan, verifikasi, dan penguncian PIN POS |
| `SaleFlowTest.php` | Alur checkout, transaksi, struk, dan refund |
| `StockManagementTest.php` | Penyesuaian stok dan pembelian |
| `StoreTeamManagementTest.php` | Pengelolaan akun anggota tim |
| `BackupAuthorizationTest.php` | Memastikan endpoint backup/restore yang belum tenant-safe tidak terbuka |

Jumlah test dapat berubah mengikuti pengembangan. Jalankan kembali perintah test pada commit yang akan digunakan untuk mengetahui hasil aktual.

---

## Database dan Isolasi Toko

Migration utama berada pada `database/migrations`:

| Migration | Tanggung jawab |
|---|---|
| `000001_create_kasierin_core_tables` | Membuat tabel inti operasional toko |
| `000002_create_users_table` | Membuat tabel pengguna |
| `000003_add_refunds_and_purchases` | Menambahkan kebutuhan refund dan pembelian |
| `000004_add_cashier_and_customer_phone_to_sales` | Menambahkan informasi kasir dan telepon pelanggan pada transaksi |
| `000005_add_pos_pin_to_users_table` | Menambahkan PIN POS |
| `000006_create_stores_and_add_tenant_ownership` | Membuat tabel toko dan menambahkan kepemilikan toko pada data operasional |
| `000007_scope_unique_indexes_to_store` | Menyesuaikan constraint unik agar berlaku dalam lingkup toko |

Konsep tenant isolation menggunakan kolom `store_id` sebagai penghubung data dengan toko. Model tertentu menggunakan trait `BelongsToStore`, sementara controller juga menerapkan filter dan validasi kepemilikan toko pada operasi penting.

**Catatan:** tenant isolation perlu terus diuji ketika menambah tabel, relasi, route, atau query baru. Setiap tabel operasional baru sebaiknya memiliki kepemilikan toko dan pengujian lintas-tenant.

---

## PWA dan Penggunaan Mobile

Kasierin memiliki komponen dasar PWA:
- `public/manifest.webmanifest` — nama, ikon, dan metadata instalasi.
- `public/sw.js` — service worker.
- `public/offline.html` — halaman fallback ketika jaringan tidak tersedia.
- `public/icons/` — aset ikon aplikasi.

### Instalasi Android

1. Buka https://kasierin.ethiodeploy.app/ menggunakan Chrome Android.
2. Buka menu browser.
3. Pilih **Install app** atau **Tambahkan ke layar utama** jika tersedia.
4. Buka aplikasi melalui ikon Kasierin.

### Instalasi iPhone/iPad

1. Buka aplikasi melalui Safari.
2. Tekan tombol **Bagikan**.
3. Pilih **Tambahkan ke Layar Utama**.

### Batasan offline

Kasierin merupakan aplikasi web yang membutuhkan koneksi ke server untuk autentikasi, mengambil data, menyimpan transaksi, dan memproses perubahan stok. Halaman fallback offline hanya membantu memberi informasi saat koneksi terputus. **Transaksi offline dan sinkronisasi otomatis belum didukung.**

---

## Deployment

Demo publik saat ini tersedia melalui EthioDeploy:

**https://kasierin.ethiodeploy.app/**

Aplikasi Laravel membutuhkan environment PHP yang sesuai, web server yang mengarah ke direktori `public`, dan database MySQL/MariaDB yang persisten.

Checklist deployment production:

- [ ] Atur `APP_ENV=production`.
- [ ] Atur `APP_DEBUG=false`.
- [ ] Atur `APP_URL` ke alamat HTTPS yang benar.
- [ ] Gunakan `APP_KEY` yang aman dan jangan membagikannya.
- [ ] Atur kredensial database production.
- [ ] Pastikan ekstensi PHP yang diperlukan tersedia, termasuk `gd`.
- [ ] Jalankan `composer install --no-dev --optimize-autoloader`.
- [ ] Jalankan `npm ci` dan `npm run build` pada proses build.
- [ ] Jalankan migration dengan prosedur deployment yang aman.
- [ ] Pastikan storage dan cache memiliki permission yang benar.
- [ ] Pastikan database memiliki persistent storage dan backup terjadwal.
- [ ] Uji registrasi, login, POS, transaksi, laporan, dan pembatasan role setelah deployment.

Periksa juga batas resource, kebijakan tidur aplikasi, retensi data, dan ketentuan paket hosting yang digunakan. Ketersediaan aplikasi dari internet bergantung pada status layanan hosting dan database.

---

## Keamanan dan Batasan

Beberapa hal yang perlu diketahui sebelum menggunakan Kasierin untuk operasional bisnis:

1. **Backup & Restore:** route backup/restore database-wide saat ini dinonaktifkan sampai implementasi backup yang aman untuk multi-toko tersedia.
2. **Koneksi internet:** transaksi membutuhkan koneksi aktif ke server.
3. **Akun demo lokal:** kredensial seeder lokal bukan untuk server publik. Jangan mengaktifkan akun demo dengan password default pada deployment.
4. **Data sensitif:** jangan commit file `.env`, password, token, application key, atau data pelanggan.
5. **HTTPS:** wajib digunakan untuk deployment publik.
6. **Backup database:** siapkan backup eksternal/terjadwal melalui infrastruktur hosting sampai fitur backup per toko tersedia.
7. **Pengujian:** hasil automated test tidak menggantikan audit keamanan, uji beban, dan pengujian operasional di lingkungan bisnis.
8. **PWA offline:** halaman offline tidak berarti seluruh fungsi POS dapat berjalan tanpa internet.

---

## Pengembangan Selanjutnya

Area yang dapat dikembangkan pada versi berikutnya:

- Backup dan restore yang aman dengan cakupan per toko.
- Dukungan pembelian supplier dengan banyak produk dalam satu dokumen.
- Penyempurnaan laporan dan filter periode.
- Pengujian lebih luas untuk transaksi bersamaan dan skenario multi-toko.
- Peningkatan monitoring, logging, dan prosedur pemulihan database.
- Pengembangan pengalaman PWA dan aksesibilitas mobile.

---

## Kontribusi

Kontribusi, ide, dan laporan bug sangat terbuka.

Saat membuat issue, sertakan:
- Ringkasan masalah atau usulan.
- Langkah untuk mereproduksi masalah.
- Perilaku yang diharapkan.
- Perilaku aktual.
- Versi PHP, Laravel, dan database.
- Screenshot atau log yang sudah dibersihkan dari informasi rahasia.

Pull request dipersilakan. Usahakan perubahan tetap fokus dan sertakan hasil pengujian yang benar-benar dijalankan.

---

## Lisensi

Kasierin menggunakan [MIT License](LICENSE).

---

<p align="center">
  Dibangun untuk membantu UMKM Indonesia mengelola operasional toko secara lebih praktis.
  <br><br>
  <a href="https://kasierin.ethiodeploy.app/"><strong>Coba Kasierin</strong></a>
</p>
