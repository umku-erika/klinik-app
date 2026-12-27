<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Admin dan petugas pendaftaran
    Route::middleware('role:admin,registration')->group(function () {
        Route::resource('pasien', PatientController::class)->except('show');
        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');
    });

    Route::get('/pendaftaran/create', [RegistrationController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');

Route::patch('/pendaftaran/{registration}/start', [RegistrationController::class, 'start'])->name('pendaftaran.start');
    // Admin saja
    Route::middleware('role:admin')->group(function () {
        Route::get('/dokter', [DoctorController::class, 'index'])->name('dokter.index');
        Route::get('/poli', [PoliController::class, 'index'])->name('poli.index');
    });

    Route::get('/laporan/pendaftaran', [ReportController::class, 'registrations'])
    ->name('laporan.pendaftaran');
});