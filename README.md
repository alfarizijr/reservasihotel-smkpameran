# Reservasi Hotel - SMK Pameran

Project web Reservasi Hotel pakai Laravel.

---

## Cara Jalanin Project

1. Import database dulu:
   - Buat database: reservasihotel
   - Import file: reservasihotel.sql

2. Install dependency:
   composer install
   npm install

3. Setting env:
   - Copy .env.example jadi .env
   - Ubah:
     DB_DATABASE=reservasihotel
     DB_USERNAME=root
     DB_PASSWORD=

4. Generate key:
   php artisan key:generate

5. Migrate:
   php artisan migrate

6. Jalanin:
   php artisan serve

Buka di browser:
http://127.0.0.1:8000

