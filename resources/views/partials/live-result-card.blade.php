<div class="kc-result-box" data-live-card data-market-slug="{{ $market->slug }}" data-live-formatted="{{ $market->formatted_result }}">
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
                'right' => 'right',
                'left', 'alternate' => 'left',
                default => $istHour < 2 ? 'right' : 'left',
            };

            $showOnlyOpenWave = $lionMode === 'left' || ($lionMode === 'auto' && $istHour >= 22);
            $showOnlyCloseWave = $lionMode === 'right' || ($lionMode === 'auto' && $istHour < 2);

            if ($showOnlyOpenWave || (! $showOnlyCloseWave && ! $hasClose)) {
                $waveItems = array_fill(0, 4, ['patti' => $openPatti, 'ank' => $openAnk]);
            } elseif ($showOnlyCloseWave) {
                $waveItems = array_fill(0, 4, ['patti' => $closePatti, 'ank' => $closeAnk]);
            } else {
                $waveItems = [
                    ['patti' => $openPatti, 'ank' => $openAnk],
                    ['patti' => $closePatti, 'ank' => $closeAnk],
                    ['patti' => $openPatti, 'ank' => $openAnk],
                    ['patti' => $closePatti, 'ank' => $closeAnk],
                ];
            }
        @endphp

        <div class="wb-fatafat-shell" data-wb-fatafat-shell>
            {{-- 1. Top Animated LIVE Sine-Wave Ticker Strip (wbfatafat.online style) --}}
            <div class="wb-wave-strip">
                <div class="wb-live-orb-badge">
                    <span class="wb-live-orb-circle"></span>
                    <span>LIVE</span>
                </div>
                <div class="wb-wave-viewport">
                    <div class="wb-wave-track" data-wave-track>
                        @for ($dup = 0; $dup < 2; $dup++)
                            <div class="wb-wave-group">
                                @foreach ($waveItems as $idx => $wItem)
                                    <span class="wb-wave-current-item" data-wave-idx="{{ $idx }}" style="--i:{{ $idx }};">
                                        <span class="wb-wave-row-1" data-wave-patti>{{ $wItem['patti'] }}</span>
                                        <span class="wb-wave-row-2" data-wave-ank>{{ $wItem['ank'] }}</span>
                                    </span>
                                    <span class="wb-wave-sep" style="--i:{{ $idx }};">&bull;</span>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- 2. Underlined Daily Date --}}
            <div class="wb-date-band">
                <div class="wb-roar-date-line" data-wb-ist-date>
                    ({{ strtoupper(now('Asia/Kolkata')->format('l, d F Y')) }})
                </div>
            </div>

            {{-- 3. Lion Roar Stage — Result emerges ONLY from the roaring lion's mouth --}}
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
        </div>
    @else
        <div class="kc-result-val" data-live-number>
            {{ $market->formatted_result }}
        </div>
    @endif

    <div style="text-align:center; margin: 12px 0 6px;">
        <button type="button" class="kc-red-btn" onclick="refreshLiveMarket('{{ $market->slug }}', this)">
            Refresh
        </button>
    </div>

    <div class="kc-result-meta">
        <span class="wb-time-green">{{ $market->slug === 'west-bengal-bazar' ? '10:00 PM - 12:00 AM' : ($market->open_time . ' - ' . $market->close_time) }}</span>
        @if ($market->final_ank !== null && $market->final_ank !== '')
            <span data-live-ank class="kc-final-ank-pill" style="font-size:0.72rem; padding:2px 9px;">Final Ank: {{ $market->final_ank }}</span>
        @endif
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
                                hour12: false,
                                hourCycle: 'h23'
                            }).format(new Date());
                            return (parseInt(h, 10) || 0) % 24;
                        } catch (e) {
                            return new Date().getHours() % 24;
                        }
                    }

                    function getScheduleWindow(hour) {
                        if (hour >= 22) return 'night_open';     // 10:00 PM - 11:59 PM => Only 10:00 PM Left
                        if (hour < 2) return 'midnight_close';   // 12:00 AM - 01:59 AM => Only 12:00 AM Right
                        return 'day_alternate';                  // 02:00 AM - 09:59 PM => Alternate Left <-> Right
                    }

                    function formatIstDateLine() {
                        try {
                            const parts = new Intl.DateTimeFormat('en-GB', {
                                timeZone: 'Asia/Kolkata',
                                weekday: 'long',
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric'
                            }).formatToParts(new Date());
                            const get = (t) => (parts.find(p => p.type === t) || {}).value || '';
                            return '(' + (get('weekday') + ', ' + get('day') + ' ' + get('month') + ' ' + get('year')).toUpperCase() + ')';
                        } catch (e) {
                            return null;
                        }
                    }

                    document.querySelectorAll('[data-wb-roar-stage]').forEach(stage => {
                        const shell = stage.closest('[data-wb-fatafat-shell]');
                        const dateEl = shell ? shell.querySelector('[data-wb-ist-date]') : null;
                        const lionVideo = stage.querySelector('[data-lion-video]');
                        const pattiEl = stage.querySelector('[data-roar-patti]');
                        const singleEl = stage.querySelector('[data-roar-single]');
                        const labelEl = stage.querySelector('[data-roar-label]');
                        if (!lionVideo || !pattiEl || !singleEl) return;

                        const lionMode = stage.getAttribute('data-lion-mode') || 'auto';
                        const getHasClose = () => stage.getAttribute('data-has-close') === '1';
                        const getIsOpenOnly = () => stage.getAttribute('data-is-open-only') === '1';

                        const resolveInitialPhase = () => {
                            if (lionMode === 'left' || lionMode === 'alternate') return 'left';
                            if (lionMode === 'right') return 'right';
                            const win = getScheduleWindow(getIstHour());
                            return win === 'midnight_close' ? 'right' : 'left';
                        };

                        let lastWindow = getScheduleWindow(getIstHour());
                        let phase = resolveInitialPhase();
                        let roarTriggered = false;
                        let fallbackTimer = null;
                        let swipeTimer = null;
                        let resetTimer = null;
                        let cleanupTimer = null;

                        const syncWaveStrip = () => {
                            if (!shell) return;
                            const openP = stage.getAttribute('data-open-patti') || '...';
                            const openA = stage.getAttribute('data-open-ank') || '-';
                            const closeP = stage.getAttribute('data-close-patti') || 'WAIT';
                            const closeA = stage.getAttribute('data-close-ank') || '?';
                            const hasClose = getHasClose();
                            const win = getScheduleWindow(getIstHour());

                            const onlyOpen = lionMode === 'left' || (lionMode === 'auto' && win === 'night_open');
                            const onlyClose = lionMode === 'right' || (lionMode === 'auto' && win === 'midnight_close');

                            shell.querySelectorAll('[data-wave-idx]').forEach(item => {
                                const idx = parseInt(item.getAttribute('data-wave-idx') || '0', 10);
                                const pEl = item.querySelector('[data-wave-patti]');
                                const aEl = item.querySelector('[data-wave-ank]');
                                if (!pEl || !aEl) return;

                                if (onlyOpen || (!onlyClose && !hasClose)) {
                                    pEl.textContent = openP;
                                    aEl.textContent = openA;
                                } else if (onlyClose) {
                                    pEl.textContent = closeP;
                                    aEl.textContent = closeA;
                                } else {
                                    const useClose = idx % 2 === 1;
                                    pEl.textContent = useClose ? closeP : openP;
                                    aEl.textContent = useClose ? closeA : openA;
                                }
                            });
                        };

                        const resolveAutoPhase = (currentPhase) => {
                            if (lionMode === 'left') return 'left';
                            if (lionMode === 'right') return 'right';
                            if (lionMode === 'alternate') {
                                if (getIsOpenOnly() || !getHasClose()) return 'left';
                                return currentPhase === 'left' ? 'right' : 'left';
                            }

                            // Daily IST Schedule (auto):
                            // 10:00 PM - 11:59 PM (hour >= 22): Left Side ONLY (10:00 PM Result)
                            // 12:00 AM - 01:59 AM (hour < 2):   Right Side ONLY (12:00 AM Result)
                            // 02:00 AM - 09:59 PM (2..21):      Alternate Left (10 PM) <-> Right (12 AM) all day
                            const hour = getIstHour();
                            if (hour >= 22) {
                                return 'left';
                            }
                            if (hour < 2) {
                                return 'right';
                            }
                            if (getIsOpenOnly() || !getHasClose()) {
                                return 'left';
                            }
                            return currentPhase === 'left' ? 'right' : 'left';
                        };

                        const applyPhaseContent = () => {
                            const isRight = phase === 'right';
                            stage.classList.toggle('is-right-phase', isRight);
                            pattiEl.textContent = stage.getAttribute(isRight ? 'data-close-patti' : 'data-open-patti') || '...';
                            singleEl.textContent = stage.getAttribute(isRight ? 'data-close-ank' : 'data-open-ank') || '-';
                            if (labelEl) {
                                labelEl.textContent = isRight ? '12:00 AM RIGHT ROAR RESULT' : '10:00 PM LEFT ROAR RESULT';
                            }
                        };

                        const fireRoarPeak = () => {
                            if (roarTriggered) return;
                            roarTriggered = true;
                            clearTimeout(fallbackTimer);
                            stage.classList.remove('is-roar-peak');
                            void stage.offsetWidth;
                            stage.classList.add('is-roar-peak');
                            clearTimeout(swipeTimer);
                            // Keep result clearly readable for 2.6s, then sweep & continue roaring
                            swipeTimer = setTimeout(triggerSwipeLoop, 2600);
                        };

                        const resetVideoBehindCurtain = () => {
                            roarTriggered = false;
                            clearTimeout(fallbackTimer);
                            clearTimeout(swipeTimer);
                            stage.classList.remove('is-roar-peak');
                            applyPhaseContent();
                            syncWaveStrip();
                            try {
                                lionVideo.currentTime = 0;
                                const p = lionVideo.play();
                                if (p && typeof p.catch === 'function') {
                                    p.catch(() => fireRoarPeak());
                                }
                            } catch (e) {
                                fireRoarPeak();
                            }
                            fallbackTimer = setTimeout(fireRoarPeak, 2200);
                        };

                        const triggerSwipeLoop = (forcedPhase = null) => {
                            clearTimeout(swipeTimer);
                            clearTimeout(resetTimer);
                            clearTimeout(cleanupTimer);
                            stage.classList.remove('is-swiping');
                            void stage.offsetWidth;
                            stage.classList.add('is-swiping');
                            resetTimer = setTimeout(() => {
                                phase = forcedPhase || resolveAutoPhase(phase);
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
                            if (!roarTriggered && lionVideo.currentTime >= 1.65) {
                                fireRoarPeak();
                            }
                        });

                        lionVideo.addEventListener('ended', () => {
                            if (!roarTriggered) {
                                fireRoarPeak();
                            }
                        });

                        stage.addEventListener('click', () => {
                            const win = getScheduleWindow(getIstHour());
                            const clickPhase = (lionMode === 'auto' && win !== 'day_alternate') ? resolveInitialPhase() : phase;
                            playSpecificPhase(clickPhase);
                        });

                        // Real-time IST boundary watcher (10:00 PM / 12:00 AM / 02:00 AM + midnight date rollover)
                        setInterval(() => {
                            if (dateEl) {
                                const formattedDate = formatIstDateLine();
                                if (formattedDate && dateEl.textContent.trim() !== formattedDate) {
                                    dateEl.textContent = formattedDate;
                                }
                            }
                            const currentWindow = getScheduleWindow(getIstHour());
                            if (currentWindow !== lastWindow) {
                                lastWindow = currentWindow;
                                syncWaveStrip();
                                if (lionMode === 'auto') {
                                    triggerSwipeLoop(resolveInitialPhase());
                                }
                            }
                        }, 2000);

                        document.addEventListener('visibilitychange', () => {
                            if (!document.hidden) {
                                const currentWindow = getScheduleWindow(getIstHour());
                                lastWindow = currentWindow;
                                syncWaveStrip();
                                if (lionMode === 'auto' && currentWindow !== 'day_alternate') {
                                    playSpecificPhase(resolveInitialPhase());
                                }
                            }
                        });

                        // Smooth in-place update when Admin publishes 10 PM / 12 AM result or user clicks Refresh
                        stage.addEventListener('wb:market-updated', (evt) => {
                            const d = evt.detail || {};
                            const isHoliday = d.live_status === 'holiday';
                            const isLoading = d.live_status === 'loading' || !d.open_patti;
                            const openP = isHoliday ? '***' : (isLoading ? '...' : d.open_patti);
                            const openA = isHoliday ? '*' : (isLoading ? '-' : (d.open_ank ?? '-'));
                            const hasC = !isHoliday && !!d.close_patti && d.close_patti !== '***';
                            const closeP = isHoliday ? '***' : (hasC ? d.close_patti : 'WAIT');
                            const closeA = isHoliday ? '*' : (hasC ? (d.close_ank ?? '-') : '?');

                            stage.setAttribute('data-open-patti', openP);
                            stage.setAttribute('data-open-ank', openA);
                            stage.setAttribute('data-close-patti', closeP);
                            stage.setAttribute('data-close-ank', closeA);
                            stage.setAttribute('data-has-close', hasC ? '1' : '0');
                            stage.setAttribute('data-is-open-only', d.live_status === 'open_only' ? '1' : '0');

                            syncWaveStrip();
                            playSpecificPhase(resolveInitialPhase());
                        });

                        playSpecificPhase(phase);
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
