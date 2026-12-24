<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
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
        Route::get('/material', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Data Material')->name('material.index');
        Route::get('/proyek', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Lokasi / Proyek')->name('proyek.index');
        Route::get('/pemasok', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Data Pemasok')->name('pemasok.index');
        Route::get('/pengguna', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Manajemen Pengguna')->name('pengguna.index');
        Route::get('/audit-log', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Audit Log')->name('audit-log.index');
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
        Route::get('/pemasok', [DashboardController::class, 'comingSoon'])->defaults('modul', 'Data Pemasok')->name('pemasok.index');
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
