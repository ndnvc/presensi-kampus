<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'super_admin'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();
        $title = 'Data Admin';

        return view('pages.admin.admin-user.index', compact('users', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Admin';

        return view('pages.admin.admin-user.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,super_admin',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin-user.index')
            ->with('success', 'Admin berhasil ditambahkan');
    }

    public function show(string $id) {}

    public function edit(string $id)
    {
        $user = User::whereIn('role', ['admin', 'super_admin'])->findOrFail($id);
        $title = 'Edit Admin';

        return view('pages.admin.admin-user.edit', compact('title', 'user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::whereIn('role', ['admin', 'super_admin'])->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|in:admin,super_admin',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin-user.index')
            ->with('success', 'Admin berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $user = User::whereIn('role', ['admin', 'super_admin'])->findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Admin berhasil dihapus');
    }
}
