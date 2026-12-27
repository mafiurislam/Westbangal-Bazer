@extends('layouts.admin')

@section('title', 'Result Center, Starline & Fix Tables')
@section('page_title', 'Result Center Widgets, Starline, Weekly Fix Tables & Free Guessing')

@section('content')
    <div class="adm-card">
        <h2>🏆 Aaj Kya Pass Hua &amp; Weekly Charts (Result Center)</h2>
        <form method="POST" action="{{ route('admin.result-widgets.weekly.update') }}" style="display:grid; gap:12px;">
            @csrf
            <div>
                <label style="font-size:0.8rem; font-weight:700;">Aaj Kya Pass Hua (One per line)</label>
                <textarea name="aaj_kya_pass" rows="3" class="adm-textarea">{{ $settings['aaj_kya_pass'] ?? '' }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:12px;">
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Weekly Patti &amp; Panel Chart</label>
                    <textarea name="weekly_patti_chart" rows="6" class="adm-textarea">{{ $settings['weekly_patti_chart'] ?? '' }}</textarea>
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Weekly Open To Close Ank Line</label>
                    <textarea name="weekly_ank_chart" rows="6" class="adm-textarea">{{ $settings['weekly_ank_chart'] ?? '' }}</textarea>
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Weekly Jodi Chart</label>
                    <textarea name="weekly_jodi_chart" rows="6" class="adm-textarea">{{ $settings['weekly_jodi_chart'] ?? '' }}</textarea>
                </div>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-gold">Save Weekly Charts &amp; Passing Block</button>
            </div>
        </form>
    </div>

    {{-- Weekly Fix Open-Close Tables Editor --}}
    @foreach ($fixBoards as $boardTitle => $rows)
        <div class="adm-card">
            <h2>📅 Weekly Fix Table: {{ $boardTitle }}</h2>
            <div style="display:grid; gap:8px;">
                @foreach ($rows as $row)
                    <form method="POST" action="{{ route('admin.result-widgets.fix.update', $row) }}" style="display:grid; grid-template-columns:130px repeat(4, 1fr) 80px; gap:6px; align-items:center; border:1px solid #e2e8f0; padding:8px; border-radius:10px;">
                        @csrf
                        @method('PUT')
                        <strong style="font-size:0.82rem; color:#047857;">{{ $row->day_label }}</strong>
                        @foreach ($row->pairs as $p)
                            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:3px;">
                                <input type="text" name="ank[]" value="{{ $p['ank'] ?? '' }}" placeholder="Ank" class="adm-input" style="padding:4px; text-align:center;">
                                <input type="text" name="pana[]" value="{{ $p['pana'] ?? '' }}" placeholder="Pana" class="adm-input" style="padding:4px; text-align:center;">
                                <input type="text" name="jodi[]" value="{{ $p['jodi'] ?? '' }}" placeholder="Jodi" class="adm-input" style="padding:4px; text-align:center;">
                            </div>
                        @endforeach
                        <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Save</button>
                    </form>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="adm-card">
        <h2>⚡ Starline &amp; 36 Bazar Results</h2>
        <form method="POST" action="{{ route('admin.result-widgets.starline.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:10px; align-items:end; margin-bottom:16px;">
            @csrf
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Board Name</label>
                <input type="text" name="board_name" value="WEST BENGAL STARLINE" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Slot Time</label>
                <input type="text" name="slot_time" placeholder="09:05 PM" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Result Value</label>
                <input type="text" name="result_value" placeholder="148-3" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Order</label>
                <input type="number" name="sort_order" value="15" class="adm-input">
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">+ Add Slot</button>
            </div>
        </form>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr><th>Board</th><th>Time</th><th>Result</th><th>Order</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach ($starlines as $s)
                        <tr>
                            <form method="POST" action="{{ route('admin.result-widgets.starline.update', $s) }}">
                                @csrf
                                @method('PUT')
                                <td><strong>{{ $s->board_name }}</strong></td>
                                <td><input type="text" name="slot_time" value="{{ $s->slot_time }}" class="adm-input"></td>
                                <td><input type="text" name="result_value" value="{{ $s->result_value }}" class="adm-input" style="font-weight:800; color:#9f1239;"></td>
                                <td style="width:80px;"><input type="number" name="sort_order" value="{{ $s->sort_order }}" class="adm-input"></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Save</button>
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

    <div class="adm-card">
        <h2>🎯 Free Guessing Daily Cards</h2>
        <form method="POST" action="{{ route('admin.result-widgets.guessing.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end; margin-bottom:16px;">
            @csrf
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Market Name</label>
                <input type="text" name="market_name" value="WEST BENGAL BAZAR" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Open-Close Ank</label>
                <input type="text" name="ank_numbers" placeholder="1 - 6 - 4 - 8" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Jodi Numbers</label>
                <input type="text" name="jodi_numbers" placeholder="16, 61, 48, 84" class="adm-input">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Patti Numbers</label>
                <input type="text" name="patti_numbers" placeholder="189, 130, 240" class="adm-input">
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-gold" style="width:100%;">+ Add Card</button>
            </div>
        </form>

        <table class="adm-table">
            <thead>
                <tr><th>Market</th><th>Ank</th><th>Jodi</th><th>Patti</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($guessings as $g)
                    <tr>
                        <td><strong>{{ $g->market_name }}</strong></td>
                        <td>{{ $g->ank_numbers }}</td>
                        <td>{{ $g->jodi_numbers }}</td>
                        <td>{{ $g->patti_numbers }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.result-widgets.guessing.delete', $g) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
