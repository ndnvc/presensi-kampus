<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Pengaturan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    private function authorizeMataKuliah($id): MataKuliah
    {
        $dosen = Auth::user()->dosen;
        if (! $dosen || ! $dosen->mataKuliah->contains('id', (int) $id)) {
            abort(403, 'Anda tidak memiliki akses ke mata kuliah ini.');
        }

        return MataKuliah::findOrFail($id);
    }

    public function show($id)
    {
        $mataKuliah = $this->authorizeMataKuliah($id);
        $hariLibur = HariLibur::where('tanggal', today())->first();
        $pengaturan = Pengaturan::first();
        $title = 'Absensi '.$mataKuliah->nama_mata_kuliah;

        $qrTokenUrl = route('absensi.qr-token', $id);
        $dataUrl = route('absensi.data', $id);
        $storeManualUrl = route('absensi.storeManual');
        $backUrl = route('dosen.dashboard');

        return view('pages.dosen.absensi', compact(
            'title', 'mataKuliah', 'hariLibur', 'pengaturan',
            'qrTokenUrl', 'dataUrl', 'storeManualUrl', 'backUrl'
        ));
    }

    public function data($id)
    {
        $this->authorizeMataKuliah($id);

        $mataKuliah = MataKuliah::with([
            'mahasiswa',
            'absensi' => fn ($q) => $q->whereDate('tanggal', today()),
        ])->findOrFail($id);

        $data = $mataKuliah->mahasiswa->map(function ($mahasiswa) use ($mataKuliah) {
            $absensi = $mataKuliah->absensi->firstWhere('mahasiswa_id', $mahasiswa->id);

            return [
                'id' => $mahasiswa->id,
                'nama' => $mahasiswa->nama,
                'nim' => $mahasiswa->nim,
                'jenis_kelamin' => $mahasiswa->jenis_kelamin,
                'status' => $absensi?->status,
                'keterangan' => $absensi?->keterangan,
                'jam_masuk' => $absensi?->jam_masuk ? substr($absensi->jam_masuk, 0, 5) : null,
                'jam_pulang' => $absensi?->jam_pulang ? substr($absensi->jam_pulang, 0, 5) : null,
                'absensi_id' => $absensi?->id,
            ];
        });

        return response()->json($data);
    }

    public function qrToken($id): JsonResponse
    {
        $this->authorizeMataKuliah($id);

        $window = (int) floor(time() / 1800);
        $payload = $id.':'.$window;
        $signature = hash_hmac('sha256', $payload, config('app.key'));
        $token = base64_encode($payload.':'.$signature);
        $expiresIn = 1800 - (time() % 1800);

        return response()->json(['token' => $token, 'expires_in' => $expiresIn]);
    }

    public function storeQr(Request $request)
    {
        $mahasiswa = Mahasiswa::where('nim', $request->nim)->first();

        if (! $mahasiswa) {
            return response()->json(['status' => 'error', 'message' => 'Mahasiswa tidak terdaftar']);
        }

        $absensi = $mahasiswa->absensi()->whereDate('tanggal', today())->first();
        $pengaturan = Pengaturan::first();

        if (now()->format('H:i:s') >= $pengaturan->jam_pulang && $absensi != null) {
            $absensi->update(['jam_pulang' => now()->format('H:i:s')]);

            return response()->json(['status' => 'success', 'message' => 'pulang']);
        }

        if ($absensi) {
            return response()->json(['status' => 'error', 'message' => 'sudah absen']);
        }

        $absensiMasuk = Absensi::create([
            'mata_kuliah_id' => $mahasiswa->mata_kuliah_id,
            'mahasiswa_id' => $mahasiswa->id,
            'tanggal' => today(),
            'jam_masuk' => now()->format('H:i:s'),
            'status' => 'Hadir',
        ]);

        if (now()->format('H:i:s') > $pengaturan->jam_masuk) {
            $absensiMasuk->update(['keterangan' => 'Terlambat']);

            return response()->json(['status' => 'success', 'message' => 'terlambat']);
        }

        $absensiMasuk->update(['keterangan' => 'Tepat Waktu']);

        return response()->json(['status' => 'success', 'message' => 'tepat waktu']);
    }

    public function storeManual(Request $request)
    {
        $mahasiswa = Mahasiswa::findOrFail($request->mahasiswa_id);
        $absensi = $mahasiswa->absensi()->whereDate('tanggal', today())->first();
        $pengaturan = Pengaturan::first();
        $now = now()->format('H:i:s');

        if ($absensi) {
            $absensi->update([
                'status' => $request->status,
                'keterangan' => $request->keterangan ?? $absensi->keterangan,
            ]);
        } else {
            $keterangan = $request->keterangan ?? ($now > $pengaturan->jam_masuk ? 'Terlambat' : 'Tepat Waktu');
            $jamMasuk = in_array($request->status, ['Hadir']) ? $now : null;

            Absensi::create([
                'mata_kuliah_id' => $mahasiswa->mata_kuliah_id,
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal' => today(),
                'jam_masuk' => $jamMasuk,
                'status' => $request->status,
                'keterangan' => $keterangan,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Absensi berhasil diperbarui']);
        }

        return redirect()->back()->with('success', 'Absensi berhasil ditambahkan');
    }
}
