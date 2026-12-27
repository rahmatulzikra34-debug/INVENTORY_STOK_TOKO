<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() { return view('users', ['users' => User::orderBy('name')->get()]); }
    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:80', 'email' => 'required|email|unique:users,email', 'password' => 'required|min:8', 'role' => 'required|in:admin,manajer']);
        User::forceCreate(['name' => $d['name'], 'email' => $d['email'], 'role' => $d['role'], 'password' => Hash::make($d['password'])]);
        return back()->with('ok', 'Pengguna ditambahkan');
    }
    public function update(Request $r, User $user)
    {
        $d = $r->validate(['role' => 'required|in:admin,manajer', 'password' => 'nullable|min:8']);
        if ($user->id === auth()->id() && $d['role'] !== 'admin') return back()->withErrors('Anda tidak bisa menurunkan peran sendiri');
        $user->role = $d['role'];
        if (! empty($d['password'])) $user->password = Hash::make($d['password']);
        $user->save();
        return back()->with('ok', 'Pengguna diperbarui');
    }
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->withErrors('Tidak bisa menghapus akun sendiri');
        $user->delete();
        return back()->with('ok', 'Pengguna dihapus');
    }
}
