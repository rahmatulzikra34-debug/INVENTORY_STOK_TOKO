#!/usr/bin/env bash
set -e
echo "=== Inventory Stok Toko: pasang otomatis (pastikan MySQL sudah jalan) ==="
composer install
php artisan db:siapkan
php artisan serve
