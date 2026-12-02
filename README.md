# SportEvent

Aplikasi web pendaftaran event olahraga berbasis Laravel. Peserta dapat melihat katalog event, mendaftar, mengunggah bukti transfer, dan menerima QR check-in melalui email. Admin mengelola event, memverifikasi pembayaran, dan melakukan check-in peserta dengan kamera HP.

## Fitur

- Katalog event olahraga dengan pencarian dan filter cabang olahraga.
- Registrasi akun peserta dan login admin/peserta.
- Pendaftaran event gratis maupun berbayar (transfer manual).
- Unggah bukti pembayaran (JPG, PNG, WEBP, PDF; maksimal 5 MB).
- Verifikasi atau penolakan pembayaran oleh admin disertai catatan.
- QR check-in unik yang dikirim ke email peserta setelah pendaftaran disetujui.
- Halaman **Pendaftaran Saya** untuk melihat status dan QR.
- Scanner QR berbasis kamera (`html5-qrcode`) serta input kode manual.
- QR hanya berlaku sekali (single-use) dan hanya dapat dipakai admin.
- Pembatalan otomatis pendaftaran yang belum membayar dalam 24 jam; kuota dikembalikan.
- Kuota event aktif dan pendaftaran ditutup saat kuota penuh atau event dimulai.
- Poster event, halaman detail, dan pengelolaan event oleh admin.

## Teknologi

- Laravel 13 + PHP 8.4
- Blade + Tailwind CSS v4 + Vite
- SQLite
- [`endroid/qr-code`](https://github.com/endroid/qr-code) untuk generator QR
- Pest untuk pengujian

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Pastikan file `database/database.sqlite` tersedia. Jika belum ada, buat file kosong tersebut sebelum menjalankan migrasi.

Akses aplikasi di `http://localhost:8000`.

## Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@sportevent.test` | `password` |
| Peserta | `user@sportevent.test` | `password` |

Seeder juga membuat empat contoh event olahraga.

## Alur pendaftaran

1. Peserta mendaftar pada event.
2. Event berbayar masuk ke status **Menunggu Pembayaran** dengan batas waktu 24 jam. Peserta mentransfer manual lalu mengunggah bukti.
3. Setelah bukti diunggah, status menjadi **Menunggu Verifikasi**.
4. Admin menyetujui atau menolak bukti pembayaran. Penolakan mengembalikan peserta ke status **Menunggu Pembayaran** dengan batas waktu baru.
5. Setelah disetujui, status menjadi **Terkonfirmasi** dan QR check-in dikirim ke email peserta.
6. Event gratis langsung masuk ke **Menunggu Konfirmasi** dan tetap memerlukan persetujuan admin sebelum QR dikirim.
7. Admin memindai QR di lokasi event. Status berubah menjadi **Sudah Hadir** dan QR tidak dapat dipakai lagi.

Peserta tidak dapat membatalkan pendaftaran sendiri. Admin dapat membatalkan pendaftaran kapan saja, dan kuota event otomatis tersedia kembali.

## Pembayaran dan email

- Bukti transfer disimpan privat di `storage/app/private` dan hanya dapat diakses oleh pemiliknya atau admin.
- Poster event disimpan publik di `storage/app/public`.
- Konfigurasi default `MAIL_MAILER=log`, sehingga email QR tertulis di `storage/logs/laravel.log`. Untuk pengiriman nyata, atur SMTP pada `.env`.
- QR ditanam langsung di dalam email sebagai gambar (bukan tautan eksternal).

## Pembatalan otomatis

Pendaftaran berstatus **Menunggu Pembayaran** yang melewati batas waktu akan dibatalkan otomatis oleh scheduler setiap lima menit:

```bash
php artisan registrations:cancel-expired
```

Jalankan scheduler saat pengembangan:

```bash
php artisan schedule:work
```

Di server produksi, tambahkan cron berikut:

```cron
* * * * * cd /path-ke-proyek && php artisan schedule:run >> /dev/null 2>&1
```

## Scanner QR

Halaman scanner memakai kamera perangkat dan memerlukan koneksi HTTPS atau `localhost`. Pustaka `html5-qrcode` dimuat dari CDN, sehingga perangkat perlu terhubung internet. Jika kamera tidak tersedia, admin dapat memasukkan kode pendaftaran atau menempel URL QR secara manual.

## Pengujian

```bash
php artisan test
```

Pengujian mencakup autentikasi, pendaftaran dan kuota, unggah bukti, persetujuan/penolakan/pembatalan, check-in single-use, serta pembatalan otomatis.
