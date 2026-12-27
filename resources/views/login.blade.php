@extends('layouts.app')
@section('title', 'Masuk')
@push('css')
<style>
body{background:var(--bg)}
.lw{min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr}
.lp{position:relative;overflow:hidden;color:#34452c;padding:48px 56px;display:flex;flex-direction:column;justify-content:center;gap:28px;background:linear-gradient(180deg,#c9dbac 0 36%,#fff8f1 52%,#f8bccb 76%,#f4a6b8)}
.lp::before,.lp::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.1)}
.lp::before{width:420px;height:420px;top:-140px;right:-120px}.lp::after{width:300px;height:300px;bottom:-100px;left:-80px;background:rgba(255,255,255,.08)}
.lp>*{position:relative;z-index:1}
.br{display:flex;align-items:center;gap:12px;font-weight:800;font-size:18px}.br i{width:46px;height:46px;border-radius:14px;background:#fff;display:grid;place-items:center;font-style:normal;font-size:24px;backdrop-filter:blur(6px)}
.lp h2{font-size:40px;line-height:1.15;margin:0;font-weight:800;letter-spacing:-.02em;max-width:460px}
.lp p{margin:0;max-width:440px;color:#3f4a35;font-size:16px}
.ft2{list-style:none;margin:0;padding:0;display:grid;gap:12px}.ft2 li{display:flex;gap:12px;align-items:center;font-weight:600}
.ft2 span{width:28px;height:28px;border-radius:50%;background:#fff;display:grid;place-items:center;flex:none;font-size:14px}
.mini{display:flex;gap:12px;flex-wrap:wrap}.mini div{background:rgba(255,255,255,.6);border:1px solid #fff;border-radius:16px;padding:12px 16px;backdrop-filter:blur(8px)}
.mini b{display:block;font-size:22px}.mini small{color:#3f4a35}
.rp{display:grid;place-items:center;padding:32px}
.fc{width:100%;max-width:410px}
.fc h1{font-size:30px}.fc .sub{margin:6px 0 24px;font-size:14px}
.fld{position:relative;margin-bottom:16px}.fld label{margin-bottom:6px;color:var(--tx)}
.fld input{width:100%;padding:13px 14px 13px 44px;margin:0}
.fld .ik{position:absolute;left:14px;bottom:14px;width:18px;height:18px;stroke:var(--mu);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;pointer-events:none}
.eye{all:unset;position:absolute;right:12px;bottom:11px;cursor:pointer;color:var(--ac);font-size:12px;font-weight:700;padding:4px 6px;border-radius:8px}
.eye:focus-visible{outline:3px solid rgba(201,79,115,.35)}
.rm{display:flex;align-items:center;gap:8px;font-size:14px;color:var(--mu);margin:2px 0 20px;font-weight:500}.rm input{width:18px;height:18px;padding:0;margin:0;accent-color:#b83e63}
.go{width:100%;text-align:center;padding:14px;font-size:15px}
.demo{margin-top:26px;padding-top:18px;border-top:1px dashed var(--ln)}.demo small{display:block;color:var(--mu);margin-bottom:10px}
.chips{display:flex;gap:8px;flex-wrap:wrap}.chip{all:unset;cursor:pointer;padding:7px 14px;border-radius:99px;font-size:13px;font-weight:700;background:var(--ac2);color:var(--ac)}.chip:hover{filter:brightness(.96)}.chip:focus-visible{outline:3px solid rgba(201,79,115,.35)}
@media(max-width:900px){.lw{grid-template-columns:1fr}.lp{padding:32px 24px;gap:18px}.lp h2{font-size:26px}.mini,.ft2{display:none}}
</style>
@endpush
@section('content')
<div class="lw">
<section class="lp" aria-label="Tentang aplikasi">
<div class="br"><i>🍓</i>Inventory Stok Toko</div>
<h2>Kelola stok toko jadi lebih mudah dan rapi</h2>
<p>Pantau barang, pesan ke supplier, dan catat setiap barang masuk dan keluar dalam satu tempat.</p>
<ul class="ft2"><li><span>✓</span>Scan barang masuk dan keluar</li><li><span>✓</span>Peringatan stok menipis dan kosong</li><li><span>✓</span>Purchase order dan laporan</li></ul>
</section>
<section class="rp"><form method="POST" action="{{ route('login') }}" class="fc">@csrf
<h1>Selamat datang 🍵</h1><p class="sub">Masuk untuk mengelola stok dan pembelian toko Anda.</p>
@if($errors->any())<div class="al bd">⚠ {{ $errors->first() }}</div>@endif
<div class="fld"><label for="email">Email</label><svg class="ik" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
<input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@toko.com" required autofocus autocomplete="username"></div>
<div class="fld"><label for="password">Password</label><svg class="ik" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
<input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password"><button type="button" class="eye" id="eye" aria-label="Tampilkan password">Lihat</button></div>
<label class="rm"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
<button class="btn go">Masuk</button>
@if(app()->environment('local'))
<div class="demo"><small>Akun demo (klik untuk mengisi otomatis)</small><div class="chips">
<button type="button" class="chip" data-e="admin@toko.test">Admin</button><button type="button" class="chip" data-e="manajer@toko.test">Manajer</button></div></div>
@endif
</form></section></div>
<script>
const pw=document.getElementById('password'),eye=document.getElementById('eye');
eye.addEventListener('click',()=>{const s=pw.type==='password';pw.type=s?'text':'password';eye.textContent=s?'Sembunyikan':'Lihat';eye.setAttribute('aria-label',s?'Sembunyikan password':'Tampilkan password')});
document.querySelectorAll('.chip').forEach(c=>c.addEventListener('click',()=>{document.getElementById('email').value=c.dataset.e;pw.value='password';pw.focus()}));
</script>
@endsection
