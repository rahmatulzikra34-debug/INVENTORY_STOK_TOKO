<?php
namespace Database\Seeders;
use App\Models\{Produk, Supplier, User};
use App\Services\StokService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Admin', 'admin@toko.test', 'admin'], ['Manajer Toko', 'manajer@toko.test', 'manajer']] as [$n, $e, $r]) {
            User::forceCreate(['name' => $n, 'email' => $e, 'role' => $r, 'password' => Hash::make('password')]);
        }
        foreach ([['PT Sumber Pangan', '021-555-0101', 3], ['CV Segar Minuman', '021-555-0202', 2], ['UD Bersih Jaya', '021-555-0303', 5]] as [$n, $k, $l]) {
            Supplier::create(['nama' => $n, 'kontak' => $k, 'lead_time' => $l]);
        }
        // [SKU, nama, kategori, stok, harga jual, supplier]
        $data = [
            // Tersedia (sama dengan web kasir)
            ['BRG-001', 'Indomie Goreng', 'Makanan', 46, 4000, 1], ['BRG-002', 'Indomie Soto', 'Makanan', 30, 4000, 1],
            ['BRG-003', 'Indomie Ayam Bawang', 'Makanan', 24, 3400, 1], ['BRG-004', 'Indomie Kari Ayam', 'Makanan', 22, 3500, 1],
            ['BRG-008', 'Krim Wajah', 'Perawatan', 50, 30000, 3], ['BRG-014', 'Beras 5 kg', 'Sembako', 11, 68000, 1],
            ['BRG-020', 'Body Lotion', 'Perawatan', 5, 70000, 3], ['BRG-021', 'Minyak Goreng 1 L', 'Sembako', 5, 18000, 1],
            ['BRG-025', 'Gula Pasir 1 kg', 'Sembako', 19, 16000, 1], ['BRG-040', 'Teh Botol 450 ml', 'Minuman', 57, 5000, 2],
            ['BRG-041', 'Air Mineral 600 ml', 'Minuman', 75, 3500, 2], ['BRG-050', 'Sabun Mandi Batang', 'Perawatan', 27, 4500, 3],
            // Kosong di gudang
            ['BRG-060', 'Kopi Sachet', 'Minuman', 0, 2000, 2], ['BRG-061', 'Susu UHT 1 L', 'Minuman', 0, 19000, 2],
            ['BRG-062', 'Tepung Terigu 1 kg', 'Sembako', 0, 13000, 1], ['BRG-063', 'Kecap Manis 550 ml', 'Sembako', 0, 22000, 1],
            ['BRG-064', 'Sampo 170 ml', 'Perawatan', 0, 24000, 3], ['BRG-065', 'Pasta Gigi 190 g', 'Perawatan', 0, 15000, 3],
            ['BRG-066', 'Deterjen 800 g', 'Rumah Tangga', 0, 21000, 3],
        ];
        foreach ($data as [$sku, $nama, $kat, $stok, $jual, $sup]) {
            // Harga beli masih perkiraan (85% harga jual), ubah lewat menu Edit
            $p = Produk::create(['sku' => $sku, 'nama' => $nama, 'kategori' => $kat, 'stok' => 0, 'stok_min' => 5,
                'harga_beli' => (int) round($jual * 0.85), 'harga_jual' => $jual, 'supplier_id' => $sup]);
            if ($stok) StokService::ubah($p, $stok, 'Masuk', 'Stok awal');
        }
    }
}
