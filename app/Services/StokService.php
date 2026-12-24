<?php

namespace App\Services;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DetailKeluar;
use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\PenyesuaianStok;
use App\Models\Permintaan;
use App\Support\FormatHelper;
use App\Support\KodeGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StokService
{
    public function catatBarangMasuk(array $data, Pengguna $petugas, bool $isOfflineSync = false): BarangMasuk
    {
        return DB::transaction(function () use ($data, $petugas, $isOfflineSync) {
            /** @var Material $material */
            $material = Material::where('id_material', $data['id_material'])
                ->lockForUpdate()
                ->firstOrFail();

            $barangMasuk = BarangMasuk::create([
                'no_surat_jalan' => $data['no_surat_jalan'],
                'tanggal' => $data['tanggal'],
                'id_pemasok' => $data['id_pemasok'],
                'id_material' => $material->id_material,
                'id_pengguna' => $petugas->id_pengguna,
                'jumlah' => $data['jumlah'],
                'harga_satuan' => $data['harga_satuan'],
                'kondisi' => $data['kondisi'],
                'catatan' => ($data['catatan'] ?? null) ?: null,
                'terkunci' => true,
                'is_offline_sync' => $isOfflineSync,
            ]);

            if ($data['kondisi'] === 'Baik') {
                $material->stok_saat_ini = (float) $material->stok_saat_ini + (float) $data['jumlah'];
                $material->perbaruiStatusStok();

                MutasiStok::create([
                    'kode' => KodeGenerator::next('mutasi_stok', 'kode', 'TRX'),
                    'tanggal' => $data['tanggal'],
                    'id_material' => $material->id_material,
                    'jenis' => 'Masuk',
                    'jumlah' => $data['jumlah'],
                    'nilai' => (float) $data['jumlah'] * (float) $data['harga_satuan'],
                    'referensi' => $data['no_surat_jalan'],
                    'terkunci' => true,
                ]);

                AuditLogger::catat(
                    $petugas,
                    $isOfflineSync ? 'Sinkronisasi barang masuk (offline)' : 'Mencatat barang masuk',
                    $data['no_surat_jalan']
                );
            } else {
                AuditLogger::catat($petugas, 'Mencatat retur barang masuk', $data['no_surat_jalan']);
            }

            return $barangMasuk;
        });
    }

    /**
     * @param  array<int, array{id_material: int, jumlah: float}>  $items
     */
    public function catatBarangKeluar(
        Permintaan $permintaan,
        array $items,
        string $tanggal,
        string $keteranganPenggunaan,
        Pengguna $petugas
    ): BarangKeluar {
        return DB::transaction(function () use ($permintaan, $items, $tanggal, $keteranganPenggunaan, $petugas) {
            $permintaan = Permintaan::with('detail')
                ->where('id_permintaan', $permintaan->id_permintaan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($permintaan->status !== 'Disetujui') {
                throw ValidationException::withMessages([
                    'id_permintaan' => 'Hanya permintaan berstatus Disetujui yang dapat dikeluarkan.',
                ]);
            }

            if ($permintaan->barangKeluar()->exists()) {
                throw ValidationException::withMessages([
                    'id_permintaan' => 'Permintaan ini sudah pernah dicatat sebagai barang keluar.',
                ]);
            }

            $kodeKeluar = KodeGenerator::next('barang_keluar', 'kode', 'BK');

            $barangKeluar = BarangKeluar::create([
                'kode' => $kodeKeluar,
                'tanggal' => $tanggal,
                'id_permintaan' => $permintaan->id_permintaan,
                'id_pengguna' => $petugas->id_pengguna,
                'keterangan_penggunaan' => $keteranganPenggunaan,
                'terkunci' => true,
            ]);

            foreach ($items as $item) {
                /** @var Material $material */
                $material = Material::where('id_material', $item['id_material'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlahKeluar = (float) $item['jumlah'];
                $stokTersedia = (float) $material->stok_saat_ini;

                if ($jumlahKeluar > $stokTersedia) {
                    throw ValidationException::withMessages([
                        'items' => "Jumlah keluar {$material->nama} (" . FormatHelper::angka($jumlahKeluar) . " {$material->satuan}) melebihi stok tersedia (" . FormatHelper::angka($stokTersedia) . " {$material->satuan}).",
                    ]);
                }

                DetailKeluar::create([
                    'id_keluar' => $barangKeluar->id_keluar,
                    'id_material' => $material->id_material,
                    'jumlah' => $jumlahKeluar,
                    'harga_satuan' => $material->harga_satuan,
                ]);

                $material->stok_saat_ini = $stokTersedia - $jumlahKeluar;
                $material->perbaruiStatusStok();

                MutasiStok::create([
                    'kode' => KodeGenerator::next('mutasi_stok', 'kode', 'TRX'),
                    'tanggal' => $tanggal,
                    'id_material' => $material->id_material,
                    'jenis' => 'Keluar',
                    'jumlah' => $jumlahKeluar,
                    'nilai' => $jumlahKeluar * (float) $material->harga_satuan,
                    'referensi' => $kodeKeluar,
                    'terkunci' => true,
                ]);

                $this->periksaDanBuatNotifikasiStok($material);
            }

            $permintaan->status = 'Selesai';
            $permintaan->save();

            $this->kirimNotifikasiPengguna(
                $permintaan->id_mandor,
                'permintaan_selesai',
                "Permintaan {$permintaan->kode} telah selesai diproses ({$kodeKeluar})."
            );

            AuditLogger::catat($petugas, 'Mencatat barang keluar', $kodeKeluar);

            return $barangKeluar;
        });
    }

    public function catatPenyesuaianStok(array $data, Pengguna $petugas): PenyesuaianStok
    {
        return DB::transaction(function () use ($data, $petugas) {
            /** @var Material $material */
            $material = Material::where('id_material', $data['id_material'])
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = (float) $material->stok_saat_ini;
            $stokSesudah = (float) $data['stok_sesudah'];
            $selisih = $stokSesudah - $stokSebelum;

            $penyesuaian = PenyesuaianStok::create([
                'tanggal' => $data['tanggal'] ?? now()->toDateString(),
                'id_material' => $material->id_material,
                'id_pengguna' => $petugas->id_pengguna,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'alasan' => $data['alasan'],
                'keterangan' => ($data['keterangan'] ?? null) ?: null,
            ]);

            $material->stok_saat_ini = $stokSesudah;
            $material->perbaruiStatusStok();

            $referensi = 'OPN-' . str_pad((string) $penyesuaian->id_penyesuaian, 3, '0', STR_PAD_LEFT);

            MutasiStok::create([
                'kode' => KodeGenerator::next('mutasi_stok', 'kode', 'TRX'),
                'tanggal' => $penyesuaian->tanggal,
                'id_material' => $material->id_material,
                'jenis' => 'Penyesuaian',
                'jumlah' => $selisih,
                'nilai' => abs($selisih) * (float) $material->harga_satuan,
                'referensi' => $referensi,
                'terkunci' => true,
            ]);

            $this->periksaDanBuatNotifikasiStok($material);

            AuditLogger::catat(
                $petugas,
                'Melakukan penyesuaian stok',
                "{$material->kode} ({$data['alasan']})"
            );

            return $penyesuaian;
        });
    }

    public function periksaDanBuatNotifikasiStok(Material $material): void
    {
        if (! in_array($material->status, ['Menipis', 'Kritis'], true)) {
            return;
        }

        $jenis = $material->status === 'Kritis' ? 'stok_kritis' : 'stok_menipis';
        $stokText = FormatHelper::angka($material->stok_saat_ini) . ' ' . $material->satuan;
        $minText = FormatHelper::angka($material->stok_minimum) . ' ' . $material->satuan;

        $pesan = $material->status === 'Kritis'
            ? "Stok {$material->nama} kritis ({$stokText}, minimum {$minText}). Segera lakukan pemesanan ulang."
            : "Stok {$material->nama} menipis ({$stokText}, minimum {$minText}).";

        $penerimaList = Pengguna::whereIn('peran', ['logistik', 'manajemen'])
            ->where('status', 'Aktif')
            ->get();

        foreach ($penerimaList as $penerima) {
            $sudahAda = Notifikasi::where('id_pengguna', $penerima->id_pengguna)
                ->where('id_material', $material->id_material)
                ->where('jenis', $jenis)
                ->where('dibaca', false)
                ->exists();

            if (! $sudahAda) {
                Notifikasi::create([
                    'id_pengguna' => $penerima->id_pengguna,
                    'id_material' => $material->id_material,
                    'jenis' => $jenis,
                    'pesan' => $pesan,
                    'waktu' => now(),
                    'dibaca' => false,
                ]);
            }
        }
    }

    /**
     * @param  string|array<int, string>  $peran
     */
    public function kirimNotifikasiPeran(string|array $peran, string $jenis, string $pesan, ?int $idMaterial = null): void
    {
        $roles = (array) $peran;
        $users = Pengguna::whereIn('peran', $roles)->where('status', 'Aktif')->get();

        foreach ($users as $user) {
            $this->kirimNotifikasiPengguna($user->id_pengguna, $jenis, $pesan, $idMaterial);
        }
    }

    public function kirimNotifikasiPengguna(int $idPengguna, string $jenis, string $pesan, ?int $idMaterial = null): void
    {
        Notifikasi::create([
            'id_pengguna' => $idPengguna,
            'id_material' => $idMaterial,
            'jenis' => $jenis,
            'pesan' => $pesan,
            'waktu' => now(),
            'dibaca' => false,
        ]);
    }
}
