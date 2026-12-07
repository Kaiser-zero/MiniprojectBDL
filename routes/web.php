
<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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