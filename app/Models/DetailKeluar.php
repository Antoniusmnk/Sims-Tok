<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_keluar';

    protected $primaryKey = 'id_detail_keluar';

    protected $fillable = [
        'id_keluar',
        'id_material',
        'jumlah',
        'harga_satuan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
        ];
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->jumlah * (float) $this->harga_satuan;
    }

    public function barangKeluar(): BelongsTo
    {
        return $this->belongsTo(BarangKeluar::class, 'id_keluar', 'id_keluar');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'id_material', 'id_material');
    }
}
