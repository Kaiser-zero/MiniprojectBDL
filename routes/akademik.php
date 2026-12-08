<?php

use App\Http\Controllers\AkademikMhsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route modul Akademik Mahasiswa (Anggota 3)
|--------------------------------------------------------------------------
| Di-include dari routes/web.php agar tidak bentrok dengan route anggota lain.
*/

Route::prefix('akademik')->name('akademik.')->controller(AkademikMhsController::class)->group(function () {
    Route::get('/profil', 'cariProfil')->name('profil');
    Route::get('/profil/{nim}', 'profil')->where('nim', '[A-Za-z0-9]+')->name('profil.show');

    Route::get('/transkrip', 'cariTranskrip')->name('transkrip');
    Route::get('/transkrip/{nim}', 'transkrip')->where('nim', '[A-Za-z0-9]+')->name('transkrip.show');
});
