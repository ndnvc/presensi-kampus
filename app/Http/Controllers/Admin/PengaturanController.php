<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        $title      = 'Pengaturan';

        return view('pages.admin.pengaturan', compact('title', 'pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_kampus' => 'required',
            'alamat'      => 'required',
            'jam_masuk'   => 'required',
            'jam_pulang'  => 'required',
            'pimpinan'    => 'required',
        ], [
            'nama_kampus.required' => 'Nama Kampus harus diisi',
            'alamat.required'      => 'Alamat harus diisi',
            'jam_masuk.required'   => 'Jam Masuk harus diisi',
            'jam_pulang.required'  => 'Jam Pulang harus diisi',
            'pimpinan.required'    => 'Nama Pimpinan harus diisi',
        ]);

        $data = $validated;

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->logo->store('logo', 'public');
        }

        Pengaturan::first()->update($data);

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui');
    }
}
