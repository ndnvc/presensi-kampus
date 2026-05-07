<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::orderBy('nama', 'ASC')->get();
        $title = 'Data Dosen';

        return view('pages.admin.dosen.index', compact('dosen', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Dosen';

        return view('pages.admin.dosen.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn'          => 'required|unique:dosen,nidn',
            'nama'          => 'required',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required',
            'alamat'        => 'required',
            'email'         => 'required|unique:users,email',
            'password'      => 'required|min:8',
        ], [
            'nidn.required'          => 'NIDN harus diisi',
            'nidn.unique'            => 'NIDN sudah terdaftar',
            'nama.required'          => 'Nama Lengkap harus diisi',
            'tempat_lahir.required'  => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            'alamat.required'        => 'Alamat harus diisi',
            'email.required'         => 'Email harus diisi',
            'email.unique'           => 'Email sudah terdaftar',
            'password.required'      => 'Password harus diisi',
            'password.min'           => 'Password minimal 8 karakter',
        ]);

        $data    = $request->all();
        $user    = User::create([
            'name'     => $data['nama'],
            'email'    => $data['email'],
            'role'     => 'dosen',
            'password' => Hash::make($data['password']),
        ]);
        $data['user_id'] = $user->id;
        Dosen::create($data);

        return redirect()->route('dosen.index')
            ->with('success', 'Data Dosen berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $title = 'Edit Dosen';
        $dosen = Dosen::findOrFail($id);

        return view('pages.admin.dosen.edit', compact('title', 'dosen'));
    }

    public function update(Request $request, string $id)
    {
        $dosen = Dosen::findOrFail($id);

        $request->validate([
            'nidn'          => 'required|unique:dosen,nidn,' . $id,
            'nama'          => 'required',
            'tempat_lahir'  => 'required',
            'tanggal_lahir' => 'required',
            'alamat'        => 'required',
            'email'         => 'required|unique:users,email,' . $dosen->user_id,
        ], [
            'nidn.required'          => 'NIDN harus diisi',
            'nidn.unique'            => 'NIDN sudah terdaftar',
            'nama.required'          => 'Nama Lengkap harus diisi',
            'tempat_lahir.required'  => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            'alamat.required'        => 'Alamat harus diisi',
            'email.required'         => 'Email harus diisi',
            'email.unique'           => 'Email sudah terdaftar',
        ]);

        $data = $request->all();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        User::findOrFail($dosen->user_id)->update($data);
        $dosen->update($data);

        return redirect()->route('dosen.index')
            ->with('success', 'Data Dosen berhasil diperbarui');
    }

    public function destroy($id)
    {
        Dosen::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Dosen berhasil dihapus');
    }
}
