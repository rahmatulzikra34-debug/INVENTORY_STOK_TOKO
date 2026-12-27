@extends('layouts.app')
@section('content')
<section class="hero"><div><h1>Rak terisi,<br>toko tenang.</h1><p>Halo {{ explode(' ', auth()->user()->name)[0] }}. Ada {{ $menipis->count() }} barang yang menipis atau kosong dan perlu dipesan lagi.</p>
<a class="btn" href="{{ route('scan') }}">Scan barang</a><a class="btn" href="{{ route('produk') }}">Lihat data barang</a></div>
@php
  $jml = ['Aman' => [$produk->filter(fn ($x) => $x->stok > $x->stok_min)->count(), '#8aab61'],
          'Menipis' => [$produk->filter(fn ($x) => $x->stok > 0 && $x->stok <= $x->stok_min)->count(), '#e0a638'],
          'Kosong' => [$produk->where('stok', 0)->count(), '#d94f73']];
  $sedikit = $produk->where('stok', '>', 0)->sortBy('stok')->take(6);
  $maks = max(1, (int) $sedikit->max('stok'));
@endphp
<div style="background:#fffaf2;color:#331a24;border-radius:24px;padding:24px;align-self:center">
<h3 style="margin:0 0 14px">Ringkasan stok</h3>
<div style="display:flex;height:18px;border-radius:99px;overflow:hidden;background:#eee">@foreach($jml as $j)<span style="flex:{{ $j[0] }};background:{{ $j[1] }}"></span>@endforeach</div>
<div style="display:flex;gap:18px;flex-wrap:wrap;margin:10px 0 18px;font-weight:700">@foreach($jml as $nama => $j)<span><span style="color:{{ $j[1] }}">●</span> {{ $nama }} {{ $j[0] }}</span>@endforeach</div>
<div style="font-weight:700;margin-bottom:8px">Stok paling sedikit</div>
@forelse($sedikit as $x)
<div style="display:grid;grid-template-columns:minmax(0,150px) 1fr 34px;gap:10px;align-items:center;margin:7px 0;font-size:14px">
<span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $x->nama }}</span>
<span style="height:12px;border-radius:99px;background:#eef2e4"><span style="display:block;height:12px;border-radius:99px;width:{{ round($x->stok / $maks * 100) }}%;background:{{ $x->stok <= $x->stok_min ? '#e0a638' : '#8aab61' }}"></span></span>
<b style="text-align:right">{{ $x->stok }}</b></div>
@empty
<div>Belum ada barang yang tersedia.</div>
@endforelse
</div></section>
<div class="grid">
<div class="c k"><div class="ic i1" aria-hidden="true">💰</div><div><div class="sub">Nilai inventori</div><div class="v">Rp {{ number_format($nilai, 0, ',', '.') }}</div></div></div>
<div class="c k"><div class="ic i2" aria-hidden="true">⚠️</div><div><div class="sub">Stok menipis</div><div class="v">{{ $menipis->count() }} produk</div></div></div>
<div class="c k"><div class="ic i3" aria-hidden="true">🫙</div><div><div class="sub">Barang kosong</div><div class="v">{{ $produk->where('stok', 0)->count() }} produk</div></div></div>
<div class="c k"><div class="ic i4" aria-hidden="true">📦</div><div><div class="sub">Barang tersedia</div><div class="v">{{ $produk->where('stok', '>', 0)->count() }} produk</div></div></div></div>
<div class="c"><div class="hd"><div><h3 style="margin:0">Rak gudang</h3><div class="sub">{{ $produk->where('stok', '>', 0)->count() }} barang tersedia, {{ $produk->where('stok', 0)->count() }} kosong</div></div><a href="{{ route('produk') }}">Lihat semua produk</a></div>
<div class="shelf">@foreach($produk as $p)@include('produk.kartu-rak')@endforeach</div></div>
<div class="c"><h3>Perlu diisi ulang</h3>
@forelse($menipis as $p)<div class="li"><div><b>{{ $p->nama }}</b><div class="sub">Stok {{ $p->stok }}, minimum {{ $p->stok_min }}</div></div><a class="aks" href="{{ route('scan', ['kode' => $p->sku]) }}">Isi stok</a></div>
@empty<div class="sub">Semua stok aman 🎉</div>@endforelse</div>
@endsection
