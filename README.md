<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Instalasi Tailwind CSS

Proyek ini memakai **Laravel 10**, **Tailwind CSS**, dan **Vite**.

### Prasyarat

- PHP 8.1 atau lebih baru
- Composer
- Node.js 18 atau lebih baru (cek dengan `node -v`)

### Setelah clone proyek

```bash
npm install
npm run dev
```

Biarkan terminal `npm run dev` tetap terbuka selama development.
Buka terminal kedua untuk menjalankan server Laravel:

```bash
php artisan serve
```

Untuk produksi, jalankan:

```bash
npm run build
```

### Cara install Tailwind dari nol (referensi)

1. Install paket:

   ```bash
   npm install -D tailwindcss postcss autoprefixer
   npx tailwindcss init -p
   ```

2. Atur `tailwind.config.js`:

   ```js
   /** @type {import('tailwindcss').Config} */
   export default {
     content: [
       './resources/**/*.blade.php',
       './resources/**/*.js',
     ],
     theme: {
       extend: {},
     },
     plugins: [],
   };
   ```

3. Tambahkan ke `resources/css/app.css`:

   ```css
   @tailwind base;
   @tailwind components;
   @tailwind utilities;
   ```

4. Pastikan `vite.config.js` memuat CSS dan JS:

   ```js
   import { defineConfig } from 'vite';
   import laravel from 'laravel-vite-plugin';

   export default defineConfig({
     plugins: [
       laravel({
         input: ['resources/css/app.css', 'resources/js/app.js'],
         refresh: true,
       }),
     ],
   });
   ```

5. Panggil di layout Blade (di dalam `<head>`):

   ```blade
   @vite(['resources/css/app.css', 'resources/js/app.js'])
   ```

6. Jalankan `npm run dev`.

### Masalah yang sering muncul

| Masalah | Solusi |
|---|---|
| Tampilan polos tanpa styling | Pastikan `npm run dev` sedang berjalan, lalu refresh dengan Ctrl + F5 |
| `Vite manifest not found` | Jalankan `npm run build` atau `npm run dev` |
| Class Tailwind tidak bekerja | Cek bagian `content` di `tailwind.config.js` sudah mencakup file Blade Anda |
| `npm` tidak dikenali | Install Node.js dari nodejs.org, lalu buka ulang terminal |



# Perizinan Video

Sistem perizinan menonton video berbasis web untuk **Admin** dan **Customer**.
Admin mengunggah video dan menyetujui permintaan akses dengan batas waktu tertentu.
Customer meminta izin, lalu menonton video selama masa akses berlaku.

Proyek ini dibuat sebagai tugas **Test Web Developer – Mediatama**.

---

## Daftar Isi

1. [Teknologi](#teknologi)
2. [Fitur](#fitur)
3. [Alur Kerja](#alur-kerja)
4. [Struktur Database](#struktur-database)
5. [Instalasi](#instalasi)
6. [Akun Demo](#akun-demo)
7. [Instalasi Tailwind CSS](#instalasi-tailwind-css)
8. [Pengaturan Upload Video](#pengaturan-upload-video)
9. [Batasan Format Video](#batasan-format-video)
10. [Struktur Folder Penting](#struktur-folder-penting)
11. [Troubleshooting](#troubleshooting)

---

## Teknologi

| Komponen | Versi |
|---|---|
| Framework | Laravel 10 |
| Autentikasi | Laravel Breeze (Blade) |
| Tampilan | Tailwind CSS 3 + Alpine.js |
| Build tool | Vite 5 |
| Database | MySQL / MariaDB |
| PHP | 8.1 atau lebih baru |

---

## Fitur

### Admin
- Login dan dashboard admin
- **CRUD Customer** (tambah, lihat, ubah, hapus)
- **CRUD Video** (unggah file video, ubah data, ganti file, hapus beserta file fisik)
- Melihat daftar dan detail permintaan akses dari customer
- **Menyetujui** permintaan dengan durasi akses yang dipilih (1 jam hingga 30 hari)
- **Menolak** permintaan beserta alasan
- **Mencabut akses** customer yang masih aktif sebelum waktunya habis

### Customer
- Login (akun dibuat oleh Admin, tidak ada pendaftaran mandiri)
- Melihat katalog video
- Mengajukan permintaan izin menonton
- Melihat riwayat permintaan dan status akses (menunggu, aktif, ditolak, habis, dicabut)
- Menonton video selama akses aktif
- **Mengajukan ulang** izin setelah akses habis atau dicabut

### Keamanan
- File video disimpan di `storage/app/videos` (tidak bisa diakses langsung lewat URL publik)
- Video hanya dikirim lewat route `stream` yang memeriksa login, status video, dan akses aktif customer
- Dukungan HTTP Range (seek/maju-mundur video)
- Halaman admin dilindungi `AdminMiddleware`
- Pendaftaran mandiri dinonaktifkan

---

## Alur Kerja

1. **Admin** membuat data customer dan mengunggah video.
2. **Customer** login, memilih video di katalog, lalu menekan **Ajukan Izin Menonton**.
3. **Admin** membuka daftar permintaan, lalu **menyetujui** dengan durasi tertentu (atau menolak).
4. **Customer** menekan **Tonton Video** dan menonton selama masa akses berlaku.
5. Saat waktu habis (atau akses dicabut admin), video tidak bisa diputar dan customer dapat **mengajukan ulang** izin.

---

## Struktur Database

Tabel utama aplikasi:

| Tabel | Fungsi |
|---|---|
| `users` | Data admin dan customer (kolom `role`: `admin` / `customer`) |
| `videos` | Data video (judul, deskripsi, path file, ukuran, tipe MIME, status aktif) |
| `video_requests` | Permintaan izin dari customer (`pending` / `approved` / `rejected`) |
| `video_accesses` | Izin akses berbatas waktu (`starts_at`, `expires_at`, `revoked_at`) |

Tabel bawaan Laravel: `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`, `migrations`.

Relasi singkat:

```
users 1 ── n video_requests n ── 1 videos
video_requests 1 ── 1 video_accesses
users 1 ── n video_accesses n ── 1 videos
```

---

## Instalasi

### Prasyarat

- PHP 8.1+ (dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`)
- Composer
- Node.js 18+ dan npm
- MySQL / MariaDB (bisa lewat XAMPP atau Laragon)
- Git

### Langkah-langkah

```bash
# 1. Clone repository
git clone https://github.com/USERNAME/perizinan-video-mediatama.git
cd perizinan-video-mediatama

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend (termasuk Tailwind)
npm install

# 4. Salin file environment
cp .env.example .env          # Windows CMD: copy .env.example .env

# 5. Buat application key
php artisan key:generate
```

Buka file `.env`, lalu sesuaikan database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perizinan_video
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong bernama `perizinan_video` lewat phpMyAdmin, lalu lanjutkan:

```bash
# 6. Buat tabel dan isi akun demo
php artisan migrate --seed

# 7. Jalankan Vite (biarkan terminal ini tetap terbuka)
npm run dev

# 8. Di terminal kedua, jalankan server Laravel
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

> Untuk memakai file SQL sebagai pengganti migrasi, impor
> `database/perizinan_video.sql` lewat phpMyAdmin (jika file ini disertakan),
> lalu lewati langkah `php artisan migrate --seed`.

---

## Akun Demo

Dibuat otomatis oleh `php artisan migrate --seed`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@perizinanvideo.com` | `Admin12345` |
| Customer | `customer@perizinanvideo.com` | `Customer12345` |

> Ganti password ini jika aplikasi dipakai di luar keperluan tes.

---

## Instalasi Tailwind CSS

Proyek ini memakai **Tailwind CSS v3** yang sudah terpasang lewat Laravel Breeze.
Setelah `npm install`, tidak ada langkah tambahan selain menjalankan `npm run dev`.

Untuk produksi:

```bash
npm run build
```

### Cara memasang dari nol (referensi)

1. Install paket:

   ```bash
   npm install -D tailwindcss@3 postcss autoprefixer @tailwindcss/forms
   npx tailwindcss init -p
   ```

2. Atur `tailwind.config.js`:

   ```js
   import defaultTheme from 'tailwindcss/defaultTheme';
   import forms from '@tailwindcss/forms';

   /** @type {import('tailwindcss').Config} */
   export default {
       content: [
           './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
           './storage/framework/views/*.php',
           './resources/views/**/*.blade.php',
       ],
       theme: {
           extend: {
               fontFamily: {
                   sans: ['Figtree', ...defaultTheme.fontFamily.sans],
               },
           },
       },
       plugins: [forms],
   };
   ```

3. Tambahkan ke `resources/css/app.css`:

   ```css
   @tailwind base;
   @tailwind components;
   @tailwind utilities;
   ```

4. Pastikan `vite.config.js` memuat `resources/css/app.css` dan `resources/js/app.js`.

5. Panggil di layout Blade (di dalam `<head>`):

   ```blade
   @vite(['resources/css/app.css', 'resources/js/app.js'])
   ```

6. Jalankan `npm run dev`.

---

## Pengaturan Upload Video

Batas upload di aplikasi adalah **100 MB**, tetapi PHP bawaan (XAMPP) hanya mengizinkan sekitar 2 MB.
Ubah di `php.ini` (XAMPP: **Config → PHP (php.ini)** pada Apache), lalu restart Apache:

```ini
upload_max_filesize = 100M
post_max_size = 110M
max_execution_time = 300
memory_limit = 256M
```

Jika memakai `php artisan serve`, pastikan `php.ini` yang diubah adalah milik PHP yang dipakai
(cek dengan `php --ini`). Restart `php artisan serve` setelah mengubahnya.

---

## Batasan Format Video

| Aturan | Nilai |
|---|---|
| Format yang diterima | **MP4** dan **WebM** |
| Ukuran maksimal | 100 MB |

Alasan: format lain seperti MKV, AVI, dan MOV sering tidak bisa diputar langsung di browser.
Untuk hasil terbaik, gunakan **MP4 (H.264 + AAC)**.

Mengubah video ke format yang aman (butuh [FFmpeg](https://ffmpeg.org)):

```bash
# Dari MKV/AVI/MOV ke MP4
ffmpeg -i input.mkv -c:v libx264 -c:a aac -movflags +faststart output.mp4

# MP4 yang sudah ada: pindahkan metadata ke depan agar cepat diputar
ffmpeg -i input.mp4 -c copy -movflags +faststart output.mp4
```

---

## Struktur Folder Penting

```
app/Http/Controllers/
├── Admin/
│   ├── CustomerController.php        # CRUD customer
│   ├── VideoController.php           # CRUD video + validasi upload
│   └── VideoRequestController.php    # setujui, tolak, cabut akses
├── Customer/
│   ├── VideoRequestController.php    # katalog, ajukan izin, riwayat
│   └── VideoPlayerController.php     # halaman tonton + stream video
└── Middleware/AdminMiddleware.php
app/Models/                           # User, Video, VideoRequest, VideoAccess
database/migrations/                  # skema tabel
database/seeders/                     # AdminSeeder, CustomerSeeder
resources/views/{admin,customer}/     # tampilan Blade
routes/web.php                        # seluruh route aplikasi
storage/app/videos/                   # file video (tidak ikut Git)
```

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Tampilan polos tanpa styling | Jalankan `npm run dev`, lalu refresh dengan Ctrl + F5 |
| `Vite manifest not found` | Jalankan `npm run dev` atau `npm run build` |
| Video tidak mau diputar (`0:00`) | Pastikan format MP4 (H.264 + AAC), jalankan `ffmpeg ... -movflags +faststart`, dan tidak ada baris kosong sebelum `<?php` di file PHP |
| Upload video gagal | Naikkan `upload_max_filesize` dan `post_max_size` di `php.ini` |
| Video macet saat diputar di Windows | `php artisan serve` hanya melayani satu request sekaligus; gunakan Apache (XAMPP/Laragon) |
| `Namespace declaration statement has to be the very first statement` | Ada spasi atau baris kosong sebelum `<?php`. Hapus, dan simpan file sebagai UTF-8 tanpa BOM |
| Setelah mengubah route/config tidak berubah | Jalankan `php artisan optimize:clear` |
| Video tidak ditemukan (404) | Cek kolom `file_path` di tabel `videos` dan pastikan file ada di `storage/app/videos` |

---

## Lisensi

Proyek ini dibuat untuk keperluan tes dan pembelajaran.