@extends('layouts.admin')

@section('title', 'West Bengal Bazar Management Dashboard')
@section('page_title', 'West Bengal Bazar — Control Dashboard')

@section('content')
    {{-- Top Live Hero Card for West Bengal Bazar --}}
    @if ($wbMarket)
        <div class="adm-card" style="background:linear-gradient(135deg, #061024 0%, #1e1b4b 58%, #064e3b 100%); color:#ffffff; border:2px solid #f59e0b;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
                <div>
                    <div style="font-size:0.74rem; font-weight:800; color:#fde047; text-transform:uppercase; letter-spacing:1px;">Primary Market Control Center</div>
                    <h2 style="margin:4px 0; color:#ffffff; font-size:1.55rem;">{{ $wbMarket->name }}</h2>
                    <div style="font-size:0.86rem; color:#e2e8f0;">
                        Frontend Auto Date: <strong style="color:#6ee7b7;">{{ now('Asia/Kolkata')->format('d/m/Y') }}</strong> &bull;
                        Live Result: <strong style="color:#fde047;">{{ $wbMarket->formatted_result }}</strong> &bull;
                        Super Jodi: <strong style="color:#f9a8d4;">{{ $wbTip?->super_jodi ?? 'Not Set' }}</strong>
                    </div>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('admin.today-result') }}" class="adm-btn adm-btn-gold adm-btn-sm">⚡ WB Today Result</a>
                    <a href="{{ route('admin.tips', ['market' => 'west-bengal-bazar']) }}" class="adm-btn adm-btn-magenta adm-btn-sm">🔥 WB Super Jodi</a>
                    <form method="POST" action="{{ route('admin.force-sync-now') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">↻ Force Sync Now</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Focused West Bengal Bazar Stats --}}
    <div class="adm-grid-stats">
        <div class="adm-stat" style="border-color:#f59e0b;">
            <div class="adm-stat-label">WB Today Result</div>
            <div class="adm-stat-val" style="color:#b45309; font-size:1.35rem;">{{ $wbMarket?->formatted_result ?? 'Loading...' }}</div>
        </div>
        <div class="adm-stat" style="border-color:#ec4899;">
            <div class="adm-stat-label">WB Super Jodi Cards</div>
            <div class="adm-stat-val" style="color:#be185d;">{{ $stats['tips'] }}</div>
        </div>
        <div class="adm-stat" style="border-color:#10b981;">
            <div class="adm-stat-label">WB Panel Weeks</div>
            <div class="adm-stat-val" style="color:#047857;">{{ number_format($stats['weeks']) }}</div>
        </div>
        <div class="adm-stat" style="border-color:#3b82f6;">
            <div class="adm-stat-label">WB Chart Entries</div>
            <div class="adm-stat-val" style="color:#1e40af;">{{ number_format($stats['entries']) }}</div>
        </div>
    </div>

    {{-- Section 1: West Bengal Bazar Today Result (Create, Update, Edit, Delete/Reset) --}}
    @if ($wbMarket)
        <div id="sec-wb-today" class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                <h2 style="margin:0;">⚡ Section 1: West Bengal Bazar Today Result (Create / Update / Edit / Reset)</h2>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <a href="{{ route('admin.today-result') }}" class="adm-btn adm-btn-primary adm-btn-sm">Open Dedicated Today Result Page →</a>
                    <form method="POST" action="{{ route('admin.markets.reset', $wbMarket) }}" onsubmit="return confirm('Reset West Bengal Bazar result to Loading...?')">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Clear Result</button>
                    </form>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.publish-result') }}" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:12px; align-items:end;">
                @csrf
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Market</label>
                    <select name="market_id" id="pubMarketSelect" class="adm-select" required>
                        @foreach ($markets as $m)
                            <option value="{{ $m->id }}" {{ $m->slug === 'west-bengal-bazar' ? 'selected' : '' }}>
                                {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Result Date</label>
                    <input type="date" name="entry_date" value="{{ now('Asia/Kolkata')->toDateString() }}" class="adm-input" required>
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">🌙 10:00 PM Open Patti (Left Lion)</label>
                    <input type="text" name="open_patti" id="pubOpen" value="{{ $wbMarket->open_patti !== '***' ? $wbMarket->open_patti : '' }}" maxlength="3" placeholder="e.g. 189" class="adm-input" oninput="previewMatkaFormula()">
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">🌑 12:00 AM Close Patti (Right Lion)</label>
                    <input type="text" name="close_patti" id="pubClose" value="{{ $wbMarket->close_patti !== '***' ? $wbMarket->close_patti : '' }}" maxlength="3" placeholder="e.g. 130 (optional)" class="adm-input" oninput="previewMatkaFormula()">
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Jodi Override</label>
                    <input type="text" name="jodi_override" maxlength="2" placeholder="Auto" class="adm-input">
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">🦁 Lion Side Mode</label>
                    <select name="wb_lion_mode" class="adm-select">
                        @php $lionMode = $settings['wb_lion_mode'] ?? 'auto'; @endphp
                        <option value="auto" {{ $lionMode === 'auto' ? 'selected' : '' }}>Auto Schedule (10 PM Left Only → 12 AM Both Lions Together)</option>
                        <option value="left" {{ $lionMode === 'left' ? 'selected' : '' }}>Left Only (10:00 PM Single Lion)</option>
                        <option value="right" {{ $lionMode === 'right' ? 'selected' : '' }}>Right Only (12:00 AM Single Lion)</option>
                        <option value="both" {{ in_array($lionMode, ['both', 'alternate'], true) ? 'selected' : '' }}>Both Lions Together (Left + Right)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Color Rule</label>
                    <select name="color_mode" id="pubColor" class="adm-select" onchange="previewMatkaFormula()">
                        <option value="auto">Auto (Double / 5-Cut)</option>
                        <option value="red">Force Red</option>
                        <option value="black">Force Black</option>
                        <option value="green">Force Green</option>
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
                    <button type="submit" class="adm-btn adm-btn-emerald" style="width:100%;">🚀 Save Today Result</button>
                </div>
            </form>

            <div id="formulaPreview" style="margin-top:12px; padding:10px 14px; background:#ffffff; border:1.5px dashed #f59e0b; border-radius:10px; font-size:0.86rem; font-weight:700; color:#334155;">
                Live Result on Website: <strong style="color:#9f1239;">{{ $wbMarket->formatted_result }}</strong> &bull; Enter Open/Close Patti to preview calculation.
            </div>
        </div>
    @endif

    {{-- Section 2: West Bengal Bazar Super Jodi CRUD (Create, Edit, Update, Delete) --}}
    @if ($wbMarket)
        <div id="sec-wb-super-jodi" class="adm-card" style="border:2px solid #ec4899; background:linear-gradient(180deg, #fdf2f8 0%, #ffffff 100%);">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                <h2 style="margin:0;">🔥 Section 2: West Bengal Bazar Super Jodi (Create, Update &amp; Delete)</h2>
                <a href="{{ route('admin.tips', ['market' => 'west-bengal-bazar']) }}" class="adm-btn adm-btn-magenta adm-btn-sm">Manage Full 4×6 Turn Matrix →</a>
            </div>

            @if ($wbTip)
                <div style="border:2px solid #ec4899; border-radius:12px; padding:14px; background:#ffffff; margin-bottom:14px;">
                    <div style="font-size:0.78rem; font-weight:800; color:#be185d; text-transform:uppercase; margin-bottom:8px;">
                        Edit Active West Bengal Bazar Super Jodi
                    </div>
                    <form method="POST" action="{{ route('admin.tips.update', $wbTip) }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="market_id" value="{{ $wbMarket->id }}">
                        <input type="hidden" name="is_active" value="1">
                        <div>
                            <label style="font-size:0.78rem; font-weight:700;">Record Date (Frontend auto-shows {{ now('Asia/Kolkata')->format('d/m/Y') }})</label>
                            <input type="date" name="tip_date" value="{{ optional($wbTip->tip_date)->toDateString() ?? now('Asia/Kolkata')->toDateString() }}" class="adm-input" required>
                        </div>
                        <div>
                            <label style="font-size:0.78rem; font-weight:700;">Super Jodi Numbers</label>
                            <input type="text" name="super_jodi" value="{{ $wbTip->super_jodi }}" placeholder="76-71-26-21-12-17-62-67" class="adm-input" style="font-weight:800; color:#b91c1c;" required>
                        </div>
                        <div>
                            <label style="font-size:0.78rem; font-weight:700;">Bottom Badge</label>
                            <input type="text" name="note_badge" value="{{ $wbTip->note_badge }}" placeholder="SUPER CHANCE" class="adm-input" required>
                        </div>
                        <div style="display:flex; gap:6px;">
                            <button type="submit" class="adm-btn adm-btn-emerald" style="flex:1;">💾 Update Super Jodi</button>
                    </form>
                            <form method="POST" action="{{ route('admin.tips.delete', $wbTip) }}" onsubmit="return confirm('Delete this Super Jodi card?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger">Delete</button>
                            </form>
                        </div>
                </div>
            @endif

            <details {{ $wbTip ? '' : 'open' }} style="border:1.5px dashed #ec4899; border-radius:12px; padding:12px; background:#fff;">
                <summary style="cursor:pointer; font-weight:800; color:#be185d;">➕ Create New West Bengal Bazar Super Jodi Card</summary>
                <form method="POST" action="{{ route('admin.tips.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:10px; align-items:end; margin-top:10px;">
                    @csrf
                    <input type="hidden" name="market_id" value="{{ $wbMarket->id }}">
                    <div>
                        <label style="font-size:0.78rem; font-weight:700;">Date</label>
                        <input type="date" name="tip_date" value="{{ now('Asia/Kolkata')->toDateString() }}" class="adm-input" required>
                    </div>
                    <div>
                        <label style="font-size:0.78rem; font-weight:700;">Super Jodi Numbers</label>
                        <input type="text" name="super_jodi" value="16-61-14-41-69-96-49-94" class="adm-input" required>
                    </div>
                    <div>
                        <label style="font-size:0.78rem; font-weight:700;">Bottom Badge</label>
                        <input type="text" name="note_badge" value="SUPER CHANCE" class="adm-input" required>
                    </div>
                    <div>
                        <button type="submit" class="adm-btn adm-btn-magenta" style="width:100%;">Create Super Jodi</button>
                    </div>
                </form>
            </details>
        </div>
    @endif

    {{-- Section 3: West Bengal Bazar Panel & Jodi Entries CRUD --}}
    <div id="sec-wb-cells" class="adm-card" style="border:2px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">📅 Section 3: West Bengal Bazar Panel &amp; Jodi Entries (Edit, Update &amp; Delete)</h2>
            <a href="{{ route('admin.panel-editor', ['market' => 'west-bengal-bazar']) }}" class="adm-btn adm-btn-emerald adm-btn-sm">Open Full Panel Chart Editor →</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Open</th>
                        <th>Jodi</th>
                        <th>Close</th>
                        <th>Color</th>
                        <th>Flags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($wbEntries as $entry)
                        <tr>
                            <form method="POST" action="{{ route('admin.panel-editor.entry.update') }}">
                                @csrf
                                <input type="hidden" name="panel_week_id" value="{{ $entry->panel_week_id }}">
                                <input type="hidden" name="day_index" value="{{ $entry->day_index }}">
                                <td><strong>{{ optional($entry->entry_date)->format('d M Y') }}</strong></td>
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
                                    <form method="POST" action="{{ route('admin.panel-editor.entry.delete', $entry) }}" style="display:inline;" onsubmit="return confirm('Delete this entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="color:#64748b;">No panel entries yet for West Bengal Bazar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Section 4: Section-by-Section Website On/Off Control --}}
    <div id="sec-visibility" class="adm-card" style="border:2px solid #6366f1; background:linear-gradient(180deg, #eef2ff 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">🎛 Website Sections — Instant ON / OFF Control</h2>
            <a href="{{ route('admin.sections') }}" class="adm-btn adm-btn-indigo adm-btn-sm">+ Create / Edit / Delete All Sections →</a>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:8px;">
            @foreach ($sections as $sec)
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; padding:8px 12px; border:1.5px solid {{ $sec->is_enabled ? '#10b981' : '#cbd5e1' }}; border-radius:10px; background:{{ $sec->is_enabled ? '#f0fdf4' : '#f8fafc' }};">
                    <div style="min-width:0;">
                        <div style="font-size:0.82rem; font-weight:800; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $sec->name }}</div>
                        <div style="font-size:0.7rem; font-weight:700; color:{{ $sec->is_enabled ? '#047857' : '#64748b' }};">
                            {{ $sec->is_enabled ? '● ON (Visible)' : '○ OFF (Hidden)' }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.sections.toggle', $sec) }}">
                        @csrf
                        <button type="submit" class="adm-btn {{ $sec->is_enabled ? 'adm-btn-emerald' : 'adm-btn-danger' }} adm-btn-sm">
                            {{ $sec->is_enabled ? 'ON' : 'OFF' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Section 5: Live Refresh Engine & Lucky Numbers --}}
    <div id="sec-refresh" class="adm-card" style="border:2px solid #0284c7; background:linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">⏱ Live Refresh Engine, Schedule &amp; Lucky Numbers Control</h2>
            <form method="POST" action="{{ route('admin.force-sync-now') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">↻ Force Sync Live Feeds Now</button>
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
                <label style="font-size:0.78rem; font-weight:700;">Aaj Kya Pass Hua Summary</label>
                <textarea name="aaj_kya_pass" rows="3" class="adm-textarea">{{ $settings['aaj_kya_pass'] ?? '' }}</textarea>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-cyan">💾 Save Refresh Settings &amp; Lucky Numbers</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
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
        const mode = document.getElementById('wbPubColor').value;
        let badge = isRed ? '<span style="color:#dc2626">RED (' + (diff === 0 ? 'Double' : '5-Cut') + ')</span>' : '<span style="color:#0f172a">BLACK</span>';
        if (mode !== 'auto') badge = `<span style="text-transform:uppercase; font-weight:800;">FORCED ${mode}</span>`;
        out.innerHTML = `Preview: <strong style="color:#9f1239">${open}-${jodi}-${close}</strong> &bull; Auto Color: ${badge}`;
    }
</script>
@endpush
