@extends('layouts.admin')

@section('title', 'Panel Chart Editor')
@section('page_title', 'Weekly Panel & Jodi Chart Cell Editor (Full CRUD)')

@section('content')
    <div class="adm-card" style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px;">
        <form method="GET" action="{{ route('admin.panel-editor') }}" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <label style="font-weight:700; font-size:0.86rem;">Select Market:</label>
            <select name="market" class="adm-select" style="width:240px;" onchange="this.form.submit()">
                @foreach ($markets as $m)
                    <option value="{{ $m->slug }}" {{ $market && $market->id === $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                @endforeach
            </select>
        </form>

        @if ($market)
            <form method="POST" action="{{ route('admin.panel-editor.week.store') }}" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                @csrf
                <input type="hidden" name="market_id" value="{{ $market->id }}">
                <input type="date" name="week_start" value="{{ now()->startOfWeek()->toDateString() }}" class="adm-input" style="width:165px;" required>
                <button type="submit" class="adm-btn adm-btn-gold">+ Add Week Row</button>
                <a href="{{ route('panel.record', $market->slug) }}" target="_blank" class="adm-btn adm-btn-primary">View Public Chart ↗</a>
            </form>
        @endif
    </div>

    @if ($market && $weeks->count())
        @foreach ($weeks as $week)
            @php $entriesByDay = $week->entries->keyBy('day_index'); @endphp
            <div class="adm-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                    <strong>Week: {{ $week->week_start->format('d/m/Y') }} to {{ $week->week_end->format('d/m/Y') }}</strong>
                    <form method="POST" action="{{ route('admin.panel-editor.week.delete', $week) }}" onsubmit="return confirm('Delete this entire week row?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete Week</button>
                    </form>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(175px, 1fr)); gap:10px;">
                    @foreach ($market->day_headers as $idx => $dayName)
                        @php
                            $dayNum = $idx + 1;
                            $entry = $entriesByDay->get($dayNum);
                        @endphp
                        <div style="border:1.5px solid #cbd5e1; border-radius:10px; padding:10px; background:{{ $entry && $entry->resolved_color === 'red' ? '#fff1f2' : '#f8fafc' }};">
                            <form method="POST" action="{{ route('admin.panel-editor.entry.update') }}">
                                @csrf
                                <input type="hidden" name="panel_week_id" value="{{ $week->id }}">
                                <input type="hidden" name="day_index" value="{{ $dayNum }}">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                    <strong style="font-size:0.82rem; color:#1e3a8a;">{{ $dayName }} ({{ $week->week_start->copy()->addDays($idx)->format('d/m') }})</strong>
                                    @if ($entry && $entry->is_live)
                                        <span style="background:#059669; color:#fff; font-size:0.65rem; padding:1px 6px; border-radius:999px;">LIVE</span>
                                    @endif
                                </div>

                                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:4px; margin-bottom:6px;">
                                    <input type="text" name="open_patti" value="{{ $entry?->open_patti }}" placeholder="Open" class="adm-input" style="padding:5px; text-align:center;">
                                    <input type="text" name="jodi" value="{{ $entry?->jodi }}" placeholder="Jodi" class="adm-input" style="padding:5px; text-align:center; font-weight:800;">
                                    <input type="text" name="close_patti" value="{{ $entry?->close_patti }}" placeholder="Close" class="adm-input" style="padding:5px; text-align:center;">
                                </div>

                                <select name="color_mode" class="adm-select" style="padding:5px; font-size:0.76rem; margin-bottom:6px;">
                                    @foreach (['auto' => 'Auto Color', 'red' => 'Red', 'black' => 'Black', 'green' => 'Green'] as $val => $lbl)
                                        <option value="{{ $val }}" {{ ($entry?->color_mode ?? 'auto') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>

                                <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.72rem; margin-bottom:6px;">
                                    <label><input type="checkbox" name="is_holiday" value="1" {{ $entry?->is_holiday ? 'checked' : '' }}> Holiday</label>
                                    <label><input type="checkbox" name="is_live" value="1" {{ $entry?->is_live ? 'checked' : '' }}> Live</label>
                                </div>

                                <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm" style="width:100%;">Save Day</button>
                            </form>

                            @if ($entry)
                                <form method="POST" action="{{ route('admin.panel-editor.entry.delete', $entry) }}" style="margin-top:5px;" onsubmit="return confirm('Clear/delete this day cell?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" style="width:100%;">Delete Cell</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div style="margin-top:12px;">
            {{ $weeks->links() }}
        </div>
    @endif
@endsection
