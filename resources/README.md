# UMKM Website Perintis (Paket Standar)

Ini adalah repositori untuk MVP Website UMKM "Paket Perintis". 
Sistem Backend (CRUD, Database, Autentikasi) sudah selesai 100%.

## Arsitektur
- **Framework:** Laravel 11
- **Frontend Stack:** Bootstrap (Katalog Publik) & Tailwind CSS (Dashboard Admin via Laravel Breeze)
- **Rendering:** Server-Side Rendering (Blade Templates) -> File ada di `resources/views/`

## Cara Instalasi untuk Frontend Developer (Lokal)

Ikuti langkah ini untuk menjalankan proyek di komputermu:

1. **Clone Repositori:**
   `git clone [MASUKKAN_URL_GITHUB_DI_SINI]`
   
2. **Masuk ke direktori:**
   `cd umkm-website-perintis`

3. **Install Dependensi PHP & Node:**
   `composer install`
   `npm install`

4. **Siapkan File Environment:**
   - Duplikat file `.env.example` dan ubah namanya menjadi `.env`
   - Buka file `.env`, atur koneksi database-mu:
     `DB_DATABASE=umkm_perintis` (atau nama database lokalmu)

5. **Generate App Key & Link Storage:**
   `php artisan key:generate`
   `php artisan storage:link`

6. **Migrasi Database & Seeder (Data Dummy):**
   `php artisan migrate:fresh --seed`

7. **Jalankan Server Lokal (Buka 2 Terminal):**
   - Terminal 1 (Backend): `php artisan serve`
   - Terminal 2 (Frontend Hot-Reload): `npm run dev`

**Catatan untuk Frontend:** Fokus perbaikan UI ada di `resources/views/katalog.blade.php` (Publik) dan `resources/views/admin/` (Dashboard). Selamat bekerja dawg!