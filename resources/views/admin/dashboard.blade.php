@extends('layouts.admin')

@section('title', 'Dashboard & Full Website Results CRUD')
@section('page_title', 'All-in-One Website & Results Management Dashboard')

@section('content')
    <div class="adm-grid-stats">
        <div class="adm-stat" style="border-color:#3b82f6;">
            <div class="adm-stat-label">Active Markets</div>
            <div class="adm-stat-val" style="color:#1e40af;">{{ $stats['active_markets'] }} / {{ $stats['markets'] }}</div>
        </div>
        <div class="adm-stat" style="border-color:#10b981;">
            <div class="adm-stat-label">Panel Chart Weeks</div>
            <div class="adm-stat-val" style="color:#047857;">{{ number_format($stats['weeks']) }}</div>
        </div>
        <div class="adm-stat" style="border-color:#f59e0b;">
            <div class="adm-stat-label">Total Day Entries</div>
            <div class="adm-stat-val" style="color:#b45309;">{{ number_format($stats['entries']) }}</div>
        </div>
        <div class="adm-stat" style="border-color:#ec4899;">
            <div class="adm-stat-label">Tips &amp; Super Jodi</div>
            <div class="adm-stat-val" style="color:#be185d;">{{ $stats['tips'] }}</div>
        </div>
        <div class="adm-stat" style="border-color:#6366f1;">
            <div class="adm-stat-label">Starline &amp; Fix Rows</div>
            <div class="adm-stat-val" style="color:#4338ca;">{{ $stats['widgets'] }}</div>
        </div>
        <div class="adm-stat" style="border-color:{{ $stats['unread_messages'] > 0 ? '#ef4444' : '#10b981' }};">
            <div class="adm-stat-label">Unread Messages</div>
            <div class="adm-stat-val" style="color:{{ $stats['unread_messages'] > 0 ? '#dc2626' : '#059669' }};">
                {{ $stats['unread_messages'] }}
            </div>
        </div>
    </div>

    {{-- Section Jump Pills inside Main Dashboard --}}
    <div class="adm-card" style="border:2px solid #0f766e; background:linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
            <h2 style="margin:0;">🎛 Manage Every Result System &amp; Feature Directly Below</h2>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                <a href="{{ route('admin.blog') }}" class="adm-btn adm-btn-gold adm-btn-sm">📰 Blog CRUD</a>
                <a href="{{ route('admin.pages') }}" class="adm-btn adm-btn-cyan adm-btn-sm">📄 Pages &amp; Messages</a>
                <a href="{{ route('admin.settings') }}" class="adm-btn adm-btn-primary adm-btn-sm">🎨 Logo, Banner &amp; Users</a>
            </div>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:7px;">
            <a href="#sec-refresh" class="adm-btn adm-btn-cyan adm-btn-sm">⏱ Refresh &amp; Schedule</a>
            <a href="#sec-publish" class="adm-btn adm-btn-gold adm-btn-sm">⚡ Quick Publish</a>
            <a href="#sec-markets" class="adm-btn adm-btn-primary adm-btn-sm">🏛 Markets &amp; Timings ({{ $markets->count() }})</a>
            <a href="#sec-cells" class="adm-btn adm-btn-emerald adm-btn-sm">📅 Panel/Jodi Cells</a>
            <a href="#sec-starline" class="adm-btn adm-btn-indigo adm-btn-sm">⭐ Starline &amp; 36 Bazar ({{ $starlines->count() }})</a>
            <a href="#sec-guessing" class="adm-btn adm-btn-magenta adm-btn-sm">🎯 Free Guessing ({{ $guessings->count() }})</a>
            <a href="#sec-tips" class="adm-btn adm-btn-danger adm-btn-sm">🔥 1st/Running Turn &amp; Super Jodi</a>
            <a href="#sec-fix" class="adm-btn adm-btn-gold adm-btn-sm">📋 Weekly Fix Tables</a>
        </div>
    </div>

    {{-- 1. Live Refresh Interval, Primary Market, Schedule & Lucky Numbers --}}
    <div id="sec-refresh" class="adm-card" style="border:2px solid #0284c7; background:linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">⏱ Live Refresh Engine, Schedule &amp; Lucky Numbers Control</h2>
            <form method="POST" action="{{ route('admin.force-sync-now') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">↻ Force Sync All Live Timestamps Now</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.refresh-config.update') }}" style="display:grid; gap:12px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:10px; align-items:end;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Auto-Live Sync Mode</label>
                    <label style="display:flex; align-items:center; gap:8px; padding:9px 12px; border:1.5px solid #cbd5e1; border-radius:10px; background:#ffffff; font-weight:800; font-size:0.86rem;">
                        <input type="checkbox" name="auto_live_enabled" value="1" {{ ($settings['auto_live_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                        Auto-Refresh ON
                    </label>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Refresh Interval (seconds)</label>
                    <input type="number" name="auto_live_interval" min="5" max="300" value="{{ $settings['auto_live_interval'] ?? 30 }}" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Primary Today's Result Market</label>
                    <select name="primary_market_slug" class="adm-select">
                        @foreach ($markets as $m)
                            <option value="{{ $m->slug }}" {{ ($settings['primary_market_slug'] ?? 'west-bengal-bazar') === $m->slug ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Golden Ank Banner</label>
                    <input type="text" name="golden_ank" value="{{ $settings['golden_ank'] ?? '6 - 7 - 9 - 0' }}" class="adm-input">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Top Scrolling Ticker Notice</label>
                    <input type="text" name="ticker_notice" value="{{ $settings['ticker_notice'] ?? '' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Final Ank Ticker Strip</label>
                    <input type="text" name="final_ank_ticker" value="{{ $settings['final_ank_ticker'] ?? '' }}" class="adm-input">
                </div>
            </div>

            <div>
                <label style="font-size:0.78rem; font-weight:700;">Last Passing Record / Aaj Kya Pass Hua (Live Summary Box)</label>
                <textarea name="aaj_kya_pass" rows="3" class="adm-textarea">{{ $settings['aaj_kya_pass'] ?? '' }}</textarea>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-cyan">💾 Save Refresh Settings &amp; Lucky Numbers</button>
            </div>
        </form>
    </div>

    {{-- 2. Quick Live Result Publisher --}}
    <div id="sec-publish" class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">⚡ Quick Result Publisher (Syncs Today's Result, Panel, Jodi, Passing &amp; API)</h2>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" onclick="filterPublishMarkets('all')">All</button>
                <button type="button" class="adm-btn adm-btn-gold adm-btn-sm" onclick="filterPublishMarkets('day')">☀️ Day / Morning</button>
                <button type="button" class="adm-btn adm-btn-indigo adm-btn-sm" onclick="filterPublishMarkets('night')">🌙 Night</button>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.publish-result') }}" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap:12px; align-items:end;">
            @csrf
            <div>
                <label style="font-size:0.8rem; font-weight:700;">Market</label>
                <select name="market_id" id="pubMarketSelect" class="adm-select" required>
                    @foreach ($markets as $m)
                        <option value="{{ $m->id }}" data-session="{{ $m->session_type }}" {{ $m->slug === 'west-bengal-bazar' ? 'selected' : '' }}>
                            [{{ strtoupper($m->session_type) }}] {{ $m->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Result Date</label>
                <input type="date" name="entry_date" value="{{ now()->toDateString() }}" class="adm-input" required>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Open Patti (3 digits)</label>
                <input type="text" name="open_patti" id="pubOpen" maxlength="3" placeholder="e.g. 189" class="adm-input" oninput="previewMatkaFormula()">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Close Patti (optional)</label>
                <input type="text" name="close_patti" id="pubClose" maxlength="3" placeholder="e.g. 130" class="adm-input" oninput="previewMatkaFormula()">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Jodi Override (optional)</label>
                <input type="text" name="jodi_override" maxlength="2" placeholder="Auto" class="adm-input">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Color Rule</label>
                <select name="color_mode" id="pubColor" class="adm-select" onchange="previewMatkaFormula()">
                    <option value="auto">Auto (Red on Double/5-Cut)</option>
                    <option value="red">Force Red</option>
                    <option value="black">Force Black</option>
                    <option value="green">Force Green Highlight</option>
                </select>
            </div>

            <div>
                <label style="display:flex; align-items:center; gap:6px; font-size:0.82rem; font-weight:700; margin-bottom:6px;">
                    <input type="checkbox" name="is_holiday" value="1" id="pubHoliday" onchange="previewMatkaFormula()"> Holiday (***-**-***)
                </label>
                <label style="display:flex; align-items:center; gap:6px; font-size:0.82rem; font-weight:700;">
                    <input type="checkbox" name="mark_live" value="1" checked> Mark as Latest Live
                </label>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-emerald" style="width:100%;">🚀 Publish &amp; Sync</button>
            </div>
        </form>

        <div id="formulaPreview" style="margin-top:12px; padding:10px 14px; background:#ffffff; border:1.5px dashed #f59e0b; border-radius:10px; font-size:0.86rem; font-weight:700; color:#334155;">
            Preview: Enter Open Patti to compute Ank &amp; Jodi live.
        </div>
    </div>

    {{-- 3. All Markets Live Results, Timings & Full Inline CRUD --}}
    <div id="sec-markets" class="adm-card" style="border:2px solid #2563eb;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">🏛 All Markets Live Results, Timings &amp; Status (Create, Edit, Update, Delete)</h2>
            <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-gold adm-btn-sm">🌐 View Live Portal ↗</a>
        </div>

        <details style="margin-bottom:14px; border:1.5px dashed #2563eb; border-radius:12px; padding:10px; background:#eff6ff;">
            <summary style="cursor:pointer; font-weight:800; color:#1e40af;">➕ Create New Market (Day / Morning / Night)</summary>
            <form method="POST" action="{{ route('admin.markets.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; align-items:end; margin-top:10px;">
                @csrf
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Market Name</label>
                    <input type="text" name="name" placeholder="KOLKATA DAY" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Session</label>
                    <select name="session_type" class="adm-select">
                        <option value="morning">Morning</option>
                        <option value="day" selected>Day</option>
                        <option value="night">Night</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Days/Week</label>
                    <select name="days_per_week" class="adm-select">
                        <option value="5">5 Days</option>
                        <option value="6">6 Days</option>
                        <option value="7">7 Days</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Open Time</label>
                    <input type="text" name="open_time" value="10:00 AM" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Close Time</label>
                    <input type="text" name="close_time" value="12:00 PM" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.75rem; font-weight:700;">Status</label>
                    <select name="live_status" class="adm-select">
                        <option value="declared">declared</option>
                        <option value="open_only">open_only</option>
                        <option value="live">live</option>
                        <option value="loading">loading</option>
                        <option value="holiday">holiday</option>
                    </select>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap; font-size:0.74rem; font-weight:700;">
                    <label><input type="checkbox" name="is_highlighted" value="1"> Highlight</label>
                    <label><input type="checkbox" name="is_featured" value="1"> Live Box</label>
                    <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
                </div>
                <div>
                    <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Create Market</button>
                </div>
            </form>
        </details>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Ord</th>
                        <th>Market &amp; Session</th>
                        <th>Schedule (Open / Close)</th>
                        <th>Open / Jodi / Close</th>
                        <th>Live Status &amp; Ank</th>
                        <th>Flags</th>
                        <th>Save / Del / Chart</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($markets as $m)
                        <tr>
                            <form method="POST" action="{{ route('admin.markets.update', $m) }}">
                                @csrf
                                @method('PUT')
                                <td style="width:55px;"><input type="number" name="sort_order" value="{{ $m->sort_order }}" class="adm-input" style="padding:5px;"></td>
                                <td style="min-width:150px;">
                                    <input type="text" name="name" value="{{ $m->name }}" class="adm-input" style="padding:6px; font-weight:800; margin-bottom:4px;">
                                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:4px;">
                                        <select name="session_type" class="adm-select" style="padding:4px; font-size:0.74rem;">
                                            @foreach (['morning' => 'Morning', 'day' => 'Day', 'night' => 'Night'] as $sVal => $sLbl)
                                                <option value="{{ $sVal }}" {{ $m->session_type === $sVal ? 'selected' : '' }}>{{ $sLbl }}</option>
                                            @endforeach
                                        </select>
                                        <select name="days_per_week" class="adm-select" style="padding:4px; font-size:0.74rem;">
                                            @foreach ([5, 6, 7] as $d)
                                                <option value="{{ $d }}" {{ $m->days_per_week === $d ? 'selected' : '' }}>{{ $d }}d</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </td>
                                <td style="min-width:125px;">
                                    <input type="text" name="open_time" value="{{ $m->open_time }}" class="adm-input" style="padding:5px; margin-bottom:4px; font-size:0.78rem;">
                                    <input type="text" name="close_time" value="{{ $m->close_time }}" class="adm-input" style="padding:5px; font-size:0.78rem;">
                                </td>
                                <td style="min-width:155px;">
                                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:3px;">
                                        <input type="text" name="open_patti" value="{{ $m->open_patti }}" placeholder="Open" class="adm-input" style="padding:5px; text-align:center;">
                                        <input type="text" name="jodi" value="{{ $m->jodi }}" placeholder="Jodi" class="adm-input" style="padding:5px; text-align:center; font-weight:800; color:#9f1239;">
                                        <input type="text" name="close_patti" value="{{ $m->close_patti }}" placeholder="Close" class="adm-input" style="padding:5px; text-align:center;">
                                    </div>
                                    <small style="color:#047857; font-weight:700;">Live: {{ $m->formatted_result }}</small>
                                </td>
                                <td style="min-width:115px;">
                                    <select name="live_status" class="adm-select" style="padding:5px; margin-bottom:4px; font-size:0.76rem;">
                                        @foreach (['declared' => 'Declared', 'open_only' => 'Open Only', 'live' => 'Live', 'loading' => 'Loading...', 'holiday' => 'Holiday'] as $stVal => $stLbl)
                                            <option value="{{ $stVal }}" {{ $m->live_status === $stVal ? 'selected' : '' }}>{{ $stLbl }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="final_ank" value="{{ $m->final_ank }}" placeholder="Final Ank" class="adm-input" style="padding:5px; text-align:center;">
                                </td>
                                <td style="font-size:0.72rem; white-space:nowrap;">
                                    <label style="display:block;"><input type="checkbox" name="is_highlighted" value="1" {{ $m->is_highlighted ? 'checked' : '' }}> Highlight</label>
                                    <label style="display:block;"><input type="checkbox" name="is_featured" value="1" {{ $m->is_featured ? 'checked' : '' }}> Live Box</label>
                                    <label style="display:block;"><input type="checkbox" name="is_active" value="1" {{ $m->is_active ? 'checked' : '' }}> Active</label>
                                </td>
                                <td style="white-space:nowrap;">
                                    <div style="display:flex; gap:4px; margin-bottom:4px;">
                                        <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Update</button>
                            </form>
                                        <form method="POST" action="{{ route('admin.markets.destroy', $m) }}" onsubmit="return confirm('Delete market {{ $m->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                                        </form>
                                    </div>
                                    <div style="display:flex; gap:4px;">
                                        <a href="{{ route('panel.record', $m->slug) }}" target="_blank" class="adm-btn adm-btn-primary adm-btn-sm">Panel</a>
                                        <a href="{{ route('admin.panel-editor', ['market' => $m->slug]) }}" class="adm-btn adm-btn-gold adm-btn-sm">Cells</a>
                                    </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 4. Recent Panel & Jodi Chart Cells CRUD --}}
    <div id="sec-cells" class="adm-card" style="border:2px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">📅 Recent Panel &amp; Jodi Chart Entries (Edit, Update &amp; Delete)</h2>
            <a href="{{ route('admin.panel-editor') }}" class="adm-btn adm-btn-emerald adm-btn-sm">Open Full Historical Panel Editor →</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Market &amp; Date</th>
                        <th>Open</th>
                        <th>Jodi</th>
                        <th>Close</th>
                        <th>Color</th>
                        <th>Flags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEntries as $entry)
                        <tr>
                            <form method="POST" action="{{ route('admin.panel-editor.entry.update') }}">
                                @csrf
                                <input type="hidden" name="panel_week_id" value="{{ $entry->panel_week_id }}">
                                <input type="hidden" name="day_index" value="{{ $entry->day_index }}">
                                <td>
                                    <strong>{{ $entry->market?->name ?? 'Market' }}</strong><br>
                                    <small style="color:#64748b;">{{ optional($entry->entry_date)->format('d M Y') }}</small>
                                </td>
                                <td style="width:85px;"><input type="text" name="open_patti" value="{{ $entry->open_patti }}" class="adm-input" style="padding:6px; text-align:center;"></td>
                                <td style="width:70px;"><input type="text" name="jodi" value="{{ $entry->jodi }}" class="adm-input" style="padding:6px; text-align:center; font-weight:800;"></td>
                                <td style="width:85px;"><input type="text" name="close_patti" value="{{ $entry->close_patti }}" class="adm-input" style="padding:6px; text-align:center;"></td>
                                <td style="width:105px;">
                                    <select name="color_mode" class="adm-select" style="padding:6px;">
                                        @foreach (['auto' => 'Auto', 'red' => 'Red', 'black' => 'Black', 'green' => 'Green'] as $cv => $cl)
                                            <option value="{{ $cv }}" {{ $entry->color_mode === $cv ? 'selected' : '' }}>{{ $cl }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="font-size:0.74rem; white-space:nowrap;">
                                    <label style="display:block;"><input type="checkbox" name="is_holiday" value="1" {{ $entry->is_holiday ? 'checked' : '' }}> Holiday</label>
                                    <label style="display:block;"><input type="checkbox" name="is_live" value="1" {{ $entry->is_live ? 'checked' : '' }}> Live</label>
                                </td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Update</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.panel-editor.entry.delete', $entry) }}" style="display:inline;" onsubmit="return confirm('Delete this day entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="color:#64748b;">No recent entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 5. Starline & 36 Bazar Results Inline CRUD --}}
    <div id="sec-starline" class="adm-card" style="border:2px solid #6366f1;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">⭐ Starline &amp; 36 Bazar Outcomes (Create, Edit, Update, Delete)</h2>
            <a href="{{ route('admin.result-widgets') }}" class="adm-btn adm-btn-indigo adm-btn-sm">Full Widgets &amp; Golden Ank 2×2 →</a>
        </div>

        <form method="POST" action="{{ route('admin.result-widgets.starline.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:8px; align-items:end; margin-bottom:12px;">
            @csrf
            <input type="text" name="board_name" value="WEST BENGAL STARLINE" placeholder="Board Name" class="adm-input" required>
            <input type="text" name="slot_time" placeholder="Time (e.g. 09:05 PM)" class="adm-input" required>
            <input type="text" name="result_value" placeholder="Result (e.g. 148-3)" class="adm-input" required>
            <input type="number" name="sort_order" value="15" placeholder="Order" class="adm-input">
            <button type="submit" class="adm-btn adm-btn-indigo">+ Add Starline Slot</button>
        </form>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead><tr><th>Board</th><th>Time</th><th>Result</th><th>Ord</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($starlines as $s)
                        <tr>
                            <form method="POST" action="{{ route('admin.result-widgets.starline.update', $s) }}">
                                @csrf
                                @method('PUT')
                                <td><input type="text" name="board_name" value="{{ $s->board_name }}" class="adm-input" style="padding:6px;"></td>
                                <td><input type="text" name="slot_time" value="{{ $s->slot_time }}" class="adm-input" style="padding:6px;"></td>
                                <td><input type="text" name="result_value" value="{{ $s->result_value }}" class="adm-input" style="padding:6px; font-weight:800; color:#9f1239;"></td>
                                <td style="width:70px;"><input type="number" name="sort_order" value="{{ $s->sort_order }}" class="adm-input" style="padding:6px;"></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.result-widgets.starline.delete', $s) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                                    </form>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 6. Free Guessing Daily Inline CRUD --}}
    <div id="sec-guessing" class="adm-card" style="border:2px solid #ec4899;">
        <h2>🎯 Free Guessing Daily Cards (Create, Edit, Update, Delete)</h2>
        <form method="POST" action="{{ route('admin.result-widgets.guessing.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:8px; align-items:end; margin-bottom:12px;">
            @csrf
            <input type="text" name="market_name" value="WEST BENGAL BAZAR" placeholder="Market" class="adm-input" required>
            <input type="text" name="ank_numbers" placeholder="Ank (e.g. 1 - 6 - 4 - 8)" class="adm-input" required>
            <input type="text" name="jodi_numbers" placeholder="Jodi (16, 61...)" class="adm-input">
            <input type="text" name="patti_numbers" placeholder="Patti (189, 130...)" class="adm-input">
            <button type="submit" class="adm-btn adm-btn-magenta">+ Add Guessing</button>
        </form>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead><tr><th>Market</th><th>Ank</th><th>Jodi</th><th>Patti</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($guessings as $g)
                        <tr>
                            <form method="POST" action="{{ route('admin.result-widgets.guessing.update', $g) }}">
                                @csrf
                                @method('PUT')
                                <td><input type="text" name="market_name" value="{{ $g->market_name }}" class="adm-input" style="padding:6px;"></td>
                                <td><input type="text" name="ank_numbers" value="{{ $g->ank_numbers }}" class="adm-input" style="padding:6px;"></td>
                                <td><input type="text" name="jodi_numbers" value="{{ $g->jodi_numbers }}" class="adm-input" style="padding:6px;"></td>
                                <td><input type="text" name="patti_numbers" value="{{ $g->patti_numbers }}" class="adm-input" style="padding:6px;"></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.result-widgets.guessing.delete', $g) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                                    </form>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 7. Tips, 1st Turn, Running Turn & Super Jodi Overview --}}
    <div id="sec-tips" class="adm-card" style="border:2px solid #dc2626;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">🔥 Tips &amp; Tricks (1st Turn, Running Turn &amp; Super Jodi)</h2>
            <a href="{{ route('admin.tips') }}" class="adm-btn adm-btn-magenta adm-btn-sm">+ Create / Edit Full 4×6 Turn Matrix →</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead><tr><th>Date</th><th>Market</th><th>Super Jodi</th><th>Badge</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($tips as $tip)
                        <tr>
                            <td><strong>{{ optional($tip->tip_date)->format('d/m/Y') }}</strong></td>
                            <td>{{ $tip->market?->name }}</td>
                            <td style="font-weight:800; color:#b91c1c;">{{ $tip->super_jodi }}</td>
                            <td>{{ $tip->note_badge }}</td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('admin.tips') }}" class="adm-btn adm-btn-primary adm-btn-sm">Edit Matrix</a>
                                <form method="POST" action="{{ route('admin.tips.delete', $tip) }}" style="display:inline;" onsubmit="return confirm('Delete this tip card?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 8. Weekly Fix Tables Quick CRUD --}}
    <div id="sec-fix" class="adm-card" style="border:2px solid #f59e0b;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">📋 Weekly Fix Open-Close Tables (Update &amp; Delete)</h2>
            <a href="{{ route('admin.result-widgets') }}" class="adm-btn adm-btn-gold adm-btn-sm">+ Add New Fix Row / Golden Ank 2×2 →</a>
        </div>
        @foreach ($fixBoards as $boardTitle => $rows)
            <strong style="display:block; margin:10px 0 6px; color:#1e3a8a;">{{ $boardTitle }}</strong>
            <div style="display:grid; gap:6px;">
                @foreach ($rows as $row)
                    <div style="border:1px solid #cbd5e1; padding:8px; border-radius:10px; display:grid; gap:6px;">
                        <form method="POST" action="{{ route('admin.result-widgets.fix.update', $row) }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(120px, 1fr)); gap:6px; align-items:center;">
                            @csrf
                            @method('PUT')
                            <strong style="font-size:0.82rem; color:#047857;">{{ $row->day_label }}</strong>
                            @foreach ($row->pairs as $p)
                                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:3px;">
                                    <input type="text" name="ank[]" value="{{ $p['ank'] ?? '' }}" class="adm-input" style="padding:4px; text-align:center;">
                                    <input type="text" name="pana[]" value="{{ $p['pana'] ?? '' }}" class="adm-input" style="padding:4px; text-align:center;">
                                    <input type="text" name="jodi[]" value="{{ $p['jodi'] ?? '' }}" class="adm-input" style="padding:4px; text-align:center;">
                                </div>
                            @endforeach
                            <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Update</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
    function filterPublishMarkets(mode) {
        const sel = document.getElementById('pubMarketSelect');
        let firstVisible = null;
        Array.from(sel.options).forEach(opt => {
            const s = opt.getAttribute('data-session');
            const show = (mode === 'all') || (mode === 'night' && s === 'night') || (mode === 'day' && (s === 'day' || s === 'morning'));
            opt.hidden = !show;
            if (show && !firstVisible) firstVisible = opt.value;
        });
        if (firstVisible) sel.value = firstVisible;
    }

    function calcAnk(patti) {
        if (!/^\d{3}$/.test(patti)) return null;
        return (parseInt(patti[0]) + parseInt(patti[1]) + parseInt(patti[2])) % 10;
    }

    function previewMatkaFormula() {
        const out = document.getElementById('formulaPreview');
        const isHoliday = document.getElementById('pubHoliday').checked;
        if (isHoliday) {
            out.innerHTML = 'Preview: <strong style="color:#dc2626">***-**-*** (Holiday — Auto Red)</strong>';
            return;
        }
        const open = document.getElementById('pubOpen').value.trim();
        const close = document.getElementById('pubClose').value.trim();
        const openAnk = calcAnk(open);
        if (openAnk === null) {
            out.textContent = 'Preview: Enter a valid 3-digit Open Patti (e.g. 189).';
            return;
        }
        const closeAnk = calcAnk(close);
        if (closeAnk === null) {
            out.innerHTML = `Preview: <strong style="color:#9f1239">${open}-${openAnk}-</strong> (Open declared, Close pending)`;
            return;
        }
        const jodi = `${openAnk}${closeAnk}`;
        const diff = Math.abs(openAnk - closeAnk);
        const isRed = (diff === 0 || diff === 5);
        const mode = document.getElementById('pubColor').value;
        let badge = isRed ? '<span style="color:#dc2626">RED (' + (diff === 0 ? 'Double / Full Red' : '5-Cut / Half Red') + ')</span>' : '<span style="color:#0f172a">BLACK (Standard Jodi)</span>';
        if (mode !== 'auto') badge = `<span style="text-transform:uppercase; font-weight:800;">FORCED ${mode}</span>`;
        out.innerHTML = `Preview: <strong style="color:#9f1239">${open}-${jodi}-${close}</strong> &bull; Auto Color: ${badge}`;
    }
</script>
@endpush
