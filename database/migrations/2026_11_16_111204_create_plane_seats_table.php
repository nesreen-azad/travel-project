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
        Schema::create('plane_seats', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('plane_id')->references('id')->on('planes')->restrictOnDelete();
            $table->string('seat_no',20);
            $table->enum('class',['first','economy'])->default('economy');
            $table->decimal('price',15,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plane_seats');
    }
};
