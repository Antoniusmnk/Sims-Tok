<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'pemasok';

    protected $primaryKey = 'id_pemasok';

    protected $fillable = [
        'kode',
        'nama',
        'telepon',
        'alamat',
        'email',
        'kontak_person',
        'catatan',
        'status',
    ];

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_pemasok', 'id_pemasok');
    }
}
