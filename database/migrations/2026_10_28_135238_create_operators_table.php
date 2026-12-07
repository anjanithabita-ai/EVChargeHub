<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migration lama dinonaktifkan.
        // Tabel operators sudah tersedia di database.
        // Data operator sekarang menggunakan tabel users.
    }

    public function down(): void
    {
        // Tidak menghapus tabel operators yang sudah ada.
    }
};
