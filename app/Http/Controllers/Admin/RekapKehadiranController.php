<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapSemesterExport;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapKehadiranController extends Controller
{
    public function kehadiran()
    {
        $mataKuliah = MataKuliah::with(['dosen', 'mahasiswa', 'tahunAjaran'])->get();
        $title      = 'Semua Mata Kuliah';

        return view('pages.admin.kehadiran.index', compact('title', 'mataKuliah'));
    }

    public function showKehadiran($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $title      = 'Catatan Kehadiran ' . $mataKuliah->nama_mata_kuliah;
        $absensi    = Absensi::where('mata_kuliah_id', $id)
            ->select('tanggal')
            ->orderBy('tanggal', 'desc')
            ->distinct()
            ->paginate(10);

        return view('pages.admin.kehadiran.show', compact('title', 'mataKuliah', 'absensi'));
    }

    public function detailKehadiran($id, $tanggal)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $title      = 'Detail Kehadiran ' . $mataKuliah->nama_mata_kuliah . ' Tanggal ' . Carbon::parse($tanggal)->translatedFormat('d F Y');
        $absensi    = Absensi::where('mata_kuliah_id', $id)
            ->where('tanggal', $tanggal)
            ->with(['mahasiswa'])
            ->get();

        return view('pages.admin.kehadiran.detail', compact('title', 'mataKuliah', 'absensi'));
    }

    public function updateAbsensi(Request $request, $absensiId)
    {
        $absensi = Absensi::findOrFail($absensiId);

        $request->validate([
            'status'     => 'required|in:Hadir,Izin,Sakit,Alfa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function rekap()
    {
        $title       = 'Rekap Absensi';
        $mataKuliah  = MataKuliah::with('tahunAjaran')->get();
        $tahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();

        return view('pages.admin.rekap.index', compact('title', 'mataKuliah', 'tahunAjaran'));
    }

    public function showRekap($id, Request $request)
    {
        $tahunAjaran       = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $mataKuliah        = MataKuliah::with('mahasiswa')->findOrFail($id);
        $statsPerMahasiswa = $this->hitungStats($mataKuliah, $tahunAjaran);

        $title = 'Rekap Absensi ' . $mataKuliah->nama_mata_kuliah
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        return view('pages.admin.rekap.show', compact('title', 'mataKuliah', 'tahunAjaran', 'statsPerMahasiswa'));
    }

    public function exportPDF($id, Request $request)
    {
        $tahunAjaran       = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $mataKuliah        = MataKuliah::with('mahasiswa')->findOrFail($id);
        $statsPerMahasiswa = $this->hitungStats($mataKuliah, $tahunAjaran);

        $totalHadir = $statsPerMahasiswa->sum('hadir');
        $totalSakit = $statsPerMahasiswa->sum('sakit');
        $totalIzin  = $statsPerMahasiswa->sum('izin');
        $totalAlpa  = $statsPerMahasiswa->sum('alpa');

        $title = 'Rekap Absensi ' . $mataKuliah->nama_mata_kuliah
            . ' — Semester ' . $tahunAjaran->semester
            . ' ' . $tahunAjaran->tahun_ajaran;

        $data = compact('title', 'mataKuliah', 'tahunAjaran', 'statsPerMahasiswa', 'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpa');

        $pdf = Pdf::loadView('export.rekap', $data);
        $pdf->setPaper('A4', 'landscape');

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_' . $mataKuliah->nama_mata_kuliah . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel($id, Request $request)
    {
        $tahunAjaran = TahunAjaran::findOrFail($request->input('tahun_ajaran_id'));
        $mataKuliah  = MataKuliah::with('mahasiswa')->findOrFail($id);

        $tahun    = str_replace('/', '-', $tahunAjaran->tahun_ajaran);
        $filename = 'Rekap_' . $mataKuliah->nama_mata_kuliah . '_Sem' . $tahunAjaran->semester . '_' . $tahun . '.xlsx';

        return Excel::download(new RekapSemesterExport($mataKuliah, $tahunAjaran), $filename);
    }

    private function hitungStats(MataKuliah $mataKuliah, TahunAjaran $tahunAjaran)
    {
        $rawStats = Absensi::where('mata_kuliah_id', $mataKuliah->id)
            ->whereBetween('tanggal', [$tahunAjaran->tanggal_mulai, $tahunAjaran->tanggal_selesai])
            ->selectRaw('mahasiswa_id, status, COUNT(*) as total')
            ->groupBy('mahasiswa_id', 'status')
            ->get()
            ->groupBy('mahasiswa_id');

        return $mataKuliah->mahasiswa->map(function ($mahasiswa) use ($rawStats) {
            $stats = $rawStats->get($mahasiswa->id, collect());

            return [
                'mahasiswa' => $mahasiswa,
                'hadir'     => $stats->where('status', 'Hadir')->sum('total'),
                'sakit'     => $stats->where('status', 'Sakit')->sum('total'),
                'izin'      => $stats->where('status', 'Izin')->sum('total'),
                'alfa'      => $stats->where('status', 'Alfa')->sum('total'),
            ];
        });
    }
}
