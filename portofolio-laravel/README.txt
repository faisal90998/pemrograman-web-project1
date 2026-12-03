PORTOFOLIO FAISAL - VERSI LARAVEL
=================================
Isi zip ini adalah file TAMBAHAN untuk project Laravel baru.

LANGKAH (di CMD)
1. Masuk ke folder Pemograman Web, buat project Laravel:
     cd "C:\Users\Faisal\OneDrive\Documents\Praktikum\Pemograman Web"
     composer create-project laravel/laravel portofolio-laravel

2. Ekstrak zip ini, lalu COPY semua isinya (app, database, public,
   resources, routes) ke dalam folder portofolio-laravel.
   Pilih "Replace" kalau ditanya (routes/web.php dan DatabaseSeeder.php akan ditimpa).

3. Buat database kosong bernama  portfolio_faisal  lewat phpMyAdmin
   (XAMPP: nyalakan Apache + MySQL, buka http://localhost/phpmyadmin).

4. Edit file .env di portofolio-laravel, ubah bagian database:
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=portfolio_faisal
     DB_USERNAME=root
     DB_PASSWORD=

5. Jalankan:
     cd portofolio-laravel
     php artisan migrate --seed
     php artisan serve

6. Buka http://127.0.0.1:8000

HALAMAN
  /        Beranda  (skill + portofolio dari database)
  /tentang Tentang Saya (data diri + pendidikan dari database)
  /kontak  Kontak + form input pesan (disimpan ke tabel tbl_kontak)

SEBELUM DIKUMPULKAN
  Ganti email dan nama sekolah/kampus di database/seeders/DatabaseSeeder.php,
  lalu jalankan:  php artisan migrate:fresh --seed
