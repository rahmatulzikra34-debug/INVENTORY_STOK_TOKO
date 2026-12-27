@echo off
echo === Inventory Stok Toko: pasang otomatis ===
echo Pastikan MySQL di XAMPP/Laragon sudah di-Start.
call composer install
if errorlevel 1 goto gagal
php artisan db:siapkan
if errorlevel 1 goto gagal
echo Membuka http://127.0.0.1:8000 ...
php artisan serve
goto selesai
:gagal
echo Ada langkah yang gagal. Baca pesan di atas.
:selesai
pause
