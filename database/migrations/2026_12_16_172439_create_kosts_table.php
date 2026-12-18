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
    Schema::create('kosts', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('gender_type', ['Putra', 'Putri', 'Campur']);
        $table->text('address');
        $table->decimal('distance_km', 5, 2); // Jarak ke kampus (km)
        $table->unsignedBigInteger('monthly_price'); // Harga sewa per bulan
        $table->text('facilities')->nullable();
        $table->string('contact_phone', 20)->nullable();
        $table->string('image')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};
