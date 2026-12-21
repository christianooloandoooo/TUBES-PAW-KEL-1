<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    protected $fillable = [
        'meja_id',
        'nama_pelanggan',
        'no_hp',
        'tanggal_reservasi',
        'waktu_reservasi',
        'jumlah_orang',
        'durasi_menit',
        'catatan',
        'status_reservasi',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
        'durasi_menit' => 'integer',
    ];

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    /**
     * Memeriksa apakah reservasi masih berlaku
     * untuk jadwal hari ini atau mendatang.
     */
    public function scopeAktif($query)
    {
        return $query
            ->whereIn('status_reservasi', [
                self::STATUS_MENUNGGU,
                self::STATUS_DIKONFIRMASI,
            ])
            ->whereDate('tanggal_reservasi', '>=', today());
    }

    /**
     * Memeriksa apakah jadwal reservasi belum berakhir.
     */
    public function masihDalamJadwal(): bool
    {
        $waktuMulai = \Illuminate\Support\Carbon::parse(
            $this->tanggal_reservasi->format('Y-m-d').' '.$this->waktu_reservasi
        );

        $waktuSelesai = $waktuMulai->copy()->addMinutes(
            $this->durasi_menit ?: 120
        );

        return now()->lt($waktuSelesai);
    }
}
