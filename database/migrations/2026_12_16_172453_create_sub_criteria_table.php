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
    Schema::create('sub_criteria', function (Blueprint $table) {
        $table->id();
        $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
        $table->string('label'); // Contoh: Sangat Lengkap, Lengkap, Cukup
        $table->decimal('value', 8, 2); // Contoh: 100, 75, 50
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_criteria');
    }
};
