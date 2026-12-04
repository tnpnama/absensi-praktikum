<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Guru\LaporanController as GuruLaporan;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Guru\SesiAbsensiController;
use App\Http\Controllers\Guru\VerifikasiController;
use App\Http\Controllers\Siswa\AbsensiController;
use App\Http\Controllers\Guru\CatatanSiswaController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Profile routes (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');

    Route::resource('guru', GuruController::class)->names([
        'index' => 'guru.index',
        'create' => 'guru.create',
        'store' => 'guru.store',
        'edit' => 'guru.edit',
        'update' => 'guru.update',
        'destroy' => 'guru.destroy',
    ]);

    Route::resource('siswa', SiswaController::class)->names([
        'index' => 'siswa.index',
        'create' => 'siswa.create',
        'store' => 'siswa.store',
        'edit' => 'siswa.edit',
        'update' => 'siswa.update',
        'destroy' => 'siswa.destroy',
    ]);

    Route::resource('kelas', KelasController::class)->names([
        'index' => 'kelas.index',
        'create' => 'kelas.create',
        'store' => 'kelas.store',
        'edit' => 'kelas.edit',
        'update' => 'kelas.update',
        'destroy' => 'kelas.destroy',
    ]);

    Route::resource('mapel', MataPelajaranController::class)->names([
        'index' => 'mapel.index',
        'create' => 'mapel.create',
        'store' => 'mapel.store',
        'edit' => 'mapel.edit',
        'update' => 'mapel.update',
        'destroy' => 'mapel.destroy',
    ]);
    
    Route::resource('jadwal', JadwalPelajaranController::class)->names([
        'index' => 'jadwal.index',
        'create' => 'jadwal.create',
        'store' => 'jadwal.store',
        'edit' => 'jadwal.edit',
        'update' => 'jadwal.update',
        'destroy' => 'jadwal.destroy',
    ]);
});
// Guru routes
Route::middleware(['auth'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');
    Route::get('/laporan', [GuruLaporan::class, 'index'])->name('laporan.index');
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id_sesi}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::get('/catatan', [CatatanSiswaController::class, 'index'])->name('catatan.index');
    Route::get('/catatan/create', [CatatanSiswaController::class, 'create'])->name('catatan.create');

    Route::resource('sesi', SesiAbsensiController::class)->names([
        'index' => 'sesi.index',
        'create' => 'sesi.create',
        'store' => 'sesi.store',
        'show' => 'sesi.show',
    ]);
    Route::post('/sesi/{id}/update-status', [SesiAbsensiController::class, 'updateStatus'])->name('sesi.update-status');
    Route::post('/sesi/{id}/tutup', [SesiAbsensiController::class, 'tutupSesi'])->name('sesi.tutup');
    Route::post('/verifikasi/{id_absensi}/update', [VerifikasiController::class, 'update'])->name('verifikasi.update');
    Route::post('/verifikasi/{id_sesi}/selesai', [VerifikasiController::class, 'selesai'])->name('verifikasi.selesai');
    Route::post('/catatan', [CatatanSiswaController::class, 'store'])->name('catatan.store');
    Route::delete('/catatan/{id}', [CatatanSiswaController::class, 'destroy'])->name('catatan.destroy');
});


// Siswa routes
Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
    Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
    Route::post('/absen/{id_sesi}', [AbsensiController::class, 'absen'])->name('absen.store');
    Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('riwayat');
});

require __DIR__ . '/auth.php';