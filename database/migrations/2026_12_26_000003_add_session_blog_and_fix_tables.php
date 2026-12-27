<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('markets', function (Blueprint $table) {
            $table->string('session_type', 16)->default('day')->after('slug'); // morning, day, night
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Market Guide');
            $table->string('image_path')->nullable();
            $table->text('excerpt');
            $table->longText('content');
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('weekly_fix_rows', function (Blueprint $table) {
            $table->id();
            $table->string('board_title'); // e.g., KALYAN / কল্যাণ, WEST BENGAL BAZAR / পশ্চিমবঙ্গ বাজার
            $table->string('day_label');   // e.g., Mon / সোম
            $table->json('pairs');         // [{ank, pana, jodi}, ...] x 4
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_fix_rows');
        Schema::dropIfExists('blog_posts');
        Schema::table('markets', function (Blueprint $table) {
            $table->dropColumn('session_type');
        });
    }
};
