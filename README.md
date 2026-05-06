# Car Instalment Platform API - Phase 1

API untuk platform cicilan mobil (LKS Provinsi Papua Barat).

## Cara Menjalankan Project

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Database Setup**
   - Buat database MySQL baru bernama `db_car_installment`.
   - Pastikan konfigurasi `.env` sudah benar (DB_USERNAME, DB_PASSWORD).

3. **Initialize App**
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed --seeder=InitialSystemSeeder
   ```

4. **Run Server**
   ```bash
   php artisan serve
   ```

## Dokumentasi API (Swagger)
Setelah server berjalan, akses dokumentasi interaktif di:
[http://localhost:8000/swagger.html](http://localhost:8000/swagger.html)

## Akun Demo (Testing)
- **ID Card Number**: `12345678`
- **Password**: `password`
