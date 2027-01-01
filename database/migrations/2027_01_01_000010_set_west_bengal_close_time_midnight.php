<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('markets')
            ->where('slug', 'west-bengal-bazar')
            ->update(['close_time' => '12:00 AM']);
    }

    public function down(): void
    {
        // No rollback required
    }
};
