# Panduan Deploy Website Arminareka Perdana Cirebon (Laragon & Niagahoster)

Proyek Laravel ini telah disiapkan agar berjalan lancar baik secara lokal (Laragon) maupun di **shared hosting Niagahoster** (PHP 8.2 / 8.3 + MySQL).

## Keunggulan Struktur Siap-Hosting
- Seluruh file media (logo, poster paket, foto/video galeri, dokumen SK PPIU PDF, dan upload baru dari Admin Panel) disimpan langsung di **`public/uploads/...`** tanpa bergantung pada symlink `storage:link` yang sering bermasalah di shared hosting.
- Asset CSS & JS sudah dibuild ke **`public/build/`** sehingga di server hosting tidak perlu menginstal Node.js atau menjalankan `npm run build`.
- Folder `PROJECT-WEB/` adalah arsip mentah sumber aset dan **tidak perlu ikut di-upload** ke server hosting.

---

## 1. Akun Default Admin Panel
- **URL Login Admin**: `/admin/login`
- **Email**: `admin@arminarekacirebon.id`
- **Password**: `AdminArmina2026!`

> Segera ubah password admin atau tambah akun baru di tabel `users` setelah website online.

---

## 2. Menjalankan Lokal dengan Laragon (SQLite / MySQL)
Secara default `.env` lokal menggunakan SQLite (`database/database.sqlite`) agar langsung berjalan tanpa setup database.

Jika ingin memakai **MySQL Laragon**:
1. Pastikan service MySQL di Laragon aktif dan buat database baru, misalnya `arminareka_cirebon`.
2. Ubah `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=arminareka_cirebon
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migrasi & seeder:
   ```sh
   php artisan migrate:fresh --seed
   ```
4. Buka melalui Virtual Host Laragon (`http://arminareka-cirebon.test`) atau jalankan `php artisan serve`.

---

## 3. Langkah Deploy ke Shared Hosting Niagahoster (hPanel / cPanel)

### Opsi A: Menggunakan Subdomain/Domain dengan Document Root ke `public` (Disarankan)
1. Upload seluruh folder project Laravel **kecuali** `node_modules/`, `PROJECT-WEB/`, dan `.git/` ke direktori di luar `public_html` (misal: `~/arminareka-app`).
2. Pastikan folder `vendor/` ikut ter-upload (atau jalankan `composer install --no-dev --optimize-autoloader` via SSH Niagahoster).
3. Pastikan folder `public/build/` dan `public/uploads/` ikut ter-upload lengkap.
4. Di hPanel/cPanel Niagahoster, arahkan Document Root domain ke `~/arminareka-app/public` (atau hubungkan isi folder `public/` ke `public_html/` dengan menyesuaikan `index.php`).
5. Buat database MySQL + user database di panel Niagahoster.
6. Salin `.env.example` menjadi `.env` di server, lalu sesuaikan:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u123456_arminareka
   DB_USERNAME=u123456_admin
   DB_PASSWORD=password_kuat_anda
   ```
7. Jalankan perintah berikut via SSH (atau import SQL hasil export lokal jika tidak memakai SSH):
   ```sh
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
8. Pastikan izin folder `storage/`, `bootstrap/cache/`, dan `public/uploads/` bernilai `755`.

### Catatan Upload Video di Niagahoster
Jika admin mengunggah video `.mp4` berukuran >10 MB lewat Admin Panel, pastikan konfigurasi PHP di hPanel (`PHP Options`) mengatur:
- `upload_max_filesize = 64M`
- `post_max_size = 64M`
- `max_execution_time = 120`
