<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPermintaan extends Model
{
    use HasFactory;

    protected $table = 'detail_permintaan';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_permintaan',
        'id_material',
        'jumlah_diminta',
        'jumlah_disetujui',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diminta' => 'decimal:2',
            'jumlah_disetujui' => 'decimal:2',
        ];
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class, 'id_permintaan', 'id_permintaan');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'id_material', 'id_material');
    }
}
