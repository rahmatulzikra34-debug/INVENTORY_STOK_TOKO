<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    public function index(Request $r)
    {
        $kode = trim((string) $r->query('kode'));
        $p = $kode === '' ? null : Produk::where('barcode', $kode)->orWhere('sku', $kode)->first();
        return view('scan', ['kode' => $kode, 'p' => $p, 'semua' => Produk::orderBy('nama')->get()]);
    }
    /** Hubungkan barcode kemasan ke produk yang sudah ada. */
    public function hubungkan(Request $r)
    {
        $d = $r->validate(['kode' => 'required|max:64|unique:produk,barcode', 'produk_id' => 'required|exists:produk,id']);
        Produk::findOrFail($d['produk_id'])->update(['barcode' => $d['kode']]);
        return redirect()->route('scan', ['kode' => $d['kode']])->with('ok', 'Barcode tersimpan');
    }
    public function stok(Request $r, Produk $produk)
    {
        $d = $r->validate(['qty' => 'required|integer|min:1', 'tipe' => 'required|in:Masuk,Keluar']);
        $berhasil = DB::transaction(function () use ($d, $produk) {
            $p = Produk::lockForUpdate()->findOrFail($produk->id);
            $delta = $d['tipe'] === 'Masuk' ? (int) $d['qty'] : -(int) $d['qty'];
            if ($p->stok + $delta < 0) return false;
            StokService::ubah($p, $delta, $d['tipe'], 'Scan barang');
            return true;
        });
        if (! $berhasil) return back()->withErrors('Stok tidak cukup');
        return redirect()->route('scan', ['kode' => $produk->sku])->with('ok', "{$d['tipe']} {$d['qty']} {$produk->nama} tercatat");
    }
}
