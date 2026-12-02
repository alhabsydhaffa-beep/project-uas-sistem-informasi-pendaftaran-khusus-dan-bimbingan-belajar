<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KursusController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// ---------- Hanya untuk tamu (belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // throttle: maksimal 5 percobaan per menit (cegah tebak password)
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.proses');
});

// ---------- Wajib login ----------
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // parameters() dipakai agar nama parameter route sama dengan nama variabel di controller
    Route::resource('siswa', SiswaController::class)
        ->except('show')
        ->parameters(['siswa' => 'siswa']);

    Route::resource('kursus', KursusController::class)
        ->except('show')
        ->parameters(['kursus' => 'kursus']);

    Route::resource('pengajar', PengajarController::class)
        ->except('show')
        ->parameters(['pengajar' => 'pengajar']);

    Route::resource('jadwal', JadwalController::class)
        ->except('show')
        ->parameters(['jadwal' => 'jadwal']);

    Route::resource('pendaftaran', PendaftaranController::class)
        ->except('show')
        ->parameters(['pendaftaran' => 'pendaftaran']);
});
