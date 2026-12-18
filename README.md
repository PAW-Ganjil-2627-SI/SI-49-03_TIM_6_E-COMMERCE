# E-Commerce Laravel

Aplikasi e-commerce berbasis **Laravel 12** untuk mengelola katalog produk, voucher dan promo, profil pelanggan beserta alamat pengiriman, serta layanan ekspedisi. Proyek ini menggunakan **PHP 8.2+**, SQLite secara default, dan mendukung MySQL.

## Fitur

- Autentikasi pengguna berbasis session dengan login dan logout.
- Peran pengguna `admin` dan `user`.
- Katalog produk dapat dilihat semua pengguna yang sudah login, sedangkan tambah, ubah, dan hapus produk khusus admin.
- Manajemen voucher dan promo khusus admin: persentase atau nominal, periode berlaku, batas pembelian, dan status.
- Manajemen profil pelanggan beserta alamat pengiriman khusus admin.
- Manajemen layanan ekspedisi khusus admin.
- REST API untuk layanan ekspedisi.
- Koleksi Postman untuk membantu pengujian API.

## Teknologi

- Laravel 12
- PHP 8.2+
- SQLite atau MySQL
- Blade Template
- Tailwind CSS dan Vite
- PHPUnit

## Persiapan dan Instalasi

### Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang dibutuhkan Laravel
- SQLite atau MySQL

### Instalasi Cepat

1. Masuk ke folder proyek:

   ```powershell
   cd "C:\Users\USER\Documents\SMT 3\PAW\E-COMMERCE"