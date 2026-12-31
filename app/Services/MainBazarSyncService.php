<?php

namespace App\Services;

use App\Models\Market;

class MainBazarSyncService extends KalyanChartSyncService
{
    public const SOURCE_URL = 'https://www.kalyanchart.co.in/main-bazar-panel-chart.php';

    public const TIPS_URL = 'https://www.kalyanchart.co.in/main-bazar-tipstricks.php';

    public function ensureMarket(string $slug = 'main-bazar'): Market
    {
        return parent::ensureMarket($slug);
    }

    /**
     * Sync Main Bazar from kalyanchart.co.in if the local cache is older than $ttlSeconds.
     */
    public function syncIfStale(int $ttlSeconds = 30): bool
    {
        return $this->syncMarketIfStale('main-bazar', $ttlSeconds);
    }

    /**
     * Fetch the live Main Bazar page from kalyanchart.co.in and update Market, Tips, and Panel Chart.
     */
    public function sync(bool $fullHistory = false): bool
    {
        return $this->syncMarket('main-bazar', $fullHistory);
    }

    /**
     * Sync full historical tips archive if stale.
     */
    public function syncTipsHistoryIfStale(string $slug = 'main-bazar', int $ttlSeconds = 120): bool
    {
        return parent::syncTipsHistoryIfStale($slug, $ttlSeconds);
    }

    /**
     * Fetch and persist full historical tips from kalyanchart.co.in/main-bazar-tipstricks.php.
     */
    public function syncTipsHistory(string $slug = 'main-bazar'): bool
    {
        return parent::syncTipsHistory($slug);
    }
}
