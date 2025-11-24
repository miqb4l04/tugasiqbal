<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KerusakanController;
use App\Http\Controllers\PeminjamanController;

// =========================
// LOGIN & LOGOUT
// =========================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); 
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================
// HALAMAN SETELAH LOGIN
// =========================
Route::middleware('ceklogin')->group(function () {
    // default root diarahkan ke home
    Route::get('/', [HomeController::class, 'index']); 
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // =========================
    // MENU KERUSAKAN
    // =========================
    Route::get('/kerusakan', [KerusakanController::class, 'index'])->name('kerusakan.index');
    Route::get('/kerusakan/create', [KerusakanController::class, 'create'])->name('kerusakan.create');
    Route::post('/kerusakan', [KerusakanController::class, 'store'])->name('kerusakan.store');

    // =========================
    // MENU PEMINJAMAN
    // =========================
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
});
