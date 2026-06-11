# 🏆 SportSpace - Sistem Pemesanan Lapangan Olahraga

SportSpace adalah aplikasi berbasis web yang dirancang untuk mempermudah proses pemesanan (booking) lapangan olahraga secara online. Aplikasi ini memiliki fitur pengecekan ketersediaan slot waktu secara real-time, simulasi pembayaran, hingga dasbor admin untuk memantau pendapatan dan status pemesanan.

---

## ✨ Fitur Utama

### 1. 🌐 Landing Page (Portal Utama)
* Menampilkan daftar venue olahraga premium beserta detail fasilitas dan alamat lengkapnya.
* Filter pencarian venue berdasarkan kategori cabang olahraga seperti **Futsal**, **Badminton**, **Basket**, **Tenis**, dan **Gym**.
* Desain responsif, modern, dan interaktif untuk memberikan pengalaman pengguna terbaik.

### 2. 📅 Portal Pemesanan (Interactive Booking)
* Kalender interaktif untuk memilih tanggal pemesanan.
* Pengecekan ketersediaan slot waktu secara dinamis menggunakan **AJAX** (slot per jam dari 08:00 hingga 22:00).
* Pencegahan *double booking* di sisi server dan visualisasi slot yang sudah dipesan (menampilkan nama pemesan untuk kenyamanan bersama).

### 3. 💳 Simulasi Gerbang Pembayaran (Payment Gateway)
* Integrasi halaman pembayaran dinamis dengan kode pemesanan unik (misal: `SS482910`).
* Simulasi berbagai metode pembayaran populer di Indonesia seperti **GoPay**, **OVO**, **DANA**, dan **BCA Virtual Account**.
* Pembaruan status pembayaran instan dari *pending* menjadi *paid*.

### 4. 🎟️ Tiket Konfirmasi Booking
* Halaman tiket digital yang dapat dicetak sebagai bukti pemesanan yang sah di lokasi venue.
* Menampilkan ringkasan pesanan: detail lapangan, waktu sewa, total biaya, dan metode pembayaran.

### 5. 📊 Dasbor Admin (Admin Panel)
* **Metrik Statistik Real-time**: Total Pendapatan (Revenue), Total Booking, Jumlah transaksi Lunas (Paid), Menunggu Pembayaran (Pending), dan Dibatalkan (Cancelled).
* **Statistik Cabang Olahraga**: Grafik / ringkasan jumlah pemesanan per kategori olahraga.
* **Manajemen Transaksi**: Tabel daftar semua pemesanan dengan kemampuan untuk memperbarui status transaksi secara langsung (*Pending*, *Paid*, atau *Cancelled*).

---

## 🛠️ Spesifikasi Teknologi

Aplikasi ini dibangun menggunakan teknologi modern berikut:
* **Framework**: Laravel 11 / 10
* **Bahasa Pemrograman**: PHP >= 8.2
* **Database**: MySQL / SQLite (mendukung migrasi database Laravel)
* **Frontend**: HTML5, Blade Templating Engine, Vanilla CSS (kustomisasi premium), AlpineJS, dan Vanilla JavaScript (AJAX).
* **Library Waktu**: Carbon PHP.

---

## 🚀 Panduan Instalasi Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek SportSpace di komputer lokal Anda:

### 1. Prasyarat (Prerequisites)
Pastikan Anda sudah menginstal alat-alat berikut:
* PHP >= 8.2
* Composer
* Node.js & NPM
* XAMPP (untuk Apache & MySQL) atau database server lainnya.

### 2. Kloning Repositori
```bash
git clone <URL_REPOSITORI_ANDA>
cd sports
```

### 3. Instal Dependensi PHP
```bash
composer install
```

### 4. Instal Dependensi JavaScript
```bash
npm install
```

### 5. Konfigurasi Environment
Salin file konfigurasi `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sports
DB_USERNAME=root
DB_PASSWORD=
```
*Catatan: Buat database baru bernama `sports` di phpMyAdmin Anda sebelum melanjutkan.*

### 6. Generate Application Key
```bash
php artisan key:generate
```

### 7. Jalankan Migrasi & Database Seeder
Langkah ini akan membuat tabel-tabel yang dibutuhkan dan mengisi data awal (venue, lapangan, admin user, dan sampel transaksi):
```bash
php artisan migrate --seed
```
> **Data Akun Admin Default:**
> * **Email**: `admin@sportspace.com`
> * **Password**: `password123`

### 8. Jalankan Aplikasi
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Dan jalankan aset Vite untuk kompilasi CSS & JS:
```bash
npm run dev
```

Aplikasi kini dapat diakses di browser melalui alamat: [http://127.0.0.1:8000](http://127.0.0.1:8000)
Untuk masuk ke dasbor admin, akses: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)

---

## 📂 Struktur Direktori Utama

* `app/Http/Controllers/SportSpaceController.php` - Controller utama yang mengelola seluruh logika bisnis (landing, booking, payment, ticket, dan admin dashboard).
* `database/migrations/` - Berkas migrasi skema database (`venues`, `courts`, `bookings`, `users`).
* `database/seeders/DatabaseSeeder.php` - Data awal lapangan olahraga dan sampel booking untuk demonstrasi visual.
* `resources/views/` - Halaman tampilan aplikasi (Blade Templates):
  * `welcome.blade.php` - Halaman landing utama.
  * `booking.blade.php` - Portal pemilihan tanggal, lapangan, dan slot waktu.
  * `payment.blade.php` - Simulasi transaksi pembayaran.
  * `ticket.blade.php` - Tiket digital bukti pembayaran.
  * `admin.blade.php` - Panel kontrol admin dan statistik.
* `routes/web.php` - Definisi semua endpoint URL aplikasi.

---

## 📄 Lisensi

Proyek ini bersifat open-source dan berada di bawah lisensi [MIT License](LICENSE).
