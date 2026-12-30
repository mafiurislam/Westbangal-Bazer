@extends('layouts.portal')

@section('title', $market->name . ' Jodi Chart | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', $market->name . ' JODI CHART')
@section('hero_subtitle', 'Complete ' . $market->name . ' Jodi Chart Record Grid with Red Double/Cut Highlights & Instant Panel Switch.')

@section('content')
    <div class="wb-autolive-bar"
         data-autolive-root
         data-autolive-enabled="{{ ($settings['auto_live_enabled'] ?? '1') === '1' ? '1' : '0' }}"
         data-autolive-interval="{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}">
        <div style="display:flex; align-items:center; gap:8px;">
            <span class="wb-live-dot"></span>
            <span>Live Jodi Sync &bull; Next Auto-Check: <strong data-autolive-countdown style="color:#fde047;">{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}s</strong></span>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" data-autolive-toggle class="wb-btn wb-btn-green" style="padding:5px 12px; font-size:0.76rem;">● Auto-Live: ON</button>
            <a href="{{ route('home') }}" class="wb-btn wb-btn-gold" style="padding:5px 12px; font-size:0.76rem;">🏠 Back to Live Results</a>
        </div>
    </div>

    {{-- Top Today's Result Yellow Box --}}
    @include('partials.live-result-card', ['market' => $market])

    {{-- Daily Guessing / 1st Turn / Running Turn / Super Jodi Block --}}
    @include('partials.tips-card', ['market' => $market, 'tip' => $latestTip, 'showAllTipsButton' => true])

    <div class="kc-panel-hero">
        <h1>{{ $market->name }} JODI CHART</h1>
    </div>

    <div id="chart-top" class="wb-jump-row">
        <a href="#chart-bottom" class="kc-red-btn" onclick="document.getElementById('chart-bottom').scrollIntoView({behavior:'smooth', block:'end'}); return false;">⬇ Go to Bottom</a>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn wb-btn-gold">📊 Switch to Panel Chart</a>
        <a href="{{ route('home') }}" class="wb-jump-btn">🏠 Back to Home</a>
    </div>

    <div class="wb-legend-bar">
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#ff0000;"></span> Red ({{ $stats['red'] }}) = Double / 5-Cut / Holiday</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#000000;"></span> Black ({{ $stats['black'] }}) = Regular Jodi</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#10b981;"></span> Green Ring = Latest Live Result</span>
    </div>

    <div class="kc-record-wrap">
        <table class="kc-jodi-table">
            <thead>
                <tr>
                    @foreach ($market->day_headers as $dayName)
                        <th>{{ $dayName }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($weeks as $week)
                    @php $entriesByDay = $week->entries->keyBy('day_index'); @endphp
                    <tr>
                        @for ($d = 1; $d <= $market->days_per_week; $d++)
                            @php
                                $entry = $entriesByDay->get($d);
                                $color = $entry ? $entry->resolved_color : 'black';
                                $colorClass = $color === 'red' ? 'cell-red' : ($color === 'green' ? 'cell-green' : '');
                                $liveClass = ($entry && $entry->is_live) ? 'cell-live-day' : '';
                                $tooltip = $entry
                                    ? ($entry->entry_date?->format('d M Y') . ' | Patti: ' . ($entry->open_patti ?? '***') . '-' . ($entry->close_patti ?? '***'))
                                    : 'Pending';
                            @endphp
                            <td class="{{ $colorClass }} {{ $liveClass }}" title="{{ $tooltip }}">
                                {{ $entry ? ($entry->jodi ?? '--') : '-' }}
                                @if ($entry && $entry->is_live)
                                    <span class="live-mini-tag">LIVE</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="chart-bottom" class="wb-jump-row">
        <a href="#chart-top" class="kc-red-btn" onclick="document.getElementById('chart-top').scrollIntoView({behavior:'smooth'}); return false;">⬆ Go to Top</a>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn wb-btn-gold">📊 View Panel Chart</a>
        <a href="{{ route('home') }}" class="wb-btn wb-btn-green">🏠 Back to Home</a>
    </div>

    {{-- Bottom Today's Result Yellow Box --}}
    @include('partials.live-result-card', ['market' => $market])

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
