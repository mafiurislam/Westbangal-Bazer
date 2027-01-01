@extends('layouts.admin')

@section('title', 'West Bengal Bazar Today Result CRUD')
@section('page_title', 'West Bengal Bazar — Today Result Manager')

@section('content')
    {{-- Live Preview Banner --}}
    <div class="adm-card" style="background:linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #064e3b 100%); color:#ffffff; border:2px solid #f59e0b;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
            <div>
                <div style="font-size:0.75rem; font-weight:800; color:#fde047; text-transform:uppercase; letter-spacing:1px;">Live on Website Right Now</div>
                <h2 style="margin:4px 0; color:#ffffff; font-size:1.55rem;">{{ $wbMarket->name }}</h2>
                <div style="font-size:0.86rem; color:#cbd5e1;">
                    Auto Date: <strong style="color:#6ee7b7;">{{ now('Asia/Kolkata')->format('d/m/Y') }}</strong> &bull;
                    Timings: <strong>{{ $wbMarket->open_time }} - {{ $wbMarket->close_time }}</strong> &bull;
                    Final Ank: <strong style="color:#fde047;">{{ $wbMarket->final_ank ?? '-' }}</strong>
                </div>
            </div>
            <div style="text-align:center; background:#ffff00; color:#000000; border:4px double #b22222; border-radius:12px; padding:10px 24px;">
                <div style="font-size:0.72rem; font-weight:900; color:#0000ff; font-style:italic;">TODAY'S RESULT</div>
                <div style="font-size:1.75rem; font-weight:900; letter-spacing:1px;">{{ $wbMarket->formatted_result }}</div>
            </div>
            <div style="display:flex; flex-direction:column; gap:8px;">
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-gold adm-btn-sm">🌐 View Live Homepage ↗</a>
                <form method="POST" action="{{ route('admin.markets.reset', $wbMarket) }}" onsubmit="return confirm('Reset live result to Loading...?')">
                    @csrf
                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" style="width:100%;">↻ Clear to Loading...</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Section 1: Create / Publish Today's Result --}}
    <div class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
        <h2>⚡ Create / Update West Bengal Bazar Today Result</h2>
        <p style="margin:-4px 0 12px; font-size:0.84rem; color:#475569;">
            Enter Open Patti and/or Close Patti and click Publish — Jodi is auto-calculated and immediately updates Today's Result box, Panel Chart, Jodi Chart &amp; Live API.
        </p>

        <form method="POST" action="{{ route('admin.publish-result') }}" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap:12px; align-items:end;">
            @csrf
            <input type="hidden" name="market_id" value="{{ $wbMarket->id }}">

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Result Date</label>
                <input type="date" name="entry_date" value="{{ now('Asia/Kolkata')->toDateString() }}" class="adm-input" required>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">🌙 10:00 PM Result — Open Patti (Left Lion)</label>
                <input type="text" name="open_patti" id="wbPubOpen" value="{{ $wbMarket->open_patti !== '***' ? $wbMarket->open_patti : '' }}" maxlength="3" placeholder="e.g. 189" class="adm-input" oninput="wbPreviewFormula()">
            </div>

            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                    <label style="font-size:0.8rem; font-weight:700;">🌑 12:00 AM Result — Close Patti (Right Lion)</label>
                    <button type="button" onclick="document.getElementById('wbPubClose').value=''; wbPreviewFormula();" style="background:none; border:none; color:#dc2626; font-size:0.72rem; font-weight:800; cursor:pointer; padding:0;">Clear</button>
                </div>
                <input type="text" name="close_patti" id="wbPubClose" value="{{ $wbMarket->close_patti !== '***' ? $wbMarket->close_patti : '' }}" maxlength="3" placeholder="e.g. 130 (blank = 10 PM only)" class="adm-input" oninput="wbPreviewFormula()">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Jodi Override (optional)</label>
                <input type="text" name="jodi_override" maxlength="2" placeholder="Auto" class="adm-input">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">🦁 Lion Roar Side Mode</label>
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
                <select name="color_mode" id="wbPubColor" class="adm-select" onchange="wbPreviewFormula()">
                    <option value="auto">Auto (Red Double/5-Cut)</option>
                    <option value="red">Force Red</option>
                    <option value="black">Force Black</option>
                    <option value="green">Force Green</option>
                </select>
            </div>

            <div>
                <label style="display:flex; align-items:center; gap:6px; font-size:0.82rem; font-weight:700; margin-bottom:6px;">
                    <input type="checkbox" name="is_holiday" value="1" id="wbPubHoliday" onchange="wbPreviewFormula()"> Holiday (***-**-***)
                </label>
                <label style="display:flex; align-items:center; gap:6px; font-size:0.82rem; font-weight:700;">
                    <input type="checkbox" name="mark_live" value="1" checked> Update Today Live Box
                </label>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-emerald" style="width:100%;">💾 Save &amp; Publish Result</button>
            </div>
        </form>

        <div id="wbFormulaPreview" style="margin-top:12px; padding:10px 14px; background:#ffffff; border:1.5px dashed #f59e0b; border-radius:10px; font-size:0.86rem; font-weight:700; color:#334155;">
            Current Live Result: <strong style="color:#9f1239;">{{ $wbMarket->formatted_result }}</strong>
        </div>
    </div>

    {{-- Section 2: Direct Edit Market Result, Status, Final Ank & Timings --}}
    <div class="adm-card" style="border:2px solid #2563eb;">
        <h2>✏️ Edit West Bengal Bazar Direct Result, Final Ank &amp; Schedule</h2>
        <form method="POST" action="{{ route('admin.markets.update', $wbMarket) }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:10px; align-items:end;">
            @csrf
            @method('PUT')
            <input type="hidden" name="session_type" value="night">
            <input type="hidden" name="sort_order" value="{{ $wbMarket->sort_order }}">
            <input type="hidden" name="is_highlighted" value="1">
            <input type="hidden" name="is_featured" value="1">
            <input type="hidden" name="is_active" value="1">

            <div>
                <label style="font-size:0.78rem; font-weight:700;">Market Title</label>
                <input type="text" name="name" value="{{ $wbMarket->name }}" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Open Patti</label>
                <input type="text" name="open_patti" value="{{ $wbMarket->open_patti }}" class="adm-input">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Jodi</label>
                <input type="text" name="jodi" value="{{ $wbMarket->jodi }}" class="adm-input" style="font-weight:800; color:#be185d;">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Close Patti</label>
                <input type="text" name="close_patti" value="{{ $wbMarket->close_patti }}" class="adm-input">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Final Ank</label>
                <input type="text" name="final_ank" value="{{ $wbMarket->final_ank }}" class="adm-input">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Live Status</label>
                <select name="live_status" class="adm-select">
                    @foreach (['declared' => 'Declared', 'open_only' => 'Open Only', 'live' => 'Live', 'loading' => 'Loading...', 'holiday' => 'Holiday'] as $val => $label)
                        <option value="{{ $val }}" {{ $wbMarket->live_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Open Time</label>
                <input type="text" name="open_time" value="{{ $wbMarket->open_time }}" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Close Time</label>
                <input type="text" name="close_time" value="{{ $wbMarket->close_time }}" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Days/Week</label>
                <select name="days_per_week" class="adm-select">
                    @foreach ([5, 6, 7] as $d)
                        <option value="{{ $d }}" {{ $wbMarket->days_per_week === $d ? 'selected' : '' }}>{{ $d }} Days</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Update Result Box</button>
            </div>
        </form>
    </div>

    {{-- Section 3: Historical Entries CRUD (Edit / Update / Delete) --}}
    <div class="adm-card" style="border:2px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
            <h2 style="margin:0;">📅 West Bengal Bazar Result History (Edit &amp; Delete)</h2>
            <a href="{{ route('admin.panel-editor', ['market' => 'west-bengal-bazar']) }}" class="adm-btn adm-btn-emerald adm-btn-sm">Open Full Panel Editor →</a>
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
                    @forelse ($entries as $entry)
                        <tr>
                            <form method="POST" action="{{ route('admin.panel-editor.entry.update') }}">
                                @csrf
                                <input type="hidden" name="panel_week_id" value="{{ $entry->panel_week_id }}">
                                <input type="hidden" name="day_index" value="{{ $entry->day_index }}">
                                <td><strong>{{ optional($entry->entry_date)->format('d M Y') }}</strong></td>
                                <td style="width:88px;"><input type="text" name="open_patti" value="{{ $entry->open_patti }}" class="adm-input" style="padding:6px; text-align:center;"></td>
                                <td style="width:72px;"><input type="text" name="jodi" value="{{ $entry->jodi }}" class="adm-input" style="padding:6px; text-align:center; font-weight:800;"></td>
                                <td style="width:88px;"><input type="text" name="close_patti" value="{{ $entry->close_patti }}" class="adm-input" style="padding:6px; text-align:center;"></td>
                                <td style="width:110px;">
                                    <select name="color_mode" class="adm-select" style="padding:6px;">
                                        @foreach (['auto' => 'Auto', 'red' => 'Red', 'black' => 'Black', 'green' => 'Green'] as $cv => $cl)
                                            <option value="{{ $cv }}" {{ $entry->color_mode === $cv ? 'selected' : '' }}>{{ $cl }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="font-size:0.75rem; white-space:nowrap;">
                                    <label style="display:block;"><input type="checkbox" name="is_holiday" value="1" {{ $entry->is_holiday ? 'checked' : '' }}> Holiday</label>
                                    <label style="display:block;"><input type="checkbox" name="is_live" value="1" {{ $entry->is_live ? 'checked' : '' }}> Live</label>
                                </td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.panel-editor.entry.delete', $entry) }}" style="display:inline;" onsubmit="return confirm('Delete this result entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="color:#64748b;">No entries recorded yet. Publish a result above to create the first entry.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $entries->links() }}
    </div>
@endsection

@push('scripts')
<script>
    function wbCalcAnk(patti) {
        if (!/^\d{3}$/.test(patti)) return null;
        return (parseInt(patti[0]) + parseInt(patti[1]) + parseInt(patti[2])) % 10;
    }

    function wbPreviewFormula() {
        const out = document.getElementById('wbFormulaPreview');
        const isHoliday = document.getElementById('wbPubHoliday').checked;
        if (isHoliday) {
            out.innerHTML = 'Preview: <strong style="color:#dc2626">***-**-*** (Holiday — Red)</strong>';
            return;
        }
        const open = document.getElementById('wbPubOpen').value.trim();
        const close = document.getElementById('wbPubClose').value.trim();
        const openAnk = wbCalcAnk(open);
        if (openAnk === null) {
            out.textContent = 'Preview: Enter a valid 3-digit Open Patti (e.g. 189).';
            return;
        }
        const closeAnk = wbCalcAnk(close);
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
        out.innerHTML = `Preview: <strong style="color:#9f1239">${open}-${jodi}-${close}</strong> &bull; Color: ${badge}`;
    }
</script>
@endpush
