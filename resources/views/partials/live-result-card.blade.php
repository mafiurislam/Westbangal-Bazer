<div class="kc-result-box" data-live-card data-market-slug="{{ $market->slug }}">
    <div>
        <span class="kc-today-pill">Today's Result</span>
    </div>
    <h3 class="kc-market-title">{{ $market->name }}</h3>

    @if ($market->slug === 'west-bengal-bazar')
        @php
            $isHoliday = $market->live_status === 'holiday';
            $isLoading = $market->live_status === 'loading' || empty($market->open_patti);
            $openPatti = $isHoliday ? '***' : ($isLoading ? '...' : $market->open_patti);
            $openAnk = $isHoliday
                ? '*'
                : ($isLoading ? '-' : (\App\Services\MatkaResultService::calculateAnk($market->open_patti) ?? (strlen((string) $market->jodi) >= 1 ? substr((string) $market->jodi, 0, 1) : '-')));
            $hasClose = ! $isHoliday && ! empty($market->close_patti) && $market->close_patti !== '***';
            $closePatti = $isHoliday ? '***' : ($hasClose ? $market->close_patti : 'WAIT');
            $closeAnk = $isHoliday
                ? '*'
                : ($hasClose
                    ? (\App\Services\MatkaResultService::calculateAnk($market->close_patti) ?? (strlen((string) $market->jodi) >= 2 ? substr((string) $market->jodi, 1, 1) : '-'))
                    : '?');

            $lionMode = $settings['wb_lion_mode'] ?? \App\Models\SiteSetting::getValue('wb_lion_mode', 'auto');
            $istHour = (int) now('Asia/Kolkata')->format('G');
            $initialPhase = match ($lionMode) {
                'left' => 'left',
                'right' => 'right',
                'alternate' => 'left',
                default => ($market->live_status === 'open_only' || $istHour >= 22 || ! $hasClose) ? 'left' : 'right',
            };

            $waveItems = [
                ['patti' => $openPatti, 'ank' => $openAnk],
                ['patti' => $hasClose ? $closePatti : $openPatti, 'ank' => $hasClose ? $closeAnk : $openAnk],
                ['patti' => $openPatti, 'ank' => $openAnk],
                ['patti' => $hasClose ? $closePatti : $openPatti, 'ank' => $hasClose ? $closeAnk : $openAnk],
            ];
        @endphp

        <div class="wb-fatafat-shell">
            {{-- 1. Top Animated LIVE Sine-Wave Ticker Strip (wbfatafat.online style) --}}
            <div class="wb-wave-strip">
                <div class="wb-live-orb-badge">
                    <span class="wb-live-orb-circle"></span>
                    <span>LIVE</span>
                </div>
                <div class="wb-wave-viewport">
                    <div class="wb-wave-track">
                        @for ($dup = 0; $dup < 2; $dup++)
                            <div class="wb-wave-group">
                                @foreach ($waveItems as $idx => $wItem)
                                    <span class="wb-wave-current-item" style="--i:{{ $idx }};">
                                        <span class="wb-wave-row-1">{{ $wItem['patti'] }}</span>
                                        <span class="wb-wave-row-2">{{ $wItem['ank'] }}</span>
                                    </span>
                                    <span class="wb-wave-sep" style="--i:{{ $idx }};">&bull;</span>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- 2. Underlined Daily Date + Interactive 10 PM / 12 AM Switch --}}
            <div class="wb-date-band">
                <div class="wb-roar-date-line">
                    ({{ strtoupper(now('Asia/Kolkata')->format('l, d F Y')) }})
                </div>
                <div class="wb-roar-phase-pills">
                    <button type="button" class="wb-phase-btn {{ $initialPhase === 'left' ? 'active' : '' }}" data-phase-btn="left">
                        🦁 10:00 PM (Left Roar)
                    </button>
                    <button type="button" class="wb-phase-btn {{ $initialPhase === 'right' ? 'active' : '' }}" data-phase-btn="right">
                        🦁 12:00 AM (Right Roar)
                    </button>
                </div>
            </div>

            {{-- 3. Large Desktop + Mobile Responsive Dual-Side Lion Roar Stage --}}
            <div class="wb-roar-stage {{ $initialPhase === 'right' ? 'is-right-phase' : '' }}"
                 data-wb-roar-stage
                 data-lion-mode="{{ $lionMode }}"
                 data-has-close="{{ $hasClose ? '1' : '0' }}"
                 data-is-open-only="{{ $market->live_status === 'open_only' ? '1' : '0' }}"
                 data-initial-phase="{{ $initialPhase }}"
                 data-open-patti="{{ $openPatti }}"
                 data-open-ank="{{ $openAnk }}"
                 data-close-patti="{{ $closePatti }}"
                 data-close-ank="{{ $closeAnk }}"
                 title="Tap to replay lion roar">
                <div class="wb-roar-swipe-overlay" aria-hidden="true"></div>
                <div class="wb-roar-time-tag" data-roar-label>
                    {{ $initialPhase === 'right' ? '12:00 AM RIGHT ROAR RESULT' : '10:00 PM LEFT ROAR RESULT' }}
                </div>
                <div class="wb-roar-layout">
                    <div class="wb-lion-wrap">
                        <video class="wb-lion-video" data-lion-video autoplay muted playsinline preload="auto" aria-label="Roaring Lion">
                            <source src="{{ asset('images/lion-roar.webm') }}" type="video/webm">
                        </video>
                    </div>

                    <div class="wb-roar-waves" aria-hidden="true">
                        <span class="wb-roar-ring r1"></span>
                        <span class="wb-roar-ring r2"></span>
                        <span class="wb-roar-ring r3"></span>
                    </div>

                    <svg class="wb-roar-arcs" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                        <path d="M6 12 Q16 22 6 32" stroke="#2563eb" stroke-width="3.5" stroke-linecap="round" />
                        <path d="M16 7 Q29 22 16 37" stroke="#f59e0b" stroke-width="3" stroke-linecap="round" />
                        <path d="M26 3 Q41 22 26 41" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" />
                    </svg>

                    <div class="wb-roar-numbers">
                        <span class="wb-hero-patti" data-roar-patti>{{ $initialPhase === 'right' ? $closePatti : $openPatti }}</span>
                        <span class="wb-hero-single" data-roar-single>{{ $initialPhase === 'right' ? $closeAnk : $openAnk }}</span>
                    </div>
                </div>
            </div>

            {{-- 4. 10:00 PM (Left) & 12:00 AM (Right) Result Strip --}}
            <table class="wb-slot-matrix">
                <thead>
                    <tr>
                        <th data-slot-cell="left-head" class="{{ $initialPhase === 'left' ? 'wb-slot-active' : '' }}">10:00 PM (Left)</th>
                        <th data-slot-cell="right-head" class="{{ $initialPhase === 'right' ? 'wb-slot-active' : '' }}">12:00 AM (Right)</th>
                        <th>Full Result</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-slot-cell="left-patti" style="color:#dc2626;">{{ $openPatti }}</td>
                        <td data-slot-cell="right-patti" style="color:#1e40af;">{{ $closePatti }}</td>
                        <td data-live-number style="font-size:15px; color:#0f172a;">{{ $market->formatted_result }}</td>
                    </tr>
                    <tr>
                        <td data-slot-cell="left-ank" style="font-size:16px;">{{ $openAnk }}</td>
                        <td data-slot-cell="right-ank" style="font-size:16px;">{{ $closeAnk }}</td>
                        <td style="font-size:14px; color:#be185d;">Jodi: {{ $market->jodi ?? '--' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="kc-result-val" data-live-number>
            {{ $market->formatted_result }}
        </div>
    @endif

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

@if ($market->slug === 'west-bengal-bazar')
    @once
        @push('scripts')
            <script>
                (function initWestBengalLionRoarStages() {
                    function getIstHour() {
                        try {
                            const h = new Intl.DateTimeFormat('en-GB', {
                                timeZone: 'Asia/Kolkata',
                                hour: '2-digit',
                                hour12: false
                            }).format(new Date());
                            return parseInt(h, 10);
                        } catch (e) {
                            return new Date().getHours();
                        }
                    }

                    document.querySelectorAll('[data-wb-roar-stage]').forEach(stage => {
                        const lionVideo = stage.querySelector('[data-lion-video]');
                        const pattiEl = stage.querySelector('[data-roar-patti]');
                        const singleEl = stage.querySelector('[data-roar-single]');
                        const labelEl = stage.querySelector('[data-roar-label]');
                        const card = stage.closest('[data-live-card]');
                        const leftBtn = card ? card.querySelector('[data-phase-btn="left"]') : null;
                        const rightBtn = card ? card.querySelector('[data-phase-btn="right"]') : null;
                        const leftHead = card ? card.querySelector('[data-slot-cell="left-head"]') : null;
                        const rightHead = card ? card.querySelector('[data-slot-cell="right-head"]') : null;
                        if (!lionVideo || !pattiEl || !singleEl) return;

                        const lionMode = stage.getAttribute('data-lion-mode') || 'auto';
                        const hasClose = stage.getAttribute('data-has-close') === '1';
                        const isOpenOnly = stage.getAttribute('data-is-open-only') === '1';
                        let manualOverride = null;
                        let phase = stage.getAttribute('data-initial-phase') === 'right' ? 'right' : 'left';
                        let roarTriggered = false;
                        let fallbackTimer = null;
                        let swipeTimer = null;
                        let resetTimer = null;
                        let cleanupTimer = null;

                        const resolveAutoPhase = (currentPhase) => {
                            if (manualOverride) return manualOverride;
                            if (lionMode === 'left') return 'left';
                            if (lionMode === 'right') return 'right';
                            if (lionMode === 'alternate') return currentPhase === 'left' ? 'right' : 'left';
                            // Auto by IST time & open/close declaration:
                            // 10:00 PM (22:00-23:59) or when only 10 PM Open is declared => Left continuous
                            // 12:00 AM (00:00+) when Close is declared => Right continuous
                            const istHour = getIstHour();
                            if (isOpenOnly || !hasClose || istHour >= 22) {
                                return 'left';
                            }
                            return 'right';
                        };

                        const applyPhaseContent = () => {
                            const isRight = phase === 'right';
                            stage.classList.toggle('is-right-phase', isRight);
                            pattiEl.textContent = stage.getAttribute(isRight ? 'data-close-patti' : 'data-open-patti') || '...';
                            singleEl.textContent = stage.getAttribute(isRight ? 'data-close-ank' : 'data-open-ank') || '-';
                            if (labelEl) {
                                labelEl.textContent = isRight ? '12:00 AM RIGHT ROAR RESULT' : '10:00 PM LEFT ROAR RESULT';
                            }
                            if (leftBtn) leftBtn.classList.toggle('active', !isRight);
                            if (rightBtn) rightBtn.classList.toggle('active', isRight);
                            if (leftHead) leftHead.classList.toggle('wb-slot-active', !isRight);
                            if (rightHead) rightHead.classList.toggle('wb-slot-active', isRight);
                        };

                        const fireRoarPeak = () => {
                            if (roarTriggered) return;
                            roarTriggered = true;
                            clearTimeout(fallbackTimer);
                            stage.classList.remove('is-roar-peak');
                            void stage.offsetWidth;
                            stage.classList.add('is-roar-peak');
                            clearTimeout(swipeTimer);
                            // Keep result visible ~2.2s, then lightning sweep & continue roaring
                            swipeTimer = setTimeout(triggerSwipeLoop, 2200);
                        };

                        const resetVideoBehindCurtain = () => {
                            roarTriggered = false;
                            clearTimeout(fallbackTimer);
                            clearTimeout(swipeTimer);
                            stage.classList.remove('is-roar-peak');
                            applyPhaseContent();
                            try {
                                lionVideo.currentTime = 0;
                                const p = lionVideo.play();
                                if (p && typeof p.catch === 'function') {
                                    p.catch(() => fireRoarPeak());
                                }
                            } catch (e) {
                                fireRoarPeak();
                            }
                            fallbackTimer = setTimeout(fireRoarPeak, 2300);
                        };

                        const triggerSwipeLoop = () => {
                            clearTimeout(swipeTimer);
                            clearTimeout(resetTimer);
                            clearTimeout(cleanupTimer);
                            stage.classList.remove('is-swiping');
                            void stage.offsetWidth;
                            stage.classList.add('is-swiping');
                            resetTimer = setTimeout(() => {
                                phase = resolveAutoPhase(phase);
                                resetVideoBehindCurtain();
                            }, 330);
                            cleanupTimer = setTimeout(() => stage.classList.remove('is-swiping'), 700);
                        };

                        const playSpecificPhase = (targetPhase, isManual) => {
                            if (isManual) {
                                manualOverride = targetPhase;
                            }
                            phase = targetPhase;
                            clearTimeout(swipeTimer);
                            clearTimeout(resetTimer);
                            clearTimeout(cleanupTimer);
                            stage.classList.remove('is-swiping');
                            resetVideoBehindCurtain();
                        };

                        lionVideo.addEventListener('timeupdate', () => {
                            if (!roarTriggered && lionVideo.currentTime >= 1.75) {
                                fireRoarPeak();
                            }
                        });

                        lionVideo.addEventListener('ended', () => {
                            if (!roarTriggered) {
                                fireRoarPeak();
                            }
                        });

                        stage.addEventListener('click', () => playSpecificPhase(phase, false));
                        if (leftBtn) leftBtn.addEventListener('click', (e) => { e.stopPropagation(); playSpecificPhase('left', true); });
                        if (rightBtn) rightBtn.addEventListener('click', (e) => { e.stopPropagation(); playSpecificPhase('right', true); });

                        playSpecificPhase(phase, false);
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
