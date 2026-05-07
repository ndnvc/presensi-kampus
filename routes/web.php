<?php

use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\HariLiburController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\RekapKehadiranController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Auth\MahasiswaRegisterController;
use App\Http\Controllers\Dosen\AbsensiController;
use App\Http\Controllers\Dosen\KehadiranController;
use App\Http\Controllers\Dosen\RekapAbsensiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa\AbsensiController as MahasiswaAbsensiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\KehadiranController as MahasiswaKehadiranController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isDosen;
use App\Http\Middleware\isMahasiswa;
use App\Http\Middleware\isSuperAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::get('/daftar', [MahasiswaRegisterController::class, 'showRegistrationForm'])->name('mahasiswa.register');
Route::post('/daftar', [MahasiswaRegisterController::class, 'register']);

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/masuk', function () {
    return redirect()->route('admin.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::post('absensi/storeQr', [AbsensiController::class, 'storeQr'])->name('absensi.storeQr');
    Route::get('panduan', fn() => view('pages.panduan', ['title' => 'Panduan & Fitur']))->name('panduan');
    Route::get('scanner', [HomeController::class, 'scannerPage'])->name('scanner');
    Route::get('scanner/activity', [HomeController::class, 'scannerActivity'])->name('scanner.activity');
});

Route::middleware(['auth', isDosen::class])
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dashboardDosen'])->name('dosen.dashboard');
        Route::get('/absensi/{kelasId}', [AbsensiController::class, 'show'])->name('absensi.show');
        Route::get('/absensi/{kelasId}/data', [AbsensiController::class, 'data'])->name('absensi.data');
        Route::get('/absensi/{kelasId}/qr-token', [AbsensiController::class, 'qrToken'])->name('absensi.qr-token');
        Route::post('absensi/storeManual', [AbsensiController::class, 'storeManual'])->name('absensi.storeManual');

        Route::get('kehadiran/{id}', [KehadiranController::class, 'show'])->name('kehadiran.show');
        Route::get('kehadiran/{id}/detail/{tanggal}', [KehadiranController::class, 'detail'])->name('kehadiran.detail');

        Route::get('rekap-absensi', [RekapAbsensiController::class, 'index'])->name('rekap-absensi.index');
        Route::get('rekap-absensi/{id}', [RekapAbsensiController::class, 'show'])->name('rekap-absensi.show');
        Route::get('rekap-absensi/{id}/export-excel', [RekapAbsensiController::class, 'exportExcel'])->name('rekap-absensi.export-excel');
    });

Route::middleware(['auth', isMahasiswa::class])
    ->prefix('mahasiswa')
    ->group(function () {
        Route::get('/', [MahasiswaDashboardController::class, 'index'])->name('mahasiswa.dashboard');
        Route::get('kehadiran', [MahasiswaKehadiranController::class, 'index'])->name('mahasiswa.kehadiran.index');
        Route::get('kehadiran/{tanggal}', [MahasiswaKehadiranController::class, 'detail'])->name('mahasiswa.kehadiran.detail');
        Route::get('scan', [MahasiswaAbsensiController::class, 'scanPage'])->name('mahasiswa.scan');
        Route::post('absensi/scan', [MahasiswaAbsensiController::class, 'scan'])->name('mahasiswa.absensi.scan');
    });

// ── Admin & Super Admin (dashboard, scanner, rekap, kehadiran) ──────────────
Route::middleware(['auth', isAdmin::class])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [HomeController::class, 'dashboardAdmin'])->name('admin.dashboard');

        // Scanner QR per mata kuliah
        Route::get('absensi', [AdminAbsensiController::class, 'index'])->name('admin.absensi.index');
        Route::get('absensi/{id}', [AdminAbsensiController::class, 'show'])->name('admin.absensi.show');
        Route::get('absensi/{id}/data', [AdminAbsensiController::class, 'data'])->name('admin.absensi.data');
        Route::get('absensi/{id}/qr-token', [AdminAbsensiController::class, 'qrToken'])->name('admin.absensi.qr-token');
        Route::post('absensi/store-manual', [AdminAbsensiController::class, 'storeManual'])->name('admin.absensi.store-manual');

        // Rekap & kehadiran
        Route::get('kehadiran', [RekapKehadiranController::class, 'kehadiran'])->name('admin.kehadiran');
        Route::get('kehadiran/{id}', [RekapKehadiranController::class, 'showKehadiran'])->name('admin.kehadiran.show');
        Route::get('kehadiran/{id}/detail/{tanggal}', [RekapKehadiranController::class, 'detailKehadiran'])->name('admin.kehadiran.detail');
        Route::put('kehadiran/absensi/{absensiId}', [RekapKehadiranController::class, 'updateAbsensi'])->name('admin.kehadiran.update');

        Route::get('rekap-absensi', [RekapKehadiranController::class, 'rekap'])->name('admin.rekap-absensi.index');
        Route::get('rekap-absensi/{id}', [RekapKehadiranController::class, 'showRekap'])->name('admin.rekap-absensi.show');
        Route::get('rekap-absensi/{id}/export', [RekapKehadiranController::class, 'exportPDF'])->name('admin.rekap-absensi.export');
        Route::get('rekap-absensi/{id}/export-excel', [RekapKehadiranController::class, 'exportExcel'])->name('admin.rekap-absensi.export-excel');
    });

// ── Super Admin only (master data & pengaturan) ──────────────────────────────
Route::middleware(['auth', isSuperAdmin::class])
    ->prefix('admin')
    ->group(function () {
        Route::resource('admin-user', AdminUserController::class);

        Route::resource('tahun-ajaran', TahunAjaranController::class);
        Route::resource('dosen', DosenController::class);
        Route::resource('mata-kuliah', MataKuliahController::class);

        Route::resource('mahasiswa', MahasiswaController::class);
        Route::prefix('mahasiswa')->group(function () {
            Route::get('mata-kuliah/{id}', [MahasiswaController::class, 'filterMataKuliah'])->name('mahasiswa.filter');
            Route::get('download-qr-code/{id}', [MahasiswaController::class, 'qrCodeDownload'])->name('mahasiswa.qr-code.download');
            Route::get('download-kartu-mahasiswa/{id}', [MahasiswaController::class, 'kartuMahasiswaDownload'])->name('mahasiswa.kartu-mahasiswa.download');
            Route::post('import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
            Route::get('create/import', [MahasiswaController::class, 'showImportForm'])->name('mahasiswa.import.show');
            Route::get('export/mata-kuliah', [MahasiswaController::class, 'export'])->name('mahasiswa.export');
            Route::get('export/mata-kuliah/{mataKuliah}', [MahasiswaController::class, 'export'])->name('mahasiswa.export.mata-kuliah');
        });

        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::resource('hari-libur', HariLiburController::class)->names('admin.hari-libur');
    });
