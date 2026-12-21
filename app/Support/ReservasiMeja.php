<?php

namespace App\Support;

use App\Models\Meja;
use App\Models\Reservasi;
use Illuminate\Support\Carbon;

/**
 * Aturan reservasi meja (Modul C).
 *
 * - Satu reservasi memakai meja selama durasi kunjungan.
 * - Dua reservasi aktif pada meja dan tanggal yang sama
 *   tidak boleh saling tumpang tindih.
 * - Jam operasional 08:00 - 22:00.
 * - Last seating pukul 21:00.
 * - Status Dipesan dihitung berdasarkan reservasi hari ini
 *   yang belum melewati waktu selesai.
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

    public const STATUS = [
        'menunggu',
        'dikonfirmasi',
        'selesai',
        'dibatalkan',
    ];

    public const ALUR = [
        'menunggu' => ['dikonfirmasi', 'dibatalkan'],
        'dikonfirmasi' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    public const AKTIF = [
        'menunggu',
        'dikonfirmasi',
    ];

    /**
     * Daftar slot jam reservasi.
     */
    public static function slotJam(): array
    {
        $slots = [];

        $mulai = self::menit(self::JAM_BUKA);
        $akhir = self::menit(self::LAST_SEATING);

        for (
            $m = $mulai;
            $m <= $akhir;
            $m += self::SLOT_INTERVAL_MENIT
        ) {
            $slots[] = sprintf(
                '%02d:%02d',
                intdiv($m, 60),
                $m % 60
            );
        }

        return $slots;
    }

    /**
     * Membersihkan format nomor HP.
     */
    public static function bersihkanNoHp(?string $noHp): string
    {
        return preg_replace(
            '/[\s\-\.\(\)]+/',
            '',
            trim((string) $noHp)
        ) ?? '';
    }

    /**
     * Mengubah format nomor HP menjadi 08...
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

    /**
     * Memeriksa apakah meja tersedia pada jadwal tertentu.
     */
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
            ->when(
                $abaikanId,
                fn ($q) => $q->where('id', '!=', $abaikanId)
            )
            ->get()
            ->contains(function ($reservasi) use (
                $mulaiBaru,
                $selesaiBaru
            ) {
                $mulaiLama = self::menit(
                    $reservasi->waktu_reservasi
                );

                $selesaiLama = $mulaiLama + max(
                    30,
                    (int) (
                        $reservasi->durasi_menit
                        ?: self::DURASI_MENIT
                    )
                );

                return $mulaiBaru < $selesaiLama
                    && $mulaiLama < $selesaiBaru;
            });
    }

    /**
     * Mencari meja terkecil yang cukup untuk jumlah pelanggan.
     */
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
            ->first(
                fn ($meja) => self::mejaBebas(
                    $meja->id,
                    $tanggal,
                    $waktu,
                    null,
                    $durasiMenit
                )
            );
    }

    /**
     * Memeriksa apakah meja memiliki reservasi hari ini
     * yang waktu selesainya belum terlewati.
     *
     * Reservasi besok atau tanggal mendatang tidak dihitung.
     */
    public static function mejaDipesanHariIni(int $mejaId): bool
    {
        $sekarang = now('Asia/Jakarta');

        $reservasiHariIni = Reservasi::where('meja_id', $mejaId)
            ->whereDate(
                'tanggal_reservasi',
                $sekarang->toDateString()
            )
            ->whereIn('status_reservasi', self::AKTIF)
            ->get();

        foreach ($reservasiHariIni as $reservasi) {
            $waktuMulai = Carbon::parse(
                $reservasi->tanggal_reservasi->format('Y-m-d')
                .' '.$reservasi->waktu_reservasi,
                'Asia/Jakarta'
            );

            $waktuSelesai = $waktuMulai->copy()->addMinutes(
                max(
                    30,
                    (int) (
                        $reservasi->durasi_menit
                        ?: self::DURASI_MENIT
                    )
                )
            );

            if ($waktuSelesai->greaterThan($sekarang)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Memeriksa perpindahan status reservasi.
     */
    public static function bolehPindah(
        string $dari,
        string $ke
    ): bool {
        return in_array(
            $ke,
            self::ALUR[$dari] ?? [],
            true
        );
    }

    /**
     * Class badge status reservasi.
     */
    public static function badge(string $status): string
    {
        return [
            'menunggu' => 'bg-warning text-dark',
            'dikonfirmasi' => 'bg-primary',
            'selesai' => 'bg-success',
            'dibatalkan' => 'bg-secondary',
        ][$status] ?? 'bg-secondary';
    }

    /**
     * Mengubah jam menjadi jumlah menit.
     */
    private static function menit(string $waktu): int
    {
        [$h, $m] = array_map(
            'intval',
            explode(':', $waktu)
        );

        return $h * 60 + $m;
    }
}
