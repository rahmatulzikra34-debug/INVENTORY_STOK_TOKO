<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseOrder extends Model
{
    public const STATUS = ['Draft', 'Diajukan', 'Disetujui', 'Dipesan', 'Diterima'];
    public const AKSI = ['Ajukan', 'Setujui', 'Tandai dipesan', 'Terima barang'];
    protected $table = 'purchase_order';
    protected $guarded = [];
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function items() { return $this->hasMany(PoItem::class); }
    public function getTotalAttribute(): int { return $this->items->sum(fn ($i) => $i->qty * $i->produk->harga_beli); }
}
