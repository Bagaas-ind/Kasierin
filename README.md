# Kasierin

<p align="center">
  <strong>Kelola Toko, Lebih Mudah.</strong><br>
  Aplikasi Point of Sale (POS) dan manajemen operasional toko untuk UMKM Indonesia.
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/Database-MySQL%2FMariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green.svg">
  <img alt="Status" src="https://img.shields.io/badge/Status-Beta-orange">
</p>

Kasierin adalah aplikasi **fullstack berbasis Laravel** untuk membantu pemilik toko dan tim operasional mengelola penjualan, produk, persediaan, pelanggan, supplier, dan laporan dalam satu tempat. Aplikasi menggunakan database MySQL/MariaDB dan halaman server-rendered, bukan sekadar dashboard statis.

> **Status proyek: pengembangan aktif.** Fitur yang tercantum di bawah merupakan gambaran implementasi saat ini, bukan jaminan siap produksi. Lakukan pengujian pada database lokal/demo sebelum menggunakan data operasional sungguhan.

---

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Prasyarat](#prasyarat)
- [Clone Repository](#clone-repository)
- [Instalasi Lokal](#instalasi-lokal)
- [Akun Demo Lokal](#akun-demo-lokal)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Struktur Aplikasi](#struktur-aplikasi)
- [Status Pengembangan](#status-pengembangan)
- [Pengujian](#pengujian)
- [Deploy dan Demo Online](#deploy-dan-demo-online)
- [Backup Database](#backup-database)
- [PWA dan Penggunaan di HP](#pwa-dan-penggunaan-di-hp)
- [Keamanan](#keamanan)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)

## Fitur

| Modul | Keterangan |
|---|---|
| Autentikasi | Registrasi toko dan akun Owner, login, logout, serta pembatasan akses berbasis role |
| Dashboard | Ringkasan operasional dan informasi transaksi |
| Kasir / POS | Halaman kasir untuk alur penjualan |
| Produk | Pengelolaan data produk |
| Transaksi | Pencatatan transaksi, riwayat, struk cetak, serta data kasir dan telepon pelanggan |
| Inventori | Penyesuaian stok dan catatan pergerakan stok dari penjualan, refund, dan pembelian |
| Laporan | Ringkasan penjualan, produk terlaris, dan ekspor Excel (.xlsx) |
| Pelanggan | Data pelanggan |
| Supplier | Data supplier dan pencatatan pembelian stok dari supplier |
| Pengaturan | Profil akun, PIN kasir, serta manajemen akun Admin/Kasir oleh Owner |
| Backup database | Dinonaktifkan sementara; endpoint backup/restore belum dibuka karena isolasi backup per toko belum selesai |
| PWA | Web app installable melalui browser yang mendukung; halaman fallback offline tersedia, transaksi tetap memerlukan koneksi |
| Tampilan | Antarmuka responsif dan pilihan tema terang/gelap |

### Role pengguna

- **Owner** — mendaftarkan toko, mengelola akun Admin/Kasir, dan mengakses operasional toko sesuai otorisasi.
- **Admin** — akses operasional dan pengelolaan produk.
- **Kasir** — fokus pada aktivitas kasir/penjualan.

Hak akses setiap halaman tetap harus diuji sebelum aplikasi dipakai secara publik atau produksi.

## Teknologi

**Backend**
- PHP 8.3+
- Laravel 13
- MySQL atau MariaDB
- Laravel Blade

**Frontend**
- Bootstrap 5
- Bootstrap Icons
- Vite
- JavaScript

**Dependency tambahan**
- Livewire 4 tersedia di dependency Composer proyek.

## Prasyarat

Pastikan perangkat sudah memiliki:

1. PHP **8.3 atau lebih baru** beserta ekstensi yang dibutuhkan Laravel.
2. Composer.
3. Node.js dan npm.
4. MySQL atau MariaDB.
5. Git.

### Pengguna Windows

Kamu dapat menggunakan XAMPP untuk PHP dan MySQL. Pastikan service MySQL aktif sebelum menjalankan migrasi.

## Clone Repository

Jalankan perintah berikut melalui Terminal, PowerShell, atau Git Bash:

```bash
git clone https://github.com/Bagaas-ind/Kasierin.git
cd Kasierin
```

## Instalasi Lokal

### 1. Install dependency

```bash
composer install
npm install
```

### 2. Buat file environment

**PowerShell:**

```powershell
Copy-Item .env.example .env
```

**macOS / Linux / Git Bash:**

```bash
cp .env.example .env
```

### 3. Buat database

Buka phpMyAdmin atau database client, lalu buat database dengan nama:

```text
kasierin
```

Disarankan menggunakan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.

### 4. Atur koneksi database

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

Jika MySQL kamu menggunakan password, isi nilai `DB_PASSWORD` sesuai konfigurasi lokal.

### 5. Generate application key dan siapkan database

```bash
php artisan key:generate
php artisan migrate --seed
```

Perintah `migrate --seed` menjalankan migration dan data awal yang disediakan seeder proyek.

> **Peringatan:** jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting. Perintah tersebut menghapus seluruh tabel sebelum membuatnya kembali.

### 6. Build asset frontend

```bash
npm run build
```

### 7. Jalankan server lokal

```bash
php artisan optimize:clear
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

Halaman login:

```text
http://127.0.0.1:8000/login
```

## Akun Demo Lokal

Jika seeder proyek membuat akun demo, gunakan kredensial berikut untuk pengujian lokal:

| Role | Email | Password |
|---|---|---|
| Owner | `owner@kasierin.test` | `password` |
| Admin | `admin@kasierin.test` | `password` |
| Kasir | `kasir@kasierin.test` | `password` |

**Penting:** akun di atas hanya untuk pengembangan lokal. Jangan gunakan password demo pada server publik. Pastikan akun demo publik dibuat terpisah dan tidak memiliki akses ke data atau pengaturan sensitif.

## Menjalankan Mode Development

Untuk mengembangkan frontend dengan Vite, buka terminal tambahan dan jalankan:

```bash
npm run dev
```

Biarkan proses Vite tetap berjalan selama pengembangan. Untuk penggunaan lokal biasa, kamu dapat memakai hasil build dari `npm run build`.

## Struktur Aplikasi

Gambaran direktori utama:

```text
Kasierin/
├── app/
│   ├── Http/Controllers/   # Controller aplikasi
│   └── Models/             # Model Eloquent
├── database/
│   ├── migrations/         # Struktur database
│   └── seeders/            # Data awal
├── resources/
│   ├── css/                # Stylesheet
│   ├── js/                 # JavaScript
│   └── views/              # Blade views
├── routes/
│   └── web.php             # Definisi route web
├── public/                 # Public assets
├── .env.example            # Contoh konfigurasi environment
├── composer.json
└── package.json
```

## Status Pengembangan

Kasierin masih terus dikembangkan. Berikut ringkasan status berdasarkan implementasi repository saat ini:

| Area | Status |
|---|---|
| Login dan logout | Implementasi tersedia |
| Role Owner, Admin, Kasir | Fondasi role dan middleware tersedia; perlu pengujian menyeluruh |
| Dashboard | Halaman dashboard tersedia; verifikasi konsistensi seluruh metrik tetap diperlukan |
| Produk | CRUD dasar tersedia |
| Kasir / POS | Halaman dan endpoint penjualan tersedia; perlu pengujian alur checkout menyeluruh |
| Pencatatan transaksi dan pergerakan stok | Implementasi tersedia; perlu pengujian integrasi dan kondisi transaksi bersamaan |
| Inventori | Modul penyesuaian stok tersedia |
| Riwayat transaksi dan laporan | Modul tersedia; kelengkapan filter dan validasi hasil perlu diuji |
| Pelanggan dan supplier | Pengelolaan dasar tersedia; kelengkapan edit/hapus perlu ditinjau |
| Pengaturan profil dan PIN kasir | Profil akun, PIN 6 digit, verifikasi, pembatasan percobaan, dan penguncian sesi tersedia |
| Backup & Restore | Dinonaktifkan sementara sampai backup dan restore aman per toko |
| PWA | Manifest, service worker, prompt instalasi, dan fallback offline tersedia. Instalasi perangkat nyata masih perlu diverifikasi melalui HTTPS |
| Struk transaksi | Implementasi tersedia; layout cetak ditujukan untuk printer thermal 80 mm dan perlu diuji pada perangkat nyata |
| Refund | Refund penuh tersedia untuk Owner/Admin; stok dikembalikan dan pergerakan stok dicatat |
| Pembelian supplier | Pencatatan pembelian tersedia; alur saat ini mencatat satu produk per transaksi pembelian |
| Ekspor laporan | Ekspor Excel (.xlsx) tersedia |

Daftar ini sengaja dibuat transparan. Jangan menganggap sebuah modul siap produksi hanya karena halaman atau tombolnya sudah tersedia. Pengujian validasi, otorisasi, konsistensi stok, dan keamanan tetap diperlukan.

## Pengujian

Jalankan feature test dari root repository:

```bash
php artisan test
```

Cakupan test saat ini meliputi:
- Checkout menyimpan transaksi dan mengurangi stok.
- Refund mengembalikan stok.
- Halaman struk menampilkan detail transaksi dan tombol cetak.
- Respons checkout menyertakan URL struk.
- Kasir ditolak saat mengakses halaman manajemen, inventori, laporan, pelanggan, supplier, dan ekspor laporan.
- Owner dapat mengakses halaman manajemen dan laporan.
- Pengunjung tanpa login diarahkan ke halaman login.
- Pembelian supplier menambah stok, memperbarui harga modal, dan mencatat pergerakan stok.
- Penyesuaian stok keluar ditolak jika jumlahnya melebihi stok tersedia.
- Kasir tidak dapat membuat pembelian supplier.
- Refund kedua untuk transaksi yang sudah direfund ditolak agar stok tidak dikembalikan dua kali.
- Kasir hanya dapat membuka struk transaksi miliknya; Owner/Admin dapat mengakses seluruh struk.
- Nomor telepon pelanggan disimpan pada transaksi dan ditampilkan di struk jika diisi.

Cakupan ini belum mewakili seluruh aplikasi. Pengujian dashboard, seluruh validasi form, seluruh kombinasi role, laporan secara detail, serta skenario transaksi bersamaan pada database produksi masih perlu diperluas. Pengujian juga harus dijalankan pada lingkungan lokal sebelum perubahan dianggap terverifikasi.

## Deploy dan Demo Online

Kasierin membutuhkan **runtime PHP/Laravel dan database MySQL/MariaDB**. GitHub hanya menyimpan source code; GitHub Pages tidak dapat menjalankan aplikasi Laravel beserta database-nya.

Untuk membuat demo online, siapkan:

- Hosting yang mendukung versi PHP dan Laravel proyek.
- Database MySQL/MariaDB yang dapat diakses aplikasi.
- Environment variables production.
- HTTPS dan domain publik.
- Database demo terpisah dari data pribadi atau data toko sungguhan.

### Contoh platform: Railway

Railway dapat digunakan untuk menghubungkan repository GitHub dan menyiapkan service aplikasi serta database. Baca panduan deployment Laravel dan dokumentasi platform sebelum memulai:

- [Railway — Laravel deployment guide](https://railway.com/guides/laravel)
- [Laravel — Deployment](https://laravel.com/docs/13.x/deployment)

Garis besar proses deployment:

1. Buat project di platform hosting dan hubungkan repository GitHub ini.
2. Siapkan service aplikasi Laravel dan service MySQL.
3. Konfigurasikan environment production, termasuk `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, dan kredensial database.
4. Pastikan proses build menjalankan instalasi dependency dan `npm run build`.
5. Jalankan migration production setelah koneksi database dipastikan benar: `php artisan migrate --force`.
6. Konfigurasikan document root ke direktori `public` sesuai petunjuk hosting.
7. Aktifkan HTTPS, buat domain publik, lalu uji seluruh alur aplikasi.

Perintah dan konfigurasi spesifik dapat berbeda antar-provider. Periksa harga, batas resource, persistent storage, backup database, dan kebijakan platform terlebih dahulu. Pada paket gratis EthioDeploy, aplikasi dapat tidur setelah 30 menit tanpa trafik; request pertama setelah tidur dapat memerlukan waktu untuk bangun. Paket berbayar diperlukan bila aplikasi harus selalu aktif.

## Backup Database

Menu **Backup Database** hanya tersedia untuk Owner/Admin. Backup menggunakan `mysqldump` dan restore menggunakan klien `mysql`; pastikan keduanya tersedia pada server. Pada XAMPP Windows, aplikasi mendeteksi lokasi standar `C:\\xampp\\mysql\\bin`. Jika lokasi berbeda, atur `DB_DUMP_PATH` dan `DB_CLIENT_PATH` pada `.env` ke path executable yang benar. File backup disimpan pada storage privat Laravel, bukan direktori publik. Restore akan menimpa data database aktif dan hanya menerima file dengan penanda backup Kasierin. Selalu buat salinan tambahan sebelum restore.

## PWA, Android, dan Penggunaan di HP

Kasierin sudah memiliki fondasi PWA berupa Web App Manifest, service worker, tombol instalasi browser, dan halaman fallback saat jaringan terputus.

### Memasang PWA

1. Deploy aplikasi ke hosting yang mendukung Laravel dan aktifkan HTTPS.
2. Buka alamat aplikasi melalui Chrome Android.
3. Pilih menu **Install app** atau **Tambahkan ke layar utama** jika ditawarkan browser.
4. Jalankan Kasierin dari ikon yang terpasang.

Pada iPhone/iPad, buka melalui Safari lalu gunakan **Bagikan → Tambahkan ke Layar Utama**. Ketersediaan opsi instalasi dapat berbeda menurut browser dan perangkat.

Untuk pengujian dari HP pada jaringan lokal, gunakan alamat HTTPS melalui deployment atau tunnel HTTPS. Service worker tidak berjalan pada alamat LAN HTTP biasa; pengecualian localhost hanya berlaku pada perangkat yang menjalankan browser itu sendiri.

### Batasan offline

PWA ini bukan POS offline. Login, data produk, penyimpanan transaksi, laporan, dan database tetap membutuhkan koneksi ke server. Halaman offline hanya memberi informasi dan tombol untuk mencoba memuat ulang; tidak ada transaksi yang disimpan lokal atau disinkronkan otomatis.

### APK Android

APK belum disertakan pada repository. PWA dapat dipasang langsung tanpa APK. Jika diperlukan file APK di luar Play Store, opsi yang disarankan adalah membungkus PWA yang sudah online menggunakan Trusted Web Activity (TWA). Proses tersebut membutuhkan domain HTTPS final, nama package Android, konfigurasi Digital Asset Links di domain, serta signing key. Karena domain production dan signing key belum ditetapkan, APK belum dapat dibuat atau dinyatakan siap rilis dari repository ini.

## Keamanan

Sebelum deployment publik:

- Set `APP_DEBUG=false`.
- Jangan commit file `.env`, application key, password, token, atau data pelanggan.
- Gunakan password kuat dan akun production tersendiri.
- Jangan publikasikan kredensial akun owner.
- Batasi akses berdasarkan role dan uji setiap endpoint.
- Akses struk transaksi dibatasi berdasarkan kasir pembuat transaksi atau role Owner/Admin.
- Gunakan database terpisah untuk demo dan produksi.
- Siapkan backup database secara berkala.
- Jalankan migration setelah backup dan tinjau dampaknya.
- Gunakan HTTPS.

## Kontribusi

Kontribusi, laporan bug, dan saran pengembangan sangat terbuka.

Saat membuat issue, sertakan:
- Ringkasan masalah.
- Langkah untuk mereproduksi masalah.
- Perilaku yang diharapkan dan yang terjadi.
- Versi PHP, Laravel, dan database.
- Screenshot atau log error jika relevan (hapus informasi rahasia terlebih dahulu).

Pull request dipersilakan. Usahakan perubahan terfokus dan sertakan hasil pengujian yang benar-benar dijalankan.

## Status Rilis

Repository berada pada tahap **Beta**. Fitur utama sudah diimplementasikan dan alur role telah diuji secara manual pada lingkungan lokal, tetapi belum ada klaim bahwa aplikasi telah melalui audit keamanan independen, uji beban, atau validasi deployment production. Sebelum membuat rilis stabil, jalankan seluruh automated tests, verifikasi PWA pada perangkat Android melalui HTTPS, uji backup/restore pada database uji terpisah, dan lakukan pemeriksaan akhir konfigurasi production.

APK Android bukan bagian dari rilis source saat ini. PWA dapat dipasang langsung dari browser setelah deployment HTTPS.

## Status Rilis

Repository berada pada tahap **Beta**. Fitur utama sudah diimplementasikan dan alur role telah diuji secara manual pada lingkungan lokal, tetapi belum ada klaim bahwa aplikasi telah melalui audit keamanan independen, uji beban, atau validasi deployment production. Sebelum membuat rilis stabil, jalankan seluruh automated tests, verifikasi PWA pada perangkat Android melalui HTTPS, uji backup/restore pada database uji terpisah, dan lakukan pemeriksaan akhir konfigurasi production.

APK Android bukan bagian dari rilis source saat ini. PWA dapat dipasang langsung dari browser setelah deployment HTTPS.

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE) jika tersedia di repository.

---

<p align="center">
  Dibangun untuk mendukung operasional UMKM Indonesia.
</p>
