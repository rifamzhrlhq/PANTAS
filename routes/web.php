<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\ProyekController;

Route::get('/', function () {
    return redirect('/keuangan');
});

Route::prefix('keuangan')->name('pantas.')->group(function () {
    Route::get('/', [KeuanganController::class, 'index'])->name('keuangan');
    Route::get('/kas-nota', [KeuanganController::class, 'kasNota'])->name('keuangan.kas_nota');
    Route::get('/audit', [KeuanganController::class, 'audit'])->name('keuangan.audit');
    Route::get('/efisiensi', [KeuanganController::class, 'efisiensi'])->name('keuangan.efisiensi');
    Route::get('/transaksi', [KeuanganController::class, 'transaksi'])->name('keuangan.transaksi');
    Route::post('/rab', [KeuanganController::class, 'storeRab'])->name('rab.store');
    Route::post('/nota', [KeuanganController::class, 'storeNota'])->name('nota.store');
});

Route::prefix('proyek')->name('pantas.')->group(function () {
    Route::get('/', [ProyekController::class, 'index'])->name('proyek');
    Route::get('/patungan', [ProyekController::class, 'patungan'])->name('proyek.patungan');
    Route::get('/material-tukang', [ProyekController::class, 'materialTukang'])->name('proyek.material_tukang');
    Route::get('/fisik-bansos', [ProyekController::class, 'fisikBansos'])->name('proyek.fisik_bansos');
    Route::get('/input', [ProyekController::class, 'input'])->name('proyek.input');
    Route::post('/', [ProyekController::class, 'storeProyek'])->name('proyek.store');
    Route::post('/{id}/selesai', [ProyekController::class, 'selesaiProyek'])->name('proyek.selesai');
    Route::post('/donasi', [ProyekController::class, 'storeDonasi'])->name('donasi.store');
    Route::post('/milestone', [ProyekController::class, 'storeMilestone'])->name('milestone.store');
    Route::post('/milestone/{id}/selesai', [ProyekController::class, 'selesaiMilestone'])->name('milestone.selesai');
    Route::post('/bansos', [ProyekController::class, 'storeBansos'])->name('bansos.store');
});