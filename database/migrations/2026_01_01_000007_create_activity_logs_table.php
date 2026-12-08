<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Diisi otomatis oleh TRIGGER database (lihat migration berikutnya).
    // user_id & calculation_id sengaja tanpa foreign key supaya log tetap
    // tersimpan walau akun/perhitungannya sudah dihapus.
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('calculation_id')->nullable();
            $table->string('action', 20);          // created / deleted
            $table->string('description');
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
