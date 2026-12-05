<?php

namespace App\Support;

use App\Models\Meja;
use App\Models\Reservasi;

/**
 * Aturan reservasi meja (Modul C).
 * - satu reservasi dianggap memakai meja selama DURASI_MENIT
 * - dua reservasi aktif di meja dan tanggal yang sama tidak boleh saling tumpang tindih
 * - jam buka dan tutup hanya contoh, sesuaikan dengan jam operasional asli
 */
class ReservasiMeja
{
    public const JAM_BUKA = '08:00';
    public const JAM_TUTUP = '22:00';
    public const DURASI_MENIT = 120;

    public const STATUS = ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'];

    /** Alur status: dari => daftar tujuan yang boleh. */
    public const ALUR = [
        'menunggu' => ['dikonfirmasi', 'dibatalkan'],
        'dikonfirmasi' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    public const AKTIF = ['menunggu', 'dikonfirmasi'];

    /** Apakah meja bebas pada tanggal dan jam tersebut. */
    public static function mejaBebas(int $mejaId, string $tanggal, string $waktu, ?int $abaikanId = null): bool
    {
        $mulai = self::menit($waktu);

        return ! Reservasi::where('meja_id', $mejaId)
            ->whereDate('tanggal_reservasi', $tanggal)
            ->whereIn('status_reservasi', self::AKTIF)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get()
            ->contains(fn ($r) => abs(self::menit($r->waktu_reservasi) - $mulai) < self::DURASI_MENIT);
    }

    /** Cari meja terkecil yang cukup untuk jumlah orang dan masih bebas. */
    public static function cariMeja(string $tanggal, string $waktu, int $jumlahOrang): ?Meja
    {
        return Meja::where('kapasitas', '>=', $jumlahOrang)
            ->orderBy('kapasitas')
            ->orderBy('nomor_meja')
            ->get()
            ->first(fn ($m) => self::mejaBebas($m->id, $tanggal, $waktu));
    }

    public static function bolehPindah(string $dari, string $ke): bool
    {
        return in_array($ke, self::ALUR[$dari] ?? [], true);
    }

    public static function badge(string $status): string
    {
        return [
            'menunggu' => 'bg-warning text-dark',
            'dikonfirmasi' => 'bg-primary',
            'selesai' => 'bg-success',
            'dibatalkan' => 'bg-secondary',
        ][$status] ?? 'bg-secondary';
    }

    private static function menit(string $waktu): int
    {
        [$h, $m] = array_map('intval', explode(':', $waktu));

        return $h * 60 + $m;
    }
}
