<?php
namespace App\Services;
use App\Models\KartuStok;
use App\Models\Produk;

class StokService
{
    /** Ubah stok + catat kartu stok. Panggil di dalam DB::transaction. */
    public static function ubah(Produk $p, int $delta, string $tipe, string $ref): void
    {
        if ($p->stok + $delta < 0) throw new \RuntimeException("Stok {$p->nama} tidak cukup");
        $p->stok += $delta;
        $p->save();
        KartuStok::create(['produk_id' => $p->id, 'tipe' => $tipe, 'referensi' => $ref, 'qty' => abs($delta), 'saldo' => $p->stok]);
    }
}
