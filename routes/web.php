<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

Route::get('/pasien', [PatientController::class, 'index'])->name('pasien.index');

Route::get('/dokter', [DoctorController::class, 'index'])->name('dokter.index');

Route::get('/poli', [PoliController::class, 'index'])->name('poli.index');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
Route::resource('pasien', PatientController::class)->except('show');
 
Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('pendaftaran.index');