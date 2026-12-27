@extends('layouts.portal')

@section('title', $market->name . ' Panel Result Chart | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', $market->name . ' PANEL CHART')
@section('hero_subtitle', 'Complete Historical ' . $market->name . ' Panel Result Chart Records with Live Open-Jodi-Close Sync.')

@section('content')
    <div class="wb-autolive-bar" data-autolive-root>
        <div style="display:flex; align-items:center; gap:8px;">
            <span class="wb-live-dot"></span>
            <span>Live Panel Sync &bull; Next Auto-Check: <strong data-autolive-countdown style="color:#fde047;">30s</strong></span>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" data-autolive-toggle class="wb-btn wb-btn-green" style="padding:5px 12px; font-size:0.76rem;">● Auto-Live: ON</button>
            <a href="{{ route('home') }}" class="wb-btn wb-btn-gold" style="padding:5px 12px; font-size:0.76rem;">🏠 Back to Live Results</a>
        </div>
    </div>

    <div class="wb-pink-heading">{{ $market->name }} PANEL CHART</div>

    <div class="wb-para-box">
        <h2>{{ $market->name }} PANEL RESULT CHART RECORDS</h2>
        <p>
            Complete chronological {{ $market->name }} Panel Chart ({{ $stats['weeks'] }} weeks / {{ $stats['entries'] }} entries).
            Timings: <strong class="wb-time-green">{{ $market->open_time }} - {{ $market->close_time }}</strong>.
            Open Patti sum mod 10 = Open Ank, Close Patti sum mod 10 = Close Ank, combined = Jodi.
        </p>
    </div>

    @include('partials.live-result-card', ['market' => $market])

    <div class="wb-jump-row">
        <a href="#bottom" class="wb-jump-btn">⬇ Go to Bottom</a>
        <a href="{{ route('jodi.record', $market->slug) }}" class="wb-btn wb-btn-green">🔢 Jodi Chart</a>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn {{ !$yearFilter ? 'wb-btn-gold' : 'wb-jump-btn' }}">All Years</a>
        @foreach ($availableYears as $yr)
            <a href="{{ route('panel.record', ['slug' => $market->slug, 'year' => $yr]) }}"
               class="wb-btn {{ $yearFilter === $yr ? 'wb-btn-gold' : 'wb-jump-btn' }}">
                {{ $yr }}
            </a>
        @endforeach
    </div>

    <div class="wb-legend-bar">
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#dc2626;"></span> <strong>Red ({{ $stats['red'] }}):</strong> Doubles (00–99), 5-Cut (05,16,27,38,49...), Holiday (**)</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#0f172a;"></span> <strong>Black ({{ $stats['black'] }}):</strong> Standard Jodi</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#10b981;"></span> <strong>Green:</strong> Latest Live Result &amp; Timings</span>
        <span class="wb-legend-item" style="color:#64748b;">Holidays: {{ $stats['holidays'] }}</span>
    </div>

    @include('partials.panel-table', ['market' => $market, 'weeks' => $weeks])

    <div id="bottom" class="wb-jump-row">
        <a href="#top" class="wb-jump-btn wb-jump-red">⬆ Go to Top</a>
        <a href="{{ route('jodi.record', $market->slug) }}" class="wb-btn wb-btn-green">🔢 View Jodi Chart</a>
        <a href="{{ route('home') }}" class="wb-jump-btn">🏠 Back to Home</a>
    </div>

    <div class="wb-para-box">
        <h2>RESULT UPDATES &mdash; {{ $market->name }}</h2>
        <p>{{ $settings['seo_summary'] ?? '' }}</p>
    </div>

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
