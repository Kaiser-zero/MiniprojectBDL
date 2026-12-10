<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\StatistikController;

// Halaman utama langsung diarahkan ke Dashboard
Route::redirect('/', '/dashboard');

// ==========================================
// CRUD MAHASISWA
// ==========================================

// Menampilkan data mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.index');

// Menampilkan form tambah mahasiswa
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
    ->name('mahasiswa.create');

// Menyimpan mahasiswa baru
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
    ->name('mahasiswa.store');

// Menampilkan form edit mahasiswa
Route::get('/mahasiswa/{nim}/edit', [MahasiswaController::class, 'edit'])
    ->name('mahasiswa.edit');

// Memperbarui data mahasiswa
Route::put('/mahasiswa/{nim}', [MahasiswaController::class, 'update'])
    ->name('mahasiswa.update');

// Menghapus data mahasiswa
Route::delete('/mahasiswa/{nim}', [MahasiswaController::class, 'destroy'])
    ->name('mahasiswa.destroy');


// ==========================================
// CRUD DOSEN
// ==========================================

// Menampilkan data dosen
Route::get('/dosen', [DosenController::class, 'index'])
    ->name('dosen.index');

// Menampilkan form tambah dosen
Route::get('/dosen/create', [DosenController::class, 'create'])
    ->name('dosen.create');

// Menyimpan dosen baru
Route::post('/dosen', [DosenController::class, 'store'])
    ->name('dosen.store');

// Menampilkan form edit dosen
Route::get('/dosen/{nidn}/edit', [DosenController::class, 'edit'])
    ->name('dosen.edit');

// Memperbarui data dosen
Route::put('/dosen/{nidn}', [DosenController::class, 'update'])
    ->name('dosen.update');

// Menghapus data dosen
Route::delete('/dosen/{nidn}', [DosenController::class, 'destroy'])
    ->name('dosen.destroy');


// ==========================================
// CRUD MATA KULIAH
// ==========================================

// Menampilkan data mata kuliah
Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

// Menampilkan form tambah mata kuliah
Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

// Menyimpan mata kuliah baru
Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

// Menampilkan form edit mata kuliah
Route::get('/matakuliah/{kode_mk}/edit', [MatakuliahController::class, 'edit'])
    ->name('matakuliah.edit');

// Memperbarui data mata kuliah
Route::put('/matakuliah/{kode_mk}', [MatakuliahController::class, 'update'])
    ->name('matakuliah.update');

// Menghapus data mata kuliah
Route::delete('/matakuliah/{kode_mk}', [MatakuliahController::class, 'destroy'])
    ->name('matakuliah.destroy');


// ==========================================
// DASHBOARD
// ==========================================

// Dashboard utama
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');


// ==========================================
// KRS DAN NILAI
// ==========================================

Route::prefix('krs')->name('krs.')->group(function () {
    Route::get('/', [KrsController::class, 'index'])->name('index');
    Route::post('/', [KrsController::class, 'store'])->name('store');
    Route::patch('/nilai', [KrsController::class, 'updateNilai'])->name('nilai');
    Route::delete('/', [KrsController::class, 'destroy'])->name('destroy');
});

// ==========================================
// STATISTIK
// ==========================================

Route::get('/statistik', [StatistikController::class, 'index'])
    ->name('statistik.index');

// ==========================================
// PROFIL AKADEMIK DAN TRANSKRIP
// ==========================================

require __DIR__ . '/akademik.php';
