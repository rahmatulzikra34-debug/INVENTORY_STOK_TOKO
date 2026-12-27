<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SiapkanDatabase extends Command
{
    protected $signature = 'db:siapkan {--fresh : Hapus semua tabel lalu isi ulang dari awal}';
    protected $description = 'Buat database MySQL (jika belum ada), jalankan migrasi, dan isi data contoh';

    public function handle(): int
    {
        $c = config('database.connections.mysql');
        $db = $c['database'];
        try {
            $pdo = new \PDO("mysql:host={$c['host']};port={$c['port']}", $c['username'], (string) $c['password']);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        } catch (\PDOException $e) {
            $this->error('Tidak bisa terhubung ke MySQL: ' . $e->getMessage());
            $this->line('Pastikan MySQL di XAMPP/Laragon sudah Start, dan cek DB_USERNAME / DB_PASSWORD di file .env');
            return self::FAILURE;
        }
        $this->info("Database `$db` siap dan terhubung.");
        DB::purge('mysql');

        if ($this->option('fresh')) {
            $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
        } else {
            $this->call('migrate', ['--force' => true]);
            if (User::count() === 0) $this->call('db:seed', ['--force' => true]);
        }
        $this->info('Selesai. Login: admin@toko.test / password');
        return self::SUCCESS;
    }
}
