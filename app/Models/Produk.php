<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Produk extends Model
{
    protected $table = 'produk';
    protected $guarded = [];
    protected $casts = ['tgl_expired' => 'date', 'promo' => 'boolean'];
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function getStatusAttribute(): array
    {
        if ($this->stok == 0) return ['Habis', 'bd'];
        return $this->stok <= $this->stok_min ? ['Menipis', 'wn'] : ['Aman', 'ok'];
    }
    public function getSisaHariAttribute(): ?int
    {
        return $this->tgl_expired ? (int) now()->startOfDay()->diffInDays($this->tgl_expired, false) : null;
    }
}
