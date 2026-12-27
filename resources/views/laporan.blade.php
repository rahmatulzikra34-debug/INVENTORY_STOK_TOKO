@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="hd"><div><h1>Laporan</h1><div class="sub">Per {{ now()->format('d/m/Y H:i') }}</div></div>
<div class="fr noprint"><button class="btn s" onclick="window.print()">Cetak / simpan PDF</button>
<a class="btn" href="{{ route('laporan.csv', 'stok') }}">CSV Stok</a><a class="btn" href="{{ route('laporan.csv', 'pembelian') }}">CSV Pembelian</a><a class="btn" href="{{ route('laporan.csv', 'kartu') }}">CSV Kartu Stok</a></div></div>
<div class="grid"><div class="c"><div class="sub">Nilai persediaan</div><div class="v">Rp {{ number_format($nilai, 0, ',', '.') }}</div></div>
<div class="c"><div class="sub">Jumlah produk</div><div class="v">{{ $produk->count() }}</div></div>
<div class="c"><div class="sub">PO dibuat</div><div class="v">{{ $pos->count() }}</div></div></div>
<div class="c tw"><h3>Laporan stok</h3><table><tr><th>SKU</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga beli</th><th>Nilai</th></tr>
@foreach($produk as $p)<tr><td>{{ $p->sku }}</td><td>{{ $p->nama }}</td><td>{{ $p->kategori }}</td><td>{{ $p->stok }}</td><td>{{ number_format($p->harga_beli, 0, ',', '.') }}</td><td>{{ number_format($p->stok * $p->harga_beli, 0, ',', '.') }}</td></tr>@endforeach</table></div>
<div class="c tw"><h3>Laporan pembelian</h3><table><tr><th>No. PO</th><th>Tanggal</th><th>Supplier</th><th>Status</th><th>Total</th></tr>
@foreach($pos as $o)<tr><td>{{ $o->no_po }}</td><td>{{ $o->created_at->format('d/m/Y') }}</td><td>{{ $o->supplier->nama }}</td><td>{{ \App\Models\PurchaseOrder::STATUS[$o->status] }}</td><td>{{ number_format($o->total, 0, ',', '.') }}</td></tr>@endforeach</table></div>
@endsection
