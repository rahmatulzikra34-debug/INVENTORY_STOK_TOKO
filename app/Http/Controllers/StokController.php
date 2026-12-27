<?php
namespace App\Http\Controllers;
use App\Models\KartuStok;
use App\Models\Produk;
use App\Models\Supplier;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function kartu()
    {
        return view('kartu', ['log' => KartuStok::with('produk')->when(request('produk'), fn ($q, $id) => $q->where('produk_id', $id))->latest('id')->limit(100)->get(), 'produk' => Produk::orderBy('nama')->get()]);
    }
    public function opname() { return view('opname', ['produk' => Produk::orderBy('nama')->get()]); }
    public function opnameSimpan(Request $r)
    {
        $r->validate(['fisik' => 'required|array', 'fisik.*' => 'required|integer|min:0']);
        $n = 0;
        DB::transaction(function () use ($r, &$n) {
            foreach ($r->fisik as $id => $f) {
                $p = Produk::lockForUpdate()->find($id);
                if (! $p || (int) $f === $p->stok) continue;
                StokService::ubah($p, (int) $f - $p->stok, (int) $f > $p->stok ? 'Masuk' : 'Keluar', 'Opname'); $n++;
            }
        });
        return back()->with('ok', $n ? "$n produk disesuaikan" : 'Tidak ada selisih');
    }
    public function supplier() { return view('supplier', ['supplier' => Supplier::withCount('produk')->get()]); }
}
