<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proyek extends Model
{
    use HasFactory;

    protected $table = 'proyek';

    protected $primaryKey = 'id_proyek';

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'penanggung_jawab',
        'tanggal_mulai',
        'estimasi_selesai',
        'alamat',
        'keterangan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'estimasi_selesai' => 'date',
        ];
    }

    public function material(): HasMany
    {
        return $this->hasMany(Material::class, 'id_lokasi', 'id_proyek');
    }

    public function permintaan(): HasMany
    {
        return $this->hasMany(Permintaan::class, 'id_proyek', 'id_proyek');
    }
}
