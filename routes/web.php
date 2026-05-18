<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('pages.dashboard');
Route::resource('kendaraan', KendaraanController::class);
