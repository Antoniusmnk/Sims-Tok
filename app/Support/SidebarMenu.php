<?php

namespace App\Support;

use App\Models\Pengguna;

class SidebarMenu
{
    /**
     * Daftar menu sidebar per peran sesuai UI Mockup.
     *
     * @return array<int, array{label: string, route: string, active: string}>
     */
    public static function forUser(Pengguna $pengguna): array
    {
        return match ($pengguna->peran) {
            'administrator' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Data Material', 'route' => 'admin.material.index', 'active' => 'admin.material.*'],
                ['label' => 'Lokasi / Proyek', 'route' => 'admin.proyek.index', 'active' => 'admin.proyek.*'],
                ['label' => 'Pemasok', 'route' => 'admin.pemasok.index', 'active' => 'admin.pemasok.*'],
                ['label' => 'Pengguna', 'route' => 'admin.pengguna.index', 'active' => 'admin.pengguna.*'],
                ['label' => 'Audit Log', 'route' => 'admin.audit-log.index', 'active' => 'admin.audit-log.*'],
            ],
            'logistik' => [
                ['label' => 'Dashboard', 'route' => 'logistik.dashboard', 'active' => 'logistik.dashboard'],
                ['label' => 'Barang Masuk', 'route' => 'logistik.barang-masuk.index', 'active' => 'logistik.barang-masuk.*'],
                ['label' => 'Permintaan', 'route' => 'logistik.permintaan.index', 'active' => 'logistik.permintaan.*'],
                ['label' => 'Barang Keluar', 'route' => 'logistik.barang-keluar.index', 'active' => 'logistik.barang-keluar.*'],
                ['label' => 'Monitoring Stok', 'route' => 'logistik.monitoring.index', 'active' => 'logistik.monitoring.*'],
                ['label' => 'Transaksi', 'route' => 'logistik.transaksi.index', 'active' => 'logistik.transaksi.*'],
                ['label' => 'Penyesuaian Stok', 'route' => 'logistik.penyesuaian.index', 'active' => 'logistik.penyesuaian.*'],
                ['label' => 'Laporan', 'route' => 'logistik.laporan.index', 'active' => 'logistik.laporan.*'],
                ['label' => 'Pemasok', 'route' => 'logistik.pemasok.index', 'active' => 'logistik.pemasok.*'],
                ['label' => 'Notifikasi', 'route' => 'logistik.notifikasi.index', 'active' => 'logistik.notifikasi.*'],
            ],
            'mandor' => [
                ['label' => 'Dashboard', 'route' => 'mandor.dashboard', 'active' => 'mandor.dashboard'],
                ['label' => 'Permintaan Saya', 'route' => 'mandor.permintaan.index', 'active' => 'mandor.permintaan.index|mandor.permintaan.show'],
                ['label' => 'Buat Permintaan', 'route' => 'mandor.permintaan.create', 'active' => 'mandor.permintaan.create'],
                ['label' => 'Notifikasi', 'route' => 'mandor.notifikasi.index', 'active' => 'mandor.notifikasi.*'],
            ],
            'manajemen' => [
                ['label' => 'Dashboard', 'route' => 'manajemen.dashboard', 'active' => 'manajemen.dashboard'],
                ['label' => 'Monitoring Stok', 'route' => 'manajemen.monitoring.index', 'active' => 'manajemen.monitoring.*'],
                ['label' => 'Transaksi', 'route' => 'manajemen.transaksi.index', 'active' => 'manajemen.transaksi.*'],
                ['label' => 'Laporan', 'route' => 'manajemen.laporan.index', 'active' => 'manajemen.laporan.*'],
                ['label' => 'Notifikasi', 'route' => 'manajemen.notifikasi.index', 'active' => 'manajemen.notifikasi.*'],
            ],
            default => [],
        };
    }
}
