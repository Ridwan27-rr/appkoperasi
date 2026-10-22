<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Beranda (muncul setelah login) dan dashboard
Route::get('/', fn() => view('beranda'))->middleware('auth')->name('beranda');
Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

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
Route::middleware('auth')->get('simpanan', [SimpananController::class, 'index'])->name('simpanan.index');

// Simpanan: dicatat dan diverifikasi bendahara
Route::middleware(['auth', 'role:bendahara'])->group(function () {
    Route::post('simpanan', [SimpananController::class, 'store'])->name('simpanan.store');
    Route::patch('simpanan/{simpanan}/verifikasi', [SimpananController::class, 'verifikasi'])
        ->name('simpanan.verifikasi');
});

// Pinjaman: semua user login bisa melihat (anggota hanya miliknya, difilter di controller)
Route::middleware('auth')->get('pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');

// Pinjaman: diajukan oleh anggota
Route::middleware(['auth', 'role:anggota'])->post('pinjaman', [PinjamanController::class, 'store'])
    ->name('pinjaman.store');

// Pinjaman: diperiksa dan disetujui/ditolak oleh pengurus
Route::middleware(['auth', 'role:pengurus'])->group(function () {
    Route::patch('pinjaman/{pinjaman}/setujui', [PinjamanController::class, 'setujui'])->name('pinjaman.setujui');
    Route::patch('pinjaman/{pinjaman}/tolak', [PinjamanController::class, 'tolak'])->name('pinjaman.tolak');
});

// Pinjaman: dicairkan oleh bendahara
Route::middleware(['auth', 'role:bendahara'])->patch('pinjaman/{pinjaman}/cairkan', [PinjamanController::class, 'cairkan'])
    ->name('pinjaman.cairkan');

// Angsuran: semua user login bisa melihat (anggota hanya miliknya, difilter di controller)
Route::middleware('auth')->get('angsuran', [AngsuranController::class, 'index'])->name('angsuran.index');

// Angsuran: pembayaran dicatat oleh bendahara
Route::middleware(['auth', 'role:bendahara'])->post('pinjaman/{pinjaman}/angsuran', [AngsuranController::class, 'bayar'])
    ->name('angsuran.bayar');

// Laporan keuangan: admin, pengurus, dan bendahara
Route::middleware(['auth', 'role:admin,pengurus,bendahara'])->get('laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

// Persetujuan pendaftaran anggota baru (khusus admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::patch('pendaftaran/{user}/setujui', [PendaftaranController::class, 'setujui'])->name('pendaftaran.setujui');
    Route::delete('pendaftaran/{user}', [PendaftaranController::class, 'tolak'])->name('pendaftaran.tolak');
});

// Manajemen user (khusus admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';
