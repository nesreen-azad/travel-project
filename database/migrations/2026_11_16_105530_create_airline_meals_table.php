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
        Schema::create('airline_meals', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name',30);
            $table->string('content');
            $table->foreignUlid('airline_id')->references('id')->on('airlines')->restrictOnDelete();
            $table->tinyInteger('amount')->unsigned();
            $table->decimal('price',10,2)->default(0.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airline_meals');
    }
};
