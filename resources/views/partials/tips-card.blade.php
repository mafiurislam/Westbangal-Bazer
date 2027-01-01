@if ($tip)
    <div class="kc-tips-block"
         @if ($market->slug === 'main-bazar') data-main-bazar-tip data-tip-sig="{{ ($tip->tip_date?->toDateString() ?? '').'|'.$tip->super_jodi }}" @endif>
        <div class="kc-result-btn">{{ $market->name }}</div>
        <div class="kc-date-bar">
            @if ($market->slug === 'west-bengal-bazar' && empty($isArchiveList))
                {{ now('Asia/Kolkata')->format('d/m/Y') }}
            @else
                {{ optional($tip->tip_date)->format('d/m/Y') ?? now('Asia/Kolkata')->format('d/m/Y') }}
            @endif
        </div>

        <div class="kc-turns-stack">
            <div class="kc-turn-wrap">
                <div class="kc-turn-head">1st Turn</div>
                <table class="kc-turn-table">
                    <thead>
                        <tr>
                            <th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tip->first_turn_rows as $row)
                            <tr>
                                @for ($c = 0; $c < 6; $c++)
                                    @php
                                        $cell = $row[$c] ?? ['val' => '**', 'color' => 'white'];
                                        $cls = 'kc-cell-' . ($cell['color'] ?? 'white');
                                    @endphp
                                    <td class="{{ $cls }}">{{ $cell['val'] ?? '**' }}</td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="kc-turn-wrap">
                <div class="kc-turn-head">Running Turn</div>
                <table class="kc-turn-table">
                    <thead>
                        <tr>
                            <th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tip->running_turn_rows as $row)
                            <tr>
                                @for ($c = 0; $c < 6; $c++)
                                    @php
                                        $cell = $row[$c] ?? ['val' => '??', 'color' => 'white'];
                                        $cls = 'kc-cell-' . ($cell['color'] ?? 'white');
                                    @endphp
                                    <td class="{{ $cls }}">{{ $cell['val'] ?? '??' }}</td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="kc-super-border">
            <h2 class="kc-kalyan-txt">SUPER JODI</h2>
            <p class="kc-super-nums">{{ $tip->super_jodi }}</p>
            <hr style="border:0; border-top:1px solid rgba(255,255,255,0.75); margin:0;">
            <div class="kc-super-chance">{{ $tip->note_badge ?: 'SUPER CHANCE' }}</div>
        </div>

        @if (! empty($showAllTipsButton))
            <div style="margin-top:10px;">
                <a href="{{ route('tips.index', $market->slug) }}" class="kc-red-btn">View All Tips &amp; Tricks</a>
            </div>
        @endif
    </div>
@endif
