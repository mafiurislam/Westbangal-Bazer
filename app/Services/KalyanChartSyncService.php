<?php

namespace App\Services;

use App\Models\FreeGuessing;
use App\Models\Market;
use App\Models\PanelEntry;
use App\Models\PanelWeek;
use App\Models\SiteSetting;
use App\Models\TipTrick;
use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class KalyanChartSyncService
{
    public const FINAL_ANK_URL = 'https://www.kalyanchart.co.in/kalyan-final-ank.php';

    /**
     * @var array<string, array{
     *     name: string,
     *     panel_url: string,
     *     tips_url: string,
     *     session_type: string,
     *     days_per_week: int,
     *     open_time: string,
     *     close_time: string,
     *     sort_order: int
     * }>
     */
    public const MARKETS = [
        'main-bazar' => [
            'name' => 'MAIN BAZAR',
            'panel_url' => 'https://www.kalyanchart.co.in/main-bazar-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/main-bazar-tipstricks.php',
            'session_type' => 'night',
            'days_per_week' => 5,
            'open_time' => '09:35 PM',
            'close_time' => '12:05 AM',
            'sort_order' => 2,
        ],
        'milan-night' => [
            'name' => 'MILAN NIGHT',
            'panel_url' => 'https://www.kalyanchart.co.in/milan-night-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/milan-night-tipstricks.php',
            'session_type' => 'night',
            'days_per_week' => 6,
            'open_time' => '09:00 PM',
            'close_time' => '11:00 PM',
            'sort_order' => 3,
        ],
        'rajdhani-night' => [
            'name' => 'RAJDHANI NIGHT',
            'panel_url' => 'https://www.kalyanchart.co.in/rajdhani-night-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/rajdhani-night-tipstricks.php',
            'session_type' => 'night',
            'days_per_week' => 5,
            'open_time' => '09:30 PM',
            'close_time' => '11:45 PM',
            'sort_order' => 4,
        ],
        'kalyan-night' => [
            'name' => 'KALYAN NIGHT',
            'panel_url' => 'https://www.kalyanchart.co.in/kalyan-night-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/kalyan-night-tipstricks.php',
            'session_type' => 'night',
            'days_per_week' => 5,
            'open_time' => '09:20 PM',
            'close_time' => '11:20 PM',
            'sort_order' => 5,
        ],
        'sridevi-night' => [
            'name' => 'SRIDEVI NIGHT',
            'panel_url' => 'https://www.kalyanchart.co.in/sridevi-night-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/sridevi-night-tipstricks.php',
            'session_type' => 'night',
            'days_per_week' => 7,
            'open_time' => '07:20 PM',
            'close_time' => '08:20 PM',
            'sort_order' => 6,
        ],
        'sridevi' => [
            'name' => 'SRIDEVI',
            'panel_url' => 'https://www.kalyanchart.co.in/sridevi-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/sridevi-tipstricks.php',
            'session_type' => 'chart',
            'days_per_week' => 7,
            'open_time' => '11:35 AM',
            'close_time' => '12:35 PM',
            'sort_order' => 9,
        ],
        'milan-day' => [
            'name' => 'MILAN DAY',
            'panel_url' => 'https://www.kalyanchart.co.in/milan-day-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/milan-day-tipstricks.php',
            'session_type' => 'chart',
            'days_per_week' => 7,
            'open_time' => '03:00 PM',
            'close_time' => '05:00 PM',
            'sort_order' => 10,
        ],
        'rajdhani-day' => [
            'name' => 'RAJDHANI DAY',
            'panel_url' => 'https://www.kalyanchart.co.in/rajdhani-day-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/rajdhani-day-tipstricks.php',
            'session_type' => 'chart',
            'days_per_week' => 6,
            'open_time' => '03:00 PM',
            'close_time' => '05:00 PM',
            'sort_order' => 11,
        ],
        'kalyan' => [
            'name' => 'KALYAN',
            'panel_url' => 'https://www.kalyanchart.co.in/kalyan-panel-chart.php',
            'tips_url' => 'https://www.kalyanchart.co.in/kalyan-tipstricks.php',
            'session_type' => 'chart',
            'days_per_week' => 6,
            'open_time' => '03:55 PM',
            'close_time' => '05:55 PM',
            'sort_order' => 12,
        ],
    ];

    public function isSupported(string $slug): bool
    {
        return array_key_exists($slug, self::MARKETS);
    }

    public function ensureMarket(string $slug): Market
    {
        $cfg = self::MARKETS[$slug] ?? self::MARKETS['main-bazar'];

        return Market::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $cfg['name'],
                'session_type' => $cfg['session_type'],
                'days_per_week' => $cfg['days_per_week'],
                'open_time' => $cfg['open_time'],
                'close_time' => $cfg['close_time'],
                'live_status' => 'loading',
                'is_highlighted' => true,
                'is_featured' => $cfg['session_type'] === 'night',
                'is_active' => true,
                'sort_order' => $cfg['sort_order'],
                'last_result_at' => now(),
            ]
        );
    }

    public function ensureAllMarkets(): void
    {
        foreach (array_keys(self::MARKETS) as $slug) {
            $this->ensureMarket($slug);
        }
    }

    public function syncMarketIfStale(string $slug, int $ttlSeconds = 30): bool
    {
        if (! $this->isSupported($slug) || app()->runningUnitTests()) {
            return false;
        }

        if (Cache::has("kc_cooldown_{$slug}")) {
            return false;
        }

        $lastSynced = (int) Cache::get("kc_synced_{$slug}", 0);
        if ($lastSynced > 0 && (time() - $lastSynced) < $ttlSeconds) {
            return false;
        }

        return $this->syncMarket($slug, false);
    }

    public function syncNightMarketsIfStale(int $ttlSeconds = 30): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $nightSlugs = array_keys(array_filter(
            self::MARKETS,
            fn (array $cfg) => $cfg['session_type'] === 'night'
        ));

        $this->syncManyIfStale($nightSlugs, $ttlSeconds);
    }

    public function syncAllMarkets(bool $fullHistory = false): array
    {
        $slugs = array_keys(self::MARKETS);

        return $this->syncMany($slugs, $fullHistory);
    }

    /**
     * @param  array<int, string>  $slugs
     */
    public function syncManyIfStale(array $slugs, int $ttlSeconds = 30): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $stale = [];
        $now = time();
        foreach ($slugs as $slug) {
            if (! $this->isSupported($slug) || Cache::has("kc_cooldown_{$slug}")) {
                continue;
            }
            $lastSynced = (int) Cache::get("kc_synced_{$slug}", 0);
            if ($lastSynced === 0 || ($now - $lastSynced) >= $ttlSeconds) {
                $stale[] = $slug;
            }
        }

        if (! empty($stale)) {
            $this->syncMany($stale, false);
        }
    }

    /**
     * @param  array<int, string>  $slugs
     * @return array<string, bool>
     */
    public function syncMany(array $slugs, bool $fullHistory = false): array
    {
        $results = [];
        $validSlugs = array_values(array_filter($slugs, fn (string $s) => $this->isSupported($s)));
        if (empty($validSlugs)) {
            return $results;
        }

        $verify = $this->verifyOption();

        try {
            $responses = Http::pool(function (Pool $pool) use ($validSlugs, $verify) {
                $requests = [];
                foreach ($validSlugs as $slug) {
                    $requests[] = $pool->as($slug)
                        ->timeout(10)
                        ->connectTimeout(5)
                        ->withOptions(['verify' => $verify])
                        ->withHeaders($this->browserHeaders())
                        ->get(self::MARKETS[$slug]['panel_url']);
                }

                return $requests;
            });

            foreach ($validSlugs as $slug) {
                $response = $responses[$slug] ?? null;
                if (! $response instanceof Response || ! $response->successful()) {
                    Cache::put("kc_cooldown_{$slug}", true, 20);
                    $results[$slug] = false;

                    continue;
                }

                $html = $response->body();
                if ($html === '' || ! str_contains($html, 'RECORD')) {
                    Cache::put("kc_cooldown_{$slug}", true, 20);
                    $results[$slug] = false;

                    continue;
                }

                $cfg = self::MARKETS[$slug];
                $parsed = $this->parseHtml($html, $cfg['days_per_week']);
                $this->persistMarketData($slug, $parsed, $fullHistory);

                Cache::put("kc_synced_{$slug}", time(), 300);
                Cache::forget("kc_cooldown_{$slug}");
                $results[$slug] = true;
            }
        } catch (Throwable $e) {
            Log::warning('KalyanChartSyncService syncMany failed: '.$e->getMessage());
        }

        return $results;
    }

    public function syncMarket(string $slug, bool $fullHistory = false): bool
    {
        if (! $this->isSupported($slug)) {
            return false;
        }

        $cfg = self::MARKETS[$slug];

        try {
            $response = $this->httpGet($cfg['panel_url']);
            if (! $response->successful()) {
                Cache::put("kc_cooldown_{$slug}", true, 20);

                return false;
            }

            $html = $response->body();
            if ($html === '' || ! str_contains($html, 'RECORD')) {
                Cache::put("kc_cooldown_{$slug}", true, 20);

                return false;
            }

            $parsed = $this->parseHtml($html, $cfg['days_per_week']);
            $this->persistMarketData($slug, $parsed, $fullHistory);

            Cache::put("kc_synced_{$slug}", time(), 300);
            Cache::forget("kc_cooldown_{$slug}");

            return true;
        } catch (Throwable $e) {
            Cache::put("kc_cooldown_{$slug}", true, 20);
            Log::warning("KalyanChartSyncService [{$slug}] failed: ".$e->getMessage());

            return false;
        }
    }

    public function syncTipsHistoryIfStale(string $slug, int $ttlSeconds = 120): bool
    {
        if (! $this->isSupported($slug) || app()->runningUnitTests()) {
            return false;
        }

        $lastSynced = (int) Cache::get("kc_tips_synced_{$slug}", 0);
        if ($lastSynced > 0 && (time() - $lastSynced) < $ttlSeconds) {
            return false;
        }

        return $this->syncTipsHistory($slug);
    }

    public function syncTipsHistory(string $slug): bool
    {
        if (! $this->isSupported($slug)) {
            return false;
        }

        try {
            $response = $this->httpGet(self::MARKETS[$slug]['tips_url']);
            if (! $response->successful()) {
                return false;
            }

            $html = $response->body();
            if ($html === '' || ! str_contains($html, '1st Turn')) {
                return false;
            }

            $tips = $this->parseTipsArchiveHtml($html);
            if (empty($tips)) {
                return false;
            }

            $market = $this->ensureMarket($slug);
            DB::transaction(function () use ($market, $tips) {
                foreach ($tips as $tip) {
                    $this->upsertTip($market->id, $tip);
                }
            });

            Cache::put("kc_tips_synced_{$slug}", time(), 600);

            return true;
        } catch (Throwable $e) {
            Log::warning("KalyanChartSyncService tips [{$slug}] failed: ".$e->getMessage());

            return false;
        }
    }

    public function syncFinalAnkIfStale(int $ttlSeconds = 30): bool
    {
        if (app()->runningUnitTests()) {
            return false;
        }

        if (Cache::has('kc_final_ank_cooldown')) {
            return false;
        }

        $lastSynced = (int) Cache::get('kc_final_ank_synced', 0);
        if ($lastSynced > 0 && (time() - $lastSynced) < $ttlSeconds) {
            return false;
        }

        return $this->syncFinalAnk();
    }

    public function syncFinalAnk(): bool
    {
        try {
            $response = $this->httpGet(self::FINAL_ANK_URL);
            if (! $response->successful()) {
                Cache::put('kc_final_ank_cooldown', true, 20);

                return false;
            }

            $html = $response->body();
            if ($html === '' || ! str_contains($html, 'Result Menu')) {
                Cache::put('kc_final_ank_cooldown', true, 20);

                return false;
            }

            $parsed = $this->parseFinalAnkHtml($html);

            DB::transaction(function () use ($parsed) {
                if (! empty($parsed['final_ank_badge'])) {
                    SiteSetting::setValue('final_ank_summary', $parsed['final_ank_badge']);
                }

                if (count($parsed['quadrants']) === 4) {
                    SiteSetting::setValue('golden_ank_quadrants', json_encode($parsed['quadrants']));
                    $anks = array_map(fn (array $q) => $q['ank'], $parsed['quadrants']);
                    SiteSetting::setValue('golden_ank', implode(' - ', $anks));
                }

                if (! empty($parsed['passing_record'])) {
                    SiteSetting::setValue('kc_passing_record', $parsed['passing_record']);
                }

                $nameMap = [];
                foreach (self::MARKETS as $slug => $cfg) {
                    $nameMap[strtoupper($cfg['name'])] = $slug;
                }

                $tickerParts = [];
                $wb = Market::query()->where('slug', 'west-bengal-bazar')->first();
                if ($wb && $wb->final_ank !== null && $wb->final_ank !== '') {
                    $tickerParts[] = "{$wb->name} - {$wb->final_ank}";
                }

                foreach ($parsed['menu'] as $item) {
                    $upper = strtoupper(trim($item['name']));
                    $slug = $nameMap[$upper] ?? null;
                    if (! $slug) {
                        continue;
                    }
                    $market = $this->ensureMarket($slug);
                    $update = [];
                    if ($item['final_ank'] !== null && $item['final_ank'] !== '') {
                        $update['final_ank'] = $item['final_ank'];
                        $tickerParts[] = "{$market->name} - {$item['final_ank']}";
                    }
                    if (! empty($item['result']) && $item['result'] !== '--') {
                        $live = $this->parseResultString($item['result']);
                        $update['open_patti'] = $live['open_patti'];
                        $update['jodi'] = $live['jodi'];
                        $update['close_patti'] = $live['close_patti'];
                        $update['live_status'] = $live['live_status'];
                        $update['last_result_at'] = now();
                    }
                    if (! empty($update)) {
                        $market->update($update);
                    }
                }

                if (! empty($tickerParts)) {
                    SiteSetting::setValue('final_ank_ticker', implode('  ★  ', $tickerParts));
                }
            });

            Cache::put('kc_final_ank_synced', time(), 300);
            Cache::forget('kc_final_ank_cooldown');

            return true;
        } catch (Throwable $e) {
            Cache::put('kc_final_ank_cooldown', true, 20);
            Log::warning('KalyanChartSyncService syncFinalAnk failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * @return array{
     *     live: array{open_patti: ?string, jodi: ?string, close_patti: ?string, live_status: string, final_ank: ?string},
     *     tip: ?array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string},
     *     weeks: array<string, array{week_start: string, week_end: string, date_label: string, days: array<int, array{open: ?string, jodi: ?string, close: ?string, is_holiday: bool, color_mode: string}>}>
     * }
     */
    public function parseHtml(string $html, int $daysPerWeek = 5): array
    {
        $dom = $this->loadDom($html);
        $xpath = new DOMXPath($dom);

        return [
            'live' => $this->parseLiveResult($xpath),
            'tip' => $this->parseTipsBlock($dom, $xpath),
            'weeks' => $this->parsePanelWeeks($dom, $xpath, $daysPerWeek),
        ];
    }

    /**
     * @return array<int, array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string}>
     */
    public function parseTipsArchiveHtml(string $html): array
    {
        $dom = $this->loadDom($html);
        $xpath = new DOMXPath($dom);

        $cards = [];
        $dateNodes = $xpath->query("//h3[contains(@class,'date_class')]");
        foreach ($dateNodes as $dateNode) {
            $container = $dateNode->parentNode?->parentNode?->parentNode;
            if (! $container instanceof DOMElement) {
                continue;
            }
            $tip = $this->extractTipFromContainer($dom, $xpath, $container);
            if ($tip) {
                $cards[] = $tip;
            }
        }

        return $cards;
    }

    /**
     * @return array{
     *     final_ank_badge: ?string,
     *     menu: array<int, array{name: string, result: string, final_ank: ?string}>,
     *     quadrants: array<int, array{ank: string, top_l: string, top_r: string, bot_l: string, bot_r: string, jodi: string}>,
     *     passing_record: ?string
     * }
     */
    public function parseFinalAnkHtml(string $html): array
    {
        $dom = $this->loadDom($html);
        $xpath = new DOMXPath($dom);

        $badgeNode = $xpath->query("//div[contains(@class,'section-divider')]")->item(0);
        $finalAnkBadge = $badgeNode ? trim(preg_replace('/\s+/', ' ', $badgeNode->textContent)) : null;

        $menu = [];
        $rows = $xpath->query("//div[contains(@class,'all')]/div[contains(@class,'pb-1')]");
        foreach ($rows as $row) {
            $head = $xpath->query(".//div[contains(@class,'texthead')]", $row)->item(0);
            if (! $head) {
                continue;
            }
            $name = trim(preg_replace('/\s+/', ' ', $head->textContent));
            if (strtoupper($name) === 'FINAL ANK') {
                continue;
            }
            $nums = $xpath->query(".//div[contains(@class,'number')]", $row);
            $result = $nums->length > 0 ? trim(preg_replace('/\s+/', ' ', $nums->item(0)->textContent)) : '--';
            $ank = $nums->length > 1 ? trim(preg_replace('/\s+/', '', $nums->item(1)->textContent)) : null;
            $menu[] = [
                'name' => $name,
                'result' => $result,
                'final_ank' => $ank,
            ];
        }

        $quadrants = [];
        $subTables = $xpath->query("//div[contains(@class,'golden-wrap')]//table[contains(@class,'io4')]//table");
        foreach ($subTables as $tbl) {
            $trs = $xpath->query('./tbody/tr | ./tr', $tbl);
            if ($trs->length < 3) {
                continue;
            }
            $r0Tds = $xpath->query('./td', $trs->item(0));
            $r1Tds = $xpath->query('./td', $trs->item(1));
            $r2Tds = $xpath->query('./td', $trs->item(2));
            if ($r0Tds->length >= 3 && $r1Tds->length >= 2 && $r2Tds->length >= 2) {
                $quadrants[] = [
                    'ank' => trim($r0Tds->item(1)->textContent),
                    'top_l' => trim($r0Tds->item(0)->textContent),
                    'top_r' => trim($r0Tds->item(2)->textContent),
                    'bot_l' => trim($r1Tds->item(0)->textContent),
                    'bot_r' => trim($r1Tds->item(1)->textContent),
                    'jodi' => trim($r2Tds->item(1)->textContent),
                ];
            }
            if (count($quadrants) === 4) {
                break;
            }
        }

        $passNode = $xpath->query("//div[contains(@class,'passing-wrap')]//div[contains(@class,'fa-item')]")->item(0);
        $passingRecord = $passNode ? trim($passNode->textContent) : null;

        return [
            'final_ank_badge' => $finalAnkBadge,
            'menu' => $menu,
            'quadrants' => $quadrants,
            'passing_record' => $passingRecord,
        ];
    }

    private function httpGet(string $url): Response
    {
        return Http::timeout(15)
            ->connectTimeout(5)
            ->withOptions(['verify' => $this->verifyOption()])
            ->withHeaders($this->browserHeaders())
            ->get($url);
    }

    private function loadDom(string $html): DOMDocument
    {
        // Strip HTML comments before parsing because upstream pages contain malformed comments that truncate libxml
        $cleanHtml = preg_replace('/<!--.*?-->/s', '', $html) ?? $html;

        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$cleanHtml, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();

        return $dom;
    }

    private function parseFlexDate(string $rawDate): ?Carbon
    {
        $rawDate = trim($rawDate);
        $parts = explode('/', $rawDate);
        $yearLen = strlen($parts[2] ?? '');
        $format = $yearLen === 4 ? 'j/n/Y' : 'j/n/y';

        $parsed = Carbon::createFromFormat($format, $rawDate);

        return $parsed ? $parsed->startOfDay() : null;
    }

    /**
     * @return array<string, string>
     */
    private function browserHeaders(): array
    {
        return [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml',
            'Cache-Control' => 'no-cache',
        ];
    }

    private function verifyOption(): bool|string
    {
        if (empty(ini_get('curl.cainfo')) && empty(ini_get('openssl.cafile'))) {
            $localCa = 'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt';
            if (is_file($localCa)) {
                return $localCa;
            }
        }

        return true;
    }

    /**
     * @return array{open_patti: ?string, jodi: ?string, close_patti: ?string, live_status: string, final_ank: ?string}
     */
    private function parseLiveResult(DOMXPath $xpath): array
    {
        $node = $xpath->query("//div[contains(@class,'rslt-back')]//p[contains(@class,'description')]")->item(0);
        $raw = $node ? trim(preg_replace('/\s+/', ' ', $node->textContent)) : '';

        return $this->parseResultString($raw);
    }

    /**
     * @return array{open_patti: ?string, jodi: ?string, close_patti: ?string, live_status: string, final_ank: ?string}
     */
    private function parseResultString(string $raw): array
    {
        if ($raw === '' || $raw === '--' || stripos($raw, 'loading') !== false) {
            return [
                'open_patti' => null,
                'jodi' => null,
                'close_patti' => null,
                'live_status' => 'loading',
                'final_ank' => null,
            ];
        }

        if (str_contains($raw, '*')) {
            return [
                'open_patti' => '***',
                'jodi' => '**',
                'close_patti' => '***',
                'live_status' => 'holiday',
                'final_ank' => null,
            ];
        }

        if (preg_match('/^(\d{3})-(\d{2})-(\d{3})$/', $raw, $m)) {
            return [
                'open_patti' => $m[1],
                'jodi' => $m[2],
                'close_patti' => $m[3],
                'live_status' => 'declared',
                'final_ank' => MatkaResultService::calculateAnk($m[3]),
            ];
        }

        if (preg_match('/^(\d{3})-(\d{1,2})-?$/', $raw, $m)) {
            return [
                'open_patti' => $m[1],
                'jodi' => $m[2],
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => MatkaResultService::calculateAnk($m[1]),
            ];
        }

        if (preg_match('/^(\d{3})$/', $raw, $m)) {
            $ank = MatkaResultService::calculateAnk($m[1]);

            return [
                'open_patti' => $m[1],
                'jodi' => $ank,
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => $ank,
            ];
        }

        return [
            'open_patti' => null,
            'jodi' => null,
            'close_patti' => null,
            'live_status' => 'loading',
            'final_ank' => null,
        ];
    }

    /**
     * @return ?array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string}
     */
    private function parseTipsBlock(DOMDocument $dom, DOMXPath $xpath): ?array
    {
        $block = $xpath->query("//*[@id='jodi_chart_block']")->item(0);
        if (! $block instanceof DOMElement) {
            return null;
        }

        return $this->extractTipFromContainer($dom, $xpath, $block);
    }

    /**
     * @return ?array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string}
     */
    private function extractTipFromContainer(DOMDocument $dom, DOMXPath $xpath, DOMElement $container): ?array
    {
        $dateNode = $xpath->query(".//h3[contains(@class,'date_class')]", $container)->item(0);
        if (! $dateNode) {
            return null;
        }

        $dateStr = trim($dateNode->textContent);
        try {
            $parsedDate = Carbon::createFromFormat('j/n/Y', $dateStr);
            if (! $parsedDate || $parsedDate->year > ((int) date('Y') + 1) || $parsedDate->year < 2010) {
                return null;
            }
            $tipDate = $parsedDate->toDateString();
        } catch (Throwable) {
            $tipDate = now()->toDateString();
        }

        $tables = $xpath->query('.//table', $container);
        $firstTurn = $tables->length > 0 ? $this->parseTurnTable($xpath, $tables->item(0)) : [];
        $runningTurn = $tables->length > 1 ? $this->parseTurnTable($xpath, $tables->item(1)) : [];

        $superNode = $xpath->query(".//div[contains(@class,'super_border')]//h2[contains(@class,'mtop20')]", $container)->item(0);
        $superJodi = '76-71-26-21-12-17-62-67';
        $noteBadge = 'SUPER CHANCE';

        if ($superNode) {
            $superHtml = $dom->saveHTML($superNode);
            $parts = preg_split('/<hr\s*\/?>/i', (string) $superHtml);
            if (! empty($parts[0])) {
                $superJodi = trim(strip_tags($parts[0])) ?: $superJodi;
            }
            if (! empty($parts[1])) {
                $noteBadge = trim(strip_tags($parts[1])) ?: $noteBadge;
            }
        }

        if (count($firstTurn) === 0 && count($runningTurn) === 0) {
            return null;
        }

        return [
            'tip_date' => $tipDate,
            'first_turn' => $firstTurn,
            'running_turn' => $runningTurn,
            'super_jodi' => $superJodi,
            'note_badge' => $noteBadge,
        ];
    }

    /**
     * @return array<int, array<int, array{val: string, color: string}>>
     */
    private function parseTurnTable(DOMXPath $xpath, DOMNode $table): array
    {
        $rows = [];
        foreach ($xpath->query('.//tr', $table) as $tr) {
            $tds = $xpath->query('./td', $tr);
            if ($tds->length === 0) {
                continue;
            }
            $row = [];
            for ($c = 0; $c < 6; $c++) {
                $td = $tds->item($c);
                if (! $td instanceof DOMElement) {
                    $row[] = ['val' => '**', 'color' => 'white'];

                    continue;
                }
                $val = trim(preg_replace('/\s+/', '', $td->textContent));
                $style = strtolower((string) $td->getAttribute('style'));
                $color = 'white';
                if (str_contains($style, 'yellow')) {
                    $color = 'yellow';
                } elseif (str_contains($style, '#ff9999') || str_contains($style, 'pink')) {
                    $color = 'pink';
                } elseif (str_contains($style, '#99ccff') || str_contains($style, 'blue')) {
                    $color = 'blue';
                } elseif (str_contains($style, 'red') || str_contains($style, '#ff0000') || str_contains($style, '#f00')) {
                    $color = 'red';
                }
                $row[] = [
                    'val' => $val !== '' ? $val : '**',
                    'color' => $color,
                ];
            }
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @return array<string, array{week_start: string, week_end: string, date_label: string, days: array<int, array{open: ?string, jodi: ?string, close: ?string, is_holiday: bool, color_mode: string}>}>
     */
    private function parsePanelWeeks(DOMDocument $dom, DOMXPath $xpath, int $daysPerWeek): array
    {
        $recordRows = $xpath->query("//table[contains(@class,'RECORD')]//tr");
        $weeks = [];

        foreach ($recordRows as $tr) {
            $tds = $xpath->query('./td|./th', $tr);
            if ($tds->length < 4) {
                continue;
            }

            $dateText = trim(preg_replace('/\s+/', ' ', $tds->item(0)->textContent));
            if (! preg_match('/(\d{1,2}\/\d{1,2}\/\d{2,4})\s*to\s*(\d{1,2}\/\d{1,2}\/\d{2,4})/i', $dateText, $m)) {
                continue;
            }

            try {
                $startDate = $this->parseFlexDate($m[1]);
                $endDate = $this->parseFlexDate($m[2]);
                if (! $startDate || ! $endDate) {
                    continue;
                }
            } catch (Throwable) {
                continue;
            }

            $weekKey = $startDate->toDateString();
            $days = [];

            for ($d = 0; $d < $daysPerWeek; $d++) {
                $base = 1 + ($d * 3);
                if ($base + 1 >= $tds->length) {
                    break;
                }

                $open = preg_replace('/[^0-9*]/', '', $tds->item($base)->textContent);
                $jodi = preg_replace('/[^0-9*]/', '', $tds->item($base + 1)->textContent);
                $close = ($base + 2 < $tds->length)
                    ? preg_replace('/[^0-9*]/', '', $tds->item($base + 2)->textContent)
                    : '';

                if ($open === '' && $jodi === '' && $close === '') {
                    continue;
                }

                $isHoliday = ($jodi === '**' || str_contains($open, '*') || str_contains($close, '*'));
                $jodiHtml = strtolower((string) $dom->saveHTML($tds->item($base + 1)));
                $explicitRed = str_contains($jodiHtml, 'color: red') || str_contains($jodiHtml, 'color:red') || str_contains($jodiHtml, '#ff0000');

                $colorMode = 'auto';
                if (! $isHoliday && $explicitRed && $jodi !== '' && ! MatkaResultService::isRedJodi($jodi)) {
                    $colorMode = 'red';
                }

                $days[$d + 1] = [
                    'open' => $isHoliday ? '***' : ($open !== '' ? $open : null),
                    'jodi' => $isHoliday ? '**' : ($jodi !== '' ? $jodi : null),
                    'close' => $isHoliday ? '***' : ($close !== '' ? $close : null),
                    'is_holiday' => $isHoliday,
                    'color_mode' => $colorMode,
                ];
            }

            $weeks[$weekKey] = [
                'week_start' => $weekKey,
                'week_end' => $endDate->toDateString(),
                'date_label' => $startDate->format('d/m/Y').'to'.$endDate->format('d/m/Y'),
                'days' => $days,
            ];
        }

        return $weeks;
    }

    /**
     * @param  array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string}  $tip
     */
    private function upsertTip(int $marketId, array $tip): void
    {
        $existing = TipTrick::query()
            ->where('market_id', $marketId)
            ->whereDate('tip_date', $tip['tip_date'])
            ->first();

        $payload = [
            'first_turn' => $tip['first_turn'],
            'running_turn' => $tip['running_turn'],
            'super_jodi' => $tip['super_jodi'],
            'note_badge' => $tip['note_badge'],
            'is_active' => true,
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            TipTrick::query()->create(array_merge([
                'market_id' => $marketId,
                'tip_date' => $tip['tip_date'],
            ], $payload));
        }
    }

    /**
     * @param  array<string, mixed>  $parsed
     */
    private function persistMarketData(string $slug, array $parsed, bool $fullHistory): void
    {
        $cfg = self::MARKETS[$slug];

        DB::transaction(function () use ($slug, $cfg, $parsed, $fullHistory) {
            $market = $this->ensureMarket($slug);
            $live = $parsed['live'];

            $market->update([
                'name' => $cfg['name'],
                'session_type' => $cfg['session_type'],
                'days_per_week' => $cfg['days_per_week'],
                'open_time' => $cfg['open_time'],
                'close_time' => $cfg['close_time'],
                'is_highlighted' => true,
                'is_featured' => $cfg['session_type'] === 'night',
                'is_active' => true,
                'sort_order' => $cfg['sort_order'],
                'open_patti' => $live['open_patti'],
                'jodi' => $live['jodi'],
                'close_patti' => $live['close_patti'],
                'live_status' => $live['live_status'],
                'final_ank' => $live['final_ank'] ?? $market->final_ank,
                'last_result_at' => now(),
            ]);

            if (! empty($parsed['tip'])) {
                $tip = $parsed['tip'];
                $this->upsertTip($market->id, $tip);

                if ($cfg['session_type'] === 'night') {
                    $jodiPairs = array_filter(explode('-', $tip['super_jodi']));
                    $anks = [];
                    foreach ($jodiPairs as $pair) {
                        if (strlen($pair) >= 1 && ctype_digit($pair[0])) {
                            $anks[$pair[0]] = $pair[0];
                        }
                    }
                    FreeGuessing::query()->updateOrCreate(
                        ['market_name' => $cfg['name']],
                        [
                            'ank_numbers' => count($anks) > 0 ? implode(' - ', array_slice(array_values($anks), 0, 4)) : '1 - 6 - 4 - 9',
                            'jodi_numbers' => implode(', ', array_slice($jodiPairs, 0, 6)),
                            'patti_numbers' => trim(implode(', ', array_filter([$live['open_patti'], $live['close_patti']])), ', ') ?: '***',
                            'sort_order' => $cfg['sort_order'],
                        ]
                    );
                }
            }

            $weeks = $parsed['weeks'];
            if (! empty($weeks)) {
                $existingWeeks = PanelWeek::query()
                    ->where('market_id', $market->id)
                    ->get()
                    ->keyBy(fn (PanelWeek $w) => $w->week_start->toDateString());

                $targetWeeks = ($fullHistory || $existingWeeks->count() < 50)
                    ? $weeks
                    : array_slice($weeks, -4, null, true);

                PanelEntry::query()
                    ->where('market_id', $market->id)
                    ->where('is_live', true)
                    ->update(['is_live' => false]);

                $latestWeekKey = array_key_last($targetWeeks);
                $latestDayIndex = $latestWeekKey && ! empty($targetWeeks[$latestWeekKey]['days'])
                    ? max(array_keys($targetWeeks[$latestWeekKey]['days']))
                    : null;

                foreach ($targetWeeks as $weekKey => $weekData) {
                    $week = $existingWeeks->get($weekKey);
                    if ($week) {
                        if ($week->date_label !== $weekData['date_label'] || $week->week_end->toDateString() !== $weekData['week_end']) {
                            $week->update([
                                'week_end' => $weekData['week_end'],
                                'date_label' => $weekData['date_label'],
                            ]);
                        }
                    } else {
                        $week = PanelWeek::query()->create([
                            'market_id' => $market->id,
                            'week_start' => $weekData['week_start'],
                            'week_end' => $weekData['week_end'],
                            'date_label' => $weekData['date_label'],
                        ]);
                        $existingWeeks->put($weekKey, $week);
                    }

                    $weekStartCarbon = Carbon::parse($weekData['week_start']);

                    foreach ($weekData['days'] as $dayIndex => $dayData) {
                        $isLiveDay = ($weekKey === $latestWeekKey && $dayIndex === $latestDayIndex);
                        $entryDate = $weekStartCarbon->copy()->addDays($dayIndex - 1)->toDateString();

                        PanelEntry::query()->updateOrCreate(
                            [
                                'panel_week_id' => $week->id,
                                'day_index' => $dayIndex,
                            ],
                            [
                                'market_id' => $market->id,
                                'entry_date' => $entryDate,
                                'open_patti' => $dayData['open'],
                                'jodi' => $dayData['jodi'],
                                'close_patti' => $dayData['close'],
                                'is_holiday' => $dayData['is_holiday'],
                                'color_mode' => $dayData['color_mode'],
                                'is_live' => $isLiveDay,
                            ]
                        );
                    }
                }
            }

            if ($slug === 'main-bazar') {
                SiteSetting::setValue('main_bazar_synced_at', now()->toDateTimeString());
            }
        });
    }
}
