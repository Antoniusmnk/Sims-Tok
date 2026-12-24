<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';

    protected $primaryKey = 'id_keluar';

    protected $fillable = [
        'kode',
        'tanggal',
        'id_permintaan',
        'id_pengguna',
        'keterangan_penggunaan',
        'terkunci',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'terkunci' => 'boolean',
        ];
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class, 'id_permintaan', 'id_permintaan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailKeluar::class, 'id_keluar', 'id_keluar');
    }
}
