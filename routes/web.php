<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

// Hanya untuk pengunjung yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pasien', PatientController::class)->except('show');

    Route::get('/dokter', [DoctorController::class, 'index'])->name('dokter.index');
    Route::get('/poli', [PoliController::class, 'index'])->name('poli.index');
    Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});