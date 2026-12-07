<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tidak perlu menambahkan kolom operator.
        // Data operator menggunakan tabel users.
    }

    public function down(): void
    {
        // Tidak menghapus kolom dari tabel operators.
    }
};
