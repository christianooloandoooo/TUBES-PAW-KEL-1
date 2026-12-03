<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $fillable = [
        'nama_bahan',
        'satuan',
        'stok',
        'stok_minimum',
    ];

    protected $casts = [
        'stok' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
    ];

    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokKeluar(): HasMany
    {
        return $this->hasMany(StokKeluar::class);
    }

    public function menipis(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
