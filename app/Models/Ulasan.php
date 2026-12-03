<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'nama_pengunjung',
        'rating',
        'komentar',
        'tanggal_ulasan',
    ];

    protected $casts = [
        'tanggal_ulasan' => 'date',
    ];
}
