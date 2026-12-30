@extends('layouts.admin')

@section('title', 'Golden Ank, Final Ank & Guessing')
@section('page_title', 'Golden Ank, Final Ank & Free Guessing (Full CRUD)')

@section('content')
    {{-- Golden Ank 2x2 Quadrants & Final Ank Editor --}}
    <div class="adm-card" style="border:2px solid #f59e0b; background:linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);">
        <h2>⭐ Golden Ank 2×2 Chart &amp; Final Ank Ticker</h2>
        <form method="POST" action="{{ route('admin.result-widgets.golden-ank.update') }}" style="display:grid; gap:12px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Golden Ank Banner Value</label>
                    <input type="text" name="golden_ank" value="{{ $settings['golden_ank'] ?? '6 - 7 - 9 - 0' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Final Ank Ticker Strip</label>
                    <input type="text" name="final_ank_ticker" value="{{ $settings['final_ank_ticker'] ?? '' }}" class="adm-input">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px;">
                @foreach ($quadrants as $i => $q)
                    <div style="border:2px solid #f59e0b; border-radius:12px; padding:10px; background:#ffffff;">
                        <strong style="display:block; margin-bottom:6px; color:#b45309;">Quadrant #{{ $i + 1 }}</strong>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;">
                            <div>
                                <label style="font-size:0.7rem;">Center Ank</label>
                                <input type="text" name="ank[]" value="{{ $q['ank'] ?? '' }}" class="adm-input" style="font-weight:900; text-align:center;">
                            </div>
                            <div>
                                <label style="font-size:0.7rem;">Jodi Pair</label>
                                <input type="text" name="jodi[]" value="{{ $q['jodi'] ?? '' }}" class="adm-input" style="text-align:center;">
                            </div>
                            <input type="text" name="top_l[]" value="{{ $q['top_l'] ?? '' }}" placeholder="Top L" class="adm-input">
                            <input type="text" name="top_r[]" value="{{ $q['top_r'] ?? '' }}" placeholder="Top R" class="adm-input">
                            <input type="text" name="bot_l[]" value="{{ $q['bot_l'] ?? '' }}" placeholder="Bot L" class="adm-input">
                            <input type="text" name="bot_r[]" value="{{ $q['bot_r'] ?? '' }}" placeholder="Bot R" class="adm-input">
                        </div>
                    </div>
                @endforeach
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-gold">Save Golden Ank &amp; Final Ank</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>🏆 Last Passing Record &amp; Weekly Charts</h2>
        <form method="POST" action="{{ route('admin.result-widgets.weekly.update') }}" style="display:grid; gap:12px;">
            @csrf
            <div>
                <label style="font-size:0.8rem; font-weight:700;">Last Passing Record / Aaj Kya Pass Hua (One per line)</label>
                <textarea name="aaj_kya_pass" rows="4" class="adm-textarea">{{ $settings['aaj_kya_pass'] ?? '' }}</textarea>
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
                <button type="submit" class="adm-btn adm-btn-emerald">Save Weekly Charts &amp; Passing Block</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>🎯 Free Guessing Daily Cards (Create, Edit &amp; Delete)</h2>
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
                <button type="submit" class="adm-btn adm-btn-magenta" style="width:100%;">+ Add Card</button>
            </div>
        </form>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr><th>Market</th><th>Ank</th><th>Jodi</th><th>Patti</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach ($guessings as $g)
                        <tr>
                            <form method="POST" action="{{ route('admin.result-widgets.guessing.update', $g) }}">
                                @csrf
                                @method('PUT')
                                <td><input type="text" name="market_name" value="{{ $g->market_name }}" class="adm-input"></td>
                                <td><input type="text" name="ank_numbers" value="{{ $g->ank_numbers }}" class="adm-input"></td>
                                <td><input type="text" name="jodi_numbers" value="{{ $g->jodi_numbers }}" class="adm-input"></td>
                                <td><input type="text" name="patti_numbers" value="{{ $g->patti_numbers }}" class="adm-input"></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.result-widgets.guessing.delete', $g) }}" style="display:inline;">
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
    </div>
@endsection
