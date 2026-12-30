@extends('layouts.admin')

@section('title', 'Dashboard & Full Website CRUD')
@section('page_title', 'Dashboard Overview & Full Website CRUD Control Center')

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
            <div class="adm-stat-label">Tips &amp; Guessing Cards</div>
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

    {{-- Complete Feature CRUD Hub --}}
    <div class="adm-card" style="border:2px solid #6366f1; background:linear-gradient(180deg, #eef2ff 0%, #ffffff 100%);">
        <h2>🎛 All Website Features CRUD Manager (Create • Edit • Update • Delete)</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(195px, 1fr)); gap:10px;">
            <a href="{{ route('admin.markets') }}" class="adm-btn adm-btn-primary" style="justify-content:flex-start; padding:12px;">🏛 Markets CRUD (Add/Edit/Del)</a>
            <a href="{{ route('admin.panel-editor') }}" class="adm-btn adm-btn-emerald" style="justify-content:flex-start; padding:12px;">📅 Panel &amp; Jodi Cells CRUD</a>
            <a href="{{ route('admin.tips') }}" class="adm-btn adm-btn-magenta" style="justify-content:flex-start; padding:12px;">🎯 1st/Running Turn &amp; Super Jodi</a>
            <a href="{{ route('admin.result-widgets') }}" class="adm-btn adm-btn-indigo" style="justify-content:flex-start; padding:12px;">⭐ Golden Ank, Starline &amp; Fix</a>
            <a href="{{ route('admin.blog') }}" class="adm-btn adm-btn-gold" style="justify-content:flex-start; padding:12px;">📰 Blog Articles CRUD</a>
            <a href="{{ route('admin.pages') }}" class="adm-btn adm-btn-cyan" style="justify-content:flex-start; padding:12px;">📄 Static Pages &amp; Messages</a>
            <a href="{{ route('admin.settings') }}" class="adm-btn adm-btn-primary" style="background:linear-gradient(135deg,#0f172a,#334155); justify-content:flex-start; padding:12px;">🎨 Logo, Banner, SEO &amp; Users</a>
        </div>
    </div>

    {{-- Day & Night Live Result Publisher --}}
    <div class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">⚡ Publish Live Result (Create / Update Today's Result, Panel, Jodi &amp; API)</h2>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" onclick="filterPublishMarkets('all')">All</button>
                <button type="button" class="adm-btn adm-btn-gold adm-btn-sm" onclick="filterPublishMarkets('day')">☀️ Day / Morning</button>
                <button type="button" class="adm-btn adm-btn-indigo adm-btn-sm" onclick="filterPublishMarkets('night')">🌙 Night</button>
            </div>
        </div>
        <p style="font-size:0.84rem; color:#475569; margin-top:0;">
            Enter 3-digit Open Patti and optional 3-digit Close Patti (or override Jodi directly). Ank, Jodi, Red/Black rules, Live Result API, and <strong>Last Passing Record</strong> sync automatically.
        </p>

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

    {{-- Recent Published Results Direct CRUD (Edit, Update & Delete right on Dashboard) --}}
    <div class="adm-card" style="border:2px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">📝 Recent Chart Results — Quick Edit, Update &amp; Delete</h2>
            <a href="{{ route('admin.panel-editor') }}" class="adm-btn adm-btn-emerald adm-btn-sm">Full Panel Cell Editor →</a>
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

    {{-- Live Market Status Board --}}
    <div class="adm-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">🏛 All Day &amp; Night Markets Live Board (Quick Actions)</h2>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('admin.markets') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Create / Edit Markets</a>
                <a href="{{ route('admin.tips') }}" class="adm-btn adm-btn-magenta adm-btn-sm">🎯 Tips &amp; Super Jodi</a>
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-gold adm-btn-sm">🌐 View Live Portal ↗</a>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Session</th>
                        <th>Market</th>
                        <th>Days/Wk</th>
                        <th>Timings</th>
                        <th>Current Result</th>
                        <th>Status</th>
                        <th>Quick CRUD &amp; View</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($markets as $m)
                        <tr>
                            <td>
                                <span style="padding:3px 9px; border-radius:999px; font-size:0.7rem; font-weight:800; background:{{ $m->session_type === 'night' ? '#312e81' : '#fef3c7' }}; color:{{ $m->session_type === 'night' ? '#fff' : '#92400e' }};">
                                    {{ strtoupper($m->session_type) }}
                                </span>
                            </td>
                            <td><strong>{{ $m->name }}</strong></td>
                            <td>{{ $m->days_per_week }} days</td>
                            <td style="color:#059669; font-weight:700;">{{ $m->open_time }} - {{ $m->close_time }}</td>
                            <td style="font-weight:900; color:#9f1239; font-size:1.04rem;">{{ $m->formatted_result }}</td>
                            <td>{{ strtoupper($m->live_status) }}</td>
                            <td style="white-space:nowrap;">
                                <a href="{{ route('panel.record', $m->slug) }}" target="_blank" class="adm-btn adm-btn-primary adm-btn-sm">Panel</a>
                                <a href="{{ route('jodi.record', $m->slug) }}" target="_blank" class="adm-btn adm-btn-emerald adm-btn-sm">Jodi</a>
                                <a href="{{ route('admin.panel-editor', ['market' => $m->slug]) }}" class="adm-btn adm-btn-gold adm-btn-sm">Edit Cells</a>
                                <a href="{{ route('admin.markets') }}" class="adm-btn adm-btn-cyan adm-btn-sm">Edit Market</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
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
