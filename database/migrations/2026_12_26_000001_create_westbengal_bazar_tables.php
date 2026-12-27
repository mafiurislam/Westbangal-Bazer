<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('markets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('days_per_week')->default(5);
            $table->string('open_time')->default('10:00 PM');
            $table->string('close_time')->default('12:10 AM');
            $table->string('open_patti', 8)->nullable();
            $table->string('jodi', 8)->nullable();
            $table->string('close_patti', 8)->nullable();
            $table->string('live_status', 32)->default('declared');
            $table->string('final_ank', 8)->nullable();
            $table->boolean('is_highlighted')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('last_result_at')->nullable();
            $table->timestamps();
        });

        Schema::create('panel_weeks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->date('week_start');
            $table->date('week_end');
            $table->string('date_label');
            $table->timestamps();

            $table->unique(['market_id', 'week_start']);
            $table->index(['market_id', 'week_start']);
        });

        Schema::create('panel_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_week_id')->constrained()->cascadeOnDelete();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_index');
            $table->date('entry_date')->nullable();
            $table->string('open_patti', 8)->nullable();
            $table->string('jodi', 8)->nullable();
            $table->string('close_patti', 8)->nullable();
            $table->boolean('is_holiday')->default(false);
            $table->string('color_mode', 16)->default('auto');
            $table->boolean('is_live')->default(false);
            $table->timestamps();

            $table->unique(['panel_week_id', 'day_index']);
            $table->index(['market_id', 'entry_date']);
        });

        Schema::create('tips_tricks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->date('tip_date');
            $table->json('first_turn');
            $table->json('running_turn');
            $table->string('super_jodi')->default('66-61-16-11');
            $table->string('note_badge')->default("DON'T MISS");
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['market_id', 'tip_date']);
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->longText('content');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('tips_tricks');
        Schema::dropIfExists('panel_entries');
        Schema::dropIfExists('panel_weeks');
        Schema::dropIfExists('markets');
    }
};
