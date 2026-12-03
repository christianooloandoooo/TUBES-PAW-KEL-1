<?php

namespace App\Support;

/**
 * Aturan status pesanan (Modul B).
 * Alur normal: menunggu -> diproses -> disajikan -> selesai.
 * Pesanan hanya boleh dibatalkan saat masih menunggu atau diproses.
 */
class StatusPesanan
{
    public const MENUNGGU = 'menunggu';
    public const DIPROSES = 'diproses';
    public const DISAJIKAN = 'disajikan';
    public const SELESAI = 'selesai';
    public const DIBATALKAN = 'dibatalkan';

    public const LABEL = [
        self::MENUNGGU => 'Menunggu',
        self::DIPROSES => 'Diproses',
        self::DISAJIKAN => 'Disajikan',
        self::SELESAI => 'Selesai',
        self::DIBATALKAN => 'Dibatalkan',
    ];

    private const BADGE = [
        self::MENUNGGU => 'bg-warning text-dark',
        self::DIPROSES => 'bg-primary',
        self::DISAJIKAN => 'bg-info text-dark',
        self::SELESAI => 'bg-success',
        self::DIBATALKAN => 'bg-secondary',
    ];

    private const BERIKUTNYA = [
        self::MENUNGGU => self::DIPROSES,
        self::DIPROSES => self::DISAJIKAN,
        self::DISAJIKAN => self::SELESAI,
    ];

    private const TEKS_TOMBOL = [
        self::DIPROSES => 'Proses pesanan',
        self::DISAJIKAN => 'Tandai disajikan',
        self::SELESAI => 'Selesaikan pesanan',
    ];

    public static function label(string $status): string
    {
        return self::LABEL[$status] ?? ucfirst($status);
    }

    public static function badge(string $status): string
    {
        return self::BADGE[$status] ?? 'bg-secondary';
    }

    public static function berikutnya(string $status): ?string
    {
        return self::BERIKUTNYA[$status] ?? null;
    }

    public static function teksTombol(string $statusTujuan): string
    {
        return self::TEKS_TOMBOL[$statusTujuan] ?? self::label($statusTujuan);
    }

    public static function bisaDibatalkan(string $status): bool
    {
        return in_array($status, [self::MENUNGGU, self::DIPROSES], true);
    }

    public static function bolehPindah(string $dari, string $ke): bool
    {
        if ($ke === self::DIBATALKAN) {
            return self::bisaDibatalkan($dari);
        }

        return self::berikutnya($dari) === $ke;
    }
}
