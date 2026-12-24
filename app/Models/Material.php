<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $table = 'material';

    protected $primaryKey = 'id_material';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'satuan',
        'stok_minimum',
        'harga_satuan',
        'stok_saat_ini',
        'id_lokasi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'stok_minimum' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'stok_saat_ini' => 'decimal:2',
        ];
    }

    /**
     * Hitung status stok sesuai aturan bisnis:
     * Aman: stok > minimum
     * Menipis: 50% * minimum <= stok <= minimum
     * Kritis: stok < 50% * minimum
     */
    public function hitungStatusStok(): string
    {
        if ($this->status === 'Nonaktif') {
            return 'Nonaktif';
        }

        $stok = (float) $this->stok_saat_ini;
        $min = (float) $this->stok_minimum;

        if ($min <= 0) {
            return $stok > 0 ? 'Aman' : 'Kritis';
        }

        if ($stok > $min) {
            return 'Aman';
        }

        if ($stok >= ($min * 0.5)) {
            return 'Menipis';
        }

        return 'Kritis';
    }

    public function perbaruiStatusStok(): void
    {
        $this->status = $this->hitungStatusStok();
        $this->save();
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Proyek::class, 'id_lokasi', 'id_proyek');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_material', 'id_material');
    }

    public function detailPermintaan(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class, 'id_material', 'id_material');
    }

    public function detailKeluar(): HasMany
    {
        return $this->hasMany(DetailKeluar::class, 'id_material', 'id_material');
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'id_material', 'id_material');
    }

    public function penyesuaianStok(): HasMany
    {
        return $this->hasMany(PenyesuaianStok::class, 'id_material', 'id_material');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_material', 'id_material');
    }
}
