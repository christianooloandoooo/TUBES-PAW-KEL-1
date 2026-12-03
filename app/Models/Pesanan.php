<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'meja_id',
        'nama_pelanggan',
        'status_pesanan',
        'total',
        'waktu_pesan',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'waktu_pesan' => 'datetime',
    ];

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
