@extends('layouts.admin')

@section('title', 'Markets Manager')
@section('page_title', 'Day & Night Markets CRUD & Live Overrides')

@section('content')
    <div class="adm-card">
        <h2>+ Add New Market</h2>
        <form method="POST" action="{{ route('admin.markets.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(155px, 1fr)); gap:10px; align-items:end;">
            @csrf
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Market Name</label>
                <input type="text" name="name" placeholder="e.g. KOLKATA DAY" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Slug (optional)</label>
                <input type="text" name="slug" placeholder="kolkata-day" class="adm-input">
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Session</label>
                <select name="session_type" class="adm-select">
                    <option value="morning">🌅 Morning</option>
                    <option value="day" selected>☀️ Day</option>
                    <option value="night">🌙 Night</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Days/Week</label>
                <select name="days_per_week" class="adm-select">
                    <option value="5">5 Days (Mon–Fri)</option>
                    <option value="6">6 Days (Mon–Sat)</option>
                    <option value="7">7 Days (Mon–Sun)</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Open Time</label>
                <input type="text" name="open_time" value="10:00 AM" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Close Time</label>
                <input type="text" name="close_time" value="12:00 PM" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Status</label>
                <select name="live_status" class="adm-select">
                    <option value="declared">Declared</option>
                    <option value="open_only">Open Only</option>
                    <option value="live">Live</option>
                    <option value="loading">Loading</option>
                    <option value="holiday">Holiday</option>
                </select>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Order</label>
                <input type="number" name="sort_order" value="20" class="adm-input">
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap; font-size:0.78rem; font-weight:700;">
                <label><input type="checkbox" name="is_highlighted" value="1"> Highlight</label>
                <label><input type="checkbox" name="is_featured" value="1"> Featured</label>
                <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-gold" style="width:100%;">Create Market</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>Existing Markets ({{ $markets->count() }})</h2>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Name</th>
                        <th>Session / Days</th>
                        <th>Open / Close Time</th>
                        <th>Open / Jodi / Close</th>
                        <th>Status / Ank</th>
                        <th>Flags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($markets as $m)
                        <tr>
                            <form method="POST" action="{{ route('admin.markets.update', $m) }}">
                                @csrf
                                @method('PUT')
                                <td style="width:65px;">
                                    <input type="number" name="sort_order" value="{{ $m->sort_order }}" class="adm-input">
                                </td>
                                <td style="min-width:145px;">
                                    <input type="text" name="name" value="{{ $m->name }}" class="adm-input">
                                    <small style="color:#64748b;">/{{ $m->slug }}</small>
                                </td>
                                <td style="min-width:100px;">
                                    <select name="session_type" class="adm-select" style="margin-bottom:4px;">
                                        @foreach (['morning' => 'Morning', 'day' => 'Day', 'night' => 'Night'] as $sVal => $sLbl)
                                            <option value="{{ $sVal }}" {{ $m->session_type === $sVal ? 'selected' : '' }}>{{ $sLbl }}</option>
                                        @endforeach
                                    </select>
                                    <select name="days_per_week" class="adm-select">
                                        @foreach ([5, 6, 7] as $d)
                                            <option value="{{ $d }}" {{ $m->days_per_week === $d ? 'selected' : '' }}>{{ $d }}d</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="min-width:130px;">
                                    <input type="text" name="open_time" value="{{ $m->open_time }}" class="adm-input" style="margin-bottom:4px;">
                                    <input type="text" name="close_time" value="{{ $m->close_time }}" class="adm-input">
                                </td>
                                <td style="min-width:155px;">
                                    <div style="display:flex; gap:4px;">
                                        <input type="text" name="open_patti" value="{{ $m->open_patti }}" placeholder="Open" class="adm-input">
                                        <input type="text" name="jodi" value="{{ $m->jodi }}" placeholder="Jodi" class="adm-input">
                                        <input type="text" name="close_patti" value="{{ $m->close_patti }}" placeholder="Close" class="adm-input">
                                    </div>
                                </td>
                                <td style="min-width:115px;">
                                    <select name="live_status" class="adm-select" style="margin-bottom:4px;">
                                        @foreach (['declared','open_only','live','loading','holiday'] as $st)
                                            <option value="{{ $st }}" {{ $m->live_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="final_ank" value="{{ $m->final_ank }}" placeholder="Ank" class="adm-input">
                                </td>
                                <td style="font-size:0.75rem; min-width:100px;">
                                    <label style="display:block;"><input type="checkbox" name="is_highlighted" value="1" {{ $m->is_highlighted ? 'checked' : '' }}> Highlight</label>
                                    <label style="display:block;"><input type="checkbox" name="is_featured" value="1" {{ $m->is_featured ? 'checked' : '' }}> Featured</label>
                                    <label style="display:block;"><input type="checkbox" name="is_active" value="1" {{ $m->is_active ? 'checked' : '' }}> Active</label>
                                </td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Save</button>
                            </form>
                                    <form method="POST" action="{{ route('admin.markets.destroy', $m) }}" style="display:inline;" onsubmit="return confirm('Delete market {{ $m->name }} and all its panel data?')">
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
@endsection
