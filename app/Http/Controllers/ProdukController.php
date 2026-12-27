<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\Supplier;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index(Request $r)
    {
        $q = Produk::with('supplier')->orderBy('nama');
        if ($r->filled('q')) $q->where(fn ($w) => $w->where('nama', 'like', "%{$r->q}%")->orWhere('sku', 'like', "%{$r->q}%"));
        if ($r->filled('kategori')) $q->where('kategori', $r->kategori);
        if ($r->status === 'tersedia') $q->where('stok', '>', 0);
        if ($r->status === 'kosong') $q->where('stok', 0);
        return view('produk.index', ['produk' => $q->get(), 'kategori' => Produk::distinct()->pluck('kategori'), 'supplier' => Supplier::all()]);
    }
    public function store(Request $r)
    {
        $d = $r->validate(['nama' => 'required|max:100', 'kategori' => 'required|max:50', 'stok' => 'required|integer|min:0',
            'stok_min' => 'required|integer|min:0', 'harga_beli' => 'required|integer|min:0', 'harga_jual' => 'required|integer|min:0',
            'tgl_expired' => 'nullable|date', 'supplier_id' => 'nullable|exists:supplier,id']);
        DB::transaction(function () use ($d) {
            $stok = $d['stok']; $d['stok'] = 0;
            $d['sku'] = 'SKU-' . str_pad((Produk::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);
            $p = Produk::create($d);
            if ($stok > 0) StokService::ubah($p, $stok, 'Masuk', 'Stok awal');
        });
        return back()->with('ok', 'Produk ditambahkan');
    }
    public function edit(Produk $produk) { return view('produk.edit', ['p' => $produk, 'supplier' => Supplier::all()]); }
    public function update(Request $r, Produk $produk)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manajer']), 403);
        $d = $r->validate(['nama' => 'required|max:100', 'kategori' => 'required|max:50', 'stok_min' => 'required|integer|min:0',
            'harga_beli' => 'required|integer|min:0', 'harga_jual' => 'required|integer|min:0', 'tgl_expired' => 'nullable|date', 'supplier_id' => 'nullable|exists:supplier,id', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
        if ($r->hasFile('foto')) {
            $nama = $r->file('foto')->hashName();
            $r->file('foto')->move(public_path('foto'), $nama);
            $d['foto'] = $nama;
        }
        $produk->update($d);
        return redirect()->route('produk')->with('ok', 'Produk diperbarui');
    }
    public function destroy(Produk $produk)
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'manajer']), 403);
        if (\App\Models\KartuStok::where('produk_id', $produk->id)->exists() || \App\Models\PoItem::where('produk_id', $produk->id)->exists())
            return back()->withErrors('Produk punya riwayat stok atau PO, tidak bisa dihapus');
        $produk->delete();
        return back()->with('ok', 'Produk dihapus');
    }
}
