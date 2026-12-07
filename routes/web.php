<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatistikController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/statistik', [StatistikController::class, 'index'])
    ->name('statistik.index');
    