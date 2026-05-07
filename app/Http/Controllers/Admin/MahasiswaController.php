<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MahasiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\MahasiswaImport;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\Pengaturan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $mahasiswaQuery = Mahasiswa::orderBy('nama');

        if ($search) {
            $mahasiswaQuery->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $mahasiswa  = $mahasiswaQuery->paginate(50)->withQueryString();
        $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();
        $title      = 'Data Mahasiswa';

        return view('pages.admin.mahasiswa.index', compact('mahasiswa', 'mataKuliah', 'title'));
    }

    public function filterMataKuliah($id)
    {
        $selectedMataKuliah = MataKuliah::findOrFail($id);
        $mahasiswa  = Mahasiswa::orderBy('nama')->where('mata_kuliah_id', $id)->paginate(10);
        $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();
        $title      = 'Data Mahasiswa ' . $selectedMataKuliah->nama_mata_kuliah;

        return view('pages.admin.mahasiswa.index', compact('mahasiswa', 'mataKuliah', 'title', 'selectedMataKuliah'));
    }

    public function create()
    {
        $title      = 'Tambah Mahasiswa';
        $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();

        return view('pages.admin.mahasiswa.create', compact('title', 'mataKuliah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'            => 'required|unique:mahasiswa,nim',
            'nama'           => 'required',
            'mata_kuliah_id' => 'required',
            'tempat_lahir'   => 'required',
            'tanggal_lahir'  => 'required',
            'jenis_kelamin'  => 'required',
            'alamat'         => 'required',
            'foto'           => 'nullable|image|max:2048',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:6',
        ], [
            'nim.required'            => 'NIM harus diisi',
            'nim.unique'              => 'NIM sudah terdaftar',
            'nama.required'           => 'Nama Lengkap harus diisi',
            'mata_kuliah_id.required' => 'Mata Kuliah harus diisi',
            'tempat_lahir.required'   => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required'  => 'Tanggal Lahir harus diisi',
            'jenis_kelamin.required'  => 'Jenis Kelamin harus diisi',
            'alamat.required'         => 'Alamat harus diisi',
            'email.required'          => 'Email harus diisi',
            'email.email'             => 'Format email tidak valid',
            'email.unique'            => 'Email sudah terdaftar',
            'password.required'       => 'Password harus diisi',
            'password.min'            => 'Password minimal 6 karakter',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa/foto', 'public');
        }

        $user = User::create([
            'name'     => $validated['nama'],
            'email'    => $validated['email'],
            'role'     => 'mahasiswa',
            'password' => Hash::make($validated['password']),
        ]);

        Mahasiswa::create([
            'user_id'        => $user->id,
            'nim'            => $validated['nim'],
            'nama'           => $validated['nama'],
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'tempat_lahir'   => $validated['tempat_lahir'],
            'tanggal_lahir'  => $validated['tanggal_lahir'],
            'jenis_kelamin'  => $validated['jenis_kelamin'],
            'alamat'         => $validated['alamat'],
            'foto'           => $validated['foto'] ?? null,
        ]);

        return redirect()->route('mahasiswa.filter', $request->mata_kuliah_id)
            ->with('success', 'Data Mahasiswa berhasil ditambahkan');
    }

    public function showImportForm()
    {
        $title = 'Import Data Mahasiswa';

        return view('pages.admin.mahasiswa.import', compact('title'));
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls']);

        try {
            Excel::import(new MahasiswaImport, $request->file('file'));

            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diimport');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures      = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris {$failure->row()}: {$failure->errors()[0]}";
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan validasi:')
                ->with('errorMessages', $errorMessages);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function export($mataKuliahId = null)
    {
        $mataKuliah = $mataKuliahId ? MataKuliah::findOrFail($mataKuliahId) : null;
        $filename   = $mataKuliah
            ? 'data-mahasiswa-' . $mataKuliah->nama_mata_kuliah . '.xlsx'
            : 'data-mahasiswa-semua.xlsx';

        return Excel::download(new MahasiswaExport($mataKuliahId), $filename);
    }

    public function show(string $id)
    {
        $title     = 'Detail Mahasiswa';
        $mahasiswa = Mahasiswa::findOrFail($id);
        $qrCode    = QrCode::size(200)->generate($mahasiswa->nim);

        return view('pages.admin.mahasiswa.show', compact('title', 'mahasiswa', 'qrCode'));
    }

    public function qrCodeDownload($id)
    {
        $mahasiswa     = Mahasiswa::findOrFail($id);
        $qrCodeContent = QrCode::format('png')->size(300)
            ->margin(2)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate($mahasiswa->nim);
        $fileName = 'qr-code-' . $mahasiswa->nama . '-' . $mahasiswa->nim . '.png';

        return response($qrCodeContent)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    public function edit(string $id)
    {
        $title      = 'Edit Mahasiswa';
        $mataKuliah = MataKuliah::orderBy('nama_mata_kuliah')->get();
        $mahasiswa  = Mahasiswa::with('user')->findOrFail($id);

        return view('pages.admin.mahasiswa.edit', compact('title', 'mataKuliah', 'mahasiswa'));
    }

    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::with('user')->findOrFail($id);

        $ignoreUserId = $mahasiswa->user_id ?? 0;

        $validated = $request->validate([
            'nim'            => 'required|unique:mahasiswa,nim,' . $id,
            'nama'           => 'required',
            'mata_kuliah_id' => 'required',
            'tempat_lahir'   => 'required',
            'tanggal_lahir'  => 'required',
            'jenis_kelamin'  => 'required',
            'alamat'         => 'required',
            'foto'           => 'nullable|image|max:2048',
            'email'          => 'required|email|unique:users,email,' . $ignoreUserId,
            'password'       => 'nullable|min:6',
        ], [
            'nim.required'            => 'NIM harus diisi',
            'nim.unique'              => 'NIM sudah terdaftar',
            'nama.required'           => 'Nama Lengkap harus diisi',
            'mata_kuliah_id.required' => 'Mata Kuliah harus diisi',
            'tempat_lahir.required'   => 'Tempat Lahir harus diisi',
            'tanggal_lahir.required'  => 'Tanggal Lahir harus diisi',
            'jenis_kelamin.required'  => 'Jenis Kelamin harus diisi',
            'alamat.required'         => 'Alamat harus diisi',
            'email.required'          => 'Email harus diisi',
            'email.email'             => 'Format email tidak valid',
            'email.unique'            => 'Email sudah terdaftar',
            'password.min'            => 'Password minimal 6 karakter',
        ]);

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('mahasiswa/foto', 'public');
        }

        $mahasiswa->update([
            'nim'            => $validated['nim'],
            'nama'           => $validated['nama'],
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'tempat_lahir'   => $validated['tempat_lahir'],
            'tanggal_lahir'  => $validated['tanggal_lahir'],
            'jenis_kelamin'  => $validated['jenis_kelamin'],
            'alamat'         => $validated['alamat'],
            'foto'           => $validated['foto'] ?? $mahasiswa->foto,
        ]);

        if ($mahasiswa->user) {
            $userUpdate = [
                'name'  => $validated['nama'],
                'email' => $validated['email'],
            ];
            if (!empty($validated['password'])) {
                $userUpdate['password'] = Hash::make($validated['password']);
            }
            $mahasiswa->user->update($userUpdate);
        }

        return redirect()->route('mahasiswa.filter', $request->mata_kuliah_id)
            ->with('success', 'Data Mahasiswa berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $mahasiswa    = Mahasiswa::findOrFail($id);
        $mataKuliahId = $mahasiswa->mata_kuliah_id;
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.filter', $mataKuliahId)
            ->with('success', 'Data Mahasiswa berhasil dihapus');
    }

    public function kartuMahasiswaDownload($id)
    {
        $mahasiswa  = Mahasiswa::with('mataKuliah')->findOrFail($id);
        $pengaturan = Pengaturan::first();

        $logoBase64 = $this->loadImageAsBase64FromStorage($pengaturan?->logo, [
            public_path('images/logo.png'),
            public_path('images/login.png'),
        ]);

        $fotoBase64 = $mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)
            ? base64_encode(file_get_contents(storage_path('app/public/' . ltrim($mahasiswa->foto, '/'))))
            : null;

        $qrCodeBase64 = base64_encode(QrCode::format('png')
            ->size(150)->margin(1)
            ->backgroundColor(255, 255, 255)->color(0, 0, 0)
            ->generate($mahasiswa->nim));

        $data = [
            'mahasiswa'  => $mahasiswa,
            'qrCode'     => $qrCodeBase64,
            'pengaturan' => $pengaturan,
            'logo'       => $logoBase64,
            'foto'       => $fotoBase64,
        ];

        $pdf      = Pdf::loadView('kartu-mahasiswa', $data);
        $pdf->setPaper([0, 0, 242.64, 153.07]);
        $fileName = 'kartu-mahasiswa-' . $mahasiswa->nim . '.pdf';

        return $pdf->download($fileName);
    }

    private function loadImageAsBase64FromStorage(?string $storagePath, array $fallbackPaths = []): string
    {
        if ($storagePath && Storage::disk('public')->exists($storagePath)) {
            return base64_encode(file_get_contents(storage_path('app/public/' . ltrim($storagePath, '/'))));
        }

        foreach ($fallbackPaths as $path) {
            if (file_exists($path)) {
                return base64_encode(file_get_contents($path));
            }
        }

        return '';
    }
}
