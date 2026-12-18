<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('kost_assessments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kost_id')->constrained('kosts')->cascadeOnDelete();
        $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
        $table->decimal('raw_value', 12, 2); // Nilai asli (misal harga 650000 atau skor fasilitas 80)
        $table->timestamps();

        $table->unique(['kost_id', 'criterion_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kost_assessments');
    }
};
