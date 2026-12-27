@extends('layouts.app')
@section('title', 'Produk')
@section('content')
<div class="hd"><div><h1>Data barang</h1><div class="sub">{{ $produk->count() }} barang</div></div></div>
<div class="tabs">@foreach(['' => 'Semua', 'tersedia' => 'Tersedia', 'kosong' => 'Kosong'] as $v => $l)<a href="{{ route('produk', ['status' => $v]) }}" class="{{ request('status', '') == $v ? 'on' : '' }}">{{ $l }}</a>@endforeach</div>
<form method="GET" class="fr" style="margin-bottom:14px"><input type="hidden" name="status" value="{{ request('status') }}"><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau SKU…">
<select name="kategori" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach($kategori as $k)<option @selected(request('kategori') == $k)>{{ $k }}</option>@endforeach</select><button class="btn s">Cari</button></form>
<details class="c"><summary><b>+ Tambah produk</b></summary><form method="POST" action="{{ route('produk.store') }}" class="fr" style="margin-top:12px">@csrf
<input name="nama" placeholder="Nama" required><input name="kategori" placeholder="Kategori" required><input type="number" name="stok" placeholder="Stok awal" value="0" min="0" required>
<input type="number" name="stok_min" placeholder="Stok min." value="10" min="0" required><input type="number" name="harga_beli" placeholder="Harga beli" min="0" required><input type="number" name="harga_jual" placeholder="Harga jual" min="0" required>
<select name="supplier_id"><option value="">Supplier</option>@foreach($supplier as $s)<option value="{{ $s->id }}">{{ $s->nama }}</option>@endforeach</select><button class="btn">Simpan</button></form></details>
<div class="c tw"><table class="tb"><tr><th>Kode</th><th>Nama barang</th><th>Kategori</th><th>Harga beli</th><th>Harga jual</th><th>Stok</th><th class="noprint">Aksi</th></tr>
@forelse($produk as $p)
<tr><td>{{ $p->sku }}</td><td><b>{{ $p->nama }}</b></td><td>{{ $p->kategori }}</td>
<td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td><td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
<td><span class="pil" style="background:{{ $p->stok == 0 ? '#fde3e9;color:#8c2b4a' : ($p->stok <= $p->stok_min ? '#fdf0d0;color:#7a4e08' : '#e4efd3;color:#35501f') }}">{{ $p->stok == 0 ? 'Kosong' : $p->stok . ' pcs' }}</span></td>
<td class="noprint" style="white-space:nowrap"><a class="aks" href="{{ route('produk.edit', $p) }}">Edit</a>
<form method="POST" action="{{ route('produk.destroy', $p) }}" style="display:inline" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="aks h">Hapus</button></form></td></tr>
@empty<tr><td colspan="7">Tidak ada hasil.</td></tr>@endforelse</table></div>
@endsection
