<?php

namespace Tests\Feature;

use App\Models\BarangKeluar;
use App\Models\DetailKeluar;
use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\Permintaan;
use App\Models\Proyek;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MonitoringLaporanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function seedData(): array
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

        $semen = Material::create([
            'kode' => 'MT-001',
            'nama' => 'Semen Portland',
            'satuan' => 'sak',
            'stok_minimum' => 50,
            'harga_satuan' => 65000,
            'stok_saat_ini' => 120,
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

        MutasiStok::create([
            'kode' => 'TRX-001',
            'tanggal' => now()->toDateString(),
            'id_material' => $semen->id_material,
            'jenis' => 'Masuk',
            'jumlah' => 100,
            'nilai' => 6500000,
            'referensi' => 'SJ-001',
            'terkunci' => true,
        ]);

        $prm = Permintaan::create([
            'kode' => 'PRM-001',
            'tanggal' => now()->toDateString(),
            'id_mandor' => $mandor->id_pengguna,
            'id_proyek' => $proyek->id_proyek,
            'id_verifikator' => $logistik->id_pengguna,
            'status' => 'Selesai',
        ]);

        $bk = BarangKeluar::create([
            'kode' => 'BK-001',
            'tanggal' => now()->toDateString(),
            'id_permintaan' => $prm->id_permintaan,
            'id_pengguna' => $logistik->id_pengguna,
            'keterangan_penggunaan' => 'Pondasi',
            'terkunci' => true,
        ]);

        DetailKeluar::create([
            'id_keluar' => $bk->id_keluar,
            'id_material' => $semen->id_material,
            'jumlah' => 25,
            'harga_satuan' => 65000,
        ]);

        MutasiStok::create([
            'kode' => 'TRX-002',
            'tanggal' => now()->toDateString(),
            'id_material' => $semen->id_material,
            'jenis' => 'Keluar',
            'jumlah' => 25,
            'nilai' => 1625000,
            'referensi' => 'BK-001',
            'terkunci' => true,
        ]);

        $notifManajemen = Notifikasi::create([
            'id_pengguna' => $manajemen->id_pengguna,
            'id_material' => $besi->id_material,
            'jenis' => 'stok_kritis',
            'pesan' => 'Stok Besi Beton 10 mm kritis.',
            'waktu' => now(),
            'dibaca' => false,
        ]);

        return compact('logistik', 'mandor', 'manajemen', 'semen', 'besi', 'notifManajemen');
    }

    public function test_monitoring_stok_dan_detail_dapat_diakses_logistik_dan_manajemen(): void
    {
        extract($this->seedData());

        foreach ([[$logistik, 'logistik'], [$manajemen, 'manajemen']] as [$user, $prefix]) {
            $this->actingAs($user);
            $this->get(route("{$prefix}.monitoring.index"))
                ->assertOk()
                ->assertSee('Semen Portland')
                ->assertSee('Besi Beton 10 mm');

            $this->get(route("{$prefix}.monitoring.show", $besi))
                ->assertOk()
                ->assertSee('37,5%')
                ->assertSee('Kritis');
        }
    }

    public function test_penyesuaian_stok_opname_mencatat_mutasi_dan_audit_log(): void
    {
        extract($this->seedData());
        $this->actingAs($logistik);

        $this->get(route('logistik.penyesuaian.index'))
            ->assertOk()
            ->assertSee('Penyesuaian Stok');

        // Koreksi Semen dari 120 -> 35 (Menipis, 35 <= 50 dan >= 25)
        $this->post(route('logistik.penyesuaian.store'), [
            'id_material' => $semen->id_material,
            'stok_sesudah' => 35,
            'alasan' => 'Hasil opname',
            'keterangan' => 'Selisih fisik gudang',
        ])->assertRedirect(route('logistik.penyesuaian.index'));

        $semen->refresh();
        $this->assertSame(35.0, (float) $semen->stok_saat_ini);
        $this->assertSame('Menipis', $semen->status);

        $this->assertDatabaseHas('penyesuaian_stok', [
            'id_material' => $semen->id_material,
            'stok_sebelum' => 120,
            'stok_sesudah' => 35,
            'alasan' => 'Hasil opname',
        ]);

        $this->assertDatabaseHas('mutasi_stok', [
            'id_material' => $semen->id_material,
            'jenis' => 'Penyesuaian',
            'jumlah' => -85,
            'terkunci' => true,
        ]);

        $this->assertDatabaseHas('notifikasi', [
            'id_pengguna' => $manajemen->id_pengguna,
            'id_material' => $semen->id_material,
            'jenis' => 'stok_menipis',
        ]);

        // Manajemen tidak boleh akses form penyesuaian stok
        $this->actingAs($manajemen);
        $this->post(route('logistik.penyesuaian.store'), [])->assertForbidden();

        // Kolom Penyesuaian tampil di Laporan Stok (BUG-005)
        $resLaporan = $this->get(route('manajemen.laporan.index', ['tab' => 'stok']));
        $resLaporan->assertOk()->assertSee('Penyesuaian')->assertSee('-85');
        $rows = collect($resLaporan->viewData('rows'))->keyBy('material');
        $this->assertSame(-85.0, (float) $rows->get('Semen Portland')['penyesuaian']);
    }

    public function test_arsip_transaksi_laporan_dan_ekspor_pdf(): void
    {
        extract($this->seedData());
        $this->actingAs($manajemen);

        $this->get(route('manajemen.transaksi.index'))
            ->assertOk()
            ->assertSee('TRX-001')
            ->assertSee('Terkunci');

        $pdfTrx = $this->get(route('manajemen.transaksi.pdf'));
        $pdfTrx->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfTrx->headers->get('content-type'));

        foreach (['stok', 'mutasi', 'pemakaian'] as $tab) {
            $this->get(route('manajemen.laporan.index', ['tab' => $tab]))->assertOk();
            $pdfLap = $this->get(route('manajemen.laporan.pdf', ['tab' => $tab]));
            $pdfLap->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $pdfLap->headers->get('content-type'));
        }
    }

    public function test_notifikasi_dapat_dilihat_dan_ditandai_dibaca(): void
    {
        extract($this->seedData());
        $this->actingAs($manajemen);

        $this->get(route('manajemen.notifikasi.index'))
            ->assertOk()
            ->assertSee('Stok Besi Beton 10 mm kritis.');

        $this->patch(route('manajemen.notifikasi.read', $notifManajemen))
            ->assertRedirect(route('manajemen.notifikasi.index'));

        $this->assertTrue($notifManajemen->fresh()->dibaca);
    }

    public function test_seeder_menghasilkan_stok_awal_besi_beton_positif_pada_laporan_stok(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $manajemen = Pengguna::where('username', 'rina')->firstOrFail();
        $this->actingAs($manajemen);

        $res = $this->get(route('manajemen.laporan.index', ['tab' => 'stok']));
        $res->assertOk();

        $rows = collect($res->viewData('rows'))->keyBy('material');
        $besi = $rows->get('Besi Beton 10 mm');

        $this->assertNotNull($besi);
        $this->assertSame(20.0, (float) $besi['stok_awal']);
        $this->assertSame(50.0, (float) $besi['masuk']);
        $this->assertSame(55.0, (float) $besi['keluar']);
        $this->assertSame(15.0, (float) $besi['stok_akhir']);
    }
}
