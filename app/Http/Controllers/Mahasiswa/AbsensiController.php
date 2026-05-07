<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Pengaturan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function scanPage(): View
    {
        $mahasiswa = Auth::user()->mahasiswa()->with('mataKuliah')->firstOrFail();
        $hariLibur = HariLibur::where('tanggal', today())->first();
        $absensiHariIni = $mahasiswa->absensi()->whereDate('tanggal', today())->first();
        $title = 'Scan QR Presensi';

        return view('pages.mahasiswa.scan', compact('title', 'mahasiswa', 'hariLibur', 'absensiHariIni'));
    }

    public function scan(Request $request): JsonResponse
    {
        $token = $request->input('token', '');
        $decoded = base64_decode($token, strict: true);

        if ($decoded === false || substr_count($decoded, ':') < 2) {
            return response()->json(['status' => 'error', 'message' => 'QR tidak valid']);
        }

        [$mataKuliahId, $window, $signature] = explode(':', $decoded, 3);

        $expectedSig = hash_hmac('sha256', $mataKuliahId.':'.$window, config('app.key'));
        if (! hash_equals($expectedSig, $signature)) {
            return response()->json(['status' => 'error', 'message' => 'QR tidak valid']);
        }

        $currentWindow = (int) floor(time() / 1800);
        if (! in_array((int) $window, [$currentWindow, $currentWindow - 1])) {
            return response()->json(['status' => 'error', 'message' => 'QR sudah kadaluarsa, tunggu QR berikutnya']);
        }

        $hariLibur = HariLibur::where('tanggal', today())->first();
        if ($hariLibur) {
            return response()->json(['status' => 'error', 'message' => 'Hari ini hari libur: '.$hariLibur->keterangan]);
        }

        $mahasiswa = Auth::user()->mahasiswa;
        if (! $mahasiswa) {
            return response()->json(['status' => 'error', 'message' => 'Data mahasiswa tidak ditemukan']);
        }

        if ((int) $mahasiswa->mata_kuliah_id !== (int) $mataKuliahId) {
            return response()->json(['status' => 'error', 'message' => 'QR bukan untuk mata kuliah Anda']);
        }

        $pengaturan = Pengaturan::first();
        $absensi = $mahasiswa->absensi()->whereDate('tanggal', today())->first();

        if ($absensi && now()->format('H:i:s') >= ($pengaturan->jam_pulang ?? '23:59:59')) {
            $absensi->update(['jam_pulang' => now()->format('H:i:s')]);

            return response()->json(['status' => 'success', 'message' => 'pulang']);
        }

        if ($absensi) {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah absen hari ini']);
        }

        $keterangan = now()->format('H:i:s') > ($pengaturan->jam_masuk ?? '00:00:00') ? 'Terlambat' : 'Tepat Waktu';
        Absensi::create([
            'mata_kuliah_id' => $mahasiswa->mata_kuliah_id,
            'mahasiswa_id' => $mahasiswa->id,
            'tanggal' => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => 'Hadir',
            'keterangan' => $keterangan,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $keterangan === 'Terlambat' ? 'terlambat' : 'tepat waktu',
        ]);
    }
}
