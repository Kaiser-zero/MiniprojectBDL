<?php

use App\Http\Controllers\KrsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('krs')->name('krs.')->group(function () {
    Route::get('/', [KrsController::class, 'index'])->name('index');
    Route::post('/', [KrsController::class, 'store'])->name('store');
    Route::patch('/nilai', [KrsController::class, 'updateNilai'])->name('nilai');
    Route::delete('/', [KrsController::class, 'destroy'])->name('destroy');
});