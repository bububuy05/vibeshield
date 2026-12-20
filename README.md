# VIBESHIELD

Prototype platform pemeriksaan keamanan aplikasi web berbasis AI yang dibuat menggunakan **Laravel 12**, **Blade Template**, dan **MySQL** untuk tugas mata kuliah **Kewirausahaan**.

> **Disclaimer Simulasi:** Seluruh skor, tingkat risiko, dan daftar temuan pada aplikasi ini merupakan **data simulasi** untuk keperluan demonstrasi bisnis. Aplikasi **tidak** mengakses, melakukan crawling, atau melakukan penetration testing terhadap website yang dimasukkan pengguna.

## Fitur Utama

- **Dashboard** (`/`) — Ringkasan total scan, total website unik, total temuan keamanan, rata-rata skor, serta daftar riwayat scan terbaru.
- **VibeScan** (`/scan`) — Form validasi URL (`http://` / `https://`) yang menghasilkan laporan simulasi bervariasi dan menyimpannya ke MySQL.
- **Riwayat Scan** (`/riwayat-scan`) — Daftar seluruh laporan tersimpan lengkap dengan pagination dan fitur hapus (CSRF + metode `DELETE`).
- **Detail Hasil Scan** (`/scan/{scan}`) — Visualisasi Security Score (0–100), risk level, ringkasan temuan `High/Medium/Low`, deskripsi, dan rekomendasi perbaikan.
- **Layanan** (`/layanan`) — Konsep paket layanan bisnis VIBESHIELD.
- **Tentang** (`/tentang`) — Penjelasan masalah, solusi, dan batasan prototype simulasi.

## Kebutuhan Sistem

- PHP `>= 8.2` (disarankan PHP `8.3` via Laragon)
- Composer
- MySQL / MariaDB
- Git

*(Tidak membutuhkan Node.js atau `npm run build` karena tampilan menggunakan stylesheet statis di `public/css/vibeshield.css`.)*

## Cara Menjalankan Proyek

1. **Clone repository** ke folder Laragon:
   ```powershell
   cd C:\laragon\www
   git clone <URL_REPOSITORY_GITHUB> vibeshield
   cd vibeshield
   ```

2. **Install dependensi PHP**:
   ```powershell
   composer install
   ```

3. **Buat file `.env` dan generate application key**:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database MySQL**:
   - Nyalakan **MySQL** di Laragon.
   - Buat database kosong bernama `vibeshield`.
   - Default di `.env.example` sudah mengarah ke MySQL `127.0.0.1:3306`, database `vibeshield`, user `root`, password kosong. Sesuaikan jika berbeda.

5. **Jalankan migration**:
   ```powershell
   php artisan migrate
   ```

6. **Jalankan aplikasi**:
   - Melalui server bawaan Laravel:
     ```powershell
     php artisan serve
     ```
     lalu buka `http://127.0.0.1:8000`
   - Atau langsung melalui **Laragon** di `http://vibeshield.test`.

## Mengambil Update Terbaru

Jika ada perubahan baru di GitHub, cukup jalankan di dalam folder proyek:

```powershell
git pull
composer install
php artisan migrate
php artisan optimize:clear
```

## Menjalankan Pengujian

Jika ekstensi `pdo_sqlite` tidak aktif di PHP CLI Laragon, jalankan test menggunakan MySQL (aman untuk data karena test memakai `DatabaseTransactions`):

```powershell
$env:DB_CONNECTION='mysql'; $env:DB_DATABASE='vibeshield'; php artisan test
```
