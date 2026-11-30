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
        Schema::create('passengers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('nationality_id')->references('id')->on('countries')->restrictOnDelete();
            $table->string('first_name', 80);
            $table->string('last_name', 150);
            $table->string('passport_no', 30)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('email', 30)->nullable();
            $table->date('birth_date');
            $table->date('passport_expired');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};
