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
    Schema::create('criteria', function (Blueprint $table) {
        $table->id();
        $table->string('code', 10)->unique(); // Contoh: C1, C2, C3
        $table->string('name'); // Contoh: Harga Sewa, Jarak ke Kampus
        $table->enum('type', ['cost', 'benefit']);
        $table->decimal('default_weight', 5, 2); // Bobot awal (total 100)
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
