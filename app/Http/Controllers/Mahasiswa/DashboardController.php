<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa()->with('mataKuliah.tahunAjaran')->firstOrFail();

        $rawStats = Absensi::where('mahasiswa_id', $mahasiswa->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'hadir' => $rawStats->get('Hadir', 0),
            'sakit' => $rawStats->get('Sakit', 0),
            'izin'  => $rawStats->get('Izin', 0),
            'alfa'  => $rawStats->get('Alfa', 0),
        ];

        $recentAbsensi = Absensi::where('mahasiswa_id', $mahasiswa->id)
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();

        $title = 'Dashboard';

        return view('pages.mahasiswa.dashboard', compact('title', 'mahasiswa', 'stats', 'recentAbsensi'));
    }
}
