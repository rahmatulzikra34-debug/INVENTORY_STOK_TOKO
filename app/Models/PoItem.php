<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PoItem extends Model
{
    protected $table = 'po_item';
    protected $guarded = [];
    public function produk() { return $this->belongsTo(Produk::class); }
}
