<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\MataKuliah;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    public function show($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $title      = 'Catatan Kehadiran ' . $mataKuliah->nama_mata_kuliah;
        $absensi    = Absensi::where('mata_kuliah_id', $id)
            ->select('tanggal')
            ->orderBy('tanggal', 'desc')
            ->distinct()
            ->paginate(10);

        return view('pages.dosen.kehadiran.show', compact('title', 'mataKuliah', 'absensi'));
    }

    public function detail($id, $tanggal)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $title      = 'Detail Kehadiran ' . $mataKuliah->nama_mata_kuliah . ' Tanggal ' . Carbon::parse($tanggal)->translatedFormat('d F Y');
        $absensi    = Absensi::where('mata_kuliah_id', $id)
            ->where('tanggal', $tanggal)
            ->with(['mahasiswa'])
            ->get();

        return view('pages.dosen.kehadiran.detail', compact('title', 'mataKuliah', 'absensi'));
    }
}
