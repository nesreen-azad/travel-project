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
        Schema::create('flights_weights', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('flight_id')->references('id')->on('flights')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('handbag', 5);
            $table->string('lagage', 10);
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights_weights');
    }
};
