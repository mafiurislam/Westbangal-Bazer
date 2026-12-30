<?php

namespace App\Services;

use App\Models\Market;
use App\Models\PanelEntry;
use App\Models\PanelWeek;
use App\Models\SiteSetting;
use App\Models\TipTrick;
use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class MainBazarSyncService
{
    public const SOURCE_URL = 'https://www.kalyanchart.co.in/main-bazar-panel-chart.php';

    private const CACHE_LAST_SYNC = 'main_bazar_last_synced_at';

    private const CACHE_COOLDOWN = 'main_bazar_sync_cooldown';

    public function ensureMarket(): Market
    {
        return Market::query()->firstOrCreate(
            ['slug' => 'main-bazar'],
            [
                'name' => 'MAIN BAZAR',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '09:35 PM',
                'close_time' => '12:05 AM',
                'open_patti' => '456',
                'jodi' => '5',
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => '5',
                'is_highlighted' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
                'last_result_at' => now(),
            ]
        );
    }

    /**
     * Sync Main Bazar from kalyanchart.co.in if the local cache is older than $ttlSeconds.
     */
    public function syncIfStale(int $ttlSeconds = 20): bool
    {
        if (app()->runningUnitTests()) {
            return false;
        }

        if (Cache::has(self::CACHE_COOLDOWN)) {
            return false;
        }

        $lastSynced = (int) Cache::get(self::CACHE_LAST_SYNC, 0);
        if ($lastSynced > 0 && (time() - $lastSynced) < $ttlSeconds) {
            return false;
        }

        return $this->sync(false);
    }

    /**
     * Fetch the live Main Bazar page from kalyanchart.co.in and update Market, Tips, and Panel Chart.
     */
    public function sync(bool $fullHistory = false): bool
    {
        try {
            $request = Http::timeout(8)
                ->connectTimeout(4)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml',
                    'Cache-Control' => 'no-cache',
                ]);

            if (empty(ini_get('curl.cainfo')) && empty(ini_get('openssl.cafile'))) {
                $localCa = 'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt';
                if (is_file($localCa)) {
                    $request = $request->withOptions(['verify' => $localCa]);
                }
            }

            $response = $request->get(self::SOURCE_URL);

            if (! $response->successful()) {
                Cache::put(self::CACHE_COOLDOWN, true, 30);

                return false;
            }

            $html = $response->body();
            if ($html === '' || ! str_contains($html, 'MAIN BAZAR')) {
                Cache::put(self::CACHE_COOLDOWN, true, 30);

                return false;
            }

            $parsed = $this->parseHtml($html);
            $this->persistParsedData($parsed, $fullHistory);

            Cache::put(self::CACHE_LAST_SYNC, time(), 300);
            Cache::forget(self::CACHE_COOLDOWN);

            return true;
        } catch (Throwable $e) {
            Cache::put(self::CACHE_COOLDOWN, true, 30);
            Log::warning('MainBazarSyncService failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Parse Today's Result, 1st/Running Turn Tips, and RECORD Panel Chart rows from HTML.
     *
     * @return array{
     *     live: array{open_patti: ?string, jodi: ?string, close_patti: ?string, live_status: string, final_ank: ?string},
     *     tip: ?array{tip_date: string, first_turn: array<int, array<int, array{val: string, color: string}>>, running_turn: array<int, array<int, array{val: string, color: string}>>, super_jodi: string, note_badge: string},
     *     weeks: array<string, array{week_start: string, week_end: string, date_label: string, days: array<int, array{open: ?string, jodi: ?string, close: ?string, is_holiday: bool, color_mode: string}>}>
     * }
     */
    public function parseHtml(string $html): array
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        $xpath = new DOMXPath($dom);

        $live = $this->parseLiveResult($xpath);
        $tip = $this->parseTipsBlock($dom, $xpath);
        $weeks = $this->parsePanelWeeks($dom, $xpath);

        return [
            'live' => $live,
            'tip' => $tip,
            'weeks' => $weeks,
        ];
    }

    /**
     * @return array{open_patti: ?string, jodi: ?string, close_patti: ?string, live_status: string, final_ank: ?string}
     */
    private function parseLiveResult(DOMXPath $xpath): array
    {
        $node = $xpath->query("//div[contains(@class,'rslt-back')]//p[contains(@class,'description')]")->item(0);
        $raw = $node ? trim(preg_replace('/\s+/', ' ', $node->textContent)) : '';

        if ($raw === '' || stripos($raw, 'loading') !== false) {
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
        $dateNode = $xpath->query("//*[@id='jodi_chart_block']//h3[contains(@class,'date_class')]")->item(0);
        if (! $dateNode) {
            return null;
        }

        $dateStr = trim($dateNode->textContent);
        try {
            $tipDate = Carbon::createFromFormat('d/m/Y', $dateStr)->toDateString();
        } catch (Throwable) {
            $tipDate = now()->toDateString();
        }

        $tables = $xpath->query("//*[@id='jodi_chart_block']//table");
        $firstTurn = $tables->length > 0 ? $this->parseTurnTable($xpath, $tables->item(0)) : [];
        $runningTurn = $tables->length > 1 ? $this->parseTurnTable($xpath, $tables->item(1)) : [];

        $superNode = $xpath->query("//*[@id='jodi_chart_block']//div[contains(@class,'super_border')]//h2[contains(@class,'mtop20')]")->item(0);
        $superJodi = '48-43-98-93-34-39-84-89';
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
    private function parseTurnTable(DOMXPath $xpath, \DOMNode $table): array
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
    private function parsePanelWeeks(DOMDocument $dom, DOMXPath $xpath): array
    {
        $recordRows = $xpath->query("//table[contains(@class,'RECORD')]//tr");
        $weeks = [];

        foreach ($recordRows as $tr) {
            $tds = $xpath->query('./td', $tr);
            if ($tds->length < 4) {
                continue;
            }

            $dateText = trim(preg_replace('/\s+/', ' ', $tds->item(0)->textContent));
            if (! preg_match('/(\d{2}\/\d{2}\/\d{2})\s*to\s*(\d{2}\/\d{2}\/\d{2})/i', $dateText, $m)) {
                continue;
            }

            try {
                $startDate = Carbon::createFromFormat('d/m/y', $m[1])->startOfDay();
                $endDate = Carbon::createFromFormat('d/m/y', $m[2])->startOfDay();
            } catch (Throwable) {
                continue;
            }

            $weekKey = $startDate->toDateString();
            $days = [];

            for ($d = 0; $d < 5; $d++) {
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
                $explicitRed = str_contains($jodiHtml, 'color: red') || str_contains($jodiHtml, 'color:red');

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
     * Persist parsed Main Bazar live result, tips, and panel weeks in a single transaction.
     *
     * @param  array<string, mixed>  $parsed
     */
    private function persistParsedData(array $parsed, bool $fullHistory): void
    {
        DB::transaction(function () use ($parsed, $fullHistory) {
            $market = $this->ensureMarket();
            $live = $parsed['live'];

            $market->update([
                'name' => 'MAIN BAZAR',
                'session_type' => 'night',
                'days_per_week' => 5,
                'is_highlighted' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
                'open_patti' => $live['open_patti'],
                'jodi' => $live['jodi'],
                'close_patti' => $live['close_patti'],
                'live_status' => $live['live_status'],
                'final_ank' => $live['final_ank'] ?? $market->final_ank,
                'last_result_at' => now(),
            ]);

            if (! empty($parsed['tip'])) {
                $tip = $parsed['tip'];
                TipTrick::query()->updateOrCreate(
                    [
                        'market_id' => $market->id,
                        'tip_date' => $tip['tip_date'],
                    ],
                    [
                        'first_turn' => $tip['first_turn'],
                        'running_turn' => $tip['running_turn'],
                        'super_jodi' => $tip['super_jodi'],
                        'note_badge' => $tip['note_badge'],
                        'is_active' => true,
                    ]
                );
            }

            $weeks = $parsed['weeks'];
            if (! empty($weeks)) {
                $existingCount = $market->panelWeeks()->count();
                $targetWeeks = ($fullHistory || $existingCount < 50)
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
                    $week = PanelWeek::query()->updateOrCreate(
                        [
                            'market_id' => $market->id,
                            'week_start' => $weekData['week_start'],
                        ],
                        [
                            'week_end' => $weekData['week_end'],
                            'date_label' => $weekData['date_label'],
                        ]
                    );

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

            SiteSetting::setValue('main_bazar_synced_at', now()->toDateTimeString());
        });
    }
}
