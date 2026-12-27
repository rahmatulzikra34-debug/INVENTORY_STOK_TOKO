# Panduan Hosting dan Publish

Pilih salah satu. Untuk tugas kuliah, Opsi A paling mudah.

## Sebelum upload (semua opsi)
1. Di `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domainmu.com`, isi `APP_KEY` (`php artisan key:generate`), data database hosting, dan `STOK_API_KEY` acak.
2. Ganti password akun demo (jangan pakai `password` di internet) lewat `php artisan tinker`:
   `User::where('email','admin@toko.test')->update(['password'=>Hash::make('PasswordBaru123')]);`
3. Jangan upload folder `.git`, `node_modules`, dan file `.env` lokal.

## Opsi A - Shared hosting (cPanel / Niagahoster / Hostinger)
1. Di komputer: `composer install --optimize-autoloader --no-dev`, lalu zip seluruh proyek.
2. Di cPanel buat database MySQL + user, catat nama, user, password.
3. Upload zip ke folder DI LUAR `public_html` (misal `/home/akun/inventory`) lalu ekstrak.
4. Isi `public_html` dengan isi folder `public/` (index.php, .htaccess, dll). Edit `public_html/index.php`, ubah dua path agar menunjuk ke `/home/akun/inventory/vendor/autoload.php` dan `/home/akun/inventory/bootstrap/app.php`.
   (Cara lain: arahkan document root domain/subdomain ke folder `public` bila hosting mengizinkan.)
5. Buat `/home/akun/inventory/.env` dengan data produksi.
6. Jalankan migrasi: lewat Terminal cPanel `php artisan migrate --seed --force`. Jika tidak ada terminal, impor database lokal (hasil `mysqldump`) lewat phpMyAdmin.
7. Pastikan folder `storage` dan `bootstrap/cache` bisa ditulis (izin 775).
8. Aktifkan SSL gratis (AutoSSL / Let's Encrypt) dari cPanel.

## Opsi B - VPS (Ubuntu + Nginx)
    sudo apt install nginx mysql-server php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl unzip composer
    cd /var/www && git clone <repo> inventory && cd inventory
    composer install --no-dev --optimize-autoloader
    cp .env.example .env   # isi data produksi (DB_*, APP_URL, STOK_API_KEY)
    php artisan key:generate && php artisan migrate --seed --force
    php artisan config:cache && php artisan route:cache && php artisan view:cache
    sudo chown -R www-data:www-data storage bootstrap/cache
Nginx: `root /var/www/inventory/public;` dengan `try_files $uri $uri/ /index.php?$query_string;` dan fastcgi ke php8.2-fpm. Pasang SSL: `sudo certbot --nginx`.

## Setelah online
- Buka halaman login lewat https, coba alur lengkap (README bagian 3).
- Update: upload perubahan, jalankan `php artisan migrate --force` dan `php artisan config:cache`.
- Cadangkan database secara berkala (`mysqldump`).
