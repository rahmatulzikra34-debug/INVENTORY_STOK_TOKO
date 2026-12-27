<?php
namespace App\Http\Controllers;
use App\Models\KartuStok;
use App\Models\Produk;
use App\Models\PurchaseOrder;

class LaporanController extends Controller
{
    public function index()
    {
        $p = Produk::orderBy('kategori')->orderBy('nama')->get();
        return view('laporan', ['produk' => $p, 'nilai' => $p->sum(fn ($x) => $x->stok * $x->harga_beli),
            'pos' => PurchaseOrder::with('supplier', 'items.produk')->latest('id')->get()]);
    }
    public function csv(string $jenis)
    {
        $rows = match ($jenis) {
            'stok' => Produk::orderBy('nama')->get()->map(fn ($p) => [$p->sku, $p->nama, $p->kategori, $p->stok, $p->stok_min, $p->harga_beli, $p->harga_jual, $p->stok * $p->harga_beli])
                ->prepend(['SKU', 'Nama', 'Kategori', 'Stok', 'Stok Min', 'Harga Beli', 'Harga Jual', 'Nilai Persediaan']),
            'pembelian' => PurchaseOrder::with('supplier', 'items.produk')->latest('id')->get()->map(fn ($o) => [$o->no_po, $o->created_at->format('Y-m-d'), $o->supplier->nama, PurchaseOrder::STATUS[$o->status], $o->total])
                ->prepend(['No PO', 'Tanggal', 'Supplier', 'Status', 'Total']),
            'kartu' => KartuStok::with('produk')->latest('id')->get()->map(fn ($k) => [$k->created_at->format('Y-m-d H:i'), $k->produk->sku, $k->produk->nama, $k->tipe, $k->referensi, $k->qty, $k->saldo])
                ->prepend(['Waktu', 'SKU', 'Produk', 'Tipe', 'Referensi', 'Qty', 'Saldo']),
            default => abort(404),
        };
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            foreach ($rows as $r) fputcsv($f, $r, ';');
            fclose($f);
        }, "laporan-$jenis-" . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
