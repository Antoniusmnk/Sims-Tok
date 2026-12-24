<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';

    protected $primaryKey = 'id_masuk';

    protected $fillable = [
        'no_surat_jalan',
        'tanggal',
        'id_pemasok',
        'id_material',
        'id_pengguna',
        'jumlah',
        'harga_satuan',
        'kondisi',
        'catatan',
        'terkunci',
        'is_offline_sync',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'terkunci' => 'boolean',
            'is_offline_sync' => 'boolean',
        ];
    }

    public function getTotalNilaiAttribute(): float
    {
        return (float) $this->jumlah * (float) $this->harga_satuan;
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok', 'id_pemasok');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'id_material', 'id_material');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
