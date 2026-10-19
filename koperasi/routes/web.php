<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama: arahkan ke daftar anggota
Route::get('/', function () {
    return redirect()->route('anggota.index');
})->middleware('auth');

// Route bawaan Breeze (dipakai setelah login/register)
Route::get('/dashboard', function () {
    return redirect()->route('anggota.index');
})->middleware('auth')->name('dashboard');

// Profil pengguna (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Modul anggota dan simpanan (semua user yang sudah login)
Route::middleware('auth')->group(function () {
    Route::resource('anggota', AnggotaController::class);
    Route::resource('simpanan', SimpananController::class);
});

// Manajemen user (khusus admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// Route login, logout, register, reset password dari Breeze
require __DIR__.'/auth.php';