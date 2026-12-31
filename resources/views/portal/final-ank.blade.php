@extends('layouts.portal')

@section('title', 'Final Ank & Golden Ank Today | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', 'FINAL ANK & GOLDEN ANK')
@section('hero_subtitle', 'Live Market Final Ank Badges, Golden Ank 2×2 Quadrants & Last Passing Record.')

@section('content')
    <div class="kc-panel-hero">
        <h1>FINAL ANK TODAY &bull; {{ now()->format('d/m/Y') }}</h1>
    </div>

    <div class="kc-result-box">
        <div class="kc-today-pill">Today's Final Ank</div>
        @if (! empty($settings['final_ank_summary']))
            <div style="font-size:1.15rem; font-weight:900; color:#dc2626; margin-bottom:4px;">
                {{ $settings['final_ank_summary'] }}
            </div>
        @endif
        <div class="kc-result-val" style="font-size:clamp(1.1rem, 2.6vw, 1.55rem); color:#9f1239;">
            {{ $settings['final_ank_ticker'] ?? 'WEST BENGAL BAZAR - 4 ★ RAJDHANI NIGHT - 3' }}
        </div>
        <div style="font-size:0.95rem; font-weight:800; color:#047857;">
            GOLDEN ANK: {{ $settings['golden_ank'] ?? '6 - 7 - 9 - 0' }}
        </div>
    </div>

    <div class="wb-pink-heading">📋 LIVE RESULT MENU &amp; FINAL ANK</div>
    @foreach ($allMarkets as $m)
        <div class="kc-result-menu-row" data-market-slug="{{ $m->slug }}">
            <div style="text-align:left; min-width:190px;">
                <div style="font-size:1.1rem; font-weight:900; color:#0000ff; font-style:italic;">{{ $m->name }}</div>
                <div style="font-size:0.78rem; font-weight:700; color:#047857;">{{ $m->open_time }} - {{ $m->close_time }}</div>
            </div>
            <div style="font-size:1.45rem; font-weight:900; color:#000000;" data-live-number>
                {{ $m->formatted_result }}
            </div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; justify-content:center;">
                <span class="kc-final-ank-pill" data-live-ank>Final Ank: {{ $m->final_ank ?? '-' }}</span>
                <button type="button" class="kc-red-btn" style="padding:5px 14px; font-size:0.82rem;" onclick="refreshLiveMarket('{{ $m->slug }}', this)">↻ Refresh</button>
                <a href="{{ route('panel.record', $m->slug) }}" class="wb-btn wb-btn-gold" style="padding:5px 12px; font-size:0.8rem;">Panel</a>
                <a href="{{ route('jodi.record', $m->slug) }}" class="wb-btn wb-btn-green" style="padding:5px 12px; font-size:0.8rem;">Jodi</a>
            </div>
        </div>
    @endforeach

    <div class="wb-pink-heading">🌟 GOLDEN ANK 2×2 CHART</div>
    <div class="wb-quad-grid">
        @foreach ($quadrants as $q)
            <div class="wb-quad-card">
                <table class="wb-quad-table">
                    <tr>
                        <td>{{ $q['top_l'] ?? '' }}</td>
                        <td class="wb-quad-big" rowspan="2">{{ $q['ank'] ?? '' }}</td>
                        <td>{{ $q['top_r'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <td>{{ $q['bot_l'] ?? '' }}</td>
                        <td>{{ $q['bot_r'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="background:#0f172a; color:#fde047; font-size:0.9rem;">
                            WEST BENGAL BAZAR &bull; JODI: {{ $q['jodi'] ?? '' }}
                        </td>
                    </tr>
                </table>
            </div>
        @endforeach
    </div>

    <div class="wb-today-pass">
        <div class="wb-today-pass-head">🏆 LAST PASSING RECORD ({{ now()->format('d/m/Y') }})</div>
        <div class="wb-today-pass-body">
            {!! nl2br(e($settings['aaj_kya_pass'] ?? '')) !!}
            @if (! empty($settings['kc_passing_record']))
                <div style="margin-top:8px; padding-top:8px; border-top:1px dashed #cbd5e1; color:#9f1239; font-weight:800;">
                    {!! nl2br(e($settings['kc_passing_record'])) !!}
                </div>
            @endif
        </div>
    </div>

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
