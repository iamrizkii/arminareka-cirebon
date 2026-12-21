# Brief & Spesifikasi Proyek Website
**Tour & Travel Arminareka Perdana Cirebon**

Dokumen ini berisi seluruh hasil analisis web referensi, inventarisasi data/aset di `PROJECT-WEB`, serta seluruh keputusan dan instruksi dari pemilik proyek agar dapat langsung dieksekusi di workspace `C:\laragon\www\arminareka-cirebon`.

---

## 1. Ringkasan Permintaan & Stack Teknologi
- **Nama Perusahaan**: Tour & Travel Arminareka Perdana Cirebon (Cab 008 / Team Arrahman Cirebon)
- **Lokasi Project**: `C:\laragon\www\arminareka-cirebon` (aset asli saat ini berada di subfolder `PROJECT-WEB`)
- **Framework**: **Laravel** (target deploy ke shared hosting **Niagahoster**)
- **Environment Lokal yang Tersedia**: Laragon (`C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe`, `C:\laragon\bin\composer\composer.bat`, MySQL, Node.js `v24.19.0`)
- **Admin Panel**: **YA, buatkan Admin Panel CRUD lengkap** untuk mempermudah pengelolaan konten (Paket Umroh/Haji, Galeri Foto & Video, Testimoni/Review, Legalitas, dan Pengaturan Situs seperti kontak, alamat, link Google Maps, dan media sosial).

---

## 2. Identitas, Kontak & Media Sosial Resmi
- **Pemilik / PIC**: Herlinah, S.Sos
- **Nomor WhatsApp Utama**: `0853-2051-5551` (`https://wa.me/6285320515551`)
- **Alamat Kantor**: Jln. Pangeran Kejaksan, Gg. Melati 2, RT.04 RW.04, Kel. Sumber, Kec. Sumber, Kab. Cirebon, Kode Pos 45611
- **Google Maps Sementara**:
  - URL: `https://www.google.com/maps/place/6%C2%B045'52.2%22S+108%C2%B029'08.5%22E/@-6.7644884,108.4831247,17z/data=!3m1!4b1!4m4!3m3!8m2!3d-6.7644884!4d108.4856996`
  - Koordinat saat ini: `-6.7644884, 108.4856996`
  - *Catatan*: Titik saat ini belum pas (kena rumah No. 4, seharusnya rumah No. 5), namun perbaikan titik ditunda belakangan. Buat field link & koordinat Google Maps bisa diedit mudah melalui **Admin Panel → Pengaturan Situs**.
- **Media Sosial**:
  - **Instagram**: `https://www.instagram.com/herlinahmunadi?utm_source=ig_web_button_share_sheet&lqvp=ZDNlZDc0MzIxNw==`
  - **Facebook**: `https://www.facebook.com/share/1J8jpqWi1T/?mibextid=wwXIfr`
  - **TikTok**: `https://www.tiktok.com/@herlinahmunadi?_r=1&_t=ZS-9C1VPsmVBSC`
- **Logo**: `PROJECT-WEB/logo armi.png` (logo *"Arminareka – Antara Anda dan Baitullah"* berwarna biru tua `#172F73`/navy dan aksen atap emas).

---

## 3. Arsitektur & Fitur Referensi (`https://travel.dagowisata.com/`)
Halaman depan mengadopsi desain & fitur **One-Page Landing Page** dari `travel.dagowisata.com` (konversi WhatsApp cepat + tampilan modern/islami elegan):

1. **Navigasi Mengambang (*Floating One-Page Scroll Navigation*)** + Navbar responsif:
   - Link section: `#beranda` (Beranda), `#paket` (Paket), `#legal` (Legalitas), `#galeri` (Galeri), `#review` (Review), `#kontak` (Kontak).
2. **Hero Section (`#beranda`)**:
   - Logo Arminareka Perdana Cirebon + badge pengalaman (*"Berpengalaman Lebih dari 36 Tahun (Sejak 1990)"*).
   - Judul dua warna (*Dual Color Heading*), sub-teks keunggulan (3 Pilihan Paket: Muzdalifah, Mina & Arafah; Hotel Ring 1 dekat masjid; Makan Fullboard; Maskapai Direct Saudi; All In tanpa tambahan biaya).
   - 2 CTA utama: **Konsultasi via WhatsApp** & **Cek Paket Umroh**.
   - 3 Icon Box highlight: **Izin Resmi Kemenag**, **Pasti Berangkat (5 Pasti Umroh)**, **Pembimbing Berpengalaman**.
3. **Katalog Paket (`#paket`)**:
   - Grid 3 kolom (desktop), 2 kolom (tablet), 1 kolom (mobile) — gaya kartu seperti `dwi-lp-card` di referensi.
   - Isi tiap kartu:
     - **Poster Paket** (bisa diklik untuk zoom/lightbox).
     - **Judul Paket**.
     - **Tombol/Badge "Cek Jadwal Keberangkatan"** → **ATURAN KHUSUS PEMILIK**: langsung mengarahkan/membuka link **WhatsApp pemilik (`0853-2051-5551`)** dengan pesan otomatis menanyakan jadwal paket tersebut (atau pop-up ringkas yang tombol utamanya langsung ke WA pemilik).
     - **Info Ikonik**: Durasi, Hotel Makkah, Hotel Madinah, Maskapai, Harga Mulai (Quad/Triple/Double bila ada).
     - **ATURAN KHUSUS PEMILIK**: **Semua poster tetap dipasang, namun di deskripsi teks kartu JANGAN mencantumkan tanggal keberangkatan**.
     - Tombol CTA **"Konsultasi Gratis"** langsung ke WhatsApp pemilik (`0853-2051-5551`).
4. **Legalitas Perusahaan (`#legal`)**:
   - Judul: *"Penyelenggara Umroh & Haji Khusus Berizin Resmi"*.
   - Data dari `PROJECT-WEB/SK PPIU ARMINA 2021.pdf`:
     - **PT. Arminareka Perdana** — Keputusan Menteri Agama RI **Nomor U.511 Tahun 2021** (ditetapkan 08 November 2021) sebagai Penyelenggara Perjalanan Ibadah Umrah (PPIU).
     - Direktur Utama: Ir. Hj. Darnely Guril Darmi, M.Sc.
     - Alamat Pusat: Gedung Menara Salemba Lt. 5, Jl. Salemba Raya No. 5, Senen, Jakarta Pusat (`021-8651704`, `sekretariat@arminarekaperdana.com`, `www.arminarekaperdana.com`).
     - Badge pendukung dari materi poster: **5 Pasti Umroh** (Pasti Travelnya, Jadwalnya, Terbangnya, Hotelnya, Visanya), **Berpengalaman Sejak 1990 (36+ Tahun)**, **Tidak Pernah Gagal Memberangkatkan Jamaah**.
   - Dapat menampilkan preview/unduh SK PPIU (atau verifikasi).
5. **Dokumentasi / Galeri (`#galeri`)**:
   - Grid foto dokumentasi jamaah (klik buka **Lightbox** layar penuh) + pemutar **Video Dokumentasi** (thumbnail dengan tombol Play beranimasi ripple yang membuka modal video player HTML5 `.mp4`).
6. **Review & Testimoni + Banner CTA (`#review`)**:
   - Kartu testimoni jamaah (dikelola via Admin Panel CRUD) + banner CTA penutup *"Siap Berangkat Menuju Baitullah Bersama Arminareka Perdana Cirebon?"* dengan tombol **Konsultasi Gratis lewat WhatsApp**.
7. **Footer & Kontak (`#kontak`)**:
   - Logo, deskripsi profil perusahaan, alamat kantor Cirebon, tombol/embed Google Maps (sementara pakai titik yang diberikan, mudah diubah di Admin Panel), telepon/WA (`0853-2051-5551`), link IG/FB/TikTok, serta keterangan resmi cabang.
8. **Admin Panel CRUD (`/admin`)**:
   - Autentikasi login admin (seeded default admin user).
   - Dashboard ringkasan jumlah paket, galeri, testimoni.
   - CRUD **Paket** (upload poster, judul, kategori/tipe seperti Umroh Reguler / Umroh Plus / Ramadhan / Haji Plus / Tabungan & Promo, durasi, hotel Makkah, hotel Madinah, maskapai, harga mulai, harga Quad/Triple/Double, deskripsi fasilitas tanpa tanggal, status aktif/urutan).
   - CRUD **Galeri** (foto & video `.mp4`, judul/caption, status tampil).
   - CRUD **Testimoni / Review** (nama jamaah, rombongan/program, rating bintang, isi ulasan).
   - CRUD **Legalitas** (judul, nomor/tahun, deskripsi, file/ikon).
   - **Pengaturan Situs** (nama travel, headline hero, nomor WA, alamat, link/koordinat Google Maps, link IG/FB/TikTok, logo).

---

## 4. Data Paket yang Diekstrak dari Poster di `PROJECT-WEB`
*(Ingat aturan: poster dipasang semua, deskripsi teks di web TIDAK mencantumkan tanggal keberangkatan!)*

1. **Umroh Milad Arminareka (Arofa B, Mina, Muzdalifah)** — `WhatsApp Image 2026-12-02 at 14.19.13.jpeg`
   - Maskapai: Lion Air (Tanpa Transit), Start-end Jakarta
   - Arofa B (Movenpick / Dallah Taiba): Quad 42 Jt | Triple 43,9 Jt | Double 47,5 Jt
   - Mina (Mekah Tower / Nozol Inn): Quad 39,8 Jt | Triple 41,9 Jt | Double 46,3 Jt
   - Muzdalifah (Prestige / Deyar Al Eiman): Quad 36,8 Jt | Triple 38,2 Jt | Double 41,5 Jt
2. **Umroh Awal Tahun — Paket Muzdalifah (12 Hari)** — `WhatsApp Image 2026-12-02 at 14.22.17.jpeg` *(duplikat: `14.23.46.jpeg`)*
   - Maskapai: Lion Air | Hotel Madinah: Kingsgate / Golden Tulip / setaraf | Hotel Mekkah: Maysan Al Mashaer / Ajyad Makarem / Prestige Al Mashaer / setaraf
   - Harga: Quad Rp 40.500.000 | Triple Rp 42.600.000 | Double Rp 47.200.000
3. **Umroh Awal Ramadhan — Paket Muzdalifah** — `WhatsApp Image 2026-12-02 at 14.22.53.jpeg`
   - Maskapai: Garuda Indonesia (Direct Jakarta – Madinah) | Hotel Madinah: Astoneas | Hotel Mekkah: Arrayana
   - Harga: Ber-4 Rp 40,5 Jt | Ber-3 Rp 42,25 Jt | Ber-2 Rp 45,9 Jt
4. **Umroh Mix Ramadhan** — `WhatsApp Image 2026-12-02 at 14.24.36.jpeg` *(duplikat: `14.29.16 (1).jpeg`)*
   - Maskapai: Garuda Indonesia (Landing Madinah) | Hotel Mekkah: Makkah Tower / Safwa setaraf | Hotel Madinah: Grand Plaza / Front Taibah / Nozol Inn
   - Harga: Ber-4 Rp 44.300.000 | Ber-3 Rp 46.000.000 | Ber-2 Rp 49.400.000
5. **Umroh Tengah Ramadhan (9 Hari)** — `WhatsApp Image 2026-12-02 at 14.25.31.jpeg`
   - Maskapai: Garuda Indonesia (Jakarta – Jeddah) | Hotel Madinah: Astoneast | Hotel Mekkah: Arayyana
   - Harga: Quad Rp 40.300.000 | Triple Rp 42.300.000 | Double Rp 46.400.000
6. **Umroh Syawal (9 Hari)** — `WhatsApp Image 2026-12-02 at 14.25.31 (1).jpeg`
   - Rute: Jakarta – Jeddah (9 Hari) | Hotel Madinah: Golden Tulip / setaraf | Hotel Mekkah: Arayyana / setaraf
   - Harga: Quad Rp 36.800.000 | Triple Rp 38.200.000 | Double Rp 41.500.000
7. **Umroh 12 Hari Paket Mina (Umroh Serasa Haji / Muhasabah Padang Arafah)** — `WhatsApp Image 2026-12-02 at 14.27.11.jpeg`
   - Maskapai: Garuda Indonesia (Mekkah Awal) | Hotel Mekkah: Safwah Tower / Mekkah Tower / setaraf | Hotel Madinah: Nozol / Badr Al Maqam / setaraf
   - Harga: Ber-4 Rp 45.400.000 | Ber-3 Rp 48.500.000 | Ber-2 Rp 55.000.000 (DP Booking Seat 15 Jt)
8. **Umroh Plus Turkiye 12D Premium Private Tour** — `WhatsApp Image 2026-12-02 at 14.29.15.jpeg`
   - Maskapai: Turkish Airlines (Start Jakarta) + Free Kereta Cepat Madinah–Makkah | Madinah 3N (Maden/setaraf), Mekkah 4N (Marwa Royan/setaraf), Istanbul 3N (setaraf)
   - Harga: Quad Rp 58,70 Jt | Triple Rp 61,20 Jt | Double Rp 65,54 Jt (DP Booking Seat 15 Jt)
9. **Umroh Ramadhan Lailatul Qodar (16 Hari)** — `WhatsApp Image 2026-12-02 at 14.29.16.jpeg`
   - Maskapai: Garuda Indonesia | Hotel Madinah: Golden Tulip | Hotel Mekkah: Aryana
   - Harga: Quad Rp 65.400.000 | Triple & Double: *Price by Request*
10. **Umroh Pergantian Tahun / Isra' Mi'raj — Paket Muzdalifah (9 Hari)** — `WhatsApp Image 2026-12-02 at 14.30.58.jpeg`
    - Maskapai: Lion Air (Jakarta – Jeddah, Makkah Awal) | Hotel Mekkah: Ajyad Makareem / setaraf | Hotel Madinah: Golden Tulip / setaraf
    - Harga: Ber-4 Rp 38.500.000 | Ber-3 Rp 40.800.000 | Ber-2 Rp 45.400.000
11. **Umroh Plus Turkey (Saudia Airlines)** — `WhatsApp Image 2026-12-02 at 15.18.59.jpeg`
    - Maskapai: Saudia Airlines | Hotel: Istanbul (Pulman/setaraf), Bursa (Hilton/setaraf), Mekkah (Mekkah Tower/Safwa setaraf), Madinah (Badr Al Maqam/Taiba Front setaraf)
    - Harga: Quad Rp 57 Jt | Triple Rp 59,5 Jt | Double Rp 63,75 Jt
12. **Paket Umroh Ramadhan (Tabel Lengkap CGK & SUB)** — `WhatsApp Image 2026-12-02 at 15.22.13.jpeg`
    - Maskapai: Lion Air | Embarkasi Jakarta (CGK, 9D & 12D) & Surabaya (SUB, 12D, 13D & 16D) | Paket Mina & Muzdalifah: mulai Rp 39.000.000 s.d. Rp 70.700.000
13. **Info Program & Promo Pendukung**:
    - **DP Umroh Rp 3,5 Juta & Haji Plus Rp 5 Juta** (`10.33.42.jpeg`, `10.33.43.jpeg`, `10.33.43 (1).jpeg`, `10.33.44.jpeg`): Voucher DP tanpa masa hangus, pelunasan cash atau nabung tanpa batas minimal.
    - **Promo Diskon Haji Plus \$200** (`15.21.19.jpeg`).
    - **Harga Paket Anak Periode 1448 H** (`15.17.15.jpeg`): Infant (0–23 bulan) Rp 23.500.000; Anak (2–6 tahun) Diskon 10% (di luar DP 3,5 Jt).
    - **Koper & Perlengkapan Jamaah Umroh** (`20.08.58.jpeg`): Koper bagasi, koper kabin, kain ihram/mukena, sabuk, kain batik, sajadah, tas, buku panduan.

---

## 5. Catatan Aset Foto & Video di `PROJECT-WEB`
- **File duplikat yang sebaiknya tidak dimasukkan dua kali**:
  - `WhatsApp Image 2026-12-02 at 14.23.46.jpeg` = identik MD5 dengan `14.22.17.jpeg`
  - `WhatsApp Image 2026-12-02 at 14.29.16 (1).jpeg` = identik MD5 dengan `14.24.36.jpeg`
- **Foto screenshot HP dengan bingkai UI** (sebaiknya di-skip atau di-crop jika dipakai): `10.33.57.jpeg`, `10.33.57 (1).jpeg`.
- **Foto dokumentasi bersih terbaik untuk Galeri**: `10.33.44 (1).jpeg`, `10.33.47.jpeg`, `10.33.47 (2).jpeg`, `10.33.48.jpeg`, `10.33.49.jpeg`, `10.33.50.jpeg`, `10.33.51.jpeg`, `10.33.53.jpeg`, `10.33.53 (1).jpeg`, `10.33.53 (2).jpeg`, `10.33.54.jpeg`, `10.33.54 (1).jpeg`, `10.33.55.jpeg`, `10.33.56.jpeg`, `10.33.58.jpeg`, `10.33.59.jpeg`, `10.34.00.jpeg`, `20.20.49.jpeg`, dll.
- **Video `.mp4` (30 file tersedia, pilih beberapa yang paling representatif & ukurannya ringan untuk web, misal durasi 12–48 detik / 2–10 MB)**:
  - Contoh kandidat ringan & pas untuk web: `10.33.43.mp4` (40s, 2.1 MB), `10.34.40.mp4` (26s, 5.0 MB), `10.34.42 (1).mp4` (24s, 8.6 MB), `10.34.43.mp4` (33s, 8.4 MB), `10.37.15.mp4` (30s, 4.7 MB), `10.37.18.mp4` (39s, 10.0 MB), `10.37.19.mp4` (43s, 8.8 MB), `15.22.52.mp4` (1m15s, 4.3 MB), `15.28.29.mp4` (53s, 8.2 MB), `15.31.14.mp4` (1m05s, 7.0 MB).

---

## 6. Checklist Kesiapan Deploy ke Niagahoster
- Gunakan `.env.example` yang jelas & panduan singkat deploy Niagahoster (`README_DEPLOY.md`) mencakup konfigurasi database MySQL, struktur `public/` / symlink atau penyimpanan media langsung di `public/uploads/...` (karena di beberapa shared hosting symlink `php artisan storage:link` kadang bermasalah—menyimpan upload ke `public/uploads/` jauh lebih aman dan anti error di Niagahoster!).
- Hindari dependensi berat saat runtime agar berjalan lancar di PHP 8.2/8.3 shared hosting Niagahoster (build Vite asset siap di `public/build/` sebelum di-upload).
