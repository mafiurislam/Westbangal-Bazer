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
            $istHour = (int) now('Asia/Kolkata')->format('G');
            $initialPhase = ($istHour < 6 && $hasClose) ? 'right' : 'left';
        @endphp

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

        <div class="wb-roar-stage {{ $initialPhase === 'right' ? 'is-right-phase' : '' }}"
             data-wb-roar-stage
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
    @endif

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

@if ($market->slug === 'west-bengal-bazar')
    @once
        @push('scripts')
            <script>
                (function initWestBengalLionRoarStages() {
                    document.querySelectorAll('[data-wb-roar-stage]').forEach(stage => {
                        const lionVideo = stage.querySelector('[data-lion-video]');
                        const pattiEl = stage.querySelector('[data-roar-patti]');
                        const singleEl = stage.querySelector('[data-roar-single]');
                        const labelEl = stage.querySelector('[data-roar-label]');
                        const card = stage.closest('[data-live-card]');
                        const leftBtn = card ? card.querySelector('[data-phase-btn="left"]') : null;
                        const rightBtn = card ? card.querySelector('[data-phase-btn="right"]') : null;
                        if (!lionVideo || !pattiEl || !singleEl) return;

                        let phase = stage.getAttribute('data-initial-phase') === 'right' ? 'right' : 'left';
                        let roarTriggered = false;
                        let fallbackTimer = null;
                        let swipeTimer = null;
                        let resetTimer = null;
                        let cleanupTimer = null;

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
                        };

                        const fireRoarPeak = () => {
                            if (roarTriggered) return;
                            roarTriggered = true;
                            clearTimeout(fallbackTimer);
                            stage.classList.remove('is-roar-peak');
                            void stage.offsetWidth;
                            stage.classList.add('is-roar-peak');
                            clearTimeout(swipeTimer);
                            // Keep result visible ~2.2s after roar peak, then sweep & switch Left <-> Right continuously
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
                                phase = phase === 'left' ? 'right' : 'left';
                                resetVideoBehindCurtain();
                            }, 330);
                            cleanupTimer = setTimeout(() => stage.classList.remove('is-swiping'), 700);
                        };

                        const playSpecificPhase = (targetPhase) => {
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

                        stage.addEventListener('click', () => playSpecificPhase(phase));
                        if (leftBtn) leftBtn.addEventListener('click', (e) => { e.stopPropagation(); playSpecificPhase('left'); });
                        if (rightBtn) rightBtn.addEventListener('click', (e) => { e.stopPropagation(); playSpecificPhase('right'); });

                        playSpecificPhase(phase);
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
