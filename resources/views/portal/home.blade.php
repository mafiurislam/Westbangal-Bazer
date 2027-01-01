@extends('layouts.portal')

@section('title', ($settings['site_name'] ?? 'West Bengal Bazar') . ' | Live Night Result, Panel & Jodi Chart')

@section('content')
    @foreach ($homeSections as $sec)
        @switch($sec->key)
            @case('hero_banner')
                @break

            @case('autolive_bar')
                <div class="wb-autolive-bar"
                     data-autolive-root
                     data-autolive-enabled="{{ ($settings['auto_live_enabled'] ?? '1') === '1' ? '1' : '0' }}"
                     data-autolive-interval="{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="wb-live-dot"></span>
                        <span>Live Result Sync &bull; Server Time: <strong data-autolive-time style="color:#6ee7b7;">{{ now()->format('d M Y, h:i:s A') }}</strong> &bull; Next Check: <strong data-autolive-countdown style="color:#fde047;">{{ max(5, (int) ($settings['auto_live_interval'] ?? 30)) }}s</strong></span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <button type="button" data-autolive-toggle class="wb-btn wb-btn-green" style="padding:5px 12px; font-size:0.76rem;">● Auto-Live: ON</button>
                        <button type="button" onclick="refreshAllOrReload(this)" class="wb-btn wb-btn-gold" style="padding:5px 12px; font-size:0.76rem;">↻ Refresh Live API</button>
                    </div>
                </div>
                @break

            @case('primary_result_box')
                @if ($primaryMarket)
                    @include('partials.live-result-card', ['market' => $primaryMarket])
                @endif
                @break

            @case('primary_tips_card')
                @if ($primaryMarket)
                    @include('partials.tips-card', ['market' => $primaryMarket, 'tip' => $latestTip, 'showAllTipsButton' => true])
                @endif
                @break

            @case('main_bazar_result_box')
                @if ($mainBazarMarket)
                    @include('partials.live-result-card', ['market' => $mainBazarMarket])
                @endif
                @break

            @case('main_bazar_tips_card')
                @if ($mainBazarMarket)
                    @include('partials.tips-card', ['market' => $mainBazarMarket, 'tip' => $mainBazarTip, 'showAllTipsButton' => true])
                @endif
                @break

            @case('today_lucky_number')
                <div class="wb-para-box">
                    <h2>★ {{ strtoupper($sec->name ?: 'TODAY LUCKY NUMBER') }} ★</h2>
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; margin-top: 10px;">
                        <div style="background:#fff; border:2px solid #f59e0b; border-radius:10px; padding:10px;">
                            <div style="font-size:0.78rem; font-weight:800; color:#b45309; text-transform:uppercase;">Golden Ank</div>
                            <div style="font-size:1.35rem; font-weight:900; color:#9f1239; letter-spacing:2px;">{{ $settings['golden_ank'] ?? '6 - 7 - 9 - 0' }}</div>
                        </div>
                        <div style="background:#fff; border:2px solid #1e3a8a; border-radius:10px; padding:10px; overflow:hidden;">
                            <div style="font-size:0.78rem; font-weight:800; color:#1e3a8a; text-transform:uppercase;">Final Ank</div>
                            <div style="font-size:0.92rem; font-weight:800; color:#047857; margin-top:4px;">{{ $settings['final_ank_ticker'] ?? '' }}</div>
                        </div>
                    </div>
                </div>
                @break

            @case('live_result_board')
                <div class="wb-pink-heading" id="live-board">🔴 LIVE RESULT</div>
                <div class="wb-market-list">
                    @foreach ($liveMarkets as $m)
                        <div class="wb-market-card is-highlighted" data-live-card data-market-slug="{{ $m->slug }}">
                            <div style="display:flex; justify-content:center; align-items:center; gap:6px; margin-bottom:4px;">
                                <span class="wb-live-dot" style="background:#dc2626; box-shadow:0 0 8px #dc2626;"></span>
                                <span class="wb-session-tag wb-tag-{{ $m->session_type }}">{{ strtoupper($m->session_type) }}</span>
                            </div>
                            <div class="wb-market-card-name">{{ $m->name }}</div>
                            <div class="wb-card-result" data-live-number>{{ $m->formatted_result }}</div>
                            <div class="wb-card-time">{{ $m->open_time }} - {{ $m->close_time }}</div>
                            <div style="margin-top:8px; display:flex; justify-content:center; gap:6px; flex-wrap:wrap;">
                                <button type="button" class="wb-refresh-btn" style="padding:4px 10px; font-size:0.74rem;" onclick="refreshLiveMarket('{{ $m->slug }}', this)">↻ Refresh</button>
                                <a href="{{ route('panel.record', $m->slug) }}" class="wb-card-side-btn" style="background:#047857; color:#fff;">Panel</a>
                                <a href="{{ route('jodi.record', $m->slug) }}" class="wb-card-side-btn">Jodi</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                @break

            @case('market_grid')
                <div class="wb-pink-heading">🏆 WORLD ME SABSE FAST WEST BENGAL BAZAR RESULT</div>
                <div class="wb-search-strip">
                    <div class="wb-search-form">
                        <input type="text" id="homeMarketSearch" class="wb-search-input" placeholder="Search night market or result (e.g. West Bengal Bazar, 189)..."
                               oninput="filterMarketsUI('night', this.value)">
                        <a href="{{ route('search') }}" class="wb-btn wb-btn-gold" style="padding:8px 12px; font-size:0.78rem;">Deep Search</a>
                    </div>
                    <div class="wb-filter-pills">
                        <span class="wb-filter-pill active">🌙 Night Markets ({{ $markets->count() }})</span>
                    </div>
                </div>

                <div class="wb-market-list">
                    @foreach ($markets as $m)
                        <div class="wb-market-card {{ $m->is_highlighted ? 'is-highlighted' : '' }}"
                             data-market-slug="{{ $m->slug }}"
                             data-filterable-market
                             data-session="{{ $m->session_type }}"
                             data-search-text="{{ $m->name }} {{ $m->session_type }} {{ $m->formatted_result }} {{ $m->open_time }}">
                            <div style="margin-bottom:4px;">
                                <span class="wb-session-tag wb-tag-night">🌙 NIGHT</span>
                            </div>
                            <div class="wb-market-card-name">{{ $m->name }}</div>
                            <div class="wb-market-flex">
                                <a href="{{ route('jodi.record', $m->slug) }}" class="wb-card-side-btn">Jodi</a>
                                <div>
                                    <div class="wb-card-result" data-live-number>{{ $m->formatted_result }}</div>
                                    <div class="wb-card-time">{{ $m->open_time }} &nbsp;&nbsp; {{ $m->close_time }}</div>
                                </div>
                                <a href="{{ route('panel.record', $m->slug) }}" class="wb-card-side-btn" style="background:#047857; color:#fff;">Panel</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                @break

            @case('primary_panel_chart')
                @if ($primaryMarket && $primaryWeeks->isNotEmpty())
                    <div class="kc-panel-hero">
                        <h2>{{ $primaryMarket->name }} PANEL CHART (LATEST WEEKS)</h2>
                    </div>
                    <div class="kc-black-stage">
                        <div class="wb-jump-row">
                            <a href="{{ route('panel.record', $primaryMarket->slug) }}" class="kc-red-btn">View Full {{ $primaryMarket->name }} Panel Chart</a>
                            <a href="{{ route('jodi.record', $primaryMarket->slug) }}" class="wb-btn wb-btn-green">View Full Jodi Chart</a>
                        </div>
                        @include('partials.panel-table', ['market' => $primaryMarket, 'weeks' => $primaryWeeks])
                    </div>
                @endif
                @break

            @case('main_bazar_panel_chart')
                @if ($mainBazarMarket && $mainBazarWeeks->isNotEmpty())
                    <div class="kc-panel-hero">
                        <h2>{{ $mainBazarMarket->name }} PANEL CHART</h2>
                    </div>
                    <div class="kc-black-stage">
                        <div id="main-bazar-chart-top" class="wb-jump-row" style="margin-bottom:4px;">
                            <a href="#main-bazar-chart-bottom" class="kc-red-btn" onclick="document.getElementById('main-bazar-chart-bottom').scrollIntoView({behavior:'smooth', block:'end'}); return false;">Go to Bottom</a>
                        </div>
                        @include('partials.panel-table', ['market' => $mainBazarMarket, 'weeks' => $mainBazarWeeks])
                        <div id="main-bazar-chart-bottom" class="wb-jump-row" style="margin-top:6px;">
                            <a href="#main-bazar-chart-top" class="kc-red-btn" onclick="document.getElementById('main-bazar-chart-top').scrollIntoView({behavior:'smooth'}); return false;">Go to Top</a>
                            <a href="{{ route('panel.record', $mainBazarMarket->slug) }}" class="wb-btn wb-btn-gold">Full Panel Chart</a>
                            <a href="{{ route('jodi.record', $mainBazarMarket->slug) }}" class="wb-btn wb-btn-green">Jodi Chart</a>
                        </div>
                    </div>
                    @include('partials.live-result-card', ['market' => $mainBazarMarket])
                @endif
                @break

            @case('free_guessing')
                @if ($guessings->isNotEmpty())
                    <div class="wb-guess-wrap">
                        <div class="wb-guess-banner">
                            <div style="font-weight:900; color:#047857;">✔ DATE: ↬ {{ now()->format('d/m/Y') }} ↫</div>
                            <div style="font-size:1.15rem; font-weight:900; color:#1e3a8a;">FREE GUESSING DAILY &bull; OPEN TO CLOSE FIX ANK</div>
                        </div>
                        <div class="wb-guess-grid">
                            @foreach ($guessings as $g)
                                <div class="wb-guess-card">
                                    <div class="wb-guess-card-title">↪ {{ $g->market_name }}</div>
                                    <div class="wb-guess-card-body">
                                        <div style="color:#dc2626; font-size:1rem;">{{ $g->ank_numbers }}</div>
                                        @if ($g->jodi_numbers)
                                            <div>Jodi: {{ $g->jodi_numbers }}</div>
                                        @endif
                                        @if ($g->patti_numbers)
                                            <div style="color:#475569; font-size:0.82rem;">Patti: {{ $g->patti_numbers }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @break

            @case('aaj_kya_pass')
                <div class="wb-today-pass">
                    <div class="wb-today-pass-head">🏆 AAJ KYA PASS HUA ({{ now()->format('d/m/Y') }})</div>
                    <div class="wb-today-pass-body">
                        {!! nl2br(e($settings['aaj_kya_pass'] ?? '')) !!}
                    </div>
                </div>
                @break

            @case('directory_boxes')
                @include('partials.directory', ['allMarkets' => $directoryMarkets ?? $markets])
                @break

            @case('seo_intro_box')
                <div class="wb-para-box">
                    <h2>RESULT UPDATES &mdash; {{ $settings['site_name'] ?? 'WEST BENGAL BAZAR' }}</h2>
                    <p>{{ $settings['seo_summary'] ?? '' }}</p>
                </div>
                @break

            @default
                @php
                    $themeStyles = [
                        'gold' => 'background:linear-gradient(180deg, #fffbeb 0%, #fef3c7 100%); border:3px solid #f59e0b; color:#0f172a;',
                        'blue' => 'background:linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%); border:3px solid #2563eb; color:#0f172a;',
                        'pink' => 'background:linear-gradient(180deg, #fdf2f8 0%, #fce7f3 100%); border:3px solid #ec4899; color:#0f172a;',
                        'emerald' => 'background:linear-gradient(180deg, #ecfdf5 0%, #d1fae5 100%); border:3px solid #10b981; color:#0f172a;',
                        'black' => 'background:#000000; border:3px solid #ffd700; color:#ffffff;',
                    ];
                    $boxStyle = $themeStyles[$sec->theme_color] ?? $themeStyles['gold'];
                @endphp
                <section style="{{ $boxStyle }} border-radius:12px; padding:16px 14px; margin:14px 0; text-align:center;" data-custom-section="{{ $sec->key }}">
                    <h2 style="margin:0 0 6px; font-size:1.35rem; font-weight:900; text-transform:uppercase;">{{ $sec->name }}</h2>
                    @if ($sec->subtitle)
                        <div style="font-size:0.9rem; font-weight:800; opacity:0.85; margin-bottom:8px;">{{ $sec->subtitle }}</div>
                    @endif
                    @if ($sec->content)
                        <div style="font-size:0.95rem; font-weight:700; line-height:1.55;">
                            {!! nl2br(e($sec->content)) !!}
                        </div>
                    @endif
                </section>
        @endswitch
    @endforeach
@endsection
