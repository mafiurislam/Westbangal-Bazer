<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\FreeGuessing;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\SiteSetting;
use App\Models\TipTrick;
use App\Models\WebsiteSection;
use App\Services\KalyanChartSyncService;
use App\Services\MatkaResultService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(KalyanChartSyncService $syncService): View
    {
        $syncService->syncNightMarketsIfStale(15);

        $settings = SiteSetting::allAsMap();
        $directoryMarkets = $this->directoryMarkets();
        $markets = $directoryMarkets->where('session_type', 'night')->values();

        $primarySlug = $settings['primary_market_slug'] ?? 'west-bengal-bazar';
        $primaryMarket = $markets->firstWhere('slug', $primarySlug)
            ?? $markets->firstWhere('slug', 'west-bengal-bazar')
            ?? $markets->first();

        $mainBazarMarket = $markets->firstWhere('slug', 'main-bazar');

        $liveMarkets = $markets->filter(
            fn (Market $m) => $m->is_featured || in_array($m->live_status, ['live', 'open_only', 'loading'], true)
        )->take(10);

        $latestTip = $primaryMarket ? $this->latestValidTip($primaryMarket->id) : null;
        $mainBazarTip = $mainBazarMarket ? $this->latestValidTip($mainBazarMarket->id) : null;

        $primaryWeeks = $primaryMarket
            ? $primaryMarket->panelWeeks()->with('entries')->reorder('week_start', 'desc')->take(12)->get()->reverse()->values()
            : collect();

        $mainBazarWeeks = $mainBazarMarket
            ? $mainBazarMarket->panelWeeks()->with('entries')->orderBy('week_start')->get()
            : collect();

        $guessings = FreeGuessing::query()->orderBy('sort_order')->get();
        $homeSections = WebsiteSection::query()
            ->where('is_enabled', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('portal.home', compact(
            'settings',
            'markets',
            'directoryMarkets',
            'primaryMarket',
            'mainBazarMarket',
            'liveMarkets',
            'latestTip',
            'mainBazarTip',
            'primaryWeeks',
            'mainBazarWeeks',
            'guessings',
            'homeSections'
        ));
    }

    public function panelChart(string $slug, Request $request, KalyanChartSyncService $syncService): View
    {
        $market = $this->findPortalMarket($slug);
        $this->syncMarketForChartView($market, $syncService);

        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        $yearFilter = $request->query('year');
        $availableYears = $market->panelWeeks()
            ->get(['week_start'])
            ->map(fn ($w) => $w->week_start->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $weeksQuery = $market->panelWeeks()->with('entries')->orderBy('week_start');
        if ($yearFilter && preg_match('/^\d{4}$/', $yearFilter)) {
            $weeksQuery->whereYear('week_start', $yearFilter);
        }
        $weeks = $weeksQuery->get();

        $latestTip = $this->latestValidTip($market->id);

        $stats = $this->computeChartStats($market);

        return view('portal.panel-record', compact(
            'market',
            'settings',
            'allMarkets',
            'weeks',
            'availableYears',
            'yearFilter',
            'latestTip',
            'stats'
        ));
    }

    public function jodiChart(string $slug, KalyanChartSyncService $syncService): View
    {
        $market = $this->findPortalMarket($slug);
        $this->syncMarketForChartView($market, $syncService);

        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        $weeks = $market->panelWeeks()->with('entries')->orderBy('week_start')->get();
        $latestTip = $this->latestValidTip($market->id);
        $stats = $this->computeChartStats($market);

        return view('portal.jodi-chart', compact(
            'market',
            'settings',
            'allMarkets',
            'weeks',
            'latestTip',
            'stats'
        ));
    }

    public function tipsAndTricks(KalyanChartSyncService $syncService, ?string $slug = null): View
    {
        if ($slug && $syncService->isSupported($slug)) {
            $syncService->syncMarketIfStale($slug);
            $syncService->syncTipsHistoryIfStale($slug);
        }

        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        $selectedMarket = $slug
            ? $allMarkets->firstWhere('slug', $slug)
            : ($allMarkets->firstWhere('slug', 'west-bengal-bazar') ?? $allMarkets->first());

        $tipsQuery = TipTrick::query()
            ->with('market')
            ->where('is_active', true)
            ->whereDate('tip_date', '<=', now()->addDays(2))
            ->orderByDesc('tip_date')
            ->orderByDesc('id');

        if ($selectedMarket) {
            $tipsQuery->where('market_id', $selectedMarket->id);
        }

        $tips = $tipsQuery->paginate(12);

        return view('portal.tips-tricks', compact(
            'settings',
            'allMarkets',
            'selectedMarket',
            'tips'
        ));
    }

    public function panaChart(string $type = '220'): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        $meta = match ($type) {
            'sp' => [
                'title' => 'SP PANA CHART',
                'subtitle' => 'Complete 120 Single Pana (SP) Chart Grouped by Ank 1 to 0',
                'desc' => 'Single Pana contains 3 unique digits whose sum modulo 10 gives the corresponding Ank (12 Single Panas per Ank).',
            ],
            'dp' => [
                'title' => 'DP PANA CHART',
                'subtitle' => 'Complete 90 Double Pana (DP) Chart Grouped by Ank 1 to 0',
                'desc' => 'Double Pana contains exactly two repeating digits and one distinct digit (9 Double Panas per Ank).',
            ],
            'tp' => [
                'title' => 'TP PANA CHART',
                'subtitle' => 'Complete Triple Pana (TP) Chart Grouped by Ank 1 to 0',
                'desc' => 'Triple Pana contains three identical digits (000 through 999), 1 Triple Pana per Ank.',
            ],
            default => [
                'title' => '220 PANA CHART',
                'subtitle' => 'Complete 220 Pana / Patti Chart (SP + DP + TP) Grouped by Ank 1 to 0',
                'desc' => 'All 220 classic 3-digit Patti combinations (120 Single Pana + 90 Double Pana + 10 Triple Pana) organized by Ank.',
            ],
        };

        $groups = MatkaResultService::generatePanaGroups($type);
        $totalCount = collect($groups)->flatten()->count();

        return view('portal.pana-chart', compact(
            'settings',
            'allMarkets',
            'type',
            'meta',
            'groups',
            'totalCount'
        ));
    }

    public function jodiFamilyChart(): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();
        $families = MatkaResultService::jodiFamilies();

        return view('portal.jodi-family', compact('settings', 'allMarkets', 'families'));
    }

    public function finalAnk(KalyanChartSyncService $syncService): View
    {
        $syncService->syncFinalAnkIfStale();
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        $quadrants = json_decode($settings['golden_ank_quadrants'] ?? '[]', true);
        if (! is_array($quadrants) || count($quadrants) === 0) {
            $quadrants = [
                ['ank' => '6', 'top_l' => '178', 'top_r' => '268', 'bot_l' => '790', 'bot_r' => '330', 'jodi' => '62-26'],
                ['ank' => '7', 'top_l' => '124', 'top_r' => '359', 'bot_l' => '458', 'bot_r' => '665', 'jodi' => '71-17'],
                ['ank' => '9', 'top_l' => '234', 'top_r' => '180', 'bot_l' => '478', 'bot_r' => '568', 'jodi' => '95-59'],
                ['ank' => '0', 'top_l' => '145', 'top_r' => '280', 'bot_l' => '370', 'bot_r' => '460', 'jodi' => '03-30'],
            ];
        }

        return view('portal.final-ank', compact('settings', 'allMarkets', 'quadrants'));
    }

    public function search(Request $request): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();
        $q = trim((string) $request->query('q', ''));
        $session = 'night';

        $marketsQuery = Market::query()->where('is_active', true)->whereIn('session_type', ['night', 'chart'])->orderBy('sort_order')->orderBy('id');
        if ($q !== '') {
            $marketsQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('jodi', 'like', "%{$q}%")
                    ->orWhere('open_patti', 'like', "%{$q}%")
                    ->orWhere('close_patti', 'like', "%{$q}%");
            });
        }
        $matchedMarkets = $marketsQuery->get();

        $matchedEntries = collect();
        if ($q !== '' && preg_match('/^\d{2,3}$/', $q)) {
            $matchedEntries = PanelEntry::query()
                ->with('market')
                ->whereHas('market', fn ($m) => $m->where('is_active', true)->whereIn('session_type', ['night', 'chart']))
                ->where(function ($sub) use ($q) {
                    $sub->where('jodi', $q)
                        ->orWhere('open_patti', $q)
                        ->orWhere('close_patti', $q);
                })
                ->orderByDesc('entry_date')
                ->take(24)
                ->get();
        }

        return view('portal.search', compact(
            'settings',
            'allMarkets',
            'q',
            'session',
            'matchedMarkets',
            'matchedEntries'
        ));
    }

    public function blogIndex(): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('portal.blog-index', compact('settings', 'allMarkets', 'posts'));
    }

    public function blogShow(string $slug): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();
        $post = BlogPost::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentPosts = BlogPost::query()
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('portal.blog-show', compact('settings', 'allMarkets', 'post', 'recentPosts'));
    }

    public function liveResultJson(string $slug, KalyanChartSyncService $syncService): JsonResponse
    {
        if ($syncService->isSupported($slug) && ! app()->runningUnitTests()) {
            $syncService->syncMarket($slug, false);
        }

        $market = $this->findPortalMarket($slug);

        return response()->json([
            'slug' => $market->slug,
            'name' => $market->name,
            'session_type' => $market->session_type,
            'open_time' => $market->open_time,
            'close_time' => $market->close_time,
            'formatted_result' => $market->formatted_result,
            'open_patti' => $market->open_patti,
            'open_ank' => MatkaResultService::calculateAnk($market->open_patti),
            'jodi' => $market->jodi,
            'close_patti' => $market->close_patti,
            'close_ank' => MatkaResultService::calculateAnk($market->close_patti),
            'live_status' => $market->live_status,
            'final_ank' => $market->final_ank,
            'updated_at' => optional($market->last_result_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            'server_time' => now()->format('d M Y, h:i:s A'),
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function allLiveResultsJson(KalyanChartSyncService $syncService): JsonResponse
    {
        $syncService->syncNightMarketsIfStale(10);

        $settings = SiteSetting::allAsMap();
        $markets = $this->directoryMarkets();
        $mainBazar = $markets->firstWhere('slug', 'main-bazar');
        $mbTip = $mainBazar ? $this->latestValidTip($mainBazar->id) : null;

        return response()->json([
            'server_time' => now()->format('d M Y, h:i:s A'),
            'auto_live_enabled' => ($settings['auto_live_enabled'] ?? '1') === '1',
            'auto_live_interval' => max(5, (int) ($settings['auto_live_interval'] ?? 30)),
            'main_bazar_tip_sig' => $mbTip ? ($mbTip->tip_date?->toDateString().'|'.$mbTip->super_jodi) : null,
            'markets' => $markets->map(fn (Market $m) => [
                'slug' => $m->slug,
                'name' => $m->name,
                'session_type' => $m->session_type,
                'open_time' => $m->open_time,
                'close_time' => $m->close_time,
                'formatted_result' => $m->formatted_result,
                'open_patti' => $m->open_patti,
                'open_ank' => MatkaResultService::calculateAnk($m->open_patti),
                'jodi' => $m->jodi,
                'close_patti' => $m->close_patti,
                'close_ank' => MatkaResultService::calculateAnk($m->close_patti),
                'live_status' => $m->live_status,
                'final_ank' => $m->final_ank,
                'updated_at' => optional($m->last_result_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            ]),
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function page(string $slug): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('portal.page', compact('settings', 'allMarkets', 'page'));
    }

    public function contact(): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = $this->directoryMarkets();

        return view('portal.contact', compact('settings', 'allMarkets'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::query()->create($validated);

        return back()->with('success', 'Thank you! Your message has been received by the West Bengal Bazar team.');
    }

    private function latestValidTip(int $marketId): ?TipTrick
    {
        return TipTrick::query()
            ->where('market_id', $marketId)
            ->where('is_active', true)
            ->whereDate('tip_date', '<=', now()->addDays(2))
            ->orderByDesc('tip_date')
            ->orderByDesc('id')
            ->first();
    }

    private function directoryMarkets(): EloquentCollection
    {
        return Market::query()
            ->where('is_active', true)
            ->whereIn('session_type', ['night', 'chart'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function findPortalMarket(string $slug): Market
    {
        return Market::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereIn('session_type', ['night', 'chart'])
            ->firstOrFail();
    }

    private function syncMarketForChartView(Market $market, KalyanChartSyncService $syncService): void
    {
        if (! $syncService->isSupported($market->slug) || app()->runningUnitTests()) {
            return;
        }

        if ($market->panelWeeks()->count() < 50) {
            $syncService->syncMarket($market->slug, true);
        } else {
            $syncService->syncMarketIfStale($market->slug);
        }
    }

    private function computeChartStats(Market $market): array
    {
        $entries = $market->panelEntries()->get();
        $total = $entries->count();
        $holidays = $entries->where('is_holiday', true)->count();
        $redCount = $entries->filter(fn (PanelEntry $e) => $e->resolved_color === 'red')->count();
        $blackCount = $entries->filter(fn (PanelEntry $e) => $e->resolved_color === 'black')->count();

        return [
            'weeks' => $market->panelWeeks()->count(),
            'entries' => $total,
            'red' => $redCount,
            'black' => $blackCount,
            'holidays' => $holidays,
        ];
    }
}
