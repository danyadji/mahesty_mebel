<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ForecastingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// ============================================================
// AUTH ROUTES (publik)
// ============================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ============================================================
// PROTECTED ROUTES — Hanya admin_keuangan
// ============================================================
Route::middleware(['auth', 'admin_keuangan'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pemasukan
    Route::get('/pemasukan', [PemasukanController::class, 'index'])->name('pemasukan.index');

    // Pengeluaran
    Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
    Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
    Route::get('/pengeluaran/{id}', [PengeluaranController::class, 'show'])->name('pengeluaran.show');
    Route::post('/pengeluaran/{id}/update', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
    Route::post('/pengeluaran/{id}/delete', [PengeluaranController::class, 'delete'])->name('pengeluaran.delete');
    Route::post('/pengeluaran/{id}/detail', [PengeluaranController::class, 'storeDetail'])->name('pengeluaran.detail.store');
    Route::post('/pengeluaran/{id}/detail/{detailId}', [PengeluaranController::class, 'updateDetail'])->name('pengeluaran.detail.update');
    Route::post('/pengeluaran/{id}/detail/{detailId}/delete', [PengeluaranController::class, 'deleteDetail'])->name('pengeluaran.detail.delete');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'downloadPDF'])->name('laporan.pdf');

    // Forecasting
    Route::get('/forecasting', [ForecastingController::class, 'index'])->name('forecasting.index');

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kelola Admin routes — diproteksi oleh admin_keuangan juga
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
    Route::post('/admin/{id}/update', [AdminController::class, 'update'])->name('admin.update');
    Route::post('/admin/{id}/delete', [AdminController::class, 'delete'])->name('admin.delete');
});

