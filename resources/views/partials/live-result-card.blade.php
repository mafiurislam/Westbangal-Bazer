<div class="kc-result-box" data-live-card data-market-slug="{{ $market->slug }}">
    <div>
        <span class="kc-today-pill">Today's Result</span>
    </div>
    <h3 class="kc-market-title">{{ $market->name }}</h3>
    <div class="kc-result-val" data-live-number>
        {{ $market->formatted_result }}
    </div>

    <div style="text-align:center; margin: 10px 0 6px;">
        <button type="button" class="kc-red-btn" onclick="refreshLiveMarket('{{ $market->slug }}', this)">
            Refresh
        </button>
    </div>

    <div class="kc-result-meta">
        <span class="wb-time-green">{{ $market->open_time }} - {{ $market->close_time }}</span>
        @if ($market->final_ank !== null && $market->final_ank !== '')
            <span data-live-ank class="kc-final-ank-pill" style="font-size:0.72rem; padding:2px 9px;">Final Ank: {{ $market->final_ank }}</span>
        @endif
        <span data-live-updated style="color:#334155;">
            Updated: {{ optional($market->last_result_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A') }}
        </span>
    </div>
</div>
