<?php
namespace App\Http\Controllers;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private function rules(): array { return ['nama' => 'required|max:100', 'kontak' => 'nullable|max:50', 'lead_time' => 'required|integer|min:0|max:60']; }
    public function index() { return view('supplier', ['supplier' => Supplier::withCount('produk')->orderBy('nama')->get()]); }
    public function store(Request $r) { Supplier::create($r->validate($this->rules())); return back()->with('ok', 'Supplier ditambahkan'); }
    public function update(Request $r, Supplier $supplier) { $supplier->update($r->validate($this->rules())); return back()->with('ok', 'Supplier diperbarui'); }
    public function destroy(Supplier $supplier)
    {
        if ($supplier->produk()->exists() || \App\Models\PurchaseOrder::where('supplier_id', $supplier->id)->exists()) return back()->withErrors('Supplier masih dipakai produk atau PO');
        $supplier->delete();
        return back()->with('ok', 'Supplier dihapus');
    }
}
