SiAkad — Sistem Informasi Akademik

Aplikasi web mini proyek Basis Data Lanjut untuk mengelola data mahasiswa, dosen, mata kuliah, Kartu Rencana Studi (KRS), nilai, statistik akademik, profil akademik, dan transkrip.

## Teknologi

- Laravel 13 dan PHP 8.3 atau lebih baru
- MariaDB (misalnya melalui XAMPP)
- Blade, Tailwind CSS, Vite, dan Chart.js
- Composer, Node.js, dan npm

## Persyaratan

Sebelum instalasi, siapkan:

- PHP 8.3+ beserta ekstensi yang diperlukan Laravel dan driver PDO MySQL/MariaDB
- Composer
- Node.js dan npm
- MariaDB/MySQL yang berjalan

Di Windows, XAMPP dapat digunakan untuk menjalankan MariaDB. Periksa ketersediaan alat dengan `php -v`, `composer -V`, dan `npm -v`.

## Instalasi pertama kali

### 1. Siapkan database

1. Jalankan MariaDB dari XAMPP.
2. Buka phpMyAdmin atau klien SQL lain.
3. Buat database bernama `db_akademik` dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.
4. Pilih database `db_akademik`, lalu impor berkas SQL skema dan data awal yang dikirim bersama proyek.

Pastikan proses impor berhasil dan keempat tabel akademik tersedia. Jangan menjalankan `php artisan migrate:fresh` pada database ini karena perintah tersebut dapat menghapus tabel.

### 2. Pasang dependensi PHP

Dari folder utama proyek, jalankan:

```powershell
composer install
```

### 3. Buat dan atur `.env`

Salin contoh konfigurasi:

```powershell
Copy-Item .env.example .env
```

Buka `.env` dan atur sekurang-kurangnya nilai berikut sesuai MariaDB lokal:

```dotenv
APP_NAME=SiAkad
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_akademik
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

MAX_SKS_PER_SEMESTER=24
SEMESTER_AKTIF="2025/2026 Ganjil"
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MariaDB masing-masing. Jika data awal menggunakan semester lain, sesuaikan `SEMESTER_AKTIF` dengan nilai pada kolom `krs.semester`, dengan format seperti `2025/2026 Ganjil` atau `2025/2026 Genap`.

Buat kunci aplikasi:

```powershell
php artisan key:generate
```

### 4. Pasang dependensi frontend

```powershell
npm.cmd install
npm.cmd run build
```

Jika `npm` dapat dijalankan langsung pada terminal, `npm install` dan `npm run build` juga dapat digunakan.

### 5. Jalankan aplikasi

```powershell
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000) di browser. Untuk pengembangan frontend aktif, jalankan `npm.cmd run dev` di terminal kedua dan biarkan proses tersebut berjalan.

Beberapa halaman memuat Chart.js dan Tailwind dari CDN. Browser memerlukan koneksi internet agar aset CDN tersebut dapat dimuat.

## Fitur aplikasi

- **Dashboard:** ringkasan data, grafik mahasiswa per program studi, daftar mata kuliah dan dosen pengampu, serta beban mengajar dosen.
- **Master data:** pengelolaan mahasiswa, dosen, dan mata kuliah.
- **KRS dan nilai:** pemilihan mahasiswa dan semester, penambahan/penghapusan mata kuliah, batas SKS, dan input nilai.
- **Statistik mata kuliah:** rata-rata, nilai tertinggi/terendah, peserta, mata kuliah tanpa peserta, dan jumlah nilai tidak lulus.
- **Akademik mahasiswa:** pencarian mahasiswa, profil akademik, dan transkrip.

## Aturan akademik

- Kunci KRS adalah gabungan `nim`, `kode_mk`, dan `semester`; mata kuliah yang sama dapat diambil pada semester berbeda.
- Batas SKS bawaan adalah 24 SKS per semester dan dapat diubah melalui `MAX_SKS_PER_SEMESTER`.
- Nilai boleh kosong sebelum diinput; nilai kosong ditampilkan sebagai `-`.
- Nilai angka divalidasi pada rentang 0–100. Batas lulus bawaan adalah 55.
- Skala nilai huruf diatur pada `config/nilai.php`.

## Konfigurasi setelah perubahan `.env`

Jika konfigurasi tidak terbaca setelah `.env` diubah, bersihkan cache konfigurasi:

```powershell
php artisan config:clear
```
