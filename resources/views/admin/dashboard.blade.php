@extends('layouts.admin')

@section('title', 'Dashboard & Day/Night Result Publisher')
@section('page_title', 'Dashboard Overview & Live Result Publisher')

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

    {{-- Day & Night Live Result Publisher --}}
    <div class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">⚡ Publish Live Result (Syncs Home, Today's Result, Panel, Jodi &amp; API)</h2>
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

    {{-- Live Market Status Board --}}
    <div class="adm-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
            <h2 style="margin:0;">All Day &amp; Night Markets Live Board</h2>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('admin.markets') }}" class="adm-btn adm-btn-primary adm-btn-sm">🏛 Manage Markets</a>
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
                        <th>Quick Actions</th>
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
