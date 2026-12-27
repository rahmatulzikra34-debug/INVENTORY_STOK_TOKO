@extends('layouts.app')
@section('title', 'Kartu Stok')
@section('content')
<div class="hd"><div><h1>Kartu Stok</h1><div class="sub">Riwayat keluar masuk barang</div></div></div>
<form method="GET" class="fr" style="margin-bottom:14px"><select name="produk" onchange="this.form.submit()" aria-label="Barang"><option value="">Semua barang</option>@foreach($produk as $p)<option value="{{ $p->id }}" @selected(request('produk') == $p->id)>{{ $p->nama }}</option>@endforeach</select></form>
<div class="c tw"><table><tr><th>Waktu</th><th>Produk</th><th>Tipe</th><th>Referensi</th><th>Qty</th><th>Saldo</th></tr>
@foreach($log as $l)<tr><td>{{ $l->created_at->format('d/m H:i') }}</td><td>{{ $l->produk->nama }}</td><td><span class="b {{ $l->tipe == 'Keluar' ? 'bd' : 'ok' }}">{{ $l->tipe }}</span></td><td>{{ $l->referensi }}</td><td>{{ $l->qty }}</td><td>{{ $l->saldo }}</td></tr>@endforeach</table></div>
@endsection
