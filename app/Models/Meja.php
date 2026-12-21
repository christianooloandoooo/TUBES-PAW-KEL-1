<?php

namespace App\Models;

use App\Support\ReservasiMeja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
    protected $table = 'meja';

    protected $fillable = [
        'nomor_meja',
        'kapasitas',
        'status_meja',
    ];

    protected $appends = [
        'status_tampilan',
    ];

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    /**
     * Mendapatkan reservasi yang masih aktif.
     */
    public function reservasiAktif(): HasMany
    {
        return $this->reservasi()
            ->whereIn('status_reservasi', ReservasiMeja::AKTIF);
    }

    /**
     * Mengecek apakah meja memiliki reservasi aktif.
     */
    public function memilikiReservasiAktif(): bool
    {
        return $this->reservasiAktif()->exists();
    }

    /**
     * Mengecek apakah meja memiliki reservasi hari ini
     * yang jadwalnya belum selesai.
     */
    public function memilikiReservasiHariIni(): bool
    {
        return ReservasiMeja::mejaDipesanHariIni(
            (int) $this->id
        );
    }

    /**
     * Mendapatkan status tampilan meja.
     *
     * Prioritas:
     * 1. Perlu dibersihkan
     * 2. Terpakai
     * 3. Dipesan
     * 4. Kosong
     */
    public function getStatusTampilanAttribute(): string
    {
        if ($this->status_meja === 'perlu_dibersihkan') {
            return 'perlu_dibersihkan';
        }

        if ($this->status_meja === 'terpakai') {
            return 'terpakai';
        }

        if ($this->memilikiReservasiHariIni()) {
            return 'dipesan';
        }

        return 'kosong';
    }
}
