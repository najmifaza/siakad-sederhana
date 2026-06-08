# SIAKAD Sederhana (Sistem Informasi Akademik)

Proyek ini adalah Sistem Informasi Akademik (SIAKAD) Sederhana berbasis **CodeIgniter 4**, **Bootstrap 5**, dan **MySQL**. Aplikasi ini memiliki 3 level pengguna (Role): Admin, Dosen, dan Mahasiswa.

## 📌 Prasyarat (Requirements)
Sebelum menjalankan aplikasi ini, pastikan komputer Anda sudah terinstal:
1. **XAMPP / Laragon** (PHP versi 7.4 atau lebih baru, direkomendasikan PHP 8.x).
2. **MySQL / MariaDB** (Sudah satu paket dengan XAMPP/Laragon).
3. **Composer** (Package manager untuk PHP).

---

## 🚀 Tata Cara Instalasi & Menjalankan Aplikasi

### 1. Letakkan Folder Proyek
Pastikan folder proyek ini (`siakad-sederhana`) berada di dalam direktori `htdocs` (jika menggunakan XAMPP) atau `www` (jika menggunakan Laragon).
Contoh: `C:\xampp\htdocs\siakad-sederhana`

### 2. Konfigurasi Environment (`.env`)
1. Buka folder proyek di text editor (seperti VS Code).
2. Cari file bernama `env` (tanpa titik di depannya), kemudian *rename* (ubah nama) file tersebut menjadi `.env`.
3. Buka file `.env` dan pastikan pengaturan databasenya sudah benar:
   ```env
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = db_siakad
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```

### 3. Buat Database
1. Buka XAMPP Control Panel, nyalakan module **Apache** dan **MySQL**.
2. Buka browser dan akses **[http://localhost/phpmyadmin](http://localhost/phpmyadmin)**.
3. Buat database baru dengan nama: **`db_siakad`**.

### 4. Jalankan Migrasi & Seeding Database
Buka **Terminal / Command Prompt (CMD)**, arahkan ke folder proyek (`cd C:\xampp\htdocs\siakad-sederhana`), lalu jalankan perintah berikut secara berurutan:

```bash
# 1. Menjalankan migrasi untuk membuat tabel-tabel secara otomatis
php spark migrate

# 2. Menambahkan akun Admin utama
php spark db:seed UserSeeder

# 3. Menambahkan dummy data dalam jumlah besar (Mahasiswa, Dosen, MK, KRS, Nilai)
php spark db:seed MassDataSeeder
```
*Catatan: Jika Anda hanya ingin sedikit data awal, jalankan `php spark db:seed InitialDataSeeder` alih-alih `MassDataSeeder`.*

### 5. Menjalankan Aplikasi (Local Development Server)
Setelah database selesai diisi, jalankan server bawaan CodeIgniter dengan perintah:
```bash
php spark serve
```
Aplikasi bisa diakses di browser melalui: **[http://localhost:8080](http://localhost:8080)**

---

## 🔐 Informasi Login (Akun Dummy)

Setelah melakukan *seeding* database, berikut adalah beberapa akun yang bisa Anda gunakan untuk login:

### 1. Akun ADMIN
Digunakan untuk mengelola (CRUD) data master mahasiswa, dosen, dan mata kuliah.
- **Username:** `admin`
- **Password:** `admin123`

### 2. Akun MAHASISWA
Digunakan untuk mengisi KRS dan melihat KHS (Laporan Akademik).
- **Username:** `H1D2001` *(bisa coba dari H1D2001 s/d H1D2030)*
- **Password:** Sama dengan username (contoh: `H1D2001`)

### 3. Akun DOSEN
Digunakan untuk melihat mahasiswa yang mengambil kelasnya dan melakukan input/edit nilai.
- **Username:** `00112211` *(bisa coba dari 00112211 s/d 00112220)*
- **Password:** Sama dengan username (contoh: `00112211`)

---

## 🛠️ Fitur Tersedia
- **Multi-role Login:** Keamanan akses berdasarkan role (Admin, Dosen, Mahasiswa).
- **Panel Admin:** CRUD Master Data (Mahasiswa, Dosen, Mata Kuliah). Password pengguna dibuat otomatis sama dengan NIM/NIDN saat pembuatan akun.
- **Panel Mahasiswa:** Modul Kartu Rencana Studi (KRS) untuk memilih mata kuliah & Modul Kartu Hasil Studi (KHS) untuk melihat rekap nilai dan IPK.
- **Panel Dosen:** Modul Input Nilai angka yang terkonversi otomatis menjadi predikat huruf (A, B, C, D, E).

---
*Dibuat untuk keperluan pembelajaran CodeIgniter 4.*
