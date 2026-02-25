<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $admins = User::where('role','admin')->get();

        return view('super_admin.users.index', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);

        return redirect()->back()->with('success','Admin berhasil ditambahkan');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            return redirect()->back()->with('error','Tidak bisa hapus Super Admin');
        }

        $user->delete();

        return redirect()->back()->with('success','Admin berhasil dihapus');
    }
}
