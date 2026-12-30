@extends('layouts.portal')

@section('title', ($settings['site_name'] ?? 'West Bengal Bazar') . ' | Live Day & Night Result, Panel & Jodi Chart')

@section('content')
    {{-- Auto-Live Sync Bar --}}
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

    {{-- Primary Featured Market Today's Result Yellow Box --}}
    @if ($primaryMarket)
        @include('partials.live-result-card', ['market' => $primaryMarket])
        @include('partials.tips-card', ['market' => $primaryMarket, 'tip' => $latestTip, 'showAllTipsButton' => true])
    @endif

    {{-- Today Lucky Number (Golden Ank & Final Ank) --}}
    <div class="wb-para-box">
        <h2>★ TODAY LUCKY NUMBER ★</h2>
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

    {{-- LIVE RESULT Section --}}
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

    {{-- WORLD ME SABSE FAST WEST BENGAL BAZAR RESULT + Search & Filter --}}
    <div class="wb-pink-heading">🏆 WORLD ME SABSE FAST WEST BENGAL BAZAR RESULT</div>

    <div class="wb-search-strip">
        <div class="wb-search-form">
            <input type="text" id="homeMarketSearch" class="wb-search-input" placeholder="Search market, Day/Night, or result (e.g. Kalyan, 189)..."
                   oninput="filterMarketsUI(window._activeSession || 'all', this.value)">
            <a href="{{ route('search') }}" class="wb-btn wb-btn-gold" style="padding:8px 12px; font-size:0.78rem;">Deep Search</a>
        </div>
        <div class="wb-filter-pills">
            <button type="button" class="wb-filter-pill active" onclick="setSessionFilter('all', this)">All ({{ $markets->count() }})</button>
            <button type="button" class="wb-filter-pill" onclick="setSessionFilter('morning', this)">🌅 Morning</button>
            <button type="button" class="wb-filter-pill" onclick="setSessionFilter('day', this)">☀️ Day</button>
            <button type="button" class="wb-filter-pill" onclick="setSessionFilter('night', this)">🌙 Night</button>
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
                    <span class="wb-session-tag wb-tag-{{ $m->session_type }}">
                        {{ $m->session_type === 'night' ? '🌙 NIGHT' : ($m->session_type === 'morning' ? '🌅 MORNING' : '☀️ DAY') }}
                    </span>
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

    {{-- Recent West Bengal Bazar Panel Chart Preview (Full Container Width) --}}
    @if ($primaryMarket && $primaryWeeks->isNotEmpty())
        <div class="kc-panel-hero">
            <h2>{{ $primaryMarket->name }} PANEL CHART (LATEST WEEKS)</h2>
        </div>
        @include('partials.panel-table', ['market' => $primaryMarket, 'weeks' => $primaryWeeks])
        <div class="wb-jump-row">
            <a href="{{ route('panel.record', $primaryMarket->slug) }}" class="kc-red-btn">View Full {{ $primaryMarket->name }} Panel Chart</a>
            <a href="{{ route('jodi.record', $primaryMarket->slug) }}" class="wb-btn wb-btn-green">View Full Jodi Chart</a>
        </div>
    @endif

    {{-- Starline & 36 Bazar Tables --}}
    @foreach ($starlineBoards as $boardName => $rows)
        <div class="wb-chart-wrapper" style="margin:16px 0; border-color:#f59e0b;">
            <h3 class="wb-indigo-bar" style="background:linear-gradient(90deg, #b45309, #f59e0b, #b45309); color:#0f172a;">★ {{ $boardName }} RESULT ★</h3>
            <div class="wb-table-scroll">
                <table class="jodi-record-table" style="font-size:0.9rem;">
                    <thead>
                        <tr>
                            <th>Time</th><th>Result</th><th>Time</th><th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows->chunk(2) as $pair)
                            @php $pairArr = $pair->values(); @endphp
                            <tr>
                                <td style="font-size:0.86rem; color:#1e3a8a;">{{ $pairArr[0]->slot_time ?? '' }}</td>
                                <td style="font-size:1rem; color:#9f1239;">{{ $pairArr[0]->result_value ?? '' }}</td>
                                <td style="font-size:0.86rem; color:#1e3a8a;">{{ $pairArr[1]->slot_time ?? '' }}</td>
                                <td style="font-size:1rem; color:#9f1239;">{{ $pairArr[1]->result_value ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    {{-- FREE GUESSING DAILY --}}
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

    {{-- AAJ KYA PASS HUA --}}
    <div class="wb-today-pass">
        <div class="wb-today-pass-head">🏆 AAJ KYA PASS HUA ({{ now()->format('d/m/Y') }})</div>
        <div class="wb-today-pass-body">
            {!! nl2br(e($settings['aaj_kya_pass'] ?? '')) !!}
        </div>
    </div>

    {{-- Weekly Fix Open-Close Tables --}}
    @foreach ($fixBoards as $boardTitle => $rows)
        <div class="wb-chart-wrapper" style="margin:16px 0;">
            <div class="wb-table-scroll">
                <table class="wb-fix-table">
                    <tr class="wb-fix-title">
                        <td colspan="9">{{ $boardTitle }}</td>
                    </tr>
                    @foreach ($rows as $row)
                        <tr>
                            <td rowspan="2" class="wb-fix-day">{{ $row->day_label }}</td>
                            @foreach ($row->pairs as $pair)
                                <td rowspan="2" class="wb-fix-ank">{{ $pair['ank'] ?? '' }}</td>
                                <td class="wb-fix-pana">{{ $pair['pana'] ?? '' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach ($row->pairs as $pair)
                                <td class="wb-fix-jodi">{{ $pair['jodi'] ?? '' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @endforeach

    {{-- 3 Reference Directory Boxes (Jodi Records, Panel Records, Matka Tips) --}}
    @include('partials.directory', ['allMarkets' => $markets])

    <div class="wb-para-box">
        <h2>RESULT UPDATES &mdash; {{ $settings['site_name'] ?? 'WEST BENGAL BAZAR' }}</h2>
        <p>{{ $settings['seo_summary'] ?? '' }}</p>
    </div>
@endsection

@push('scripts')
<script>
    window._activeSession = 'all';
    function setSessionFilter(session, btn) {
        window._activeSession = session;
        document.querySelectorAll('.wb-filter-pill').forEach(p => p.classList.remove('active'));
        if (btn) btn.classList.add('active');
        const q = document.getElementById('homeMarketSearch')?.value || '';
        filterMarketsUI(session, q);
    }
</script>
@endpush
