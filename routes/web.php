<?php

use App\Http\Controllers\PeminjamanMobilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PeminjamanMobilController::class, 'dashboard'])->name('dashboard');

Route::prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/', [PeminjamanMobilController::class, 'index'])->name('index');
    Route::get('/tambah', [PeminjamanMobilController::class, 'create'])->name('create');
    Route::post('/', [PeminjamanMobilController::class, 'store'])->name('store');
});