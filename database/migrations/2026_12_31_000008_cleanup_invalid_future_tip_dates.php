<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tips_tricks')->where('tip_date', '>', '2028-01-01')->delete();
    }

    public function down(): void
    {
        // Cleanups of corrupt future-year upstream typos do not require rollback
    }
};
