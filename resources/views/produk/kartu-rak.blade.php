<div class="it {{ $p->stok == 0 ? 'no' : ($p->stok <= $p->stok_min ? 'tipis' : '') }}">
<div class="sub">{{ $p->kategori }}</div><b>{{ $p->nama }}</b>
<div class="angka">{{ $p->stok }}<small>pcs</small></div>
<div class="bar"><span style="width:{{ min(100, $p->stok / max(1, $p->stok_min * 6) * 100) }}%"></span></div>
<div class="sub">{{ $p->sku }}, Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</div>
<a class="aks" href="{{ route('scan', ['kode' => $p->sku]) }}">{{ $p->stok == 0 ? 'Isi stok' : 'Ubah stok' }}</a></div>
