<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Rincian biaya per perhitungan: bahan_baku, kemasan, tenaga_kerja, overhead
    public function up(): void
    {
        Schema::create('calculation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculation_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();

            $table->index(['calculation_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculation_items');
    }
};
