<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DetailKeluar;
use App\Models\DetailPermintaan;
use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Permintaan;
use App\Models\Proyek;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Pengguna (4 role utama + 1 mandor tambahan sesuai mockup)
        $admin = Pengguna::create([
            'nama' => 'Admin SIM-STOK',
            'username' => 'admin',
            'email' => 'admin@simstok.test',
            'kata_sandi' => $password,
            'peran' => 'administrator',
            'status' => 'Aktif',
            'catatan' => 'Administrator utama sistem',
        ]);

        $logistik = Pengguna::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@simstok.test',
            'kata_sandi' => $password,
            'peran' => 'logistik',
            'status' => 'Aktif',
            'catatan' => 'Petugas logistik lapangan',
        ]);

        $mandor = Pengguna::create([
            'nama' => 'Andi Pratama',
            'username' => 'andi',
            'email' => 'andi@simstok.test',
            'kata_sandi' => $password,
            'peran' => 'mandor',
            'status' => 'Aktif',
            'catatan' => 'Mandor proyek Gedung Kuliah A',
        ]);

        $mandor2 = Pengguna::create([
            'nama' => 'Surya',
            'username' => 'surya',
            'email' => 'surya@simstok.test',
            'kata_sandi' => $password,
            'peran' => 'mandor',
            'status' => 'Aktif',
            'catatan' => 'Mandor proyek Gedung Kuliah B',
        ]);

        $manajemen = Pengguna::create([
            'nama' => 'Rina Kusuma',
            'username' => 'rina',
            'email' => 'rina@simstok.test',
            'kata_sandi' => $password,
            'peran' => 'manajemen',
            'status' => 'Aktif',
            'catatan' => 'Divisi Manajemen Konstruksi & Pembangunan Gedung',
        ]);

        // 2. Lokasi / Proyek
        $gudang = Proyek::create([
            'kode' => 'GD-001',
            'nama' => 'Gudang Utama',
            'jenis' => 'Gudang',
            'penanggung_jawab' => 'Admin SIM-STOK',
            'alamat' => 'Area Proyek PT Ramayana',
            'status' => 'Aktif',
        ]);

        $proyekA = Proyek::create([
            'kode' => 'PRY-001',
            'nama' => 'Gedung Kuliah A',
            'jenis' => 'Proyek',
            'penanggung_jawab' => 'Andi Pratama',
            'tanggal_mulai' => now()->subDays(14)->toDateString(),
            'estimasi_selesai' => now()->addMonths(3)->toDateString(),
            'alamat' => 'Blok Timur',
            'status' => 'Aktif',
        ]);

        Proyek::create([
            'kode' => 'PRY-002',
            'nama' => 'Gedung Kuliah B',
            'jenis' => 'Proyek',
            'penanggung_jawab' => 'Surya',
            'tanggal_mulai' => now()->subDays(7)->toDateString(),
            'estimasi_selesai' => now()->addMonths(4)->toDateString(),
            'alamat' => 'Blok Barat',
            'status' => 'Aktif',
        ]);

        // 3. Pemasok
        $sup1 = Pemasok::create([
            'kode' => 'SUP-001',
            'nama' => 'PT Bangun Jaya',
            'telepon' => '0812-3456-7801',
            'alamat' => 'Jl. Industri No. 10',
            'status' => 'Aktif',
        ]);

        $sup2 = Pemasok::create([
            'kode' => 'SUP-002',
            'nama' => 'CV Baja Sentosa',
            'telepon' => '0812-3456-7802',
            'alamat' => 'Jl. Pelabuhan No. 5',
            'status' => 'Aktif',
        ]);

        $sup3 = Pemasok::create([
            'kode' => 'SUP-003',
            'nama' => 'UD Pasir Makmur',
            'telepon' => '0812-3456-7803',
            'alamat' => 'Jl. Kuarsa No. 2',
            'status' => 'Aktif',
        ]);

        // 4. Material (total nilai = 120*65.000 + 15*85.000 + 18*280.000 = Rp 14.115.000)
        $semen = Material::create([
            'kode' => 'MT-001',
            'nama' => 'Semen Portland',
            'kategori' => 'Perekat',
            'satuan' => 'sak',
            'stok_minimum' => 50,
            'harga_satuan' => 65000,
            'stok_saat_ini' => 120,
            'id_lokasi' => $gudang->id_proyek,
            'status' => 'Aman',
        ]);

        $besi = Material::create([
            'kode' => 'MT-002',
            'nama' => 'Besi Beton 10 mm',
            'kategori' => 'Besi & Baja',
            'satuan' => 'batang',
            'stok_minimum' => 40,
            'harga_satuan' => 85000,
            'stok_saat_ini' => 15,
            'id_lokasi' => $gudang->id_proyek,
            'status' => 'Kritis',
        ]);

        $pasir = Material::create([
            'kode' => 'MT-003',
            'nama' => 'Pasir Cor',
            'kategori' => 'Agregat',
            'satuan' => 'm3',
            'stok_minimum' => 30,
            'harga_satuan' => 280000,
            'stok_saat_ini' => 18,
            'id_lokasi' => $gudang->id_proyek,
            'status' => 'Menipis',
        ]);

        // 5. Barang Masuk contoh
        BarangMasuk::create([
            'no_surat_jalan' => 'SJ-104',
            'tanggal' => now()->subDays(2)->toDateString(),
            'id_pemasok' => $sup1->id_pemasok,
            'id_material' => $semen->id_material,
            'id_pengguna' => $logistik->id_pengguna,
            'jumlah' => 100,
            'harga_satuan' => 65000,
            'kondisi' => 'Baik',
            'catatan' => 'Penerimaan sesuai surat jalan',
            'terkunci' => true,
        ]);

        BarangMasuk::create([
            'no_surat_jalan' => 'SJ-105',
            'tanggal' => now()->subDay()->toDateString(),
            'id_pemasok' => $sup2->id_pemasok,
            'id_material' => $besi->id_material,
            'id_pengguna' => $logistik->id_pengguna,
            'jumlah' => 50,
            'harga_satuan' => 85000,
            'kondisi' => 'Baik',
            'catatan' => 'Pengiriman tahap awal',
            'terkunci' => true,
        ]);

        BarangMasuk::create([
            'no_surat_jalan' => 'SJ-106',
            'tanggal' => now()->subDay()->toDateString(),
            'id_pemasok' => $sup3->id_pemasok,
            'id_material' => $pasir->id_material,
            'id_pengguna' => $logistik->id_pengguna,
            'jumlah' => 10,
            'harga_satuan' => 280000,
            'kondisi' => 'Retur',
            'catatan' => 'Kadar lumpur terlalu tinggi, diretur ke pemasok',
            'terkunci' => true,
        ]);

        // 6. Permintaan & Barang Keluar contoh
        $prm20 = Permintaan::create([
            'kode' => 'PRM-020',
            'tanggal' => now()->subDays(3)->toDateString(),
            'tgl_dibutuhkan' => now()->subDays(2)->toDateString(),
            'id_mandor' => $mandor->id_pengguna,
            'id_proyek' => $proyekA->id_proyek,
            'id_verifikator' => $logistik->id_pengguna,
            'status' => 'Selesai',
            'catatan_kebutuhan' => 'Pekerjaan pembesian kolom lantai 1',
        ]);

        DetailPermintaan::create([
            'id_permintaan' => $prm20->id_permintaan,
            'id_material' => $besi->id_material,
            'jumlah_diminta' => 55,
            'jumlah_disetujui' => 55,
        ]);

        $bk32 = BarangKeluar::create([
            'kode' => 'BK-032',
            'tanggal' => now()->subDays(2)->toDateString(),
            'id_permintaan' => $prm20->id_permintaan,
            'id_pengguna' => $logistik->id_pengguna,
            'keterangan_penggunaan' => 'Pembesian kolom lantai 1 Gedung Kuliah A',
            'terkunci' => true,
        ]);

        DetailKeluar::create([
            'id_keluar' => $bk32->id_keluar,
            'id_material' => $besi->id_material,
            'jumlah' => 55,
            'harga_satuan' => 85000,
        ]);

        $prm21 = Permintaan::create([
            'kode' => 'PRM-021',
            'tanggal' => now()->subDays(2)->toDateString(),
            'tgl_dibutuhkan' => now()->subDay()->toDateString(),
            'id_mandor' => $mandor->id_pengguna,
            'id_proyek' => $proyekA->id_proyek,
            'id_verifikator' => $logistik->id_pengguna,
            'status' => 'Selesai',
            'catatan_kebutuhan' => 'Pengecoran pondasi blok timur',
        ]);

        DetailPermintaan::create([
            'id_permintaan' => $prm21->id_permintaan,
            'id_material' => $semen->id_material,
            'jumlah_diminta' => 25,
            'jumlah_disetujui' => 25,
        ]);

        $bk31 = BarangKeluar::create([
            'kode' => 'BK-031',
            'tanggal' => now()->subDay()->toDateString(),
            'id_permintaan' => $prm21->id_permintaan,
            'id_pengguna' => $logistik->id_pengguna,
            'keterangan_penggunaan' => 'Pengecoran pondasi Gedung Kuliah A',
            'terkunci' => true,
        ]);

        DetailKeluar::create([
            'id_keluar' => $bk31->id_keluar,
            'id_material' => $semen->id_material,
            'jumlah' => 25,
            'harga_satuan' => 65000,
        ]);

        $prm22 = Permintaan::create([
            'kode' => 'PRM-022',
            'tanggal' => now()->toDateString(),
            'tgl_dibutuhkan' => now()->addDays(2)->toDateString(),
            'id_mandor' => $mandor->id_pengguna,
            'id_proyek' => $proyekA->id_proyek,
            'status' => 'Menunggu Verifikasi',
            'catatan_kebutuhan' => 'Persiapan pengecoran sloof',
        ]);

        DetailPermintaan::create([
            'id_permintaan' => $prm22->id_permintaan,
            'id_material' => $pasir->id_material,
            'jumlah_diminta' => 5,
        ]);

        DetailPermintaan::create([
            'id_permintaan' => $prm22->id_permintaan,
            'id_material' => $semen->id_material,
            'jumlah_diminta' => 10,
        ]);

        // 7. Mutasi Stok (Arsip Terkunci)
        MutasiStok::create([
            'kode' => 'TRX-101',
            'tanggal' => now()->subDays(2)->toDateString(),
            'id_material' => $semen->id_material,
            'jenis' => 'Masuk',
            'jumlah' => 100,
            'nilai' => 6500000,
            'referensi' => 'SJ-104',
            'terkunci' => true,
        ]);

        MutasiStok::create([
            'kode' => 'TRX-102',
            'tanggal' => now()->subDay()->toDateString(),
            'id_material' => $semen->id_material,
            'jenis' => 'Keluar',
            'jumlah' => 25,
            'nilai' => 1625000,
            'referensi' => 'BK-031',
            'terkunci' => true,
        ]);

        MutasiStok::create([
            'kode' => 'TRX-103',
            'tanggal' => now()->subDay()->toDateString(),
            'id_material' => $besi->id_material,
            'jenis' => 'Masuk',
            'jumlah' => 50,
            'nilai' => 4250000,
            'referensi' => 'SJ-105',
            'terkunci' => true,
        ]);

        // 8. Notifikasi contoh
        foreach ([$logistik, $manajemen] as $penerima) {
            Notifikasi::create([
                'id_pengguna' => $penerima->id_pengguna,
                'id_material' => $besi->id_material,
                'jenis' => 'stok_kritis',
                'pesan' => 'Stok Besi Beton 10 mm kritis (15 batang, minimum 40 batang). Segera lakukan pemesanan ulang.',
                'waktu' => now()->subHours(3),
                'dibaca' => false,
            ]);

            Notifikasi::create([
                'id_pengguna' => $penerima->id_pengguna,
                'id_material' => $pasir->id_material,
                'jenis' => 'stok_menipis',
                'pesan' => 'Stok Pasir Cor menipis (18 m3, minimum 30 m3).',
                'waktu' => now()->subHours(2),
                'dibaca' => false,
            ]);
        }

        Notifikasi::create([
            'id_pengguna' => $logistik->id_pengguna,
            'id_material' => null,
            'jenis' => 'permintaan_baru',
            'pesan' => 'Permintaan baru PRM-022 dari Andi Pratama menunggu verifikasi.',
            'waktu' => now()->subHour(),
            'dibaca' => false,
        ]);

        Notifikasi::create([
            'id_pengguna' => $mandor->id_pengguna,
            'id_material' => null,
            'jenis' => 'permintaan_selesai',
            'pesan' => 'Permintaan PRM-021 (Semen Portland 25 sak) telah selesai diproses.',
            'waktu' => now()->subDay(),
            'dibaca' => true,
        ]);

        // 9. Audit Log contoh
        AuditLog::create([
            'id_pengguna' => $admin->id_pengguna,
            'waktu' => now()->subDays(3),
            'aktivitas' => 'Membuat akun pengguna',
            'data_ref' => 'Pengguna',
        ]);

        AuditLog::create([
            'id_pengguna' => $logistik->id_pengguna,
            'waktu' => now()->subDay(),
            'aktivitas' => 'Mencatat barang masuk',
            'data_ref' => 'SJ-105',
        ]);

        AuditLog::create([
            'id_pengguna' => $logistik->id_pengguna,
            'waktu' => now()->subHours(5),
            'aktivitas' => 'Mencatat barang keluar',
            'data_ref' => 'BK-031',
        ]);
    }
}
