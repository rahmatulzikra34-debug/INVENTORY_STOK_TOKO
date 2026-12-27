@echo off
cd /d "%~dp0"
echo Pastikan MySQL di XAMPP sudah di-Start.
set PHP=php
where php >nul 2>nul || set PHP=C:\xamppnew\php\php.exe
if not exist vendor\autoload.php call composer install
if not exist vendor\autoload.php goto gagal
%PHP% artisan db:siapkan
if errorlevel 1 goto gagal
start "" http://127.0.0.1:8000
%PHP% artisan serve
goto selesai
:gagal
echo Ada langkah yang gagal. Baca pesan di atas.
:selesai
pause
