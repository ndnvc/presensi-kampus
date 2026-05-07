<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\HariLibur;
use App\Models\MataKuliah;
use App\Models\Pengaturan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(): View
    {
        $mataKuliahList = MataKuliah::with('dosen')->orderBy('nama_mata_kuliah')->get();
        $hariLibur = HariLibur::where('tanggal', today())->first();
        $title = 'Scanner QR Presensi';

        return view('pages.admin.absensi.index', compact('title', 'mataKuliahList', 'hariLibur'));
    }

    public function show($id): View
    {
        $mataKuliah = MataKuliah::with('dosen')->findOrFail($id);
        $hariLibur = HariLibur::where('tanggal', today())->first();
        $pengaturan = Pengaturan::first();
        $title = 'Scanner — '.$mataKuliah->nama_mata_kuliah;

        $qrTokenUrl = route('admin.absensi.qr-token', $id);
        $dataUrl = route('admin.absensi.data', $id);
        $storeManualUrl = route('admin.absensi.store-manual');
        $backUrl = route('admin.absensi.index');

        return view('pages.dosen.absensi', compact(
            'title', 'mataKuliah', 'hariLibur', 'pengaturan',
            'qrTokenUrl', 'dataUrl', 'storeManualUrl', 'backUrl'
        ));
    }

    public function data($id): JsonResponse
    {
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
        MataKuliah::findOrFail($id);

        $window = (int) floor(time() / 1800);
        $payload = $id.':'.$window;
        $signature = hash_hmac('sha256', $payload, config('app.key'));
        $token = base64_encode($payload.':'.$signature);
        $expiresIn = 1800 - (time() % 1800);

        return response()->json(['token' => $token, 'expires_in' => $expiresIn]);
    }

    public function storeManual(Request $request): JsonResponse
    {
        $mahasiswa = \App\Models\Mahasiswa::findOrFail($request->mahasiswa_id);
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
            $jamMasuk = $request->status === 'Hadir' ? $now : null;

            Absensi::create([
                'mata_kuliah_id' => $mahasiswa->mata_kuliah_id,
                'mahasiswa_id' => $mahasiswa->id,
                'tanggal' => today(),
                'jam_masuk' => $jamMasuk,
                'status' => $request->status,
                'keterangan' => $keterangan,
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Absensi berhasil diperbarui']);
    }
}
