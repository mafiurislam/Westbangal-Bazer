@extends('layouts.portal')

@section('title', $market->name . ' Panel Chart | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', $market->name . ' PANEL CHART')
@section('hero_subtitle', 'Complete Historical ' . $market->name . ' Panel Result Chart Records with Live Open-Jodi-Close Sync.')

@section('content')
    <div class="wb-autolive-bar"
         data-autolive-root
         data-autolive-enabled="{{ ($settings['auto_live_enabled'] ?? '1') === '1' ? '1' : '0' }}"
         data-autolive-interval="{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}">
        <div style="display:flex; align-items:center; gap:8px;">
            <span class="wb-live-dot"></span>
            <span>Live Panel Sync &bull; Next Auto-Check: <strong data-autolive-countdown style="color:#fde047;">{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}s</strong></span>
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

    {{-- Gradient Panel Chart Header --}}
    <div class="kc-panel-hero">
        <h1>{{ $market->name }} PANEL CHART</h1>
    </div>

    <div class="kc-black-stage">
        <div id="chart-top" class="wb-jump-row">
            <a href="#chart-bottom" class="kc-red-btn" onclick="document.getElementById('chart-bottom').scrollIntoView({behavior:'smooth', block:'end'}); return false;">Go to Bottom</a>
            <a href="{{ route('jodi.record', $market->slug) }}" class="wb-btn wb-btn-green">Jodi Chart</a>
            <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn {{ !$yearFilter ? 'wb-btn-gold' : 'wb-jump-btn' }}">All Years ({{ $stats['weeks'] }}w)</a>
            @foreach ($availableYears as $yr)
                <a href="{{ route('panel.record', ['slug' => $market->slug, 'year' => $yr]) }}"
                   class="wb-btn {{ $yearFilter === $yr ? 'wb-btn-gold' : 'wb-jump-btn' }}">
                    {{ $yr }}
                </a>
            @endforeach
        </div>

        <div class="wb-legend-bar" style="color:#e2e8f0; background:#111827; border-color:#334155;">
            <span class="wb-legend-item"><span class="wb-swatch" style="background:#ff0000;"></span> <strong>Red ({{ $stats['red'] }}):</strong> Doubles, 5-Cut, Holiday (**)</span>
            <span class="wb-legend-item"><span class="wb-swatch" style="background:#000000; border:1px solid #fff;"></span> <strong>Black ({{ $stats['black'] }}):</strong> Standard Jodi</span>
            <span class="wb-legend-item" style="color:#cbd5e1;">Timings: {{ $market->open_time }} - {{ $market->close_time }}</span>
        </div>

        {{-- Centered Framed White Panel Chart Table --}}
        @include('partials.panel-table', ['market' => $market, 'weeks' => $weeks])

        <div id="chart-bottom" class="wb-jump-row">
            <a href="#chart-top" class="kc-red-btn" onclick="document.getElementById('chart-top').scrollIntoView({behavior:'smooth'}); return false;">Go to Top</a>
            <a href="{{ route('jodi.record', $market->slug) }}" class="wb-btn wb-btn-green">View Jodi Chart</a>
            <a href="{{ route('tips.index', $market->slug) }}" class="wb-btn wb-btn-gold">Tips &amp; Tricks</a>
            <a href="{{ route('home') }}" class="wb-jump-btn">Home</a>
        </div>
    </div>

    {{-- Bottom Today's Result Yellow Box --}}
    @include('partials.live-result-card', ['market' => $market])

    {{-- 3 Navigation / Directory Boxes (Jodi Records, Panel Records, Matka Tips) --}}
    @include('partials.directory', ['allMarkets' => $allMarkets])

    <div class="wb-para-box">
        <h2>{{ $market->name }} PANEL RESULT CHART UPDATES</h2>
        <p>{{ $settings['seo_summary'] ?? '' }}</p>
    </div>
@endsection
