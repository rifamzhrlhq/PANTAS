<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\ProyekController;

Route::get('/', function () {
    return redirect('/keuangan');
});

// Modul Keuangan & Audit (Rifa)
Route::prefix('keuangan')->group(function () {
    Route::get('/', [KeuanganController::class, 'index'])->name('pantas.keuangan');
    Route::post('/rab', [KeuanganController::class, 'storeRab'])->name('pantas.rab.store');
    Route::post('/nota', [KeuanganController::class, 'storeNota'])->name('pantas.nota.store');
});

// Modul Proyek Bedah Rumah, Patungan, Milestone & Bansos (Wicak)
Route::prefix('proyek')->group(function () {
    Route::get('/', [ProyekController::class, 'index'])->name('pantas.proyek');
    Route::post('/', [ProyekController::class, 'storeProyek'])->name('pantas.proyek.store');
    Route::post('/{id}/selesai', [ProyekController::class, 'selesaiProyek'])->name('pantas.proyek.selesai');
    Route::post('/donasi', [ProyekController::class, 'storeDonasi'])->name('pantas.donasi.store');
    Route::post('/milestone', [ProyekController::class, 'storeMilestone'])->name('pantas.milestone.store');
    Route::post('/milestone/{id}/selesai', [ProyekController::class, 'selesaiMilestone'])->name('pantas.milestone.selesai');
    Route::post('/bansos', [ProyekController::class, 'storeBansos'])->name('pantas.bansos.store');
});