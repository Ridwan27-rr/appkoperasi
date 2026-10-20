<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman awal setelah login, disesuaikan dengan role
$beranda = function () {
    $role = request()->user()->role;

    return in_array($role, ['admin', 'pengurus', 'bendahara'], true)
        ? redirect()->route('anggota.index')
        : redirect()->route('simpanan.index');
};

Route::get('/', $beranda)->middleware('auth');
Route::get('/dashboard', $beranda)->middleware('auth')->name('dashboard');

// Profil pengguna (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Anggota: admin & pengurus mengelola (kecuali daftar & detail)
Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota'])
        ->except(['index', 'show']);
});

// Anggota: daftar dibuka juga untuk bendahara (hanya melihat)
Route::middleware(['auth', 'role:admin,pengurus,bendahara'])->group(function () {
    Route::get('anggota', [AnggotaController::class, 'index'])->name('anggota.index');
});

// Anggota: detail. Hak akses dicek di controller (anggota hanya profil sendiri)
Route::middleware('auth')->group(function () {
    Route::get('anggota/{anggota}', [AnggotaController::class, 'show'])->name('anggota.show');
});

// Simpanan: semua user login bisa melihat (anggota hanya miliknya, difilter di controller)
Route::middleware('auth')->group(function () {
    Route::get('simpanan', [SimpananController::class, 'index'])->name('simpanan.index');
});

// Simpanan: mencatat & memverifikasi hanya admin & bendahara
Route::middleware(['auth', 'role:admin,bendahara'])->group(function () {
    Route::post('simpanan', [SimpananController::class, 'store'])->name('simpanan.store');
    Route::patch('simpanan/{simpanan}/verifikasi', [SimpananController::class, 'verifikasi'])
        ->name('simpanan.verifikasi');
});

// Manajemen user (khusus admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';
