<?php

namespace App\Helpers;

use InvalidArgumentException;

class ChargingHelper
{
    /**
     * Menghitung biaya charging kendaraan listrik.
     */
    public static function hitungBiaya(
        float $energiKwh,
        float $hargaPerKwh
    ): float {
        if ($energiKwh < 0 || $hargaPerKwh < 0) {
            throw new InvalidArgumentException(
                'Energi dan harga tidak boleh negatif.'
            );
        }

        return $energiKwh * $hargaPerKwh;
    }

    /**
     * Membuat format kode transaksi charging.
     */
    public static function formatKodeCharging(
        string|int $idSession
    ): string {
        $idSession = trim((string) $idSession);

        if ($idSession === '') {
            throw new InvalidArgumentException(
                'ID session tidak boleh kosong.'
            );
        }

        return 'CHG-' . $idSession;
    }
}