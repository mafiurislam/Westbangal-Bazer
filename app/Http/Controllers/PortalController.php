<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\FreeGuessing;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\SiteSetting;
use App\Models\StarlineEntry;
use App\Models\WeeklyFixRow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $primarySlug = $settings['primary_market_slug'] ?? 'west-bengal-bazar';
        $primaryMarket = $markets->firstWhere('slug', $primarySlug)
            ?? $markets->firstWhere('slug', 'west-bengal-bazar')
            ?? $markets->first();

        $liveMarkets = $markets->filter(
            fn (Market $m) => $m->is_featured || in_array($m->live_status, ['live', 'open_only', 'loading'], true)
        )->take(8);

        $starlineBoards = StarlineEntry::query()
            ->orderBy('board_name')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('board_name');

        $guessings = FreeGuessing::query()->orderBy('sort_order')->get();

        $fixBoards = WeeklyFixRow::query()
            ->orderBy('board_title')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('board_title');

        return view('portal.home', compact(
            'settings',
            'markets',
            'primaryMarket',
            'liveMarkets',
            'starlineBoards',
            'guessings',
            'fixBoards'
        ));
    }

    public function panelChart(string $slug, Request $request): View
    {
        $market = Market::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();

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

        $stats = $this->computeChartStats($market);

        return view('portal.panel-record', compact(
            'market',
            'settings',
            'allMarkets',
            'weeks',
            'availableYears',
            'yearFilter',
            'stats'
        ));
    }

    public function jodiChart(string $slug): View
    {
        $market = Market::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();

        $weeks = $market->panelWeeks()->with('entries')->orderBy('week_start')->get();
        $stats = $this->computeChartStats($market);

        return view('portal.jodi-chart', compact(
            'market',
            'settings',
            'allMarkets',
            'weeks',
            'stats'
        ));
    }

    public function search(Request $request): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();
        $q = trim((string) $request->query('q', ''));
        $session = $request->query('session', 'all');

        $marketsQuery = Market::query()->where('is_active', true)->orderBy('sort_order');
        if (in_array($session, ['morning', 'day', 'night'], true)) {
            $marketsQuery->where('session_type', $session);
        }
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
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('portal.blog-index', compact('settings', 'allMarkets', 'posts'));
    }

    public function blogShow(string $slug): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();
        $post = BlogPost::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentPosts = BlogPost::query()
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('portal.blog-show', compact('settings', 'allMarkets', 'post', 'recentPosts'));
    }

    public function liveResultJson(string $slug): JsonResponse
    {
        $market = Market::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return response()->json([
            'slug' => $market->slug,
            'name' => $market->name,
            'session_type' => $market->session_type,
            'formatted_result' => $market->formatted_result,
            'open_patti' => $market->open_patti,
            'jodi' => $market->jodi,
            'close_patti' => $market->close_patti,
            'live_status' => $market->live_status,
            'final_ank' => $market->final_ank,
            'updated_at' => optional($market->last_result_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
        ]);
    }

    public function allLiveResultsJson(): JsonResponse
    {
        $markets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();

        return response()->json([
            'server_time' => now()->format('d M Y, h:i:s A'),
            'markets' => $markets->map(fn (Market $m) => [
                'slug' => $m->slug,
                'name' => $m->name,
                'session_type' => $m->session_type,
                'formatted_result' => $m->formatted_result,
                'live_status' => $m->live_status,
                'final_ank' => $m->final_ank,
                'updated_at' => optional($m->last_result_at)->format('d M Y, h:i A'),
            ]),
        ]);
    }

    public function page(string $slug): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        return view('portal.page', compact('settings', 'allMarkets', 'page'));
    }

    public function contact(): View
    {
        $settings = SiteSetting::allAsMap();
        $allMarkets = Market::query()->where('is_active', true)->orderBy('sort_order')->get();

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
