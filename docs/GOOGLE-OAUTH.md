# Konfigurasi Google Sign-In Kasierin

Google Sign-In tersedia pada branch fitur ini. Fitur belum aktif di server sampai kredensial OAuth dipasang.

## 1. Buat OAuth Client di Google Cloud

1. Buka Google Cloud Console dan pilih atau buat project.
2. Konfigurasikan OAuth consent screen dan isi nama aplikasi, email dukungan, serta domain yang digunakan.
3. Buat OAuth Client ID dengan tipe **Web application**.
4. Tambahkan Authorized JavaScript origin sesuai domain aplikasi, misalnya `https://kasierin.example.com`.
5. Tambahkan Authorized redirect URI dengan path yang persis sama:

   `https://DOMAIN-APLIKASI/auth/google/callback`

   Jangan gunakan URL lokal untuk produksi. Untuk pengujian lokal, tambahkan origin dan callback lokal secara terpisah.

## 2. Atur environment aplikasi

Isi environment variable pada server/deployment:

```env
GOOGLE_CLIENT_ID=client-id-dari-google
GOOGLE_CLIENT_SECRET=client-secret-dari-google
```

Jangan commit secret ke GitHub atau membagikannya di chat. Simpan hanya di environment variables milik hosting.

## 3. Jalankan migration

Setelah branch fitur digabung dan deployment mengambil kode baru, jalankan:

```bash
php artisan migrate --force
php artisan config:clear
php artisan config:cache
```

Migration menambahkan kolom `google_id` nullable dan unique; data user lama tidak dihapus.

## 4. Alur akun

- Google memverifikasi ID token, audience, nonce, state, dan email terverifikasi.
- Email yang sudah memiliki akun akan masuk ke akun dan toko yang sama; akun/toko baru tidak dibuat.
- Email Google yang belum terdaftar akan diarahkan untuk mengisi nama toko dan nomor WhatsApp opsional. Sistem membuat satu toko dan satu akun Owner dalam satu transaksi database.
- Jika pendaftaran toko dinonaktifkan, pengguna baru tidak dapat membuat akun melalui Google.

## Catatan keamanan

- Gunakan HTTPS pada domain produksi.
- Jangan mengaktifkan mode pengujian OAuth untuk pengguna publik. Atur status consent screen sesuai kebutuhan distribusi.
- Jika Client ID/Secret belum tersedia, tombol Google tidak ditampilkan.
- Jalankan seluruh CI dan uji callback pada environment staging sebelum mengaktifkannya di produksi.
