<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Helpers\MateriHelper;
use InvalidArgumentException;

class MateriHelperTest extends TestCase
{
    public function test_format_kode_pertanyaan(): void
    {
        $hasil = MateriHelper::formatKodePertanyaan(1, 2);

        $this->assertEquals('UNIT1_2', $hasil);
    }

    public function test_format_nama_pdf_exercise(): void
    {
        $hasil = MateriHelper::formatNamaPdfExercise(1, 2);

        $this->assertEquals(
            'Course - UNIT 1 (View Exercise-2).pdf',
            $hasil
        );
    }

    public function test_format_kode_pertanyaan_tidak_boleh_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        MateriHelper::formatKodePertanyaan('', 2);
    }

    public function test_format_nama_pdf_exercise_tidak_boleh_kosong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        MateriHelper::formatNamaPdfExercise(1, '');
    }
}
