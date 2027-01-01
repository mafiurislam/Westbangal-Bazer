<?php

use App\Models\WebsiteSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('website_sections')) {
            Schema::create('website_sections', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('name');
                $table->string('section_type', 20)->default('custom');
                $table->string('subtitle')->nullable();
                $table->text('content')->nullable();
                $table->string('theme_color', 24)->default('gold');
                $table->boolean('is_enabled')->default(true);
                $table->unsignedInteger('sort_order')->default(20);
                $table->timestamps();
            });
        }

        WebsiteSection::seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('website_sections');
    }
};
