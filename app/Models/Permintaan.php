<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Permintaan extends Model
{
    use HasFactory;

    protected $table = 'permintaan';

    protected $primaryKey = 'id_permintaan';

    protected $fillable = [
        'kode',
        'tanggal',
        'tgl_dibutuhkan',
        'id_mandor',
        'id_proyek',
        'id_verifikator',
        'status',
        'catatan_kebutuhan',
        'catatan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tgl_dibutuhkan' => 'date',
        ];
    }

    public function mandor(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_mandor', 'id_pengguna');
    }

    public function proyek(): BelongsTo
    {
        return $this->belongsTo(Proyek::class, 'id_proyek', 'id_proyek');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_verifikator', 'id_pengguna');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class, 'id_permintaan', 'id_permintaan');
    }

    public function barangKeluar(): HasOne
    {
        return $this->hasOne(BarangKeluar::class, 'id_permintaan', 'id_permintaan');
    }
}
