@extends('layouts.app')
@section('title', 'Purchase Order')
@section('content')
<div class="hd"><div><h1>Purchase Order</h1><div class="sub">Klik tombol untuk memajukan status PO</div></div></div>
<details class="c"><summary><b>+ Buat PO</b></summary><form method="POST" action="{{ route('po.store') }}" class="fr" style="margin-top:12px">@csrf
<select name="produk_id">@foreach($produk as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach</select><input type="number" name="qty" value="20" min="1" required><button class="btn">Simpan Draft</button></form></details>
@foreach($pos as $o)<div class="c"><div class="li" style="border:0;padding-top:0"><div><b>{{ $o->no_po }}</b> · {{ $o->supplier->nama }}
<div class="sub">{{ $o->items->map(fn($i) => $i->produk->nama . ' ×' . $i->qty)->implode(', ') }} · Rp {{ number_format($o->total, 0, ',', '.') }}</div></div>
<span class="b {{ $o->status == 4 ? 'ok' : 'ne' }}">{{ \App\Models\PurchaseOrder::STATUS[$o->status] }}</span></div>
<div class="tl">@foreach(\App\Models\PurchaseOrder::STATUS as $i => $s)<i class="{{ $i <= $o->status ? 'd' : '' }}"></i>@endforeach</div>
@if($o->status < 4)<form method="POST" action="{{ route('po.lanjut', $o) }}">@csrf<button class="btn sm">{{ \App\Models\PurchaseOrder::AKSI[$o->status] }}</button></form>
@else<span class="sub">Stok sudah masuk dan tercatat di kartu stok.</span>@endif</div>@endforeach
@endsection
