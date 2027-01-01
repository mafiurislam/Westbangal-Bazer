@extends('layouts.admin')

@section('title', 'West Bengal Bazar Super Jodi & Turn Tips CRUD')
@section('page_title', 'West Bengal Bazar — Super Jodi & Turn Manager')

@section('content')
    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px;">
        <a href="{{ route('admin.tips', ['market' => 'west-bengal-bazar']) }}"
           class="adm-btn {{ ($selectedMarket && $selectedMarket->slug === 'west-bengal-bazar') ? 'adm-btn-magenta' : 'adm-btn-gold' }} adm-btn-sm">
            🔥 West Bengal Bazar Super Jodi
        </a>
        <a href="{{ route('admin.tips') }}"
           class="adm-btn {{ !$selectedMarket ? 'adm-btn-primary' : 'adm-btn-cyan' }} adm-btn-sm">
            📋 All Night Markets
        </a>
    </div>

    <div class="adm-card" style="border:2px solid #ec4899; background:linear-gradient(180deg, #fdf2f8 0%, #ffffff 100%);">
        <h2>➕ Add New Super Jodi &amp; Turn Card (4×6 Matrix)</h2>
        <form method="POST" action="{{ route('admin.tips.store') }}" style="display:grid; gap:14px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Market</label>
                    <select name="market_id" class="adm-select" required>
                        @foreach ($markets as $m)
                            <option value="{{ $m->id }}" {{ ($selectedMarket?->slug ?? 'west-bengal-bazar') === $m->slug ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Tip Date</label>
                    <input type="date" name="tip_date" value="{{ now('Asia/Kolkata')->toDateString() }}" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Super Jodi Numbers</label>
                    <input type="text" name="super_jodi" value="93-98-43-48-34-39-84-89" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Bottom Badge</label>
                    <input type="text" name="note_badge" value="SUPER CHANCE" class="adm-input" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:14px;">
                <div style="border:2px dashed #f59e0b; border-radius:12px; padding:12px; background:#fffbeb;">
                    <strong style="display:block; margin-bottom:8px; color:#b45309;">1st Turn (Mon–Sat, 4 Rows)</strong>
                    <div style="overflow-x:auto;">
                        <table class="adm-table" style="font-size:0.75rem;">
                            <thead>
                                <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
                            </thead>
                            <tbody>
                                @for ($r = 0; $r < 4; $r++)
                                    <tr>
                                        @for ($c = 0; $c < 6; $c++)
                                            <td style="padding:3px;">
                                                <input type="text" name="first_rows[{{ $r }}][{{ $c }}]" value="{{ $r === 3 && $c === 5 ? '**' : '' }}" placeholder="--" class="adm-input" style="padding:4px; text-align:center; margin-bottom:2px;">
                                                <select name="first_colors[{{ $r }}][{{ $c }}]" class="adm-select" style="padding:2px; font-size:0.7rem;">
                                                    <option value="white">White</option>
                                                    <option value="yellow">Yellow</option>
                                                    <option value="pink">Pink</option>
                                                    <option value="blue">Blue</option>
                                                </select>
                                            </td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="border:2px dashed #ec4899; border-radius:12px; padding:12px; background:#fdf2f8;">
                    <strong style="display:block; margin-bottom:8px; color:#be185d;">Running Turn (Mon–Sat, 4 Rows)</strong>
                    <div style="overflow-x:auto;">
                        <table class="adm-table" style="font-size:0.75rem;">
                            <thead>
                                <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
                            </thead>
                            <tbody>
                                @for ($r = 0; $r < 4; $r++)
                                    <tr>
                                        @for ($c = 0; $c < 6; $c++)
                                            <td style="padding:3px;">
                                                <input type="text" name="run_rows[{{ $r }}][{{ $c }}]" value="{{ $r === 3 && $c === 5 ? '??' : '' }}" placeholder="--" class="adm-input" style="padding:4px; text-align:center; margin-bottom:2px;">
                                                <select name="run_colors[{{ $r }}][{{ $c }}]" class="adm-select" style="padding:2px; font-size:0.7rem;">
                                                    <option value="white">White</option>
                                                    <option value="yellow">Yellow</option>
                                                    <option value="pink">Pink</option>
                                                    <option value="blue">Blue</option>
                                                </select>
                                            </td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-magenta">🚀 Publish Tips &amp; Tricks Card</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>Existing Tips &amp; Tricks Cards ({{ $tips->total() }})</h2>
        @foreach ($tips as $tip)
            <div style="border:2px solid #cbd5e1; border-radius:14px; padding:14px; margin-bottom:14px; background:#f8fafc;">
                <form method="POST" action="{{ route('admin.tips.update', $tip) }}" style="display:grid; gap:10px;">
                    @csrf
                    @method('PUT')
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:8px; align-items:end;">
                        <div>
                            <label style="font-size:0.75rem; font-weight:700;">Market</label>
                            <select name="market_id" class="adm-select">
                                @foreach ($markets as $m)
                                    <option value="{{ $m->id }}" {{ $tip->market_id === $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.75rem; font-weight:700;">Date</label>
                            <input type="date" name="tip_date" value="{{ optional($tip->tip_date)->toDateString() }}" class="adm-input">
                        </div>
                        <div>
                            <label style="font-size:0.75rem; font-weight:700;">Super Jodi</label>
                            <input type="text" name="super_jodi" value="{{ $tip->super_jodi }}" class="adm-input">
                        </div>
                        <div>
                            <label style="font-size:0.75rem; font-weight:700;">Badge</label>
                            <input type="text" name="note_badge" value="{{ $tip->note_badge }}" class="adm-input">
                        </div>
                        <div style="display:flex; gap:6px; align-items:center;">
                            <label style="font-size:0.78rem; font-weight:700;"><input type="checkbox" name="is_active" value="1" {{ $tip->is_active ? 'checked' : '' }}> Active</label>
                            <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save</button>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:10px;">
                        <div style="overflow-x:auto;">
                            <small style="font-weight:800; color:#b45309;">1st Turn</small>
                            <table class="adm-table" style="font-size:0.72rem;">
                                <tbody>
                                    @foreach ($tip->first_turn_rows as $rIdx => $row)
                                        <tr>
                                            @for ($c = 0; $c < 6; $c++)
                                                @php $cell = $row[$c] ?? ['val' => '**', 'color' => 'white']; @endphp
                                                <td style="padding:2px;">
                                                    <input type="text" name="first_rows[{{ $rIdx }}][{{ $c }}]" value="{{ $cell['val'] ?? '' }}" class="adm-input" style="padding:3px; text-align:center; margin-bottom:2px;">
                                                    <select name="first_colors[{{ $rIdx }}][{{ $c }}]" class="adm-select" style="padding:2px; font-size:0.68rem;">
                                                        @foreach (['white','yellow','pink','blue'] as $clr)
                                                            <option value="{{ $clr }}" {{ ($cell['color'] ?? 'white') === $clr ? 'selected' : '' }}>{{ ucfirst($clr) }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div style="overflow-x:auto;">
                            <small style="font-weight:800; color:#be185d;">Running Turn</small>
                            <table class="adm-table" style="font-size:0.72rem;">
                                <tbody>
                                    @foreach ($tip->running_turn_rows as $rIdx => $row)
                                        <tr>
                                            @for ($c = 0; $c < 6; $c++)
                                                @php $cell = $row[$c] ?? ['val' => '??', 'color' => 'white']; @endphp
                                                <td style="padding:2px;">
                                                    <input type="text" name="run_rows[{{ $rIdx }}][{{ $c }}]" value="{{ $cell['val'] ?? '' }}" class="adm-input" style="padding:3px; text-align:center; margin-bottom:2px;">
                                                    <select name="run_colors[{{ $rIdx }}][{{ $c }}]" class="adm-select" style="padding:2px; font-size:0.68rem;">
                                                        @foreach (['white','yellow','pink','blue'] as $clr)
                                                            <option value="{{ $clr }}" {{ ($cell['color'] ?? 'white') === $clr ? 'selected' : '' }}>{{ ucfirst($clr) }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.tips.delete', $tip) }}" style="margin-top:8px; text-align:right;" onsubmit="return confirm('Delete this Tips & Tricks card?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete Card</button>
                </form>
            </div>
        @endforeach

        {{ $tips->links() }}
    </div>
@endsection
