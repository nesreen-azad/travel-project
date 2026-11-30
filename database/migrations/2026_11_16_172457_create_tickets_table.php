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
        Schema::create('tickets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('pnr', 20)->unique();
            $table->foreignUlid('passenger_id')->references('id')->on('passengers')->restrictOnDelete();
            $table->foreignUlid('flight_id')->references('id')->on('flights')->restrictOnDelete();
            $table->foreignUlid('meal_id')->references('id')->on('airline_meals')->restrictOnDelete();
            $table->foreignUlid('seat_number')->references('id')->on('plane_seats')->restrictOnDelete();
            $table->foreignUlid('weight_id')->references('id')->on('flights_weights')->restrictOnDelete();
            $table->string('extra_weight', 30)->nullable();
            $table->decimal('price', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
