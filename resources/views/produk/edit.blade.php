@extends('layouts.app')
@section('title', 'Edit produk')
@section('content')
<div class="hd"><div><h1>Edit produk</h1><div class="sub">{{ $p->sku }} · stok {{ $p->stok }} (ubah stok lewat PO, kasir, atau opname)</div></div></div>
<form method="POST" action="{{ route('produk.update', $p) }}" class="c">@csrf @method('PUT')
<div class="grid">
<label>Nama<input name="nama" value="{{ old('nama', $p->nama) }}" required></label>
<label>Kategori<input name="kategori" value="{{ old('kategori', $p->kategori) }}" required></label>
<label>Stok minimum<input type="number" name="stok_min" value="{{ old('stok_min', $p->stok_min) }}" min="0" required></label>
<label>Harga beli<input type="number" name="harga_beli" value="{{ old('harga_beli', $p->harga_beli) }}" min="0" required></label>
<label>Harga jual<input type="number" name="harga_jual" value="{{ old('harga_jual', $p->harga_jual) }}" min="0" required></label>

<label>Supplier<select name="supplier_id"><option value="">-</option>@foreach($supplier as $s)<option value="{{ $s->id }}" @selected(old('supplier_id', $p->supplier_id) == $s->id)>{{ $s->nama }}</option>@endforeach</select></label></div>
<button class="btn">Simpan</button> <a href="{{ route('produk') }}">Batal</a></form>
@endsection
