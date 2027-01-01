<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\FreeGuessing;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\PanelWeek;
use App\Models\SiteSetting;
use App\Models\TipTrick;
use App\Models\User;
use App\Models\WebsiteSection;
use App\Services\KalyanChartSyncService;
use App\Services\MatkaResultService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->orderBy('id')->get();
        $wbMarket = $markets->firstWhere('slug', 'west-bengal-bazar') ?? $markets->first();

        $wbTip = $wbMarket
            ? TipTrick::query()
                ->where('market_id', $wbMarket->id)
                ->whereDate('tip_date', '<=', now()->addDays(2))
                ->orderByDesc('tip_date')
                ->orderByDesc('id')
                ->first()
            : null;

        $wbEntries = $wbMarket
            ? PanelEntry::query()
                ->where('market_id', $wbMarket->id)
                ->orderByDesc('entry_date')
                ->orderByDesc('id')
                ->take(10)
                ->get()
            : collect();

        $stats = [
            'markets' => $markets->count(),
            'active_markets' => $markets->where('is_active', true)->count(),
            'weeks' => $wbMarket ? $wbMarket->panelWeeks()->count() : PanelWeek::query()->count(),
            'entries' => $wbMarket ? $wbMarket->panelEntries()->count() : PanelEntry::query()->count(),
            'tips' => $wbMarket ? $wbMarket->tipsTricks()->count() : TipTrick::query()->count(),
            'widgets' => FreeGuessing::query()->count(),
            'unread_messages' => ContactMessage::query()->where('is_read', false)->count(),
        ];

        $recentEntries = PanelEntry::query()
            ->with('market')
            ->whereHas('market', fn ($q) => $q->where('session_type', 'night'))
            ->orderByDesc('updated_at')
            ->take(12)
            ->get();

        $guessings = FreeGuessing::query()->orderBy('sort_order')->get();
        $tips = TipTrick::query()
            ->with('market')
            ->whereHas('market', fn ($q) => $q->where('session_type', 'night'))
            ->orderByDesc('tip_date')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $sections = WebsiteSection::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.dashboard', compact(
            'settings',
            'markets',
            'wbMarket',
            'wbTip',
            'wbEntries',
            'stats',
            'recentEntries',
            'guessings',
            'tips',
            'sections'
        ));
    }

    public function todayResult(): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->orderBy('id')->get();
        $wbMarket = $markets->firstWhere('slug', 'west-bengal-bazar') ?? $markets->firstOrFail();

        $entries = PanelEntry::query()
            ->where('market_id', $wbMarket->id)
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.today-result', compact('settings', 'markets', 'wbMarket', 'entries'));
    }

    public function resetMarketResult(Market $market): RedirectResponse
    {
        $market->update([
            'open_patti' => null,
            'jodi' => null,
            'close_patti' => null,
            'live_status' => 'loading',
            'final_ank' => null,
            'last_result_at' => now(),
        ]);

        return back()->with('success', "{$market->name} live result cleared to Loading... status.");
    }

    public function updateRefreshConfig(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'auto_live_interval' => ['required', 'integer', 'min:5', 'max:300'],
            'primary_market_slug' => ['required', 'string', 'max:120'],
            'ticker_notice' => ['nullable', 'string', 'max:500'],
            'golden_ank' => ['nullable', 'string', 'max:60'],
            'final_ank_ticker' => ['nullable', 'string', 'max:300'],
            'aaj_kya_pass' => ['nullable', 'string', 'max:2000'],
        ]);

        SiteSetting::setValue('auto_live_enabled', $request->boolean('auto_live_enabled') ? '1' : '0');
        SiteSetting::setValue('auto_live_interval', (string) $validated['auto_live_interval']);
        SiteSetting::setValue('primary_market_slug', $validated['primary_market_slug']);

        foreach (['ticker_notice', 'golden_ank', 'final_ank_ticker', 'aaj_kya_pass'] as $key) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, (string) ($validated[$key] ?? ''));
            }
        }

        return back()->with('success', 'Live Refresh interval, auto-sync toggle, schedule & lucky numbers updated across the website!');
    }

    public function forceSyncNow(KalyanChartSyncService $syncService): RedirectResponse
    {
        Market::query()->where('is_active', true)->update(['last_result_at' => now()]);
        $results = $syncService->syncAllMarkets(false);
        $finalSynced = $syncService->syncFinalAnk();
        $syncedCount = count(array_filter($results));

        $msg = "All active market timestamps synced ({$syncedCount} live markets refreshed from kalyanchart.co.in"
            .($finalSynced ? ' + Final Ank updated' : '')
            .') at '.now()->format('d M Y, h:i:s A').'!';

        return back()->with('success', $msg);
    }

    public function publishResult(Request $request, MatkaResultService $service): RedirectResponse
    {
        $validated = $request->validate([
            'market_id' => ['required', 'exists:markets,id'],
            'entry_date' => ['required', 'date'],
            'open_patti' => ['nullable', 'regex:/^\d{3}$/'],
            'close_patti' => ['nullable', 'regex:/^\d{3}$/'],
            'jodi_override' => ['nullable', 'regex:/^(\d{1,2}|\*\*)$/'],
            'color_mode' => ['required', 'in:auto,red,black,green'],
            'wb_lion_mode' => ['nullable', 'in:auto,left,right,both,alternate'],
            'is_holiday' => ['nullable', 'boolean'],
            'mark_live' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['wb_lion_mode'])) {
            SiteSetting::setValue('wb_lion_mode', $validated['wb_lion_mode']);
        }

        $market = Market::query()->findOrFail($validated['market_id']);
        $isHoliday = $request->boolean('is_holiday');
        $openPatti = $validated['open_patti'] ?? null;

        if (! $isHoliday && empty($openPatti) && ! empty($validated['close_patti']) && $market->open_patti && $market->open_patti !== '***') {
            $openPatti = $market->open_patti;
        }

        if (! $isHoliday && empty($openPatti)) {
            return back()->withErrors(['open_patti' => 'Enter a 3-digit Open Patti or mark the day as Holiday.'])->withInput();
        }

        $entry = $service->publishResult(
            market: $market,
            dateString: $validated['entry_date'],
            openPatti: $openPatti,
            closePatti: $validated['close_patti'] ?? null,
            isHoliday: $isHoliday,
            colorMode: $validated['color_mode'],
            markLive: $request->boolean('mark_live', true),
            overrideJodi: $validated['jodi_override'] ?? null,
        );

        $freshMarket = $market->fresh();
        if (! $isHoliday && $freshMarket->jodi) {
            $sessionTag = strtoupper($freshMarket->session_type ?? 'NIGHT');
            $passLine = "{$freshMarket->name} ({$sessionTag}) => {$freshMarket->formatted_result} Pass!";
            $existingPass = SiteSetting::getValue('aaj_kya_pass', '');
            $lines = array_values(array_filter(explode("\n", (string) $existingPass), fn ($l) => ! str_starts_with(trim($l), $freshMarket->name)));
            array_unshift($lines, $passLine);
            SiteSetting::setValue('aaj_kya_pass', implode("\n", array_slice($lines, 0, 6)));
        }

        return back()->with('success', "Published {$market->name} result ({$freshMarket->formatted_result}) for {$entry->entry_date->format('d/m/Y')} and synced Panel, Jodi & Live Result feeds!");
    }

    public function markets(): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.markets', compact('settings', 'markets'));
    }

    public function storeMarket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'unique:markets,slug'],
            'session_type' => ['required', 'in:night'],
            'days_per_week' => ['required', 'integer', 'min:5', 'max:7'],
            'open_time' => ['required', 'string', 'max:32'],
            'close_time' => ['required', 'string', 'max:32'],
            'live_status' => ['required', 'in:declared,open_only,live,loading,holiday'],
            'final_ank' => ['nullable', 'string', 'max:8'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Market::query()->create([
            'name' => strtoupper($validated['name']),
            'slug' => $validated['slug'] ? Str::slug($validated['slug']) : Str::slug($validated['name']),
            'session_type' => $validated['session_type'],
            'days_per_week' => $validated['days_per_week'],
            'open_time' => $validated['open_time'],
            'close_time' => $validated['close_time'],
            'live_status' => $validated['live_status'],
            'final_ank' => $validated['final_ank'] ?? null,
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 50,
            'last_result_at' => now(),
        ]);

        return back()->with('success', 'New market created successfully.');
    }

    public function updateMarket(Request $request, Market $market): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'session_type' => ['required', 'in:night'],
            'open_time' => ['required', 'string', 'max:32'],
            'close_time' => ['required', 'string', 'max:32'],
            'days_per_week' => ['required', 'integer', 'min:5', 'max:7'],
            'live_status' => ['required', 'in:declared,open_only,live,loading,holiday'],
            'open_patti' => ['nullable', 'string', 'max:8'],
            'jodi' => ['nullable', 'string', 'max:8'],
            'close_patti' => ['nullable', 'string', 'max:8'],
            'final_ank' => ['nullable', 'string', 'max:8'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $market->update([
            'name' => strtoupper($validated['name']),
            'session_type' => $validated['session_type'],
            'open_time' => $validated['open_time'],
            'close_time' => $validated['close_time'],
            'days_per_week' => $validated['days_per_week'],
            'live_status' => $validated['live_status'],
            'open_patti' => $validated['open_patti'],
            'jodi' => $validated['jodi'],
            'close_patti' => $validated['close_patti'],
            'final_ank' => $validated['final_ank'],
            'sort_order' => $validated['sort_order'],
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'last_result_at' => now(),
        ]);

        return back()->with('success', "Market {$market->name} updated.");
    }

    public function destroyMarket(Market $market): RedirectResponse
    {
        $name = $market->name;
        $market->delete();

        return back()->with('success', "Market {$name} and its chart history deleted.");
    }

    public function panelEditor(Request $request): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->get();
        $selectedSlug = $request->query('market', 'west-bengal-bazar');
        $market = $markets->firstWhere('slug', $selectedSlug) ?? $markets->first();

        $weeks = $market
            ? $market->panelWeeks()->with('entries')->orderByDesc('week_start')->paginate(20)->withQueryString()
            : collect();

        return view('admin.panel-editor', compact('settings', 'markets', 'market', 'weeks'));
    }

    public function storeWeek(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'market_id' => ['required', 'exists:markets,id'],
            'week_start' => ['required', 'date'],
        ]);

        $market = Market::query()->findOrFail($validated['market_id']);
        $start = Carbon::parse($validated['week_start'])->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->addDays($market->days_per_week - 1);

        $week = PanelWeek::query()
            ->where('market_id', $market->id)
            ->whereDate('week_start', $start->toDateString())
            ->first();

        if (! $week) {
            PanelWeek::query()->create([
                'market_id' => $market->id,
                'week_start' => $start->toDateString(),
                'week_end' => $end->toDateString(),
                'date_label' => $start->format('d/m/Y').'to'.$end->format('d/m/Y'),
            ]);
        }

        return back()->with('success', "Week {$start->format('d/m/Y')} added to {$market->name}.");
    }

    public function updateEntry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'panel_week_id' => ['required', 'exists:panel_weeks,id'],
            'day_index' => ['required', 'integer', 'min:1', 'max:7'],
            'open_patti' => ['nullable', 'string', 'max:8'],
            'jodi' => ['nullable', 'string', 'max:8'],
            'close_patti' => ['nullable', 'string', 'max:8'],
            'color_mode' => ['required', 'in:auto,red,black,green'],
            'is_holiday' => ['nullable', 'boolean'],
            'is_live' => ['nullable', 'boolean'],
        ]);

        $week = PanelWeek::query()->with('market')->findOrFail($validated['panel_week_id']);
        $isHoliday = $request->boolean('is_holiday');
        $entryDate = $week->week_start->copy()->addDays($validated['day_index'] - 1);

        $open = $isHoliday ? '***' : ($validated['open_patti'] ?: null);
        $close = $isHoliday ? '***' : ($validated['close_patti'] ?: null);
        $jodi = $isHoliday ? '**' : ($validated['jodi'] ?: MatkaResultService::calculateJodi($open, $close));

        if ($request->boolean('is_live')) {
            PanelEntry::query()->where('market_id', $week->market_id)->update(['is_live' => false]);
        }

        PanelEntry::query()->updateOrCreate(
            ['panel_week_id' => $week->id, 'day_index' => $validated['day_index']],
            [
                'market_id' => $week->market_id,
                'entry_date' => $entryDate->toDateString(),
                'open_patti' => $open,
                'jodi' => $jodi,
                'close_patti' => $close,
                'is_holiday' => $isHoliday,
                'color_mode' => $validated['color_mode'],
                'is_live' => $request->boolean('is_live'),
            ]
        );

        return back()->with('success', 'Panel cell updated.');
    }

    public function deleteEntry(PanelEntry $entry): RedirectResponse
    {
        $entry->delete();

        return back()->with('success', 'Panel day entry deleted.');
    }

    public function deleteWeek(PanelWeek $week): RedirectResponse
    {
        $week->delete();

        return back()->with('success', 'Weekly row removed.');
    }

    public function tips(Request $request): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->get();
        $selectedSlug = $request->query('market');
        $selectedMarket = $selectedSlug ? $markets->firstWhere('slug', $selectedSlug) : null;

        $tipsQuery = TipTrick::query()
            ->with('market')
            ->whereHas('market', fn ($q) => $q->where('session_type', 'night'))
            ->whereDate('tip_date', '<=', now()->addDays(2))
            ->orderByDesc('tip_date')
            ->orderByDesc('id');

        if ($selectedMarket) {
            $tipsQuery->where('market_id', $selectedMarket->id);
        }

        $tips = $tipsQuery->paginate(12)->withQueryString();

        return view('admin.tips', compact('settings', 'markets', 'tips', 'selectedMarket'));
    }

    public function storeTip(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'market_id' => ['required', 'exists:markets,id'],
            'tip_date' => ['required', 'date'],
            'super_jodi' => ['required', 'string', 'max:80'],
            'note_badge' => ['required', 'string', 'max:50'],
            'first_rows' => ['nullable', 'array'],
            'first_colors' => ['nullable', 'array'],
            'run_rows' => ['nullable', 'array'],
            'run_colors' => ['nullable', 'array'],
        ]);

        $defaultMatrix = fn (string $fallback) => array_fill(
            0,
            4,
            array_fill(0, 6, ['val' => $fallback, 'color' => 'white'])
        );

        $firstTurn = ! empty($validated['first_rows'])
            ? $this->parseTurnGrid($validated['first_rows'], $validated['first_colors'] ?? [], '**')
            : $defaultMatrix('**');

        $runningTurn = ! empty($validated['run_rows'])
            ? $this->parseTurnGrid($validated['run_rows'], $validated['run_colors'] ?? [], '??')
            : $defaultMatrix('??');

        TipTrick::query()->create([
            'market_id' => $validated['market_id'],
            'tip_date' => $validated['tip_date'],
            'first_turn' => $firstTurn,
            'running_turn' => $runningTurn,
            'super_jodi' => $validated['super_jodi'],
            'note_badge' => $validated['note_badge'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Super Jodi & Tips card created and published!');
    }

    public function updateTip(Request $request, TipTrick $tip): RedirectResponse
    {
        $validated = $request->validate([
            'market_id' => ['required', 'exists:markets,id'],
            'tip_date' => ['required', 'date'],
            'super_jodi' => ['required', 'string', 'max:80'],
            'note_badge' => ['required', 'string', 'max:50'],
            'first_rows' => ['nullable', 'array'],
            'first_colors' => ['nullable', 'array'],
            'run_rows' => ['nullable', 'array'],
            'run_colors' => ['nullable', 'array'],
        ]);

        $firstTurn = ! empty($validated['first_rows'])
            ? $this->parseTurnGrid($validated['first_rows'], $validated['first_colors'] ?? [], '**')
            : ($tip->first_turn ?? []);

        $runningTurn = ! empty($validated['run_rows'])
            ? $this->parseTurnGrid($validated['run_rows'], $validated['run_colors'] ?? [], '??')
            : ($tip->running_turn ?? []);

        $tip->update([
            'market_id' => $validated['market_id'],
            'tip_date' => $validated['tip_date'],
            'first_turn' => $firstTurn,
            'running_turn' => $runningTurn,
            'super_jodi' => $validated['super_jodi'],
            'note_badge' => $validated['note_badge'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Super Jodi & Tips card updated!');
    }

    public function deleteTip(TipTrick $tip): RedirectResponse
    {
        $tip->delete();

        return back()->with('success', 'Tips & Tricks card deleted.');
    }

    /**
     * @param  array<int, array<int, string|null>>  $valsGrid
     * @param  array<int, array<int, string|null>>  $colorsGrid
     * @return array<int, array<int, array{val: string, color: string}>>
     */
    private function parseTurnGrid(array $valsGrid, array $colorsGrid, string $fallback): array
    {
        $rows = [];
        foreach ($valsGrid as $rIdx => $rowVals) {
            if (! is_array($rowVals)) {
                continue;
            }
            $row = [];
            for ($c = 0; $c < 6; $c++) {
                $val = trim((string) ($rowVals[$c] ?? ''));
                $color = (string) ($colorsGrid[$rIdx][$c] ?? 'white');
                if (! in_array($color, ['white', 'yellow', 'pink', 'blue'], true)) {
                    $color = 'white';
                }
                $row[] = [
                    'val' => $val !== '' ? $val : $fallback,
                    'color' => $color,
                ];
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function settings(): View
    {
        $settings = SiteSetting::allAsMap();
        $markets = Market::query()->where('session_type', 'night')->orderBy('sort_order')->get();
        $users = User::query()->orderBy('id')->get();

        return view('admin.settings', compact('settings', 'markets', 'users'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $keys = [
            'site_name',
            'site_tagline',
            'hero_title',
            'hero_subtitle',
            'ticker_notice',
            'golden_ank',
            'final_ank_ticker',
            'primary_market_slug',
            'aaj_kya_pass',
            'disclaimer_text',
            'seo_summary',
            'copyright_text',
            'contact_email',
            'contact_phone',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, $request->input($key));
            }
        }

        if ($request->hasFile('logo_file')) {
            $request->validate(['logo_file' => ['image', 'max:2048']]);
            $file = $request->file('logo_file');
            $filename = 'logo-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            SiteSetting::setValue('logo_path', '/images/'.$filename);
        }

        if ($request->hasFile('banner_file')) {
            $request->validate(['banner_file' => ['image', 'max:4096']]);
            $file = $request->file('banner_file');
            $filename = 'banner-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            SiteSetting::setValue('banner_path', '/images/'.$filename);
        }

        if ($request->hasFile('badge_file')) {
            $request->validate(['badge_file' => ['image', 'max:2048']]);
            $file = $request->file('badge_file');
            $filename = 'badge-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            SiteSetting::setValue('badge_path', '/images/'.$filename);
        }

        return back()->with('success', 'Site settings, branding & banners updated.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4', 'max:100'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'username' => trim($validated['username']),
            'email' => trim($validated['email']),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "Admin user '{$validated['username']}' created.");
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:4', 'max:100'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'username' => trim($validated['username']),
            'email' => trim($validated['email']),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return back()->with('success', "Admin user '{$user->username}' updated.");
    }

    public function deleteUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'You cannot delete the currently signed-in admin account.']);
        }

        $username = $user->username;
        $user->delete();

        return back()->with('success', "Admin user '{$username}' deleted.");
    }

    public function pages(): View
    {
        $settings = SiteSetting::allAsMap();
        $pages = Page::query()->orderBy('id')->get();
        $messages = ContactMessage::query()->orderByDesc('created_at')->get();

        return view('admin.pages', compact('settings', 'pages', 'messages'));
    }

    public function storePage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', 'unique:pages,slug'],
            'content' => ['required', 'string'],
        ]);

        $slug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        if (Page::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.substr((string) time(), -4);
        }

        Page::query()->create([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
        ]);

        return back()->with('success', "Page '{$validated['title']}' created.");
    }

    public function updatePage(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'content' => ['required', 'string'],
        ]);

        $page->update($validated);

        return back()->with('success', "Page '{$page->title}' updated.");
    }

    public function deletePage(Page $page): RedirectResponse
    {
        $title = $page->title;
        $page->delete();

        return back()->with('success', "Page '{$title}' deleted.");
    }

    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    public function deleteMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }

    public function resultWidgets(): View
    {
        $settings = SiteSetting::allAsMap();
        $guessings = FreeGuessing::query()->orderBy('sort_order')->get();
        $quadrants = json_decode($settings['golden_ank_quadrants'] ?? '[]', true);
        if (! is_array($quadrants) || count($quadrants) !== 4) {
            $quadrants = [
                ['ank' => '6', 'top_l' => '178', 'top_r' => '268', 'bot_l' => '790', 'bot_r' => '330', 'jodi' => '62-26'],
                ['ank' => '7', 'top_l' => '124', 'top_r' => '359', 'bot_l' => '458', 'bot_r' => '665', 'jodi' => '71-17'],
                ['ank' => '9', 'top_l' => '234', 'top_r' => '180', 'bot_l' => '478', 'bot_r' => '568', 'jodi' => '95-59'],
                ['ank' => '0', 'top_l' => '145', 'top_r' => '280', 'bot_l' => '370', 'bot_r' => '460', 'jodi' => '03-30'],
            ];
        }

        return view('admin.result-widgets', compact('settings', 'guessings', 'quadrants'));
    }

    public function updateGoldenAnk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ank' => ['required', 'array', 'size:4'],
            'top_l' => ['required', 'array', 'size:4'],
            'top_r' => ['required', 'array', 'size:4'],
            'bot_l' => ['required', 'array', 'size:4'],
            'bot_r' => ['required', 'array', 'size:4'],
            'jodi' => ['required', 'array', 'size:4'],
            'golden_ank' => ['nullable', 'string', 'max:40'],
            'final_ank_ticker' => ['nullable', 'string', 'max:255'],
        ]);

        $quadrants = [];
        for ($i = 0; $i < 4; $i++) {
            $quadrants[] = [
                'ank' => $validated['ank'][$i],
                'top_l' => $validated['top_l'][$i],
                'top_r' => $validated['top_r'][$i],
                'bot_l' => $validated['bot_l'][$i],
                'bot_r' => $validated['bot_r'][$i],
                'jodi' => $validated['jodi'][$i],
            ];
        }

        SiteSetting::setValue('golden_ank_quadrants', json_encode($quadrants));
        if (isset($validated['golden_ank'])) {
            SiteSetting::setValue('golden_ank', $validated['golden_ank']);
        }
        if (isset($validated['final_ank_ticker'])) {
            SiteSetting::setValue('final_ank_ticker', $validated['final_ank_ticker']);
        }

        return back()->with('success', 'Golden Ank 2×2 quadrants & Final Ank updated.');
    }

    public function blog(): View
    {
        $settings = SiteSetting::allAsMap();
        $posts = BlogPost::query()->orderByDesc('published_at')->get();

        return view('admin.blog', compact('settings', 'posts'));
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
        ]);

        BlogPost::query()->create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.substr((string) time(), -4),
            'category' => $validated['category'],
            'image_path' => '/images/hero-banner.jpg',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'is_published' => true,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Blog article published.');
    }

    public function updateBlog(Request $request, BlogPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'excerpt' => ['required', 'string', 'max:400'],
            'content' => ['required', 'string'],
        ]);

        $post->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'is_published' => $request->boolean('is_published', true),
        ]);

        return back()->with('success', 'Blog article updated.');
    }

    public function deleteBlog(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Blog article deleted.');
    }

    public function storeGuessing(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'market_name' => ['required', 'string', 'max:80'],
            'ank_numbers' => ['required', 'string', 'max:60'],
            'jodi_numbers' => ['nullable', 'string', 'max:120'],
            'patti_numbers' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        FreeGuessing::query()->create([
            'market_name' => strtoupper($validated['market_name']),
            'ank_numbers' => $validated['ank_numbers'],
            'jodi_numbers' => $validated['jodi_numbers'] ?? null,
            'patti_numbers' => $validated['patti_numbers'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 10,
        ]);

        return back()->with('success', 'Free Guessing card added.');
    }

    public function updateGuessing(Request $request, FreeGuessing $guessing): RedirectResponse
    {
        $validated = $request->validate([
            'market_name' => ['required', 'string', 'max:80'],
            'ank_numbers' => ['required', 'string', 'max:60'],
            'jodi_numbers' => ['nullable', 'string', 'max:120'],
            'patti_numbers' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $guessing->update([
            'market_name' => strtoupper($validated['market_name']),
            'ank_numbers' => $validated['ank_numbers'],
            'jodi_numbers' => $validated['jodi_numbers'] ?? null,
            'patti_numbers' => $validated['patti_numbers'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $guessing->sort_order,
        ]);

        return back()->with('success', 'Free Guessing card updated.');
    }

    public function deleteGuessing(FreeGuessing $guessing): RedirectResponse
    {
        $guessing->delete();

        return back()->with('success', 'Free Guessing card deleted.');
    }

    public function updateWeeklyBlocks(Request $request): RedirectResponse
    {
        foreach (['aaj_kya_pass', 'weekly_patti_chart', 'weekly_ank_chart', 'weekly_jodi_chart'] as $key) {
            if ($request->has($key)) {
                SiteSetting::setValue($key, $request->input($key));
            }
        }

        return back()->with('success', 'Result Center weekly charts & Aaj Kya Pass Hua updated.');
    }

    public function sections(): View
    {
        $settings = SiteSetting::allAsMap();
        $sections = WebsiteSection::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.sections', compact('settings', 'sections'));
    }

    public function storeSection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:5000'],
            'theme_color' => ['required', 'in:gold,blue,pink,emerald,black'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $baseKey = Str::slug($validated['name']) ?: 'custom-section';
        $key = $baseKey;
        $counter = 1;
        while (WebsiteSection::query()->where('key', $key)->exists()) {
            $key = $baseKey.'-'.$counter++;
        }

        WebsiteSection::query()->create([
            'key' => $key,
            'name' => $validated['name'],
            'section_type' => 'custom',
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'theme_color' => $validated['theme_color'],
            'is_enabled' => $request->boolean('is_enabled', true),
            'sort_order' => $validated['sort_order'] ?? 20,
        ]);

        return back()->with('success', "Custom section '{$validated['name']}' created and added to website!");
    }

    public function updateSection(Request $request, WebsiteSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:5000'],
            'theme_color' => ['required', 'in:gold,blue,pink,emerald,black'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $section->update([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'theme_color' => $validated['theme_color'],
            'sort_order' => $validated['sort_order'],
            'is_enabled' => $request->boolean('is_enabled'),
        ]);

        return back()->with('success', "Section '{$section->name}' updated!");
    }

    public function toggleSection(WebsiteSection $section): RedirectResponse
    {
        $section->update([
            'is_enabled' => ! $section->is_enabled,
        ]);

        $state = $section->is_enabled ? 'ON (Visible)' : 'OFF (Hidden)';

        return back()->with('success', "Section '{$section->name}' switched {$state}!");
    }

    public function deleteSection(WebsiteSection $section): RedirectResponse
    {
        $name = $section->name;
        $section->delete();

        return back()->with('success', "Section '{$name}' removed from website!");
    }

    public function restoreDefaultSections(): RedirectResponse
    {
        WebsiteSection::seedDefaults();

        return back()->with('success', 'All default website sections restored cleanly.');
    }
}
