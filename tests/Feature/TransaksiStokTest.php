<?php

namespace Tests\Feature;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DetailPermintaan;
use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Permintaan;
use App\Models\Proyek;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransaksiStokTest extends TestCase
{
    use RefreshDatabase;

    private function seedDasar(): array
    {
        $logistik = Pengguna::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi',
            'kata_sandi' => Hash::make('password'),
            'peran' => 'logistik',
            'status' => 'Aktif',
        ]);

        $mandor = Pengguna::create([
            'nama' => 'Andi Pratama',
            'username' => 'andi',
            'kata_sandi' => Hash::make('password'),
            'peran' => 'mandor',
            'status' => 'Aktif',
        ]);

        $manajemen = Pengguna::create([
            'nama' => 'Rina Kusuma',
            'username' => 'rina',
            'kata_sandi' => Hash::make('password'),
            'peran' => 'manajemen',
            'status' => 'Aktif',
        ]);

        $proyek = Proyek::create([
            'kode' => 'PRY-001',
            'nama' => 'Gedung Kuliah A',
            'jenis' => 'Proyek',
            'status' => 'Aktif',
        ]);

        $pemasok = Pemasok::create([
            'kode' => 'SUP-001',
            'nama' => 'PT Bangun Jaya',
            'telepon' => '0812345678',
            'alamat' => 'Jl. Industri',
            'status' => 'Aktif',
        ]);

        $semen = Material::create([
            'kode' => 'MT-001',
            'nama' => 'Semen Portland',
            'satuan' => 'sak',
            'stok_minimum' => 50,
            'harga_satuan' => 65000,
            'stok_saat_ini' => 60,
            'status' => 'Aman',
        ]);

        $besi = Material::create([
            'kode' => 'MT-002',
            'nama' => 'Besi Beton 10 mm',
            'satuan' => 'batang',
            'stok_minimum' => 40,
            'harga_satuan' => 85000,
            'stok_saat_ini' => 15,
            'status' => 'Kritis',
        ]);

        return compact('logistik', 'mandor', 'manajemen', 'proyek', 'pemasok', 'semen', 'besi');
    }

    public function test_barang_masuk_baik_retur_dan_sinkronisasi_offline(): void
    {
        extract($this->seedDasar());
        $this->actingAs($logistik);

        // 1. Kondisi Baik -> stok bertambah & status diperbarui
        $this->post(route('logistik.barang-masuk.store'), [
            'no_surat_jalan' => 'SJ-201',
            'id_pemasok' => $pemasok->id_pemasok,
            'id_material' => $besi->id_material,
            'jumlah' => 50,
            'harga_satuan' => 85000,
            'tanggal' => now()->toDateString(),
            'kondisi' => 'Baik',
        ])->assertRedirect(route('logistik.barang-masuk.index'));

        $besi->refresh();
        $this->assertSame(65.0, (float) $besi->stok_saat_ini);
        $this->assertSame('Aman', $besi->status);
        $this->assertDatabaseHas('mutasi_stok', [
            'referensi' => 'SJ-201',
            'jenis' => 'Masuk',
            'terkunci' => true,
        ]);

        // 2. Kondisi Retur -> stok tidak bertambah & tidak masuk mutasi
        $this->post(route('logistik.barang-masuk.store'), [
            'no_surat_jalan' => 'SJ-202',
            'id_pemasok' => $pemasok->id_pemasok,
            'id_material' => $besi->id_material,
            'jumlah' => 10,
            'harga_satuan' => 85000,
            'tanggal' => now()->toDateString(),
            'kondisi' => 'Retur',
            'catatan' => 'Besi berkarat',
        ])->assertRedirect(route('logistik.barang-masuk.index'));

        $this->assertSame(65.0, (float) $besi->fresh()->stok_saat_ini);
        $this->assertDatabaseMissing('mutasi_stok', ['referensi' => 'SJ-202']);

        // 3. Sinkronisasi offline
        $this->postJson(route('logistik.barang-masuk.sync-offline'), [
            'entries' => [[
                'no_surat_jalan' => 'SJ-203',
                'id_pemasok' => $pemasok->id_pemasok,
                'id_material' => $semen->id_material,
                'jumlah' => 40,
                'harga_satuan' => 65000,
                'tanggal' => now()->subDay()->toDateString(),
                'kondisi' => 'Baik',
            ]],
        ])->assertOk()->assertJson(['synced' => 1]);

        $this->assertSame(100.0, (float) $semen->fresh()->stok_saat_ini);
        $this->assertTrue(BarangMasuk::where('no_surat_jalan', 'SJ-203')->firstOrFail()->is_offline_sync);
    }

    public function test_alur_lengkap_permintaan_verifikasi_penolakan_dan_barang_keluar(): void
    {
        extract($this->seedDasar());

        // Mandor minta melebihi stok -> ditolak sistem
        $this->actingAs($mandor);
        $this->post(route('mandor.permintaan.store'), [
            'id_proyek' => $proyek->id_proyek,
            'items' => [
                ['id_material' => $besi->id_material, 'jumlah_diminta' => 30],
            ],
        ])->assertSessionHasErrors('stok_tidak_cukup');
        $this->assertSame(0, Permintaan::count());

        // Mandor buat permintaan pertama -> ditolak logistik dengan alasan
        $this->post(route('mandor.permintaan.store'), [
            'id_proyek' => $proyek->id_proyek,
            'items' => [
                ['id_material' => $semen->id_material, 'jumlah_diminta' => 10],
            ],
        ])->assertRedirect(route('mandor.permintaan.index'));

        $prmDitolak = Permintaan::firstOrFail();

        $this->actingAs($logistik);
        $this->post(route('logistik.permintaan.verifikasi', $prmDitolak), [
            'keputusan' => 'tolak',
            'catatan_penolakan' => '',
        ])->assertSessionHasErrors('catatan_penolakan');

        $this->post(route('logistik.permintaan.verifikasi', $prmDitolak), [
            'keputusan' => 'tolak',
            'catatan_penolakan' => 'Jadwal pengecoran diundur',
        ])->assertRedirect(route('logistik.permintaan.index'));
        $this->assertSame('Ditolak', $prmDitolak->fresh()->status);

        // Mandor buat permintaan kedua (45 sak semen, stok saat ini 60 -> sisa 15 -> Kritis!)
        $this->actingAs($mandor);
        $this->post(route('mandor.permintaan.store'), [
            'id_proyek' => $proyek->id_proyek,
            'tgl_dibutuhkan' => now()->addDay()->toDateString(),
            'items' => [
                ['id_material' => $semen->id_material, 'jumlah_diminta' => 45],
            ],
        ])->assertRedirect(route('mandor.permintaan.index'));

        $prmDisetujui = Permintaan::latest('id_permintaan')->firstOrFail();
        $this->get(route('mandor.permintaan.show', $prmDisetujui))->assertOk()->assertSee($prmDisetujui->kode);

        // Logistik setujui permintaan
        $this->actingAs($logistik);
        $this->post(route('logistik.permintaan.verifikasi', $prmDisetujui), [
            'keputusan' => 'setujui',
        ])->assertRedirect(route('logistik.barang-keluar.create', ['permintaan' => $prmDisetujui->id_permintaan]));
        $this->assertSame('Disetujui', $prmDisetujui->fresh()->status);

        // Pengeluaran melebihi stok -> ditolak (AB-04)
        $this->post(route('logistik.barang-keluar.store'), [
            'id_permintaan' => $prmDisetujui->id_permintaan,
            'tanggal' => now()->toDateString(),
            'keterangan_penggunaan' => 'Pengecoran kolom',
            'items' => [
                ['id_material' => $semen->id_material, 'jumlah' => 80],
            ],
        ])->assertSessionHasErrors('items');
        $this->assertSame(60.0, (float) $semen->fresh()->stok_saat_ini);

        // Pengeluaran valid (45 sak) -> stok berkurang jadi 15 (Kritis), mutasi terkunci & notifikasi terkirim
        $this->post(route('logistik.barang-keluar.store'), [
            'id_permintaan' => $prmDisetujui->id_permintaan,
            'tanggal' => now()->toDateString(),
            'keterangan_penggunaan' => 'Pengecoran kolom lantai 1',
            'items' => [
                ['id_material' => $semen->id_material, 'jumlah' => 45],
            ],
        ])->assertRedirect(route('logistik.barang-keluar.index'));

        $semen->refresh();
        $this->assertSame(15.0, (float) $semen->stok_saat_ini);
        $this->assertSame('Kritis', $semen->status);
        $this->assertSame('Selesai', $prmDisetujui->fresh()->status);

        $bk = BarangKeluar::firstOrFail();
        $this->assertTrue($bk->terkunci);
        $this->assertDatabaseHas('mutasi_stok', [
            'referensi' => $bk->kode,
            'jenis' => 'Keluar',
            'terkunci' => true,
        ]);

        // Notifikasi stok kritis dikirim ke logistik & manajemen
        $this->assertDatabaseHas('notifikasi', [
            'id_pengguna' => $manajemen->id_pengguna,
            'id_material' => $semen->id_material,
            'jenis' => 'stok_kritis',
        ]);

        // Tidak boleh mengeluarkan permintaan yang sama dua kali
        $this->post(route('logistik.barang-keluar.store'), [
            'id_permintaan' => $prmDisetujui->id_permintaan,
            'tanggal' => now()->toDateString(),
            'keterangan_penggunaan' => 'Duplikat',
            'items' => [
                ['id_material' => $semen->id_material, 'jumlah' => 5],
            ],
        ])->assertSessionHasErrors('id_permintaan');
    }

    public function test_form_permintaan_dan_barang_keluar_aman_terhadap_html_injection(): void
    {
        extract($this->seedDasar());

        $xssMat = Material::create([
            'kode' => 'MT-999',
            'nama' => 'Batu Split </script><script>alert(1)</script>',
            'satuan' => 'm3',
            'stok_minimum' => 5,
            'harga_satuan' => 100000,
            'stok_saat_ini' => 50,
            'status' => 'Aman',
        ]);

        $this->actingAs($mandor);
        $resMandor = $this->get(route('mandor.permintaan.create'));
        $resMandor->assertOk();
        $resMandor->assertDontSee('</script><script>alert(1)</script>', false);
        $resMandor->assertDontSee('row.innerHTML', false);

        $prm = Permintaan::create([
            'kode' => 'PRM-999',
            'tanggal' => now()->toDateString(),
            'id_mandor' => $mandor->id_pengguna,
            'id_proyek' => $proyek->id_proyek,
            'id_verifikator' => $logistik->id_pengguna,
            'status' => 'Disetujui',
        ]);

        DetailPermintaan::create([
            'id_permintaan' => $prm->id_permintaan,
            'id_material' => $xssMat->id_material,
            'jumlah_diminta' => 5,
            'jumlah_disetujui' => 5,
        ]);

        $this->actingAs($logistik);
        $resLogistik = $this->get(route('logistik.barang-keluar.create', ['permintaan' => $prm->id_permintaan]));
        $resLogistik->assertOk();
        $resLogistik->assertDontSee('</script><script>alert(1)</script>', false);
        $resLogistik->assertDontSee('row.innerHTML', false);
    }

    public function test_satu_nomor_surat_jalan_dapat_digunakan_untuk_multi_material(): void
    {
        extract($this->seedDasar());
        $this->actingAs($logistik);

        $this->post(route('logistik.barang-masuk.store'), [
            'no_surat_jalan' => 'SJ-300',
            'id_pemasok' => $pemasok->id_pemasok,
            'id_material' => $semen->id_material,
            'jumlah' => 10,
            'harga_satuan' => 65000,
            'tanggal' => now()->toDateString(),
            'kondisi' => 'Baik',
        ])->assertRedirect(route('logistik.barang-masuk.index'));

        $this->post(route('logistik.barang-masuk.store'), [
            'no_surat_jalan' => 'SJ-300',
            'id_pemasok' => $pemasok->id_pemasok,
            'id_material' => $besi->id_material,
            'jumlah' => 20,
            'harga_satuan' => 85000,
            'tanggal' => now()->toDateString(),
            'kondisi' => 'Baik',
        ])->assertRedirect(route('logistik.barang-masuk.index'));

        $this->assertSame(2, BarangMasuk::where('no_surat_jalan', 'SJ-300')->count());
    }
}
