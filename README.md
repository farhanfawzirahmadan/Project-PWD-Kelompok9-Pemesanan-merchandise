# Sistem Pemesanan Merchandise (MerchStore)

Aplikasi web berbasis PHP Native dan MySQL untuk mengelola data master merchandise serta mencatat transaksi pemesanan multi-item.

## Identitas Kelompok
- **Mata Kuliah:** Pemrograman Web Dasar (D3 Teknik Informatika - Politeknik Negeri Cilacap)
- **Dosen Pengampu:** Kukuh Muhammad, M.T.
- **Anggota Kelompok:**
  1. **[Farhan Fawzi Rahmadan]** (NIM: `[250202074]`) — Ketua
  2. **[Aisha Rahmawati]** (NIM: `[250102066]`) — Anggota
  3. **[Giat Johan Nasrulloh]** (NIM: `[250102078]`) — Anggota

## Pembagian Tugas (Per Fitur)
1. **Anggota 1 (Ketua / PM) — Fitur Autentikasi & Akses Pengguna:**
   - Form & proses login (`login.php`, `proses_login.php`) dengan `password_verify()` dan `session_regenerate_id(true)`.
   - Proteksi halaman (`auth.php`) dan proses logout via POST (`logout.php`).
   - Koordinasi repository GitHub, Pull Request, dan dokumentasi.
2. **Anggota 2 — Fitur Data Master Merchandise (CRUD):**
   - Perancangan database & relasi foreign key (`database/db_merchandise.sql`) serta koneksi (`koneksi.php`).
   - Tambah, tampil, cari, edit, dan hapus data merchandise (`merchandise.php`, `tambah_merchandise.php`, `proses_tambah_merchandise.php`, `edit_merchandise.php`, `proses_edit_merchandise.php`, `hapus_merchandise.php`).
3. **Anggota 3 — Fitur Transaksi Multi-Item, Riwayat & Detail (`JOIN`):**
   - Form pemesanan multi-item dengan kalkulasi subtotal/total otomatis & validasi JavaScript (`transaksi_baru.php`, `proses_transaksi.php`, `assets/js/validasi.js`).
   - Riwayat transaksi dengan filter tanggal dan halaman detail transaksi menggunakan `JOIN` (`riwayat.php`, `detail_transaksi.php`), serta styling (`assets/css/style.css`).

## Daftar Fitur Utama
- Login & Logout berbasis PHP Session (`auth.php`).
- Dashboard ringkasan stok, jumlah transaksi, dan pemasukan.
- CRUD Data Master Merchandise lengkap dengan pencarian dan validasi.
- Transaksi Pemesanan Multi-Item (hitung subtotal & total otomatis, pengurangan stok otomatis).
- Riwayat Transaksi (filter tanggal) dan Detail Transaksi / Cetak Struk (`JOIN`).

## Cara Instalasi
1. Salin folder proyek ke direktori web server (`C:\laragon\www\` atau `C:\xampp\htdocs\`).
2. Jalankan Apache dan MySQL melalui Laragon/XAMPP.
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database/db_merchandise.sql`.
4. Sesuaikan konfigurasi database pada `koneksi.php` jika diperlukan.
5. Akses aplikasi melalui browser: `http://localhost/pwd-kelompok-merchandise/login.php`.
6. Login menggunakan akun default:
   - **Username:** `admin`
   - **Password:** `admin123`
