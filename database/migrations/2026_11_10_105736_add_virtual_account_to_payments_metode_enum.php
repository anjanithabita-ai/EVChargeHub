<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE payments
                MODIFY metode ENUM(
                    'ewallet',
                    'virtual_account',
                    'card',
                    'qr',
                    'saldo'
                ) NOT NULL
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE payments
                MODIFY metode ENUM(
                    'ewallet',
                    'card',
                    'qr',
                    'saldo'
                ) NOT NULL
            ");
        }
    }
};
