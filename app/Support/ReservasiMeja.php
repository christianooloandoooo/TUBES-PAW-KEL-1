<?php

namespace App\Support;

use App\Models\Meja;
use App\Models\Reservasi;

/**
 * Aturan reservasi meja (Modul C).
 * - satu reservasi memakai meja selama durasi kunjungan (default DURASI_MENIT)
 * - dua reservasi aktif di meja dan tanggal yang sama tidak boleh saling tumpang tindih
 * - jam operasional 08:00 - 22:00 dengan last seating 21:00
 */
class ReservasiMeja
{
    public const JAM_BUKA = '08:00';
    public const LAST_SEATING = '21:00';
    public const JAM_TUTUP = '22:00';
    public const DURASI_MENIT = 120;
    public const SLOT_INTERVAL_MENIT = 30;

    public const DURASI_PILIHAN = [
        60 => '1 jam (60 menit)',
        90 => '1,5 jam (90 menit)',
        120 => '2 jam (120 menit)',
        180 => '3 jam (180 menit)',
    ];

    public const STATUS = ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'];

    /** Alur status: dari => daftar tujuan yang boleh. */
    public const ALUR = [
        'menunggu' => ['dikonfirmasi', 'dibatalkan'],
        'dikonfirmasi' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    public const AKTIF = ['menunggu', 'dikonfirmasi'];

    /**
     * Daftar slot jam reservasi dari JAM_BUKA sampai LAST_SEATING.
     *
     * @return list<string>
     */
    public static function slotJam(): array
    {
        $slots = [];
        $mulai = self::menit(self::JAM_BUKA);
        $akhir = self::menit(self::LAST_SEATING);

        for ($m = $mulai; $m <= $akhir; $m += self::SLOT_INTERVAL_MENIT) {
            $slots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }

        return $slots;
    }

    /**
     * Bersihkan pemisah non-digit (spasi, tanda hubung, titik, kurung) sebelum validasi.
     */
    public static function bersihkanNoHp(?string $noHp): string
    {
        return preg_replace('/[\s\-\.\(\)]+/', '', trim((string) $noHp)) ?? '';
    }

    /**
     * Normalisasi nomor HP/WhatsApp (+628... / 628... / 08...) menjadi format konsisten 08...
     */
    public static function normalisasiNoHp(string $noHp): string
    {
        $bersih = self::bersihkanNoHp($noHp);

        if (str_starts_with($bersih, '+62')) {
            return '0'.substr($bersih, 3);
        }
        if (str_starts_with($bersih, '62')) {
            return '0'.substr($bersih, 2);
        }

        return $bersih;
    }

    /** Apakah meja bebas pada tanggal, jam, dan durasi kunjungan tersebut. */
    public static function mejaBebas(
        int $mejaId,
        string $tanggal,
        string $waktu,
        ?int $abaikanId = null,
        int $durasiMenit = self::DURASI_MENIT
    ): bool {
        $mulaiBaru = self::menit($waktu);
        $selesaiBaru = $mulaiBaru + max(30, $durasiMenit);

        return ! Reservasi::where('meja_id', $mejaId)
            ->whereDate('tanggal_reservasi', $tanggal)
            ->whereIn('status_reservasi', self::AKTIF)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get()
            ->contains(function ($r) use ($mulaiBaru, $selesaiBaru) {
                $mulaiLama = self::menit($r->waktu_reservasi);
                $selesaiLama = $mulaiLama + max(30, (int) ($r->durasi_menit ?: self::DURASI_MENIT));

                return $mulaiBaru < $selesaiLama && $mulaiLama < $selesaiBaru;
            });
    }

    /** Cari meja terkecil yang cukup untuk jumlah orang dan masih bebas. */
    public static function cariMeja(
        string $tanggal,
        string $waktu,
        int $jumlahOrang,
        int $durasiMenit = self::DURASI_MENIT
    ): ?Meja {
        return Meja::where('kapasitas', '>=', $jumlahOrang)
            ->orderBy('kapasitas')
            ->orderBy('nomor_meja')
            ->get()
            ->first(fn ($m) => self::mejaBebas($m->id, $tanggal, $waktu, null, $durasiMenit));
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
