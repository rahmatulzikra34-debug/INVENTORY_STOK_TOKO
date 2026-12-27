<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KartuStok extends Model
{
    protected $table = 'kartu_stok';
    protected $guarded = [];
    public function produk() { return $this->belongsTo(Produk::class); }
}
