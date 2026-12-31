<?php

use App\Services\KalyanChartSyncService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        app(KalyanChartSyncService::class)->ensureAllMarkets();
    }

    public function down(): void
    {
        // Keep seeded/synced directory markets intact on rollback
    }
};
