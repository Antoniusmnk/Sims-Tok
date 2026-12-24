<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Proyek;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataAdminTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(string $username, string $peran): Pengguna
    {
        return Pengguna::create([
            'nama' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@simstok.test',
            'kata_sandi' => Hash::make('password'),
            'peran' => $peran,
            'status' => 'Aktif',
        ]);
    }

    public function test_admin_crud_material_dan_proteksi_transaksi(): void
    {
        $admin = $this->buatPengguna('admin', 'administrator');
        $this->actingAs($admin);

        // Tambah material baru -> kode otomatis MT-001, status Kritis (5 < 50% * 20)
        $this->post(route('admin.material.store'), [
            'nama' => 'Cat Tembok',
            'kategori' => 'Cat & Finishing',
            'satuan' => 'liter',
            'stok_awal' => 5,
            'stok_minimum' => 20,
            'harga_satuan' => 45000,
        ])->assertRedirect(route('admin.material.index'));

        $material = Material::where('kode', 'MT-001')->firstOrFail();
        $this->assertSame('Kritis', $material->status);
        $this->get(route('admin.material.show', $material))->assertOk()->assertSee('Cat Tembok');

        // Sebelum ada transaksi, stok awal boleh diubah dan material boleh dihapus
        $this->put(route('admin.material.update', $material), [
            'nama' => 'Cat Tembok Premium',
            'kategori' => 'Cat & Finishing',
            'satuan' => 'liter',
            'stok_awal' => 30,
            'stok_minimum' => 20,
            'harga_satuan' => 50000,
        ])->assertRedirect(route('admin.material.index'));

        $material->refresh();
        $this->assertSame(30.0, (float) $material->stok_saat_ini);
        $this->assertSame('Aman', $material->status);

        // Buat transaksi mutasi -> hapus wajib ditolak & stok awal tidak boleh berubah
        MutasiStok::create([
            'kode' => 'TRX-001',
            'tanggal' => now()->toDateString(),
            'id_material' => $material->id_material,
            'jenis' => 'Masuk',
            'jumlah' => 10,
            'nilai' => 500000,
            'referensi' => 'SJ-001',
            'terkunci' => true,
        ]);

        $this->put(route('admin.material.update', $material), [
            'nama' => 'Cat Tembok Premium',
            'kategori' => 'Cat & Finishing',
            'satuan' => 'liter',
            'stok_awal' => 999,
            'stok_minimum' => 20,
            'harga_satuan' => 50000,
        ])->assertRedirect(route('admin.material.index'));
        $this->assertSame(30.0, (float) $material->fresh()->stok_saat_ini);

        $this->delete(route('admin.material.destroy', $material))
            ->assertRedirect(route('admin.material.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('material', ['id_material' => $material->id_material]);

        // Toggle status Nonaktif berhasil
        $this->patch(route('admin.material.toggle-status', $material))
            ->assertRedirect(route('admin.material.index'));
        $this->assertSame('Nonaktif', $material->fresh()->status);

        // Material baru tanpa transaksi dapat dihapus
        $tanpaTransaksi = Material::create([
            'kode' => 'MT-002',
            'nama' => 'Paku Kayu',
            'satuan' => 'kg',
            'stok_minimum' => 10,
            'harga_satuan' => 20000,
            'stok_saat_ini' => 15,
            'status' => 'Aman',
        ]);
        $this->delete(route('admin.material.destroy', $tanpaTransaksi))
            ->assertRedirect(route('admin.material.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('material', ['id_material' => $tanpaTransaksi->id_material]);
    }

    public function test_admin_crud_proyek_dan_gudang(): void
    {
        $admin = $this->buatPengguna('admin', 'administrator');
        $this->actingAs($admin);

        $this->post(route('admin.proyek.store'), [
            'nama' => 'Gudang Timur',
            'jenis' => 'Gudang',
            'penanggung_jawab' => 'Admin',
        ])->assertRedirect(route('admin.proyek.index'));

        $this->post(route('admin.proyek.store'), [
            'nama' => 'Gedung Lab',
            'jenis' => 'Proyek',
            'penanggung_jawab' => 'Andi',
        ])->assertRedirect(route('admin.proyek.index'));

        $gudang = Proyek::where('kode', 'GD-001')->firstOrFail();
        $proyek = Proyek::where('kode', 'PRY-001')->firstOrFail();
        $this->assertSame('Aktif', $proyek->status);

        $this->patch(route('admin.proyek.toggle-status', $gudang))
            ->assertRedirect(route('admin.proyek.index'));
        $this->assertSame('Nonaktif', $gudang->fresh()->status);
    }

    public function test_pemasok_untuk_admin_dan_petugas_logistik(): void
    {
        $admin = $this->buatPengguna('admin', 'administrator');
        $logistik = $this->buatPengguna('budi', 'logistik');
        $mandor = $this->buatPengguna('andi', 'mandor');

        // Petugas logistik dapat tambah & edit pemasok
        $this->actingAs($logistik);
        $this->post(route('logistik.pemasok.store'), [
            'nama' => 'PT Semen Nusantara',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 1',
            'kontak_person' => 'Pak Hendra',
        ])->assertRedirect(route('logistik.pemasok.index'));

        $pemasok = Pemasok::where('kode', 'SUP-001')->firstOrFail();

        $this->put(route('logistik.pemasok.update', $pemasok), [
            'nama' => 'PT Semen Nusantara Tbk',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 2',
        ])->assertRedirect(route('logistik.pemasok.index'));
        $this->assertSame('PT Semen Nusantara Tbk', $pemasok->fresh()->nama);

        // Petugas logistik tidak boleh nonaktifkan pemasok (hanya admin)
        $this->patch(route('admin.pemasok.toggle-status', $pemasok))->assertForbidden();

        // Mandor tidak boleh akses data pemasok
        $this->actingAs($mandor);
        $this->get(route('logistik.pemasok.index'))->assertForbidden();

        // Admin dapat nonaktifkan pemasok
        $this->actingAs($admin);
        $this->patch(route('admin.pemasok.toggle-status', $pemasok))
            ->assertRedirect(route('admin.pemasok.index'));
        $this->assertSame('Nonaktif', $pemasok->fresh()->status);
    }

    public function test_admin_manajemen_pengguna_reset_sandi_dan_audit_log(): void
    {
        $admin = $this->buatPengguna('admin', 'administrator');
        $this->actingAs($admin);

        $this->post(route('admin.pengguna.store'), [
            'nama' => 'Dina Sari',
            'username' => 'dina',
            'email' => 'dina@simstok.test',
            'kata_sandi' => 'rahasia123',
            'peran' => 'mandor',
            'status' => 'Aktif',
        ])->assertRedirect(route('admin.pengguna.index'));

        $dina = Pengguna::where('username', 'dina')->firstOrFail();

        // Reset sandi
        $this->put(route('admin.pengguna.reset-password.update', $dina), [
            'kata_sandi' => 'sandibaru123',
            'kata_sandi_confirmation' => 'sandibaru123',
        ])->assertRedirect(route('admin.pengguna.index'));

        $this->assertTrue(Hash::check('sandibaru123', $dina->fresh()->kata_sandi));

        // Tidak boleh nonaktifkan akun sendiri
        $this->put(route('admin.pengguna.update', $admin), [
            'nama' => $admin->nama,
            'username' => $admin->username,
            'peran' => 'administrator',
            'status' => 'Nonaktif',
        ])->assertSessionHasErrors('status');
        $this->assertSame('Aktif', $admin->fresh()->status);

        $this->get(route('admin.audit-log.index'))
            ->assertOk()
            ->assertSee('Mereset kata sandi pengguna')
            ->assertSee('dina');
    }
}
