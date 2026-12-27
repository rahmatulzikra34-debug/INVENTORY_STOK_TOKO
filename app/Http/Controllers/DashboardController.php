<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\PurchaseOrder;

class DashboardController extends Controller
{
    public function index()
    {
        $p = Produk::all();
        return view('dashboard', [
            'produk' => $p->sortBy([fn ($a, $b) => ($a->stok == 0) <=> ($b->stok == 0), fn ($a, $b) => strcasecmp($a->nama, $b->nama)]),
            'nilai' => $p->sum(fn ($x) => $x->stok * $x->harga_beli),
            'menipis' => $p->filter(fn ($x) => $x->stok <= $x->stok_min)->values(),
            'poAktif' => PurchaseOrder::where('status', '<', 4)->count(),
            'kategori' => $p->groupBy('kategori')->map->sum('stok'),
        ]);
    }
}
