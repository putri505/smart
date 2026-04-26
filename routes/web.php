<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'))->name('home');
Route::get('/tentang', fn() => view('tentang'))->name('tentang');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── SISWA ──────────────────────────────────────────────────────
Route::middleware(['auth', 'siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [SiswaController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/tambah', [SiswaController::class, 'tambahLaporan'])->name('laporan.tambah');
    Route::post('/laporan/tambah', [SiswaController::class, 'storeLaporan'])->name('laporan.store');
    Route::delete('/laporan/{id}', [SiswaController::class, 'deleteLaporan'])->name('laporan.delete');
    Route::get('/notifikasi', [SiswaController::class, 'notifikasi'])->name('notifikasi');
    Route::get('/akun', [SiswaController::class, 'akun'])->name('akun');
    Route::post('/akun/password', [SiswaController::class, 'ubahPassword'])->name('akun.password');
    Route::post('/akun/email', [SiswaController::class, 'ubahEmail'])->name('akun.email');
});

// ── ADMIN ──────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan-siswa', [AdminController::class, 'laporanSiswa'])->name('laporan-siswa');
    Route::get('/kelola-laporan', [AdminController::class, 'kelolaLaporan'])->name('kelola-laporan');
    Route::get('/notifikasi', [AdminController::class, 'notifikasi'])->name('notifikasi');

    // Route dengan {laporan} — taruh paling bawah
    Route::get('/laporan/{laporan}', [AdminController::class, 'detailLaporan'])->name('detail-laporan');
    Route::post('/laporan/{laporan}/tanggapi', [AdminController::class, 'tanggapiLaporan'])->name('tanggapi-laporan');
    Route::post('/laporan/{laporan}/status', [AdminController::class, 'ubahStatus'])->name('ubah-status');
    Route::post('/laporan/{laporan}/arsip', [AdminController::class, 'arsipLaporan'])->name('arsip-laporan');
    Route::delete('/laporan/{laporan}', [AdminController::class, 'hapusLaporan'])->name('hapus-laporan');
});
