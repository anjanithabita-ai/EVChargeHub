<?php

namespace Tests\Unit;

use App\Helpers\ChargingHelper;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ChargingHelperTest extends TestCase
{
    public function test_menghitung_biaya_charging(): void
    {
        $hasil = ChargingHelper::hitungBiaya(20, 2500);

        $this->assertEquals(50000, $hasil);
    }

    public function test_menghitung_biaya_charging_nol(): void
    {
        $hasil = ChargingHelper::hitungBiaya(0, 2500);

        $this->assertEquals(0, $hasil);
    }

    public function test_menghitung_biaya_menolak_energi_negatif(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ChargingHelper::hitungBiaya(-5, 2500);
    }

    public function test_format_kode_charging(): void
    {
        $hasil = ChargingHelper::formatKodeCharging(123);

        $this->assertEquals('CHG-123', $hasil);
    }

    public function test_format_kode_charging_menolak_id_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ChargingHelper::formatKodeCharging('');
    }
}