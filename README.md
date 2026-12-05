
# Laundry Management System

Aplikasi manajemen laundry berbasis web menggunakan Laravel.

## Teknologi

- Laravel 13
- PHP 8.3
- MySQL
- Laravel Breeze
- Blade
- Tailwind CSS
- Vite
- Node.js

## Fitur Pertemuan 1

1. Autentikasi pengguna (Login dan Register).
2. Manajemen role pengguna.
3. Manajemen data cabang.
4. Penugasan pengguna ke cabang.
5. Pemilihan cabang aktif.
6. Pembatasan akses berdasarkan cabang.
7. Dashboard pengguna.
8. Middleware pemeriksaan cabang aktif.

## Role Pengguna

- Owner
- Admin Cabang
- Kasir
- Operator

## Struktur Database

- users
- roles
- branches
- user_branch
- sessions
- cache
- jobs

## Instalasi

1. Clone atau salin project ke folder web server.

2. Install dependency PHP:

   composer install

3. Install dependency JavaScript:

   npm install

4. Salin file konfigurasi:

   copy .env.example .env

5. Buat application key:

   php artisan key:generate

6. Atur konfigurasi database pada file .env.

7. Jalankan migration dan seeder:

   php artisan migrate --seed

8. Build frontend:

   npm run build

9. Jalankan aplikasi:

   php artisan serve

## Konfigurasi Database

Sesuaikan file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_app
DB_USERNAME=root
DB_PASSWORD=

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Owner | owner@laundry.test | password |
| Admin Cabang | admin.bjm@laundry.test | password |
| Kasir Banjarmasin | kasir.bjm@laundry.test | password |
| Kasir Samarinda | kasir.smd@laundry.test | password |
| Operator | operator.bjm@laundry.test | password |

## Pengujian

Jalankan pengujian akses cabang:

php artisan test --filter=BranchAccessTest

Hasil pengujian:
- Kasir Banjarmasin tidak dapat mengakses Samarinda.
- Kasir Samarinda tidak dapat mengakses Banjarmasin.
- Owner dapat berpindah cabang.

## Menjalankan Aplikasi

php artisan serve

Buka browser:

http://127.0.0.1:8000

---

Project Praktik Modul Laundry - Pertemuan 1.
