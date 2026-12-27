@extends('layouts.app')
@section('title', 'Stok Opname')
@section('content')
<form method="POST" action="{{ route('opname.simpan') }}">@csrf
<div class="hd"><div><h1>Stok Opname</h1><div class="sub">Isi hitungan fisik, selisih otomatis menyesuaikan stok</div></div><button class="btn">Terapkan selisih</button></div>
<div class="c tw"><table><tr><th>Produk</th><th>Stok sistem</th><th>Hitung fisik</th></tr>
@foreach($produk as $p)<tr><td><b>{{ $p->nama }}</b></td><td>{{ $p->stok }}</td><td><input type="number" min="0" name="fisik[{{ $p->id }}]" value="{{ $p->stok }}" style="width:110px"></td></tr>@endforeach</table></div></form>
@endsection
