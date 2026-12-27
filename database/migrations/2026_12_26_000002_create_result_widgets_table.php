<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('starline_entries', function (Blueprint $table) {
            $table->id();
            $table->string('board_name'); // e.g., WEST BENGAL STARLINE, BENGAL 36 BAZAR
            $table->string('slot_time');  // e.g., 09:05 AM
            $table->string('result_value')->default('***-*');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('free_guessings', function (Blueprint $table) {
            $table->id();
            $table->string('market_name');
            $table->string('ank_numbers'); // e.g., 2 - 4 - 7 - 9
            $table->string('jodi_numbers')->nullable(); // e.g., 24, 47, 79, 92
            $table->string('patti_numbers')->nullable(); // e.g., 138, 248, 368
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('free_guessings');
        Schema::dropIfExists('starline_entries');
    }
};
