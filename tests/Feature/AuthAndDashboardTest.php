<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(string $username, string $peran, string $status = 'Aktif'): Pengguna
    {
        return Pengguna::create([
            'nama' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@simstok.test',
            'kata_sandi' => Hash::make('password'),
            'peran' => $peran,
            'status' => $status,
        ]);
    }

    public function test_halaman_utama_dan_masuk_dapat_diakses_tamu(): void
    {
        $this->get('/')->assertOk()->assertSee('SIM-STOK')->assertSee('Kelola material proyek');
        $this->get('/masuk')->assertOk()->assertSee('Email / Username')->assertSee('Kata Sandi');
    }

    public function test_tamu_diarahkan_ke_halaman_masuk_saat_akses_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/masuk');
        $this->get('/logistik/dashboard')->assertRedirect('/masuk');
        $this->get('/mandor/dashboard')->assertRedirect('/masuk');
        $this->get('/manajemen/dashboard')->assertRedirect('/masuk');
    }

    public function test_login_dengan_username_dan_email_berhasil_sesuai_peran(): void
    {
        $admin = $this->buatPengguna('admin', 'administrator');
        $logistik = $this->buatPengguna('budi', 'logistik');

        $this->post('/masuk', [
            'login' => 'admin',
            'kata_sandi' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('audit_log', [
            'id_pengguna' => $admin->id_pengguna,
            'aktivitas' => 'Masuk ke sistem',
        ]);

        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();

        $this->post('/masuk', [
            'login' => 'budi@simstok.test',
            'kata_sandi' => 'password',
        ])->assertRedirect(route('logistik.dashboard'));

        $this->assertAuthenticatedAs($logistik);
    }

    public function test_login_ditolak_jika_sandi_salah_atau_akun_nonaktif(): void
    {
        $this->buatPengguna('andi', 'mandor', 'Aktif');
        $this->buatPengguna('nonaktif', 'mandor', 'Nonaktif');

        $this->post('/masuk', [
            'login' => 'andi',
            'kata_sandi' => 'salah',
        ])->assertSessionHasErrors('login');

        $this->post('/masuk', [
            'login' => 'nonaktif',
            'kata_sandi' => 'password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_pembatasan_hak_akses_antar_peran(): void
    {
        $cases = [
            ['administrator', '/admin/dashboard', '/logistik/dashboard'],
            ['logistik', '/logistik/dashboard', '/admin/dashboard'],
            ['mandor', '/mandor/dashboard', '/manajemen/dashboard'],
            ['manajemen', '/manajemen/dashboard', '/mandor/dashboard'],
        ];

        foreach ($cases as [$peran, $allowedUrl, $forbiddenUrl]) {
            $user = $this->buatPengguna('user_' . $peran, $peran);
            $this->actingAs($user);

            $this->get($allowedUrl)->assertOk()->assertSee('Dashboard');
            $this->get($forbiddenUrl)->assertForbidden();
        }
    }
}
