<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'meja_id',
        'nama_pelanggan',
        'no_hp',
        'tanggal_reservasi',
        'waktu_reservasi',
        'jumlah_orang',
        'status_reservasi',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
    ];

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }
}
