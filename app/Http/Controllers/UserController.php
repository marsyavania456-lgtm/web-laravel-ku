<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::latest();
        if ($request->filled('search'))
            $query->where('name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');
        $data = $query->paginate(15)->withQueryString();
        return view('users.index', compact('data'));
    }

    public function create() { return view('users.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users',
            'role'     => 'required|in:admin,user',
            'telepon'  => 'nullable|max:20',
            'alamat'   => 'nullable|max:300',
            'password' => 'required|min:8|confirmed',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'telepon'  => $request->telepon,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
        ]);
        return redirect('/admin/users')->with('success', '✅ User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = User::findOrFail($id);
        return view('users.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name'    => 'required|max:100',
            'email'   => 'required|email|unique:users,email,'.$id,
            'role'    => 'required|in:admin,user',
            'telepon' => 'nullable|max:20',
            'alamat'  => 'nullable|max:300',
        ]);
        $user->update($request->only('name','email','role','telepon','alamat'));
        return redirect('/admin/users')->with('success', '✅ User berhasil diupdate!');
    }

    public function destroy($id)
    {
        if ($id == auth()->id()) return back()->with('error', 'Tidak bisa menghapus diri sendiri!');
        User::destroy($id);
        return redirect('/admin/users')->with('success', '🗑️ User berhasil dihapus!');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->update(['password' => Hash::make('snackjoy123')]);
        return back()->with('success', '🔑 Password direset ke: snackjoy123');
    }
}