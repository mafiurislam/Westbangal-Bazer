<div class="kc-result-box" data-live-card data-market-slug="{{ $market->slug }}">
    <div class="kc-today-pill">
        Today's Result
        @if ($market->slug === 'main-bazar')
            &bull; Live Auto-Sync
        @endif
    </div>
    <h3 class="kc-market-title">{{ $market->name }}</h3>
    <div class="kc-result-val" data-live-number>
        {{ $market->formatted_result }}
    </div>
    <div class="kc-result-meta">
        <span class="wb-time-green">🕒 {{ $market->open_time }} - {{ $market->close_time }}</span>
        @if ($market->live_status === 'holiday')
            <span class="wb-status-chip wb-status-holiday">Holiday</span>
        @elseif ($market->live_status === 'open_only' || $market->live_status === 'live')
            <span class="wb-status-chip wb-status-open"><span class="wb-live-dot"></span> Live / Open Declared</span>
        @elseif ($market->live_status === 'loading')
            <span class="wb-status-chip wb-status-open"><span class="wb-live-dot"></span> Loading...</span>
        @else
            <span class="wb-status-chip wb-status-declared">✓ Result Declared</span>
        @endif
        @if ($market->final_ank !== null && $market->final_ank !== '')
            <span data-live-ank class="kc-final-ank-pill" style="font-size:0.74rem; padding:2px 10px;">Final Ank: {{ $market->final_ank }}</span>
        @endif
        <span data-live-updated style="color:#334155;">
            Updated: {{ optional($market->last_result_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}
        </span>
    </div>

    <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:8px;">
        <button type="button" class="kc-red-btn" onclick="refreshLiveMarket('{{ $market->slug }}', this)">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
            </svg>
            Refresh
        </button>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn wb-btn-gold" style="padding:7px 14px; font-size:0.84rem;">📊 Panel Chart</a>
        <a href="{{ route('jodi.record', $market->slug) }}" class="wb-btn wb-btn-green" style="padding:7px 14px; font-size:0.84rem;">🔢 Jodi Chart</a>
    </div>
</div>
