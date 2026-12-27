<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Dashboard') · Inventory Stok Toko</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Young+Serif&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#fbfaf3;--card:#fff;--tx:#34452c;--mu:#6b7862;--ln:#e8eddc;--ac:#b83e63;--ac2:#fdebef;--matcha:#a9c48a;--matcha2:#e8f0da;--berry:#f4a6b8;
--g:linear-gradient(135deg,#c94f73,#b83e63);--sh:0 10px 28px rgba(122,150,90,.12);
--ok:#46682f;--okb:#e4efd3;--wn:#8a5a10;--wnb:#fdf0d0;--bd:#b3365a;--bdb:#fde3e9}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:var(--bg);color:var(--tx);font:15px/1.55 Nunito,system-ui,Segoe UI,Arial,sans-serif}
.app{display:flex;min-height:100vh}
nav{width:250px;background:linear-gradient(180deg,#d5e3bd 0%,#e9f0da 38%,#fffaf4 60%,#fde1e8 80%,#f9c6d2 100%);color:#3b4f30;padding:22px 14px;position:sticky;top:0;height:100vh;flex:none;display:flex;flex-direction:column;gap:4px;overflow-y:auto}
.lg{color:#34452c;font-family:Fredoka,sans-serif;font-weight:800;font-size:16px;padding:2px 10px 22px;display:flex;gap:11px;align-items:center;line-height:1.2}
.lg i{background:var(--g);width:38px;height:38px;border-radius:12px;display:grid;place-items:center;font-style:normal;flex:none;box-shadow:0 6px 16px rgba(201,79,115,.3)}
nav a{color:inherit;text-decoration:none;padding:10px 12px;border-radius:12px;font-size:14px;font-weight:500;display:flex;align-items:center;gap:12px;transition:background .15s}
nav a svg{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
nav a:hover{background:rgba(255,255,255,.65)}nav a.on{background:#fff;color:var(--ac);font-weight:800;box-shadow:0 6px 16px rgba(122,150,90,.22)}
.ft{margin-top:auto;padding:14px 8px 0;border-top:1px dashed rgba(59,79,48,.3);font-size:13px;display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.av{width:36px;height:36px;border-radius:50%;background:var(--g);color:#fff;display:grid;place-items:center;font-weight:700;flex:none}
.ft small{display:block;color:#6d4c55;text-transform:capitalize}
.lnk{all:unset;cursor:pointer;color:#8c2b4a;font-size:12px;text-decoration:underline;margin-left:auto}
main{flex:1;padding:30px 34px;min-width:0;max-width:1240px}
.hd{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:22px}
h1,h3,.v{font-family:Fredoka,Nunito,sans-serif}h1{font-size:30px;margin:0;font-weight:600}h3{margin:0 0 14px;font-size:16px;font-weight:700}.sub{color:var(--mu);font-size:13px}
.grid{display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));margin-bottom:16px}.g2{display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(330px,1fr));margin-bottom:16px}
.c{background:var(--card);border:1px solid var(--ln);border-radius:20px;padding:20px;margin-bottom:16px;box-shadow:var(--sh)}.grid .c,.g2 .c{margin:0}
.k{display:flex;gap:14px;align-items:center;transition:transform .15s}.k:hover{transform:translateY(-2px)}
.ic{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:22px;flex:none}
.i1,.i4{background:var(--matcha2)}.i2,.i3{background:var(--ac2)}
.v{font-size:24px;font-weight:800;letter-spacing:-.02em}
.tw{overflow-x:auto}table{width:100%;border-collapse:collapse;font-size:14px}
th{text-align:left;color:var(--mu);font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:10px 12px;border-bottom:1px solid var(--ln)}
td{padding:12px;border-bottom:1px solid var(--ln);white-space:nowrap}tr:last-child td{border:0}tbody tr:hover td,table tr:hover td{background:var(--ac2)}
.b{padding:4px 11px;border-radius:99px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:6px}.b::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.ok{background:var(--okb);color:var(--ok)}.wn{background:var(--wnb);color:var(--wn)}.bd{background:var(--bdb);color:var(--bd)}.ne{background:var(--ac2);color:var(--ac)}
.btn{all:unset;display:inline-block;cursor:pointer;background:var(--g);color:#fff;padding:10px 18px;border-radius:12px;font-weight:700;font-size:14px;box-shadow:0 6px 16px rgba(201,79,115,.3);transition:transform .15s,filter .15s}
.btn:hover{transform:translateY(-1px);filter:brightness(1.08)}.btn.sm{padding:7px 13px;font-size:13px;border-radius:10px}.btn.s{background:var(--ac2);color:var(--ac);box-shadow:none}
.btn.s:hover{background:#fbdce4}
.shelf{display:grid;gap:12px;grid-template-columns:repeat(auto-fill,minmax(165px,1fr))}
.it{border-radius:22px;padding:15px;background:var(--matcha2);display:flex;flex-direction:column;gap:6px;overflow-wrap:anywhere}
.it:nth-child(even){background:var(--ac2)}.it em{font-style:normal;font-size:30px}.it b{line-height:1.3}
.it .b{align-self:flex-start;background:#fff}.it.no{background:#fff;border:2px dashed var(--ln);color:var(--mu)}.it.no em{filter:grayscale(1);opacity:.45}.it.no .b{background:var(--bdb)}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}.tabs a{padding:8px 16px;border-radius:99px;background:var(--matcha2);color:var(--tx);font-weight:700;text-decoration:none}.tabs a.on{background:var(--ac);color:#fff}
.btn:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid rgba(201,79,115,.35);outline-offset:2px}
input,select{font:inherit;color:var(--tx);background:var(--card);border:1.5px solid var(--ln);border-radius:12px;padding:10px 13px;min-width:0}
input:focus,select:focus{border-color:var(--ac);outline:none;box-shadow:0 0 0 4px rgba(201,79,115,.14)}
.fr{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.fr input,.fr select{flex:1;min-width:130px}
label{display:block;font-size:13px;font-weight:600;color:var(--mu)}label input,label select{display:block;width:100%;margin-top:5px}
.li{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid var(--ln)}.li:last-child{border:0}
.bars{display:flex;gap:14px;align-items:flex-end;height:160px}.bars div{flex:1;text-align:center;font-size:12px;color:var(--mu)}.bars i{display:block;background:linear-gradient(180deg,#f4a6b8 0 30%,#a9c48a 30%);border-radius:10px 10px 4px 4px;margin-bottom:8px}
.tl{display:flex;gap:5px;margin:8px 0 12px}.tl i{height:7px;flex:1;border-radius:6px;background:var(--ln)}.tl i.d{background:var(--g)}
.al{padding:13px 18px;border-radius:14px;margin-bottom:16px;font-weight:600;border-left:5px solid currentColor}
details>summary{cursor:pointer;list-style:none}details>summary::-webkit-details-marker{display:none}details[open]>summary{margin-bottom:6px}
a{color:var(--ac)}.lnk2{all:unset;cursor:pointer;color:var(--bd);text-decoration:underline;font-weight:600}
@media print{nav,.noprint{display:none!important}main{padding:0}body{background:#fff;color:#000}.c{box-shadow:none}}
/* gaya editorial */
h1,h2,h3,.v,.lg{font-family:'Young Serif',Georgia,serif!important;font-weight:400!important}h1{font-size:38px}h3{font-size:22px}
.app{display:grid;grid-template-columns:250px minmax(0,1fr);min-height:100vh}
.app nav{position:sticky;top:0;height:100vh;width:auto;overflow-y:auto;display:flex;flex-direction:column;gap:6px;padding:22px 16px;background:#331a24;color:#fdeee6}
.app .lg{color:#fdeee6;padding:0 4px 20px}.app nav a{border-radius:14px;padding:13px 14px}
.app nav a:hover{background:rgba(255,255,255,.1)}.app nav a.on{background:#cfe0ae;color:#2c3d1f;box-shadow:none}
.app .ft{margin-top:auto}.app .ft small,.app .lnk{color:#f6c3cf}
.app main{width:100%;max-width:1280px;margin:0 auto;padding:30px clamp(16px,3vw,40px)}
.c{box-shadow:none;border-radius:22px}.btn{border-radius:99px;box-shadow:none;background:#b83e63}.btn.s{background:var(--matcha2);color:#2c3d1f}
.hero{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:26px;background:#331a24;color:#fdeee6;border-radius:28px;padding:32px;margin-bottom:24px}
.hero h1{font-size:clamp(34px,3.6vw,52px);line-height:1.1;margin:0 0 14px}.hero p{color:#f2d5da;max-width:420px}
.hero .btn{background:#fbe9d8;color:#331a24;margin:0 8px 8px 0}
.sorot{border-radius:24px;overflow:hidden;background:linear-gradient(135deg,#a9c48a,#f4a6b8);min-height:280px;position:relative;display:grid;place-items:center;font-size:120px}
.sorot img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.sorot span{position:absolute;left:16px;bottom:16px;background:#331a24;border-radius:99px;padding:8px 16px;font-size:14px;font-weight:700}
.shelf{grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
.it,.it:nth-child(even){background:#fff;border:1px solid var(--ln);padding:10px 10px 16px}
.it .foto{aspect-ratio:4/3;border-radius:16px;background:var(--matcha2);display:grid;place-items:center;font-size:64px;overflow:hidden}
.it:nth-child(even) .foto{background:var(--ac2)}.it .foto img{width:100%;height:100%;object-fit:cover}
.it b{font:400 20px/1.3 'Young Serif',Georgia,serif;padding:4px 6px 0}.it>.sub{padding:0 6px}.it>.b{margin-left:6px}
.it.no .foto{filter:grayscale(1);opacity:.45}
.tb td{vertical-align:middle}.tb .th{width:56px;height:44px;border-radius:12px;object-fit:cover;display:block;background:var(--matcha2)}
.pil{display:inline-block;white-space:nowrap;border-radius:99px;padding:5px 12px;font-weight:800;font-size:13px}
.aks{display:inline-block;border:1px solid var(--ln);background:#fff;border-radius:12px;padding:7px 12px;cursor:pointer;color:#2c3d1f;font:700 13px Nunito,sans-serif;text-decoration:none}.aks.h{color:#b3365a;border-color:#f4a6b8}
@media(max-width:860px){.app{display:block}.app nav{position:static;height:auto;flex-direction:row;flex-wrap:wrap}.app .ft{margin:0;width:100%}}
body{background:radial-gradient(700px 420px at 100% 0,#fde1e8,transparent),radial-gradient(700px 500px at 0 100%,#e3eecd,transparent),#fbfaf3}
.hero{background:linear-gradient(135deg,#331a24 0%,#5b2a3d 60%,#48602f 100%);box-shadow:0 18px 40px rgba(51,26,36,.25)}
.k{transition:transform .2s}.k:hover{transform:translateY(-4px)}
.grid .k:nth-child(odd){background:linear-gradient(135deg,#fff,#e8f0da)}.grid .k:nth-child(even){background:linear-gradient(135deg,#fff,#fde3ea)}
.shelf{grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:16px}
.it,.it:nth-child(even){padding:18px;border:0;background:#eef4e2;transition:transform .2s,box-shadow .2s}
.it:hover{transform:translateY(-4px);box-shadow:0 12px 24px rgba(51,26,36,.12)}
.it b,.it>.sub{padding:0}.it .aks{align-self:flex-start}
.it.tipis,.it.tipis:nth-child(even){background:#fdf0d0}.it.no,.it.no:nth-child(even){background:#fde6ec;border:2px dashed #f4a6b8}
.angka{font:400 46px/1 'Young Serif',Georgia,serif;color:#331a24}.angka small{font:700 13px Nunito,sans-serif;margin-left:4px}
.bar{height:8px;border-radius:99px;background:rgba(255,255,255,.85)}.bar span{display:block;height:8px;border-radius:99px;background:#7f9f58}.tipis .bar span{background:#d79a22}
.tb th{background:#e8f0da}.tb tr:hover td{background:#fff5f7}
@media(prefers-reduced-motion:reduce){.k,.it{transition:none}}
@media print{.app{display:block}.app nav{display:none}}
</style>
@stack('css')
</head><body>
@auth
<div class="app"><nav><div class="lg"><i>🍓</i><span>Inventory<br>Stok Toko</span></div>
@php
$ik = [
 'scan' => '<path d="M3 7V4h3M18 4h3v3M21 17v3h-3M6 20H3v-3M7 8v8M11 8v8M14 8v8M17 8v8"/>',
 'dashboard' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
 'produk' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
 'po' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
 'retur' => '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>',
 'kartu' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
 'opname' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
 'supplier' => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
 'laporan' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
 'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
];
$menu = [['dashboard','Dashboard'],['produk','Barang'],['scan','Scan Barang'],['supplier','Supplier'],['kartu','Riwayat Stok']];
if (auth()->user()->role === 'admin') $menu[] = ['users','Pengguna'];
@endphp
@foreach($menu as [$r,$l])
<a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'on' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $ik[$r] !!}</svg>{{ $l }}</a>
@endforeach
<form method="POST" action="{{ route('logout') }}" class="ft">@csrf<div class="av">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div>{{ auth()->user()->name }}<small>{{ auth()->user()->role }}</small></div><button class="lnk">Keluar</button></form></nav>
<main>
@if(session('ok'))<div class="al ok">✓ {{ session('ok') }}</div>@endif
@if($errors->any())<div class="al bd">⚠ {{ $errors->first() }}</div>@endif
@yield('content')
</main></div>
@else
@yield('content')
@endauth
</body></html>
