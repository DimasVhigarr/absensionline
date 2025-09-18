<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ShiftController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

// Admin Routes
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('karyawan', [AdminController::class, 'karyawan'])->name('karyawan');
    Route::get('login', [AdminController::class, 'login'])->name('admin.login');
    Route::get('rekap-absensi', [AdminController::class, 'rekapAbsensi'])->name('rekap');
    Route::get('profil-admin', [AdminController::class, 'profilAdmin'])->name('profil');

    // Route untuk Approval Sakit/Izin
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::put('/approvals/{attendance}', [ApprovalController::class, 'update'])->name('approvals.update');

    Route::post('/karyawan', [AdminController::class, 'storeKaryawan'])->name('karyawan.store');
    // Route untuk menampilkan form edit pengguna
    Route::get('/karyawan/{user}/edit', [AdminController::class, 'editKaryawan'])->name('karyawan.edit');

    // Route untuk memproses update pengguna
    Route::put('/karyawan/{user}', [AdminController::class, 'updateKaryawan'])->name('karyawan.update');

    //delete karyawan
    Route::delete('/karyawan/{user}', [AdminController::class, 'destroyKaryawan'])->name('karyawan.destroy');


    //lokasi
    Route::resource('locations', LocationController::class);

    //Shifts
    Route::resource('locations.shifts', ShiftController::class)
     ->except(['create', 'edit', 'show']) // Kita tidak butuh halaman create, edit, show
     ->shallow();
});

// User Routes
Route::prefix('user')->name('user.')->group(function () {
    Route::get('absen', [UserController::class, 'showAbsenPage'])->name('absen');
    Route::get('history', [UserController::class, 'history'])->name('history');
    Route::get('home', [UserController::class, 'home'])->name('home');
    Route::get('profil', [UserController::class, 'profil'])->name('profil');
    Route::post('attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/map-detail', [UserController::class, 'showMapDetail'])->name('map.detail');
});

// Login route as root
Route::get('/', [UserController::class, 'login'])->name('user.login');

// Auth views for guest users
Route::middleware('guest')->group(function () {
    Route::view('login', 'auth.login')->name('login');
});

// Logout route (handled by Fortify)
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
