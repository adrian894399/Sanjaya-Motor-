# AGENT.md — Panduan Arsitektur & Clean Code SANJAYA MOTOR

Dokumen ini menjadi acuan baku pengembangan **Sistem Informasi Showroom Motor Berbasis Web — SANJAYA MOTOR** menggunakan Laravel, Blade, Tailwind CSS, dan Vanilla JavaScript modular.

## 1. Profil Bisnis & Domain
- **Brand:** SANJAYA MOTOR — *Pusat Motor Bekas Terlengkap & Terpercaya*
- **Alamat:** Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung
- **Database Lokal:** MySQL via Laragon (`sanjaya_motor`)
- **Optimasi Hosting (Hemat Inodes):** `SESSION_DRIVER=database`, `CACHE_STORE=database`

## 2. Aturan Clean Code (Anti-Monolith)
1. **Batas Ukuran File:** Maksimal ±250 baris per file. Pecah view menjadi partial/komponen Blade, pecah logika bisnis menjadi Service, dan pecah validasi menjadi FormRequest.
2. **Master Layout Wajib:**
   - Publik: `resources/views/layouts/app.blade.php`
   - Admin: `resources/views/layouts/admin.blade.php`
   - Dokumen Cetak PDF/Print: `resources/views/pdf/faktur-transaksi.blade.php` (tanpa sidebar)
3. **Pemisahan CSS & JS:**
   - Dilarang menulis blok `<style>` atau `<script>` panjang di dalam file Blade.
   - Seluruh skrip interaktif diletakkan di `public/js/` (contoh: `credit-simulator.js`, `trade-in-calculator.js`, `sell-calculator.js`, `wa-modal.js`, `admin-sold-modal.js`).
   - Styling utama menggunakan utility Tailwind CSS v4 dengan token desain pada `resources/css/app.css`.
4. **Thin Controller:**
   - Validasi input dipisah ke `app/Http/Requests/Public/` dan `app/Http/Requests/Admin/`.
   - Kalkulasi kredit, taksiran hybrid, transaksi & penomoran faktur, serta pencatatan audit log dipisah ke `app/Services/`.

## 3. Sistem Desain & Identitas Visual
- **Canvas & Surfaces:** Background `#F8FAFC` (`bg-canvas`), Card `#FFFFFF` (`bg-surface`), Border `#E2E8F0` (`border-line`), Teks Utama `#0F172A` (`text-ink`), Teks Sekunder `#64748B` (`text-muted`).
- **Brand Primary (Deep Navy):** `#1E3A8A` (`navy`) — identitas logo perisai "SM", sidebar admin, header, aksen utama.
- **Primary CTA (Vibrant Orange-Red):** `#EA580C` (`cta`) — tombol aksi utama, highlight harga, status aktif.
- **Highlight Badge (Golden Yellow):** `#FACC15` (`gold`) dengan teks `#713F12` (`gold-ink`) — badge kecil (*KM Rendah*, *Kredit Mudah*, *Unit Pilihan*, *OWNER*).
- **Semantic Status:** `#16A34A` (`ready`) / `#25D366` (`whatsapp`), `#64748B` (`sold`).
- **Tipografi & Radius:** `Plus Jakarta Sans` (fallback `Inter`), kartu `12px`, tombol `8px`.
- **Responsivitas:** Desktop katalog 4 kolom; Mobile 2 kolom, filter horizontal scroll, sticky bottom bar WhatsApp pada Detail Unit.

## 4. Matriks Hak Akses (RBAC)
Kolom `users.role` mendukung 2 peran (`owner`, `admin`) + status aktif `users.is_active`:
- **`owner` (Super Admin):** Akses penuh seluruh modul, termasuk Kelola Akun Admin (dengan proteksi anti hapus diri sendiri) dan Daftar Admin WhatsApp (Leads Tracking).
- **`admin` (Admin Showroom):** Akses seluruh fitur operasional (Dashboard & Export PDF, Manajemen Stok CRUD + Terjual + Faktur A4, Pengajuan Masuk + Jadwal Cek Unit + Faktur Beli + Export Excel, serta Banner & Info Showroom) kecuali menu Kelola Akun Admin.

## 5. Konvensi Penomoran & Formula Bisnis
- **Tiket Pengajuan:**
  - Kredit: `KR-YYYYMMDD-XX` (tampil `#KR-...`)
  - Jual / Konsinyasi: `JM-YYYYMMDD-XX` (tampil `#JM-...`)
  - Tukar Tambah: `TT-YYYYMMDD-XX` (tampil `#TT-...`)
- **Nomor Faktur Transaksi:**
  - Penjualan: `FKT-JUAL/YYYYMM/XXXX`
  - Pembelian: `FKT-BELI/YYYYMM/XXXX`
- **Rumus Bunga Flat Kredit:**
  - `Pokok = Harga Motor - DP + Biaya Admin + Asuransi`
  - `Angsuran/bln = (Pokok + (Pokok * flat_interest_monthly * tenor_months)) / tenor_months`
  - Catatan penyimpanan: `flat_interest_monthly` disimpan sebagai desimal bulanan (misal `0.0185` = `1.85% / bulan`), sedangkan `min_dp` disimpan dalam nominal Rupiah (integer).
- **Tracking Leads WA:** Seluruh tombol WhatsApp wajib melalui `/hubungi-wa/{admin}` untuk menjalankan `increment('total_clicks')` sebelum redirect ke `https://wa.me/{phone}?text={pesan}`.
- **Export & PDF:** Gunakan `barryvdh/laravel-dompdf` untuk dokumen A4/PDF dan `App\Services\ExcelExportService` untuk export Excel `.xlsx`.

## 6. Struktur Direktori Utama
- `app/Models/` — 14 Eloquent Models dengan relasi dan query scope.
- `app/Http/Controllers/Public/` & `app/Http/Controllers/Admin/` — Controller ramping.
- `app/Http/Requests/Public/` & `app/Http/Requests/Admin/` — Validasi FormRequest.
- `app/Services/` — Logika bisnis terisolasi.
- `public/js/` — Modul Vanilla JS per fitur.
- `resources/views/` — `layouts/`, `public/`, `admin/`, `components/`, `pdf/`.
