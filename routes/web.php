<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogistikPermintaanController;
use App\Http\Controllers\MandorPermintaanController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MonitoringStokController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PenyesuaianStokController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\TransaksiController;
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

        // Barang Masuk (+ Sync Offline)
        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
        Route::get('/barang-masuk/input', [BarangMasukController::class, 'create'])->name('barang-masuk.create');
        Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
        Route::post('/barang-masuk/sync-offline', [BarangMasukController::class, 'syncOffline'])->name('barang-masuk.sync-offline');

        // Permintaan & Verifikasi
        Route::get('/permintaan', [LogistikPermintaanController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan/{permintaan}', [LogistikPermintaanController::class, 'show'])->name('permintaan.show');
        Route::post('/permintaan/{permintaan}/verifikasi', [LogistikPermintaanController::class, 'verifikasi'])->name('permintaan.verifikasi');

        // Barang Keluar
        Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
        Route::get('/barang-keluar/buat', [BarangKeluarController::class, 'create'])->name('barang-keluar.create');
        Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');

        // Monitoring Stok
        Route::get('/monitoring-stok', [MonitoringStokController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring-stok/{material}', [MonitoringStokController::class, 'show'])->name('monitoring.show');

        // Transaksi (Arsip Terkunci) & Export PDF
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/pdf', [TransaksiController::class, 'exportPdf'])->name('transaksi.pdf');

        // Penyesuaian Stok (Opname)
        Route::get('/penyesuaian-stok', [PenyesuaianStokController::class, 'index'])->name('penyesuaian.index');
        Route::post('/penyesuaian-stok', [PenyesuaianStokController::class, 'store'])->name('penyesuaian.store');

        // Laporan & Export PDF
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Data Pemasok
        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::get('/pemasok/tambah', [PemasokController::class, 'create'])->name('pemasok.create');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::get('/pemasok/{pemasok}/edit', [PemasokController::class, 'edit'])->name('pemasok.edit');
        Route::put('/pemasok/{pemasok}', [PemasokController::class, 'update'])->name('pemasok.update');

        // Notifikasi
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
    });

// Mandor
Route::prefix('mandor')
    ->name('mandor.')
    ->middleware(['auth', 'peran:mandor'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mandor'])->name('dashboard');
        Route::get('/permintaan', [MandorPermintaanController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan/buat', [MandorPermintaanController::class, 'create'])->name('permintaan.create');
        Route::post('/permintaan', [MandorPermintaanController::class, 'store'])->name('permintaan.store');
        Route::get('/permintaan/{permintaan}', [MandorPermintaanController::class, 'show'])->name('permintaan.show');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
    });

// Manajemen Proyek
Route::prefix('manajemen')
    ->name('manajemen.')
    ->middleware(['auth', 'peran:manajemen'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'manajemen'])->name('dashboard');

        Route::get('/monitoring-stok', [MonitoringStokController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring-stok/{material}', [MonitoringStokController::class, 'show'])->name('monitoring.show');

        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/pdf', [TransaksiController::class, 'exportPdf'])->name('transaksi.pdf');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
    });
