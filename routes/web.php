<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PriceReportController;
use App\Http\Controllers\StationImportController;
use App\Http\Controllers\StationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/compare', ComparisonController::class)->name('compare');
    Route::get('/stations/{station}', [StationController::class, 'show'])->name('stations.show');
    Route::get('/stations/{station}/summary', [StationController::class, 'summary'])->name('stations.summary');
    Route::post('/stations/{station}/reports', [PriceReportController::class, 'store'])->name('reports.store');
    Route::post('/stations/import', [StationImportController::class, 'store'])->name('stations.import');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/stations', [AdminController::class, 'index'])->name('stations.index');
    Route::patch('/stations/{station}', [AdminController::class, 'update'])->name('stations.update');
});
