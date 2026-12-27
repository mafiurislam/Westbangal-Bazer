<div class="wb-dir-card">
    <div class="wb-dir-pill">🔢 WEST BENGAL JODI CHART</div>
    <div class="wb-dir-grid">
        @foreach ($allMarkets as $m)
            <a href="{{ route('jodi.record', $m->slug) }}" class="wb-dir-link">
                <span>{{ $m->name }} Chart</span>
                @if ($m->is_highlighted)
                    <span class="wb-new-tag">LIVE</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<div class="wb-dir-card">
    <div class="wb-dir-pill">📊 WEST BENGAL PANEL CHART</div>
    <div class="wb-dir-grid">
        @foreach ($allMarkets as $m)
            <a href="{{ route('panel.record', $m->slug) }}" class="wb-dir-link">
                <span>{{ $m->name }} Panel Chart</span>
                @if ($m->is_highlighted)
                    <span class="wb-new-tag" style="background:#059669;">RECORD</span>
                @endif
            </a>
        @endforeach
    </div>
</div>
