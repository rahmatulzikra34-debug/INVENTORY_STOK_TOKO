@extends('layouts.app')
@section('title', 'Scan Barang')
@section('content')
<div class="hd"><div><h1>Scan barang 🍓</h1><div class="sub">Pakai kamera, alat scanner, atau ketik kode SKU</div></div></div>
<div class="g2">
<div class="c">
<form method="GET" id="cari" class="fr"><input id="kode" name="kode" placeholder="Scan atau ketik kode, lalu Enter" autofocus autocomplete="off" required><button class="btn">Cari</button></form>
<p><button type="button" class="btn s" id="kamera">Nyalakan kamera</button></p>
<div id="reader" style="max-width:100%"></div><div class="sub" id="pesan" role="status"></div>
</div>
<div class="c">
@if($p)
<h3>{{ $p->nama }}</h3><div class="sub">{{ $p->sku }}{{ $p->barcode ? ', barcode ' . $p->barcode : '' }}</div>
<div class="v">Stok {{ $p->stok }}</div><p><span class="b {{ $p->status[1] }}">{{ $p->status[0] }}</span></p>
<form method="POST" action="{{ route('scan.stok', $p) }}" class="fr">@csrf
<input type="number" name="qty" value="1" min="1" required aria-label="Jumlah">
<button class="btn" name="tipe" value="Masuk">Barang masuk</button><button class="btn s" name="tipe" value="Keluar">Barang keluar</button></form>
@elseif($kode !== '')
<h3>Kode {{ $kode }} belum dikenal</h3><p class="sub">Pilih barangnya sekali saja. Scan berikutnya langsung dikenali.</p>
<form method="POST" action="{{ route('scan.hubungkan') }}" class="fr">@csrf<input type="hidden" name="kode" value="{{ $kode }}">
<select name="produk_id" required aria-label="Barang"><option value="">Pilih barang</option>@foreach($semua as $b)<option value="{{ $b->id }}">{{ $b->nama }}</option>@endforeach</select><button class="btn">Simpan barcode</button></form>
@else
<div class="sub">Hasil scan muncul di sini.</div>
@endif
</div></div>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.getElementById('kamera').addEventListener('click', async e => {
  const tombol = e.target, pesan = document.getElementById('pesan');
  tombol.disabled = true;
  try {
    const cam = new Html5Qrcode('reader');
    let selesai = false;
    await cam.start({ facingMode: 'environment' }, { fps: 15, qrbox: (w, h) => ({ width: Math.floor(w * 0.95), height: Math.floor(h * 0.6) }),
      videoConstraints: { facingMode: 'environment', width: { ideal: 1920 }, height: { ideal: 1080 } } }, teks => {
      if (selesai) return;
      selesai = true;
      document.getElementById('kode').value = teks;
      document.getElementById('cari').submit();
    });
    pesan.textContent = 'Arahkan barcode ke kotak.';
  } catch (err) {
    tombol.disabled = false;
    pesan.textContent = 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser dan cek koneksi internet.';
  }
});
</script>
@endsection
