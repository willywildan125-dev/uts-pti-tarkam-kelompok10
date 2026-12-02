# Rangga Wayang Cup — Sistem Informasi Turnamen Sepak Bola

Aplikasi web manajemen turnamen sepak bola **Rangga Wayang Cup** (Project UTS PTI — Kelompok 10) berbasis **Laravel 13**.

---

## Anggota Kelompok (Kelompok 10)

- **Willy Wildan Hapid** — 10124023
- **Muhamad Nurdin** — 10124024
---

## Fitur Utama

### 1. Pengunjung (Publik)
- **Beranda:** Informasi umum dan banner turnamen.
- **Jadwal Pertandingan:** Melihat jadwal, ronde, tempat, waktu, dan skor pertandingan.
- **Bagan Pertandingan:** Melihat bagan sistem gugur (*knockout*) dari Perempat Final, Semi Final, hingga Final.
- **Daftar Tim:** Melihat daftar tim peserta beserta asal dan logo tim.

### 2. Manajemen Tim (`role: manager`)
- **Tim Saya:** Mengelola daftar pemain (nama, nomor punggung, posisi) dan staff/pelatih tim yang terhubung dengan akun manajer.

### 3. Operator (`role: operator`)
- **Manajemen Role:** Mengelola akun pengguna, role (`operator` / `manager`), serta menghubungkan akun manajer ke tim.
- **Manajemen Tim & Sanksi:** Menambah/mengubah/menghapus tim (termasuk upload logo) dan mencatat sanksi kartu kuning/merah pemain.
- **Manajemen Jadwal:** Menambah, mengubah, dan menghapus jadwal pertandingan.
- **Manajemen Bagan & Skor:** Generate bagan turnamen dan memperbarui skor serta penalti pertandingan.

---

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Template, Bootstrap 5.3

---

## Cara Instalasi & Menjalankan (Lokal)

1. **Clone repository**
   ```bash
   git clone https://github.com/willywildan125-dev/uts-pti-tarkam-kelompok10.git
   cd uts-pti-tarkam-kelompok10
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi environment**
   Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan pengaturan database & session di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tarkam_bola
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   QUEUE_CONNECTION=sync
   CACHE_STORE=file
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Setup database**
   - **Opsi A — Import via phpMyAdmin (Disarankan):**
     Buat database baru di phpMyAdmin (sesuai `DB_DATABASE` di `.env`), lalu import file `database/tarkam_bola.sql`.
   - **Opsi B — Migrasi & Seeder Laravel:**
     ```bash
     php artisan migrate --seed
     ```

6. **Buat symlink storage untuk logo tim**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

---

## Akun Default Operator

Gunakan akun berikut untuk login sebagai **Operator**:
- **Email:** `operator@gmail.com`
- **Password:** `operator123`

*(Untuk akun **Manajemen Tim**, dapat mendaftar melalui halaman `/register` lalu ditetapkan timnya oleh Operator di menu **Role**.)*

---

## Catatan Logo Tim
- File logo tim yang diunggah disimpan di `storage/app/public/logos/` dan diakses melalui `public/storage/logos/`.
- Pastikan `php artisan storage:link` sudah dijalankan dan file gambar di `storage/app/public/logos/` tersedia jika melakukan import database dari perangkat lain.
