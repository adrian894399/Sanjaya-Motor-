# SANJAYA MOTOR — Sistem Informasi Showroom Motor Bekas Berbasis Web

Aplikasi web manajemen dan katalog showroom motor bekas untuk **Sanjaya Motor Bandung** (*Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung*). Sistem ini menghubungkan etalase katalog online calon pembeli dengan panel manajemen stok, pengajuan pelanggan, faktur resmi A4 (PDF), serta laporan Excel (`.xlsx`) bagi pengelola showroom.

---

## 1. Latar Belakang

Showroom motor bekas konvensional sering menghadapi beberapa kendala operasional dalam pemasaran maupun pencatatan transaksi harian:

- **Keterbatasan informasi stok secara real-time**: Calon pembeli kesulitan mengetahui unit motor apa saja yang masih *ready*, kisaran kilometer, kelengkapan surat/pajak, dan simulasi cicilan tanpa harus datang langsung ke lokasi.
- **Proses pengajuan jual, tukar tambah, dan kredit yang belum terstruktur**: Prospek pelanggan sering masuk secara terpisah lewat pesan chat tanpa nomor tiket, foto kondisi unit yang lengkap, maupun pencatatan status tindak lanjut (*follow-up*).
- **Pencatatan administrasi & dokumen transaksi manual**: Pembuatan Faktur Penjualan, Faktur Pembelian, jadwal inspeksi unit, hingga rekap laporan stok dan pengajuan masih rawan kesalahan jika dilakukan secara manual.

Oleh karena itu, dibangun **Sistem Informasi Showroom Motor Berbasis Web — SANJAYA MOTOR** untuk:
1. Menyajikan etalase katalog digital yang informatif, transparan, dan responsif dengan filter pencarian multi-kriteria.
2. Menyediakan alur digital untuk **Jual Motor / Titip Jual**, **Tukar Tambah (Trade-In)**, **Simulasi & Pengajuan Kredit Multi-Leasing**, serta **Jadwal Cek Unit** lengkap dengan sistem tiket otomatis (`#JM`, `#TT`, `#KR`, `#BK`) dan integrasi langsung ke WhatsApp Admin showroom.
3. Mempermudah tim internal (**Owner** & **Admin Showroom**) mengelola stok unit, menindaklanjuti pengajuan pelanggan, mencetak **Faktur Resmi A4 (PDF)**, serta mengekspor laporan **Excel (`.xlsx`)** dan ringkasan **PDF** secara cepat dan rapi.

---

## 2. Tampilan untuk Public-nya

Portal publik dirancang dengan tampilan bersih dan modern (berbasis *Deep Navy* `#1E3A8A` & aksen *Vibrant Orange* `#EA580C`) serta responsif untuk desktop maupun perangkat mobile.

### a. Beranda (`/`)
Menampilkan *Hero Promo Slider* yang dapat dikelola langsung dari panel admin, navigasi merek populer (Honda, Yamaha, Kawasaki, Suzuki, Vespa), kategori tipe motor (Matic, Sport, Off-Road/Trail, Bebek), etalase unit pilihan, serta jaminan kepercayaan showroom (*Garansi Mesin 30 Hari* & *Dokumen 100% Asli*).

![Tampilan Beranda Sanjaya Motor](docs/screenshots/01-beranda.png)

### b. Katalog Motor Bekas (`/katalog`)
Halaman katalog dilengkapi sidebar filter interaktif (pencarian cepat, status ketersediaan Ready/Terjual, multi-merek, kategori tipe, rentang harga, tahun pembuatan, dan jarak tempuh KM), *active filter chips*, pengurutan harga/terbaru, serta estimasi DP dan cicilan per bulan pada setiap kartu unit.

![Tampilan Katalog Motor Bekas](docs/screenshots/02-katalog.png)

### c. Detail Unit Motor (`/motor/{id}`)
Menampilkan galeri multi-foto unit, spesifikasi lengkap (tahun, kilometer, kapasitas mesin, warna, plat nomor, status pajak), tombol konsultasi cepat via WhatsApp, shortcut hitung kredit & tukar tambah, serta formulir **Jadwalkan Cek Unit di Showroom** yang langsung masuk ke panel admin.

![Tampilan Detail Unit Motor](docs/screenshots/03-detail-motor.png)

### d. Jual Motor / Titip Showroom (`/jual-motor`)
Pelanggan dapat memilih skema **Cash Instan (Jual Putus)** atau **Titip Showroom (Konsinyasi)**, mengisi spesifikasi motor, dan mengunggah **3 foto wajib** (*Tampak Depan*, *Tampak Samping*, dan *Speedometer*) yang dilengkapi fitur *live preview*, tombol **Ganti Foto**, dan **Hapus** sebelum mengirim pengajuan untuk mendapatkan tiket `#JM-...`.

![Tampilan Jual Motor](docs/screenshots/04-jual-motor.png)

### e. Tukar Tambah / Trade-In (`/tukar-tambah`)
Memungkinkan pelanggan menginput data motor lama, memilih opsi pelunasan selisih (*Bayar Tunai Selisih* atau *Konversi DP Kredit*), mengunggah 3 foto motor lama, serta memilih unit incaran melalui **Pop-up Katalog Unit Bergambar** lengkap dengan pencarian dan filter merek.

![Tampilan Halaman Tukar Tambah](docs/screenshots/05-tukar-tambah.png)

**Pop-up Pilihan Unit Ready Incaran (disertai foto & filter merek):**

![Pop-up Pilihan Motor Incaran Tukar Tambah](docs/screenshots/05b-tukar-tambah-modal.png)

### f. Info & Simulasi Kredit Multi-Leasing (`/info-kredit`)
Dilengkapi kalkulator simulasi bunga flat transparan untuk membandingkan langsung angsuran dari 4 mitra leasing resmi (**FIFGROUP**, **ADIRA Finance**, **WOM Finance**, **OTO Finance**), formulir pengajuan kredit instan bertiket `#KR-...`, serta **4 kartu informasi mitra leasing** yang ketika diklik memunculkan pop-up detail kelebihan, syarat dokumen, dan tabel tenor masing-masing leasing.

![Tampilan Info Kredit & Simulasi Multi-Leasing](docs/screenshots/06-info-kredit.png)

---

## 3. Cara Penggunaan Aplikasi

### A. Instalasi & Menjalankan Secara Lokal

#### Prasyarat
- **PHP >= 8.3** (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `gd`, `dom`, `xml`)
- **Composer**
- **Node.js >= 18 & NPM**
- **MySQL 8 / MariaDB** (misalnya via Laragon atau XAMPP)

#### Langkah Instalasi
```bash
# 1. Clone repository
git clone https://github.com/adrian894399/Sanjaya-Motor-.git
cd Sanjaya-Motor-

# 2. Install dependensi PHP & frontend
composer install
npm install

# 3. Salin file konfigurasi environment & generate APP_KEY
cp .env.example .env
php artisan key:generate
```

4. Buat database MySQL baru bernama `sanjaya_motor`, lalu sesuaikan kredensial di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sanjaya_motor
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi, seeder data awal, storage symlink, dan build aset frontend:
```bash
php artisan migrate --seed
php artisan storage:link
npm run build
```

6. Jalankan server pengembangan lokal:
```bash
php artisan serve
```
Buka aplikasi di browser pada alamat **`http://127.0.0.1:8000`**.

---

### B. Panduan Penggunaan untuk Pengunjung (Public)

1. **Mencari & Melihat Motor**: Buka menu **Katalog Motor** (`/katalog`), gunakan filter merek, kategori, rentang harga, tahun, atau kilometer, lalu klik **Detail Unit** pada motor pilihan.
2. **Menjadwalkan Cek Unit**: Di halaman detail motor, klik **Jadwalkan Cek Unit di Showroom**, pilih tanggal dan sesi kunjungan, lalu kirim. Jadwal otomatis tercatat di panel admin.
3. **Menghubungi Sales via WhatsApp**: Klik tombol **Chat WA** di kanan atas atau tombol WA di halaman detail untuk memilih divisi Admin/Sales showroom aktif yang siap melayani.
4. **Menjual Motor**: Buka menu **Jual Motor** (`/jual-motor`), pilih skema *Cash Instan* atau *Titip Showroom*, lengkapi data motor & kontak, unggah **3 foto wajib** (bisa dilihat preview/diganti jika salah), lalu kirim untuk memperoleh nomor tiket `#JM-...`.
5. **Tukar Tambah**: Buka menu **Tukar Tambah** (`/tukar-tambah`), isi data motor lama, klik **Buka Pilihan Motor** untuk memilih unit ready incaran melalui pop-up bergambar, unggah 3 foto motor lama, lalu kirim untuk mendapatkan tiket `#TT-...`.
6. **Simulasi & Pengajuan Kredit**: Buka menu **Info Kredit** (`/info-kredit`), pilih motor, atur uang muka (DP) dan tenor untuk membandingkan 4 leasing secara real-time, klik salah satu kartu leasing di bagian bawah untuk membaca kelebihan & persyaratannya, atau kirim pengajuan kredit instan untuk mendapat tiket `#KR-...`.

---

### C. Panduan Penggunaan untuk Owner & Admin Showroom

Akses portal internal melalui **`http://127.0.0.1:8000/admin/login`**.

#### Akun Default Hasil Seeder
| Peran | Email | Kata Sandi | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Owner (Super Admin)** | `owner@sanjayamotor.id` | `password123` | Akses penuh semua modul termasuk **Kelola Akun Admin** & **Daftar Admin WhatsApp**. |
| **Admin Showroom** | `admin@sanjayamotor.id` | `password123` | Akses semua fitur operasional (Dashboard & PDF, Manajemen Stok & Faktur A4, Pengajuan & Excel, Banner & Showroom) **kecuali** Kelola Akun Admin. |

#### Alur Kerja di Panel Admin
1. **Dashboard (`/admin/dashboard`)**: Memantau ringkasan KPI (unit ready, estimasi nilai stok, pengajuan & jadwal menunggu, unit terjual bulan ini), aktivitas terbaru, serta tombol **Export Ringkasan PDF**.
2. **Manajemen Stok Motor (`/admin/stok`)**: Menambah/mengedit data motor & legalitas (plat, nomor rangka, nomor mesin, pajak), mengunggah multi-foto dengan preview/hapus, menandai unit **Terjual** sekaligus menerbitkan **Faktur Penjualan A4 (PDF)**, serta **Export Data Stok (Excel `.xlsx`)**.
3. **Pengajuan Masuk & Jadwal (`/admin/pengajuan`)**: Mengelola tab *Jual/Titip Motor*, *Tukar Tambah*, *Kredit*, dan *Jadwal Cek Unit*; melihat **Foto Upload Pelanggan** lewat pop-up preview, memperbarui status proses, *Follow Up WA*, menerbitkan **Faktur Pembelian A4 (PDF)**, serta **Export Excel (`.xlsx`)**.
4. **Banner & Info Showroom (`/admin/showroom`)**: Mengunggah/mengaktifkan/menonaktifkan banner promo slider beranda (dengan preview gambar sebelum unggah) dan memperbarui informasi alamat, hotline, email, serta jam operasional showroom.
5. **Kelola Akun Admin — Khusus Owner (`/admin/akun`)**: Menambah, mengedit, menonaktifkan, atau mereset sandi akun **Owner** & **Admin Showroom**, serta mengelola **Daftar Admin WhatsApp (Leads Tracking)** yang tampil di pop-up chat pembeli.

---

## 4. Tech Stack yang Digunakan

| Kategori | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | **Laravel 13** (`laravel/framework ^13.17`) | Arsitektur MVC, Eloquent ORM, Form Request Validation, Middleware RBAC (`owner` & `admin`), Service Layer. |
| **Bahasa Backend** | **PHP 8.3+** | Tipe data ketat, enum/konstanta model, dan generator native. |
| **Database** | **MySQL 8** *(SQLite untuk testing)* | Relasi tabel `users`, `motorcycles`, `motorcycle_photos`, `submissions`, `inspection_bookings`, `transactions`, `leasings`, `leasing_tenors`, `banners`, `whatsapp_admins`, `showroom_settings`. |
| **Frontend Template & Styling** | **Blade Template** + **Tailwind CSS v4** (`@tailwindcss/vite ^4.0`) | Antarmuka responsif, tipografi *Plus Jakarta Sans* & *Inter*, komponen modular parsial. |
| **Build Tool** | **Vite 8** (`vite ^8.0`, `laravel-vite-plugin ^3.1`) | Bundling aset CSS & JS cepat untuk development dan production. |
| **Interaktivitas Client** | **Vanilla JavaScript (ES6+)** | Modul terpisah di `public/js/` untuk kalkulator kredit multi-leasing, pop-up detail leasing, pop-up katalog tukar tambah, live preview & ganti/hapus upload foto, serta modal admin. |
| **Dokumen PDF** | **DomPDF** (`barryvdh/laravel-dompdf ^3.1`) | Cetak & unduh Faktur Penjualan A4, Faktur Pembelian A4 (dengan konversi nominal *Terbilang* Rupiah), dan Ringkasan Dashboard PDF. |
| **Export Excel (`.xlsx`)** | **Pure-PHP OOXML Generator** (`ExcelExportService`) | Menghasilkan file Microsoft Excel `.xlsx` asli ber-styling rapi (header navy, border, zebra striping, format `Rp #,##0`, kolom teks aman untuk nomor WA/plat) tanpa ketergantungan ekstensi `php_zip`. |
| **Pengujian Otomatis** | **PHPUnit 12** (`phpunit/phpunit ^12.5`) | Feature tests menyeluruh mencakup portal publik, validasi upload foto, RBAC 2-role, Faktur PDF, dan validasi struktur XML workbook `.xlsx`. |
| **Desain UI/UX** | **Figma** | Acuan desain sistem dan tata letak portal publik & panel admin Sanjaya Motor. |

---

### Menjalankan Pengujian Otomatis
```bash
php artisan test
```
