<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeuanganController;

Route::get('/', function () {
    return redirect('/keuangan');
});

Route::prefix('keuangan')->group(function () {
    Route::get('/', [KeuanganController::class, 'index'])->name('pantas.keuangan');
    Route::post('/rab', [KeuanganController::class, 'storeRab'])->name('pantas.rab.store');
    Route::post('/nota', [KeuanganController::class, 'storeNota'])->name('pantas.nota.store');
});