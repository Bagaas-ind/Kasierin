# Akun dan Hak Akses Kasierin

Kasierin menggunakan tiga peran akun:

| Peran | Hak akses |
|---|---|
| Owner | Pemilik toko. Akses penuh dan menjadi penanggung jawab akun serta pengaturan. |
| Admin | Mengelola operasional toko, termasuk data produk. |
| Kasir | Akun staf kasir. Dapat masuk ke dashboard dan mencatat transaksi; tidak dapat membuka pengelolaan produk. |

## Akun demo lokal

Jalankan `php artisan migrate --seed` setelah konfigurasi database. Seeder membuat akun berikut dengan password awal `password`:

- Owner: `owner@kasierin.test`
- Admin: `admin@kasierin.test`
- Kasir: `kasir@kasierin.test`

Akun demo hanya untuk pengembangan lokal. Ganti semua password sebelum aplikasi dipublikasikan atau digunakan toko sungguhan. Jangan gunakan password demo di server produksi.

Role diperiksa di server melalui middleware, bukan hanya dengan menyembunyikan tombol pada tampilan.
