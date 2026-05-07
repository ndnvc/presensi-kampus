<?php

namespace App\Http\Controllers\Dosen;

use App\Exports\RekapSemesterExport;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $title       = 'Rekap Absensi';
        $tahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();

        return view('pages.dosen.rekap.index', compact('title', 'tahunAjaran'));
    }

    public function show($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $mataKuliah  = MataKuliah::with('mahasiswa')->findOrFail($id);

        $rawStats = Absensi::where('mata_kuliah_id', $id)
            ->whereBetween('tanggal', [$tahunAjaran->tanggal_mulai, $tahunAjaran->tanggal_selesai])
            ->selectRaw('mahasiswa_id, status, COUNT(*) as total')
            ->groupBy('mahasiswa_id', 'status')
            ->get()
            ->groupBy('mahasiswa_id');

        $statsPerMahasiswa = $mataKuliah->mahasiswa->map(function ($mahasiswa) use ($rawStats) {
            $stats = $rawStats->get($mahasiswa->id, collect());

            return [
                'mahasiswa' => $mahasiswa,
                'hadir'     => $stats->where('status', 'Hadir')->sum('total'),
                'sakit'     => $stats->where('status', 'Sakit')->sum('total'),
                'izin'      => $stats->where('status', 'Izin')->sum('total'),
                'alfa'      => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });

        $title = 'Rekap Absensi ' . $mataKuliah->nama_mata_kuliah
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        return view('pages.dosen.rekap.show', compact('title', 'mataKuliah', 'tahunAjaran', 'statsPerMahasiswa'));
    }

    public function exportExcel($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $mataKuliah  = MataKuliah::with('mahasiswa')->findOrFail($id);

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_' . $mataKuliah->nama_mata_kuliah . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.xlsx';

        return Excel::download(new RekapSemesterExport($mataKuliah, $tahunAjaran), $filename);
    }
}
