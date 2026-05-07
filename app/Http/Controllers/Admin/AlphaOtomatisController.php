<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\MataKuliah;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AlphaOtomatisController extends Controller
{
    public function index()
    {
        $title = 'Alpha Otomatis';

        return view('pages.admin.alpha-otomatis', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate(['tanggal' => 'required|date']);

        $tanggal = Carbon::parse($request->tanggal);

        if ($tanggal->isWeekend()) {
            return back()->with('warning', "Tanggal {$tanggal->translatedFormat('d F Y')} adalah akhir pekan. Tidak ada proses absensi.");
        }

        $tahunAjaran = TahunAjaran::where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        if (!$tahunAjaran) {
            return back()->with('warning', "Tidak ada tahun ajaran aktif untuk tanggal {$tanggal->translatedFormat('d F Y')}.");
        }

        $allMataKuliah = MataKuliah::where('tahun_ajaran_id', $tahunAjaran->id)->with('mahasiswa')->get();
        $totalDibuat   = 0;

        foreach ($allMataKuliah as $mataKuliah) {
            $sudahAbsen = Absensi::where('mata_kuliah_id', $mataKuliah->id)
                ->whereDate('tanggal', $tanggal)
                ->pluck('mahasiswa_id')
                ->toArray();

            foreach ($mataKuliah->mahasiswa->whereNotIn('id', $sudahAbsen) as $mahasiswa) {
                Absensi::create([
                    'mata_kuliah_id' => $mataKuliah->id,
                    'mahasiswa_id'   => $mahasiswa->id,
                    'tanggal'        => $tanggal->toDateString(),
                    'status'         => 'Alfa',
                    'keterangan'     => 'Otomatis',
                ]);
                $totalDibuat++;
            }
        }

        if ($totalDibuat === 0) {
            return back()->with('info', "Semua mahasiswa sudah tercatat absensinya pada tanggal {$tanggal->translatedFormat('d F Y')}.");
        }

        return back()->with('success', "{$totalDibuat} mahasiswa berhasil dicatat Alfa pada tanggal {$tanggal->translatedFormat('d F Y')}.");
    }
}
