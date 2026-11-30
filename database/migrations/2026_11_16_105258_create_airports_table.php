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
        Schema::create('airports', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('location_id')->references('id')->on('locatoins')->restrictOnDelete();
            $table->string('name_en', 100);
            $table->string('name_ar', 100);
            $table->string('code', 10);
            $table->foreignUlid('city_id')->references('id')->on('cities')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airports');
    }
};
