<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Helpers\MateriHelper;
use InvalidArgumentException;

class MateriModelTest extends TestCase
{
    /**
     * Menguji format kode pertanyaan.
     */
    public function test_format_kode_pertanyaan(): void
    {
        $hasil = MateriHelper::formatKodePertanyaan(1, 2);

        $this->assertEquals('UNIT1_2', $hasil);
    }

    /**
     * Menguji format nama PDF exercise.
     */
    public function test_format_nama_pdf_exercise(): void
    {
        $hasil = MateriHelper::formatNamaPdfExercise(1, 2);

        $this->assertEquals(
            'Course - UNIT 1 (View Exercise-2).pdf',
            $hasil
        );
    }

    /**
     * Menguji jika nomor unit kosong.
     */
    public function test_format_kode_pertanyaan_menolak_nomor_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        MateriHelper::formatKodePertanyaan('', 2);
    }

    /**
     * Menguji jika nomor exercise kosong.
     */
    public function test_format_nama_pdf_menolak_nomor_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        MateriHelper::formatNamaPdfExercise(1, '');
    }
}
