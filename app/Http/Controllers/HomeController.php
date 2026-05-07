<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function dashboardAdmin()
    {
        $title             = 'Dashboard';
        $jumlahMahasiswa   = Mahasiswa::count();
        $jumlahDosen       = Dosen::count();
        $jumlahMataKuliah  = MataKuliah::count();
        $jumlahAdmin       = User::where('role', 'admin')->count();
        $pengaturan        = Pengaturan::first();

        // ── 1. Ringkasan kehadiran hari ini ───────────────────────────────
        $kehadiranHariIni = Absensi::whereDate('tanggal', today())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalHadir = $kehadiranHariIni->get('Hadir', 0);
        $totalIzin  = $kehadiranHariIni->get('Izin', 0);
        $totalSakit = $kehadiranHariIni->get('Sakit', 0);
        $totalAlfa  = $kehadiranHariIni->get('Alfa', 0);
        $totalAbsen = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $pctHadir   = $totalAbsen > 0 ? round($totalHadir / $totalAbsen * 100) : 0;

        // ── 2. Grafik kehadiran 7 hari terakhir ───────────────────────────
        $grafik = collect(range(6, 0))->map(function ($i) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $counts  = Absensi::whereDate('tanggal', $tanggal)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'label' => now()->subDays($i)->translatedFormat('D, d M'),
                'hadir' => $counts->get('Hadir', 0),
                'izin'  => $counts->get('Izin', 0),
                'sakit' => $counts->get('Sakit', 0),
                'alfa'  => $counts->get('Alfa', 0),
            ];
        });

        // ── 3. Mahasiswa paling sering alfa bulan ini ─────────────────────
        $mahasiswaSeringAlfa = Absensi::with('mahasiswa.mataKuliah')
            ->where('status', 'Alfa')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw('mahasiswa_id, count(*) as total_alfa')
            ->groupBy('mahasiswa_id')
            ->orderByDesc('total_alfa')
            ->limit(5)
            ->get();

        // ── 4. Mata kuliah kehadiran terendah hari ini ────────────────────
        $kelasList = MataKuliah::with(['mahasiswa',
            'absensi' => fn($q) => $q->whereDate('tanggal', today()),
        ])->get()->map(function ($mk) {
            $totalMahasiswa = $mk->mahasiswa->count();
            $hadirCount     = $mk->absensi->where('status', 'Hadir')->count();
            $pct            = $totalMahasiswa > 0 ? round($hadirCount / $totalMahasiswa * 100) : 0;

            return [
                'nama'             => $mk->nama_mata_kuliah,
                'total_mahasiswa'  => $totalMahasiswa,
                'hadir'            => $hadirCount,
                'pct'              => $pct,
            ];
        })->sortBy('pct')->values()->take(5);

        // ── 5. Status hari ini ────────────────────────────────────────────
        $hariLibur = \App\Models\HariLibur::where('tanggal', today())->first();

        return view('pages.admin.home', compact(
            'title',
            'jumlahMahasiswa',
            'jumlahDosen',
            'jumlahMataKuliah',
            'jumlahAdmin',
            'pengaturan',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalAbsen',
            'pctHadir',
            'grafik',
            'mahasiswaSeringAlfa',
            'kelasList',
            'hariLibur'
        ));
    }

    public function scannerPage()
    {
        $pengaturan    = Pengaturan::first();
        $recentAbsensi = Absensi::with('mahasiswa.mataKuliah')
            ->whereDate('tanggal', now()->format('Y-m-d'))
            ->whereIn('status', ['Hadir'])
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        return view('pages.scanner', compact('pengaturan', 'recentAbsensi'));
    }

    public function scannerActivity()
    {
        $items = Absensi::with('mahasiswa.mataKuliah')
            ->whereDate('tanggal', now()->format('Y-m-d'))
            ->whereIn('status', ['Hadir'])
            ->orderByDesc('updated_at')
            ->limit(15)
            ->get();

        return response()->json($items->map(function ($item) {
            $isPulang = !is_null($item->jam_pulang);

            return [
                'mahasiswa_nama'     => $item->mahasiswa?->nama,
                'mahasiswa_nim'      => $item->mahasiswa?->nim,
                'mata_kuliah_nama'   => $item->mahasiswa?->mataKuliah?->nama_mata_kuliah,
                'status'             => $item->status,
                'type'               => $isPulang ? 'pulang' : 'masuk',
                'jam'                => $isPulang ? $item->jam_pulang : $item->jam_masuk,
            ];
        }));
    }

    public function dashboardDosen()
    {
        $pengaturan = Pengaturan::first();
        $hariLibur  = \App\Models\HariLibur::where('tanggal', today())->first();

        $mataKuliahList  = collect();
        $mataKuliahIds   = [];
        $jumlahMahasiswa = 0;

        if (Auth::user()->dosen) {
            $mataKuliahList  = MataKuliah::with('mahasiswa')->where('dosen_id', Auth::user()->dosen->id)->get();
            $mataKuliahIds   = $mataKuliahList->pluck('id')->toArray();
            $jumlahMahasiswa = $mataKuliahList->sum(fn($mk) => $mk->mahasiswa->count());
        }

        // ── 1. Ringkasan kehadiran hari ini (mata kuliah sendiri) ─────────
        $kehadiranHariIni = $mataKuliahIds
            ? Absensi::whereDate('tanggal', today())
                ->whereIn('mata_kuliah_id', $mataKuliahIds)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
            : collect();

        $totalHadir = $kehadiranHariIni->get('Hadir', 0);
        $totalIzin  = $kehadiranHariIni->get('Izin', 0);
        $totalSakit = $kehadiranHariIni->get('Sakit', 0);
        $totalAlfa  = $kehadiranHariIni->get('Alfa', 0);
        $totalAbsen = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $pctHadir   = $totalAbsen > 0 ? round($totalHadir / $totalAbsen * 100) : 0;

        // ── 2. Grafik kehadiran 7 hari terakhir ───────────────────────────
        $grafik = collect(range(6, 0))->map(function ($i) use ($mataKuliahIds) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $query   = Absensi::whereDate('tanggal', $tanggal);
            if ($mataKuliahIds) {
                $query->whereIn('mata_kuliah_id', $mataKuliahIds);
            }
            $counts = $query->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            return [
                'label' => now()->subDays($i)->translatedFormat('D, d M'),
                'hadir' => $counts->get('Hadir', 0),
                'izin'  => $counts->get('Izin', 0),
                'sakit' => $counts->get('Sakit', 0),
                'alfa'  => $counts->get('Alfa', 0),
            ];
        });

        // ── 3. Mahasiswa sering alfa bulan ini ────────────────────────────
        $mahasiswaSeringAlfa = $mataKuliahIds
            ? Absensi::with('mahasiswa.mataKuliah')
                ->where('status', 'Alfa')
                ->whereIn('mata_kuliah_id', $mataKuliahIds)
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->selectRaw('mahasiswa_id, count(*) as total_alfa')
                ->groupBy('mahasiswa_id')
                ->orderByDesc('total_alfa')
                ->limit(5)
                ->get()
            : collect();

        // ── 4. Kehadiran per mata kuliah hari ini ─────────────────────────
        $kelasList = MataKuliah::with(['mahasiswa',
            'absensi' => fn($q) => $q->whereDate('tanggal', today()),
        ])->whereIn('id', $mataKuliahIds)->get()->map(function ($mk) {
            $totalMahasiswa = $mk->mahasiswa->count();
            $hadirCount     = $mk->absensi->where('status', 'Hadir')->count();
            $pct            = $totalMahasiswa > 0 ? round($hadirCount / $totalMahasiswa * 100) : 0;

            return [
                'nama'            => $mk->nama_mata_kuliah,
                'total_mahasiswa' => $totalMahasiswa,
                'hadir'           => $hadirCount,
                'pct'             => $pct,
            ];
        })->sortBy('pct')->values();

        $title = 'Selamat Datang, ' . Auth::user()->name;

        return view('pages.dosen.dashboard', compact(
            'title',
            'jumlahMahasiswa',
            'mataKuliahList',
            'pengaturan',
            'hariLibur',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalAbsen',
            'pctHadir',
            'grafik',
            'mahasiswaSeringAlfa',
            'kelasList'
        ));
    }
}
