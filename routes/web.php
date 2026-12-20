<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScanController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/scan', [ScanController::class, 'create'])->name('scans.create');
Route::post('/scan', [ScanController::class, 'store'])->name('scans.store');

Route::get('/riwayat-scan', [ScanController::class, 'index'])->name('scans.index');
Route::get('/scan/{scan}', [ScanController::class, 'show'])->name('scans.show');
Route::delete('/scan/{scan}', [ScanController::class, 'destroy'])->name('scans.destroy');

Route::view('/layanan', 'services')->name('services');
Route::view('/tentang', 'about')->name('about');
