<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProyekController;
use Illuminate\Support\Facades\Route;

// Halaman Umum (Public)
Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Administrator
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'peran:administrator'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Data Material
        Route::get('/material', [MaterialController::class, 'index'])->name('material.index');
        Route::get('/material/tambah', [MaterialController::class, 'create'])->name('material.create');
        Route::post('/material', [MaterialController::class, 'store'])->name('material.store');
        Route::get('/material/{material}', [MaterialController::class, 'show'])->name('material.show');
        Route::get('/material/{material}/edit', [MaterialController::class, 'edit'])->name('material.edit');
        Route::put('/material/{material}', [MaterialController::class, 'update'])->name('material.update');
        Route::patch('/material/{material}/status', [MaterialController::class, 'toggleStatus'])->name('material.toggle-status');
        Route::delete('/material/{material}', [MaterialController::class, 'destroy'])->name('material.destroy');

        // Data Lokasi / Proyek
        Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
        Route::get('/proyek/tambah', [ProyekController::class, 'create'])->name('proyek.create');
        Route::post('/proyek', [ProyekController::class, 'store'])->name('proyek.store');
        Route::get('/proyek/{proyek}/edit', [ProyekController::class, 'edit'])->name('proyek.edit');
        Route::put('/proyek/{proyek}', [ProyekController::class, 'update'])->name('proyek.update');
        Route::patch('/proyek/{proyek}/status', [ProyekController::class, 'toggleStatus'])->name('proyek.toggle-status');

        // Data Pemasok
        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::get('/pemasok/tambah', [PemasokController::class, 'create'])->name('pemasok.create');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::get('/pemasok/{pemasok}/edit', [PemasokController::class, 'edit'])->name('pemasok.edit');
        Route::put('/pemasok/{pemasok}', [PemasokController::class, 'update'])->name('pemasok.update');
        Route::patch('/pemasok/{pemasok}/status', [PemasokController::class, 'toggleStatus'])->name('pemasok.toggle-status');

        // Manajemen Pengguna
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/tambah', [PenggunaController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::get('/pengguna/{pengguna}/reset-sandi', [PenggunaController::class, 'showResetPassword'])->name('pengguna.reset-password');
        Route::put('/pengguna/{pengguna}/reset-sandi', [PenggunaController::class, 'resetPassword'])->name('pengguna.reset-password.update');

        // Audit Log
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
    });

// Petugas Logistik Lapangan
Route::prefix('logistik')
    ->name('logistik.')
    ->middleware(['auth', 'peran:logistik'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'logistik'])->name('dashboard');
        Route::get('/barang-masuk', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Barang Masuk')->name('barang-masuk.index');
        Route::get('/permintaan', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Daftar Permintaan')->name('permintaan.index');
        Route::get('/barang-keluar', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Barang Keluar')->name('barang-keluar.index');
        Route::get('/monitoring-stok', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Monitoring Stok')->name('monitoring.index');
        Route::get('/transaksi', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Daftar Transaksi (Arsip Terkunci)')->name('transaksi.index');
        Route::get('/penyesuaian-stok', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Penyesuaian Stok')->name('penyesuaian.index');
        Route::get('/laporan', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Laporan')->name('laporan.index');

        // Data Pemasok (Petugas logistik dapat tambah & edit pemasok saat penerimaan barang)
        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::get('/pemasok/tambah', [PemasokController::class, 'create'])->name('pemasok.create');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::get('/pemasok/{pemasok}/edit', [PemasokController::class, 'edit'])->name('pemasok.edit');
        Route::put('/pemasok/{pemasok}', [PemasokController::class, 'update'])->name('pemasok.update');

        Route::get('/notifikasi', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Notifikasi')->name('notifikasi.index');
    });

// Mandor
Route::prefix('mandor')
    ->name('mandor.')
    ->middleware(['auth', 'peran:mandor'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mandor'])->name('dashboard');
        Route::get('/permintaan', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Permintaan Saya')->name('permintaan.index');
        Route::get('/permintaan/buat', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Buat Permintaan Material')->name('permintaan.create');
        Route::get('/notifikasi', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Notifikasi')->name('notifikasi.index');
    });

// Manajemen Proyek
Route::prefix('manajemen')
    ->name('manajemen.')
    ->middleware(['auth', 'peran:manajemen'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'manajemen'])->name('dashboard');
        Route::get('/monitoring-stok', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Monitoring Stok')->name('monitoring.index');
        Route::get('/transaksi', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Daftar Transaksi (Arsip Terkunci)')->name('transaksi.index');
        Route::get('/laporan', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Laporan')->name('laporan.index');
        Route::get('/notifikasi', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Notifikasi')->name('notifikasi.index');
    });
