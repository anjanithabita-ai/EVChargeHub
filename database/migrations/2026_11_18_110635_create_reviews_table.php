<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->bigIncrements('id_review');

            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_location');
            $table->unsignedBigInteger('id_session')->unique();

            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();

            $table->text('balasan_admin')->nullable();
            $table->timestamp('dibalas_pada')->nullable();

            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_location')
                ->references('id_location')
                ->on('locations')
                ->cascadeOnDelete();

            $table->foreign('id_session')
                ->references('id_session')
                ->on('charging_sessions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
