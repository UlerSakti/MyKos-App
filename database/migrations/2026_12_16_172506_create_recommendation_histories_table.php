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
    Schema::create('recommendation_histories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->string('session_title')->nullable(); // Misal: "Pencarian Kos Dekat Kampus"
        $table->jsonb('weights_snapshot'); // Bobot kriteria yang dipakai user saat itu
        $table->jsonb('results_snapshot'); // Hasil urutan ranking & nilai akhir SMART
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendation_histories');
    }
};
