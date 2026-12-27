<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\PurchaseOrder;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        return view('po.index', ['pos' => PurchaseOrder::with('supplier', 'items.produk')->latest('id')->get(), 'produk' => Produk::orderBy('nama')->get()]);
    }
    public function store(Request $r)
    {
        $d = $r->validate(['produk_id' => 'required|exists:produk,id', 'qty' => 'required|integer|min:1']);
        $p = Produk::findOrFail($d['produk_id']);
        if (! $p->supplier_id) return back()->withErrors('Produk belum punya supplier');
        $po = PurchaseOrder::create(['no_po' => 'PO-' . str_pad((PurchaseOrder::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT),
            'supplier_id' => $p->supplier_id, 'user_id' => auth()->id()]);
        $po->items()->create(['produk_id' => $p->id, 'qty' => $d['qty']]);
        return redirect()->route('po')->with('ok', "{$po->no_po} dibuat sebagai Draft");
    }
    public function lanjut(PurchaseOrder $po)
    {
        if ($po->status >= 4) return back()->withErrors('PO sudah selesai');
        if ($po->status == 1 && ! in_array(auth()->user()->role, ['admin', 'manajer'])) return back()->withErrors('Hanya manajer yang dapat menyetujui PO');
        DB::transaction(function () use ($po) {
            $po->increment('status');
            if ($po->status == 4) foreach ($po->items as $i) {
                $p = Produk::lockForUpdate()->find($i->produk_id);
                $p->tgl_expired = ($p->tgl_expired && $p->tgl_expired->gt(now()->addDays(180))) ? $p->tgl_expired : now()->addDays(180);
                StokService::ubah($p, $i->qty, 'Masuk', $po->no_po);
            }
        });
        return back()->with('ok', 'Status PO: ' . PurchaseOrder::STATUS[$po->status]);
    }
}
