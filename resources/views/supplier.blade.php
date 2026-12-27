@extends('layouts.app')
@section('title', 'Supplier')
@section('content')
<div class="hd"><h1>Supplier</h1></div>
<details class="c"><summary><b>+ Tambah supplier</b></summary><form method="POST" action="{{ route('supplier.store') }}" class="fr" style="margin-top:12px">@csrf
<input name="nama" placeholder="Nama supplier" required><input name="kontak" placeholder="Kontak"><input type="number" name="lead_time" value="3" min="0" max="60" title="Lead time (hari)" required><button class="btn">Simpan</button></form></details>
<div class="grid">@foreach($supplier as $s)<div class="c"><b>{{ $s->nama }}</b><div class="sub">{{ $s->kontak }}<br>Lead time {{ $s->lead_time }} hari<br>{{ $s->produk_count }} produk</div>
<details style="margin:10px 0 0"><summary>Ubah</summary><form method="POST" action="{{ route('supplier.update', $s) }}" style="margin-top:8px">@csrf @method('PUT')
<label>Nama<input name="nama" value="{{ $s->nama }}" required></label><label>Kontak<input name="kontak" value="{{ $s->kontak }}"></label><label>Lead time (hari)<input type="number" name="lead_time" value="{{ $s->lead_time }}" min="0" max="60" required></label><br><button class="btn sm">Simpan</button></form>
<form method="POST" action="{{ route('supplier.destroy', $s) }}" onsubmit="return confirm('Hapus supplier ini?')" style="margin-top:8px">@csrf @method('DELETE')<button class="lnk2">Hapus supplier</button></form></details></div>@endforeach</div>
@endsection
