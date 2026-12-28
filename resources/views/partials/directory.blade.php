<div class="kc-dir-box">
    <div class="kc-dir-pill">
        <span class="kc-new-badge">NEW</span>
        <span>JODI RECORDS CHARTS</span>
        <span class="kc-new-badge">NEW</span>
    </div>
    <div class="kc-dir-list">
        @foreach ($allMarkets as $m)
            <a href="{{ route('jodi.record', $m->slug) }}" class="kc-link-pill {{ $m->is_highlighted ? 'is-featured' : '' }}">
                <span>{{ $m->name }} Chart</span>
                @if ($m->is_highlighted)
                    <span class="wb-new-tag">LIVE</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<div class="kc-dir-box">
    <div class="kc-dir-pill">
        <span class="kc-new-badge">NEW</span>
        <span>PANEL RECORDS CHARTS</span>
        <span class="kc-new-badge">NEW</span>
    </div>
    <div class="kc-dir-list">
        @foreach ($allMarkets as $m)
            <a href="{{ route('panel.record', $m->slug) }}" class="kc-link-pill {{ $m->is_highlighted ? 'is-featured' : '' }}">
                <span>{{ $m->name }} Panel Chart</span>
                @if ($m->is_highlighted)
                    <span class="wb-new-tag" style="background:#059669;">RECORD</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<div class="kc-dir-box">
    <div class="kc-dir-pill">
        <span class="kc-new-badge">NEW</span>
        <span>MATKA TIPS &amp; PANA CHARTS</span>
        <span class="kc-new-badge">NEW</span>
    </div>
    <div class="kc-dir-list">
        <a href="{{ route('pana.220') }}" class="kc-link-pill is-featured">
            <span>220 Pana Chart</span>
            <span class="wb-new-tag">220</span>
        </a>
        <a href="{{ route('jodi.family') }}" class="kc-link-pill">
            <span>Jodi Family Chart</span>
            <span class="wb-new-tag" style="background:#1e3a8a;">FAMILY</span>
        </a>
        <a href="{{ route('pana.sp') }}" class="kc-link-pill">
            <span>SP Pana Chart</span>
            <span class="wb-new-tag" style="background:#059669;">120 SP</span>
        </a>
        <a href="{{ route('pana.dp') }}" class="kc-link-pill">
            <span>DP Pana Chart</span>
            <span class="wb-new-tag" style="background:#059669;">90 DP</span>
        </a>
        <a href="{{ route('pana.tp') }}" class="kc-link-pill">
            <span>TP Pana Chart</span>
            <span class="wb-new-tag" style="background:#b45309;">TP</span>
        </a>
        <a href="{{ route('final.ank') }}" class="kc-link-pill is-featured">
            <span>Final Ank &amp; Golden Ank</span>
            <span class="wb-new-tag">LIVE</span>
        </a>
        <a href="{{ route('tips.index') }}" class="kc-link-pill">
            <span>All Tips &amp; Tricks (1st / Running Turn)</span>
            <span class="wb-new-tag" style="background:#9f1239;">TIPS</span>
        </a>
    </div>
</div>
