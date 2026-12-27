<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** API untuk Kasir Toko, Promo Toko, dan Retur Toko. Header: X-API-KEY */
class ApiStokController extends Controller
{
    public function show(string $sku)
    {
        $p = Produk::where('sku', $sku)->firstOrFail();
        return ['sku' => $p->sku, 'nama' => $p->nama, 'stok' => $p->stok, 'harga_jual' => $p->harga_jual];
    }
    public function keluar(Request $r) { return $this->ubah($r, -1, 'Keluar', 'Kasir'); }
    public function returMasuk(Request $r) { return $this->ubah($r, 1, 'Masuk', 'Retur'); }
    public function hampirExpired(Request $r)
    {
        return Produk::where('stok', '>', 0)->whereNotNull('tgl_expired')
            ->whereDate('tgl_expired', '<=', now()->addDays((int) $r->query('hari', 30)))
            ->get(['sku', 'nama', 'stok', 'tgl_expired']);
    }
    private function ubah(Request $r, int $arah, string $tipe, string $default)
    {
        $d = $r->validate(['sku' => 'required|exists:produk,sku', 'qty' => 'required|integer|min:1', 'ref' => 'nullable|string|max:50']);
        try {
            DB::transaction(fn () => StokService::ubah(Produk::lockForUpdate()->where('sku', $d['sku'])->first(), $arah * $d['qty'], $tipe, $d['ref'] ?? $default));
        } catch (\RuntimeException $e) { return response()->json(['error' => $e->getMessage()], 422); }
        return ['ok' => true];
    }
}
