<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa   = Auth::user()->mahasiswa()->firstOrFail();
        $tahunAjaran = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();

        $selectedTahunAjaran = $request->input('tahun_ajaran_id')
            ? TahunAjaran::findOrFail($request->input('tahun_ajaran_id'))
            : $tahunAjaran->first();

        $rawStats = Absensi::where('mahasiswa_id', $mahasiswa->id)
            ->whereBetween('tanggal', [$selectedTahunAjaran->tanggal_mulai, $selectedTahunAjaran->tanggal_selesai])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'hadir' => $rawStats->get('Hadir', 0),
            'sakit' => $rawStats->get('Sakit', 0),
            'izin'  => $rawStats->get('Izin', 0),
            'alfa'  => $rawStats->get('Alfa', 0),
        ];

        $absensi = Absensi::where('mahasiswa_id', $mahasiswa->id)
            ->whereBetween('tanggal', [$selectedTahunAjaran->tanggal_mulai, $selectedTahunAjaran->tanggal_selesai])
            ->orderBy('tanggal', 'desc')
            ->paginate(15)
            ->withQueryString();

        $title = 'Riwayat Kehadiran';

        return view('pages.mahasiswa.kehadiran.index', compact(
            'title', 'mahasiswa', 'tahunAjaran', 'selectedTahunAjaran', 'stats', 'absensi'
        ));
    }

    public function detail($tanggal)
    {
        $mahasiswa  = Auth::user()->mahasiswa()->with('mataKuliah')->firstOrFail();
        $absensiList = Absensi::where('mahasiswa_id', $mahasiswa->id)
            ->where('tanggal', $tanggal)
            ->get();

        $title = 'Detail Kehadiran ' . Carbon::parse($tanggal)->translatedFormat('d F Y');

        return view('pages.mahasiswa.kehadiran.detail', compact('title', 'mahasiswa', 'absensiList', 'tanggal'));
    }
}
