<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'kata_sandi',
        'peran',
        'status',
        'catatan',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getAuthPassword(): string
    {
        return $this->kata_sandi;
    }

    public function getInisialAttribute(): string
    {
        return strtoupper(substr($this->nama, 0, 1));
    }

    public function getLabelPeranAttribute(): string
    {
        return match ($this->peran) {
            'administrator' => 'Administrator',
            'logistik' => 'Petugas Logistik',
            'mandor' => 'Mandor',
            'manajemen' => 'Manajemen Proyek',
            default => ucfirst($this->peran),
        };
    }

    public function dashboardRouteName(): string
    {
        return match ($this->peran) {
            'administrator' => 'admin.dashboard',
            'logistik' => 'logistik.dashboard',
            'mandor' => 'mandor.dashboard',
            'manajemen' => 'manajemen.dashboard',
            default => 'landing',
        };
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_pengguna', 'id_pengguna');
    }

    public function permintaanDiajukan(): HasMany
    {
        return $this->hasMany(Permintaan::class, 'id_mandor', 'id_pengguna');
    }

    public function permintaanDiverifikasi(): HasMany
    {
        return $this->hasMany(Permintaan::class, 'id_verifikator', 'id_pengguna');
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(BarangKeluar::class, 'id_pengguna', 'id_pengguna');
    }

    public function penyesuaianStok(): HasMany
    {
        return $this->hasMany(PenyesuaianStok::class, 'id_pengguna', 'id_pengguna');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna');
    }

    public function auditLog(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'id_pengguna', 'id_pengguna');
    }
}
