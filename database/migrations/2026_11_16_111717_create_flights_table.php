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
        Schema::create('flights', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('plane_id')->references('id')->on('planes')->restrictOnDelete();
            $table->foreignUlid('from_airport')->references('id')->on('airports')->restrictOnDelete();
            $table->foreignUlid('to_airport')->references('id')->on('airports')->restrictOnDelete();
            $table->date('flight_date');
            $table->string('duration', 5);
            $table->date('arrivel');
            $table->decimal('exrta_weight', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
