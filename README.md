# PANTAS — Sistem Transparansi Kas, Audit Nota & Pemerataan Bedah Rumah

**PANTAS** adalah aplikasi berbasis web yang dibangun menggunakan **Laravel** dan **MySQL/MariaDB** untuk mendukung pengelolaan keuangan, audit Rencana Anggaran Biaya (RAB), deteksi pecah nota (*split-receipt audit*), serta pemetaan pemerataan bantuan program bedah rumah warga tingkat RT/RW.

---

## Daftar Isi

1. [Prasyarat Sistem](#1-prasyarat-sistem)
2. [Struktur Modul Utama](#2-struktur-modul-utama)
3. [Langkah Instalasi dari Awal](#3-langkah-instalasi-dari-awal)
   - [Tahap 1: Unduh atau Clone Proyek](#tahap-1-unduh-atau-clone-proyek)
   - [Tahap 2: Instalasi Dependensi PHP](#tahap-2-instalasi-dependensi-php)
   - [Tahap 3: Konfigurasi Environment (.env)](#tahap-3-konfigurasi-environment-env)
   - [Tahap 4: Setup Database MySQL/MariaDB](#tahap-4-setup-database-mysqlmariadb)
   - [Tahap 5: Menjalankan Server Aplikasi](#tahap-5-menjalankan-server-aplikasi)
4. [Daftar Endpoint & Fitur Dashboard](#4-daftar-endpoint--fitur-dashboard)
5. [Pemecahan Masalah (Troubleshooting)](#5-pemecahan-masalah-troubleshooting)

---

## 1. Prasyarat Sistem

Pastikan perangkat lunak berikut sudah terpasang pada komputer sebelum memulai instalasi:

- **PHP** versi 8.2 atau lebih baru (disarankan PHP 8.3 / 8.5) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, dan `tokenizer`.
- **Composer** versi 2.x untuk manajemen paket Laravel.
- **MySQL** versi 8.0+ atau **MariaDB** versi 10.6+ (dapat menggunakan XAMPP, Laragon, Herd, atau Homebrew MySQL).
- **Git** (opsional, jika mengunduh proyek melalui repositori).

---

## 2. Struktur Modul Utama

Proyek ini terhubung langsung ke skema database relasional **`db_pantas`** (11 tabel ternormalisasi 3NF dan 8 *database view* analitik) tanpa bergantung pada tabel migrasi bawaan untuk data transaksionalnya:

- **Controller Utama:** `app/Http/Controllers/KeuanganController.php`
- **Tampilan Antarmuka:** `resources/views/pantas/keuangan.blade.php`
- **Definisi Route:** `routes/web.php` (grup prefix `/keuangan`)
- **Skrip Database:** `database/skrip_database_pantas.sql` (atau file skrip SQL yang disertakan dalam proyek)

---

## 3. Langkah Instalasi dari Awal

### Tahap 1: Unduh atau Clone Proyek

Buka terminal atau Command Prompt, lalu masuk ke direktori kerja dan unduh repositori proyek:

```bash
git clone <url-repositori-pantas>
cd pantas
```

Jika proyek didapatkan dalam bentuk arsip `.zip`, ekstrak folder proyek lalu buka terminal di dalam direktori utama `pantas`.

### Tahap 2: Instalasi Dependensi PHP

Jalankan perintah Composer untuk mengunduh seluruh paket inti Laravel ke dalam folder `vendor/`:

```bash
composer install
```

### Tahap 3: Konfigurasi Environment (.env)

1. Salin file template konfigurasi `.env.example` menjadi `.env`:

   ```bash
   cp .env.example .env
   ```
   *(Untuk pengguna Windows Command Prompt, gunakan perintah `copy .env.example .env`)*

2. Hasilkan *application key* Laravel secara otomatis:

   ```bash
   php artisan key:generate
   ```

3. Buka file `.env` menggunakan editor teks, lalu sesuaikan pengaturan **database**, **session**, dan **cache** agar menggunakan driver `file` dan mengarah ke `db_pantas`:

   ```env
   APP_NAME=PANTAS
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_pantas
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   *(Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan kredensial MySQL/MariaDB lokal masing-masing).*

### Tahap 4: Setup Database MySQL/MariaDB

Pastikan layanan server MySQL atau MariaDB sudah berjalan, kemudian buat dan impor skrip database `db_pantas`:

1. Masuk ke klien terminal MySQL:

   ```bash
   mysql -u root -p
   ```

2. Buat database `db_pantas` dan jalankan skrip SQL (sesuaikan path lokasi file SQL):

   ```sql
   CREATE DATABASE IF NOT EXISTS db_pantas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE db_pantas;
   SOURCE database/skrip_database_pantas.sql;
   ```

3. Pastikan seluruh **11 tabel** dan **8 view** berhasil terbentuk dengan memeriksa:

   ```sql
   SHOW FULL TABLES;
   EXIT;
   ```
   *(Alternatif: Skrip SQL juga dapat diimpor melalui antarmuka phpMyAdmin, DBeaver, atau TablePlus ke dalam database `db_pantas`).*

### Tahap 5: Menjalankan Server Aplikasi

Bersihkan cache konfigurasi Laravel untuk memastikan pengaturan `.env` terbaru terbaca, lalu jalankan server pengembangan lokal:

```bash
php artisan config:clear
php artisan cache:clear
php artisan serve
```

Setelah server aktif, buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000/keuangan
```

---

## 4. Daftar Endpoint & Fitur Dashboard

| Method | Endpoint | Fungsi Utama |
| :--- | :--- | :--- |
| `GET` | `/keuangan` | Menampilkan dashboard utama, grafik arus kas, progres proyek, pusat notifikasi temuan audit, dan 8 laporan *database view*. |
| `POST` | `/keuangan/rab` | Menyimpan item kebutuhan material baru ke dalam tabel `item_kebutuhan_rab`. |
| `POST` | `/keuangan/nota` | Mencatat transaksi nota belanja material toko mitra ke dalam tabel `nota_belanja` dan `detail_nota_belanja`. |

### Cakupan Laporan Analitik (Database Views)

1. **Rekapitulasi Keuangan Global RW** (`view_rekap_keuangan_global_rw`): Ringkasan kas tunai masuk, donasi non-tunai, belanja material, santunan bansos, dan saldo bersih RW.
2. **Laporan Kas Transparan Proyek** (`view_laporan_kas_transparan`): Rincian pemasukan donasi dan pengeluaran material pada setiap proyek bedah rumah.
3. **Rincian Nota & Mitra Toko** (`view_rincian_nota_dan_mitra_toko`): Daftar transaksi pembelian material beserta toko penyedia dan harga riil.
4. **Audit RAB & Evaluasi Harga Satuan** (`view_audit_rab_dan_harga_satuan`): Perbandingan otomatis harga satuan rencana (RAB) terhadap rata-rata harga riil di toko.
5. **Deteksi Pecah Nota** (`view_audit_pecah_nota_dan_beban_bersih`): Identifikasi transaksi berulang pada toko dan tanggal yang sama untuk mencegah pemecahan nominal nota.
6. **Kesenjangan Dana vs. Progres Fisik** (`view_kesenjangan_dana_vs_fisik`): Pemantauan keselarasan persentase dana terkumpul dengan realisasi pembangunan fisik.
7. **Indeks Efisiensi Renovasi per m²** (`view_indeks_efisiensi_renovasi_m2`): Kalkulasi biaya konstruksi inti per meter persegi luas bangunan.
8. **Pemetaan Pemerataan Bantuan Wilayah** (`view_pemerataan_bantuan_wilayah`): Rekapitulasi distribusi survei, rumah tidak layak huni (RTLH), proyek bedah rumah, dan bansos per RT/RW.

---

## 5. Pemecahan Masalah (Troubleshooting)

- **Error `SQLSTATE[HY000] [1049] Unknown database 'db_pantas'`:**
  Pastikan database `db_pantas` sudah dibuat dan skrip SQL telah dijalankan sepenuhnya pada Tahap 4.
- **Error `SQLSTATE[42S02] Base table or view not found: 'db_pantas.sessions'`:**
  Pastikan nilai `SESSION_DRIVER=file` dan `CACHE_STORE=file` sudah tersimpan di file `.env`, lalu jalankan ulang `php artisan config:clear`.
- **Perubahan pada `.env` tidak langsung berdampak:**
  Hentikan server (`Ctrl + C`), jalankan `php artisan config:clear`, kemudian jalankan kembali `php artisan serve`.