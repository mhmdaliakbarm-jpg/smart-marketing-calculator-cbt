<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calculations', function (Blueprint $table) {
            // Kategori boleh kosong; bila kategori dihapus, perhitungan tetap ada
            $table->foreignId('category_id')->nullable()->after('user_id')
                  ->constrained('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('calculations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
