<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    public const STATUS_TAMPIL = 'tampil';
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISEMBUNYIKAN = 'disembunyikan';

    public const JENIS_KUNJUNGAN = [
        'dine_in' => 'Dine-in',
        'takeaway' => 'Takeaway',
    ];

    protected $table = 'ulasan';

    protected $fillable = [
        'nama_pengunjung',
        'rating',
        'komentar',
        'jenis_kunjungan',
        'menu_favorit',
        'status_moderasi',
        'tanggal_ulasan',
    ];

    protected $casts = [
        'tanggal_ulasan' => 'date',
        'rating' => 'integer',
    ];

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('status_moderasi', self::STATUS_TAMPIL);
    }

    public function labelJenisKunjungan(): ?string
    {
        return self::JENIS_KUNJUNGAN[$this->jenis_kunjungan] ?? null;
    }
}
