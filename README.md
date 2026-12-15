# SIS-Assaidiyyah (Sistem Informasi Madrasah MI Assaidiyyah)

Aplikasi Sistem Informasi Madrasah berbasis web untuk **MI Assaidiyyah** (Cipanas, Cianjur) yang dibangun menggunakan **Laravel 12** (monolith Blade) dan **PostgreSQL**. Sistem ini mencakup portal multi-peran (Operator, Kepala Sekolah, Guru, Wali Kelas, Keuangan, Pustakawan, Humas, dan Siswa) serta halaman beranda publik dan perpustakaan digital.

---

## Prasyarat Sistem (System Requirements)

Pastikan lingkungan pengembangan lokal Anda telah terpasang komponen berikut:

- **PHP** `>= 8.2` (disarankan PHP 8.2 / 8.3) dengan ekstensi aktif:
    - `pdo_pgsql`, `pgsql`
    - `mbstring`, `xml`, `curl`, `zip`, `gd`, `fileinfo`, `openssl`, `tokenizer`, `ctype`
- **Composer** `>= 2.x`
- **PostgreSQL** `>= 14` (termasuk utilitas CLI `psql` / `createdb` atau pgAdmin)
- **Node.js** `>= 18.x` & **NPM** (untuk kompilasi aset Vite)
- **Git**

---

## Langkah-Langkah Instalasi

### 1. Clone Repositori

Buka terminal (`cmd.exe`, PowerShell, atau Git Bash), masuk ke direktori kerja Anda, lalu clone repositori proyek:

```bash
git clone <url-repositori-anda> SIS-Assaidiyyah
cd SIS-Assaidiyyah
```

### 2. Instal Dependensi Backend (PHP) & Frontend (Node.js)

Jalankan perintah berikut untuk mengunduh seluruh paket Laravel dan aset frontend:

```bash
composer install
npm install
```

### 3. Konfigurasi File Environment (`.env`)

Salin file contoh `.env.example` menjadi `.env`:

- **Windows (Command Prompt / `cmd.exe`):**
    
    ```bash
    copy .env.example .env
    ```
    
- **PowerShell / Linux / macOS:**
    
    ```bash
    cp .env.example .env
    ```
    

Buka file `.env` menggunakan editor teks, lalu sesuaikan pengaturan aplikasi dan koneksi **PostgreSQL** Anda:

```
APP_NAME="SIS Assaidiyyah"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sim_madrasah
DB_USERNAME=postgres
DB_PASSWORD=password_postgres_anda

FILESYSTEM_DISK=local
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

> **Catatan Penting:** Pastikan `APP_TIMEZONE=Asia/Jakarta` sudah diatur karena seluruh kolom waktu di database menggunakan tipe `timestamp` tanpa zona waktu.
> 

### 4. Generate Application Key

Buat kunci enkripsi aplikasi Laravel:

```bash
php artisan key:generate
```

### 5. Buat Database PostgreSQL

Buat dua database di PostgreSQL (melalui pgAdmin atau terminal `psql`):

1. `sim_madrasah` — database utama aplikasi.
2. `sim_madrasah_test` — database khusus untuk menjalankan pengujian otomatis (Pest / PHPUnit).

Jika menggunakan terminal PostgreSQL (`psql`):

```sql
CREATE DATABASE sim_madrasah;
CREATE DATABASE sim_madrasah_test;
```

### 6. Jalankan Migrasi & Seeder Database

Jalankan migrasi untuk membuat seluruh tabel beserta data awal (peran, referensi sistem, akun demo, data akademik, dll.):

```bash
php artisan migrate:fresh --seed
```

### 7. Buat Symbolic Link Storage

Hubungkan folder `storage/app/public` ke `public/storage` agar berkas tampilan publik (pasfoto, sampul buku, foto profil/prestasi sekolah) dapat diakses oleh browser:

```bash
php artisan storage:link
```

### 8. Build Aset Frontend (Vite)

Kompilasi file CSS dan JavaScript:

```bash
npm run build
```

*(Atau gunakan `npm run dev` pada terminal terpisah selama proses pengembangan berlangsung.)*

---

## Menjalankan Aplikasi

Jalankan server pengembangan lokal Laravel:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat:
**`http://127.0.0.1:8000`**

### Menjalankan Queue Worker (Opsional / Bila Diperlukan)

Karena proyek ini menggunakan `QUEUE_CONNECTION=database` untuk proses latar belakang (seperti pembuatan tagihan massal), jalankan *worker* pada terminal terpisah saat menguji fitur berbasis antrean:

```bash
php artisan queue:work --tries=3 --timeout=90
```

---

## Pengujian & Kualitas Kode (Quality Gate)

Proyek ini dilengkapi dengan **Pest / PHPUnit** untuk pengujian otomatis, **Laravel Pint** untuk standar gaya kode, dan **Larastan** untuk analisis statis:

```bash
# Menjalankan seluruh test suite
php artisan test

# Memeriksa format gaya kode (tanpa mengubah file)
vendor/bin/pint --test

# Merapikan format gaya kode secara otomatis
vendor/bin/pint

# Menjalankan analisis statis Larastan (Level 5)
vendor/bin/phpstan analyse --memory-limit=1G
```

---

## Struktur Direktori Utama

- `app/Actions/` — Logika bisnis terisolasi (satu kelas untuk satu aksi dengan transaksi database).
- `app/Enums/` — PHP Backed Enums yang selaras dengan constraint enum di PostgreSQL.
- `app/Http/Controllers/<Peran>/` — Controller tipis yang dikelompokkan berdasarkan peran pengguna.
- `app/Http/Requests/` — Validasi input dan otorisasi *Form Request*.
- `app/Services/` — Layanan bersama seperti `BerkasService` (manajemen unggah & *stream* berkas `public`/`private`).
- `routes/modules/<peran>/` — Definisi route per modul yang dimuat otomatis (*auto-loader*).
- `resources/views/<peran>/` — Tampilan Blade untuk masing-masing portal peran dan halaman publik.
- `database/seeders/` — Seeder modular berdasarkan konteks domain (Peran, Referensi, Profil Sekolah, Akademik & Kepegawaian, Kesiswaan, Presensi, Keuangan, Pengumuman & Perpustakaan).

---

## Pemecahan Masalah Umum (Troubleshooting)

1. **Error `could not find driver` saat migrasi:**
Buka file `php.ini` Anda, lalu hapus tanda titik koma (`;`) pada baris `extension=pdo_pgsql` dan `extension=pgsql`, kemudian mulai ulang terminal/server.
2. **Perintah `vendor\bin\pint` atau `phpstan` tidak dikenali di Windows:**
Gunakan garis miring terbalik (`\`) di `cmd.exe`, misalnya `vendor\bin\pint --test`, atau pastikan `composer install` telah selesai tanpa error.
3. **Gambar atau sampul buku tidak muncul:**
Pastikan perintah `php artisan storage:link` sudah dijalankan dan folder `public/storage` telah terbentuk.
4. **Perubahan route atau tampilan Blade tidak terbaca:**
Bersihkan cache Laravel dengan menjalankan:
    
    ```bash
    php artisan optimize:clear
    ```
