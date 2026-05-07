<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $title      = 'Data Mata Kuliah';
        $mataKuliah = MataKuliah::with(['tahunAjaran', 'dosen'])->get();

        return view('pages.admin.mata-kuliah.index', compact('title', 'mataKuliah'));
    }

    public function create()
    {
        $tahunAjaran = TahunAjaran::orderBy('tahun_ajaran')->get();
        $dosen       = Dosen::orderBy('nama')->get();
        $title       = 'Tambah Mata Kuliah';

        return view('pages.admin.mata-kuliah.create', compact('tahunAjaran', 'dosen', 'title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id'  => 'required',
            'dosen_id'         => 'required',
            'nama_mata_kuliah' => 'required',
        ], [
            'tahun_ajaran_id.required'  => 'Tahun Ajaran harus diisi',
            'dosen_id.required'         => 'Dosen harus diisi',
            'nama_mata_kuliah.required' => 'Nama Mata Kuliah harus diisi',
        ]);

        MataKuliah::create($validated);

        return redirect()->route('mata-kuliah.index')
            ->with('success', 'Mata Kuliah berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $tahunAjaran = TahunAjaran::orderBy('tahun_ajaran')->get();
        $dosen       = Dosen::orderBy('nama')->get();
        $mataKuliah  = MataKuliah::findOrFail($id);
        $title       = 'Edit Mata Kuliah ' . $mataKuliah->nama_mata_kuliah;

        return view('pages.admin.mata-kuliah.edit', compact('tahunAjaran', 'dosen', 'mataKuliah', 'title'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'tahun_ajaran_id'  => 'required',
            'dosen_id'         => 'required',
            'nama_mata_kuliah' => 'required',
        ], [
            'tahun_ajaran_id.required'  => 'Tahun Ajaran harus diisi',
            'dosen_id.required'         => 'Dosen harus diisi',
            'nama_mata_kuliah.required' => 'Nama Mata Kuliah harus diisi',
        ]);

        MataKuliah::findOrFail($id)->update($validated);

        return redirect()->route('mata-kuliah.index')
            ->with('success', 'Mata Kuliah berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        MataKuliah::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Mata Kuliah berhasil dihapus');
    }
}
