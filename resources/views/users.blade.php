@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="hd"><div><h1>Pengguna</h1><div class="sub">Hanya admin yang melihat halaman ini</div></div></div>
<details class="c"><summary><b>+ Tambah pengguna</b></summary><form method="POST" action="{{ route('users.store') }}" class="fr" style="margin-top:12px">@csrf
<input name="name" placeholder="Nama" required><input type="email" name="email" placeholder="Email" required><input type="password" name="password" placeholder="Password (min. 8)" minlength="8" required>
<select name="role"><option value="manajer">Manajer</option><option value="admin">Admin</option></select><button class="btn">Simpan</button></form></details>
<div class="c tw"><table><tr><th>Nama</th><th>Email</th><th>Peran dan password baru</th><th></th></tr>
@foreach($users as $u)<tr><td><b>{{ $u->name }}</b></td><td>{{ $u->email }}</td><td><form method="POST" action="{{ route('users.update', $u) }}" class="fr">@csrf @method('PUT')
<select name="role">@foreach(['manajer','admin'] as $r)<option @selected($u->role === $r)>{{ $r }}</option>@endforeach</select><input type="password" name="password" placeholder="Password baru (opsional)" minlength="8"><button class="btn sm">Simpan</button></form></td>
<td>@if($u->id !== auth()->id())<form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="lnk2">Hapus</button></form>@endif</td></tr>@endforeach</table></div>
@endsection
