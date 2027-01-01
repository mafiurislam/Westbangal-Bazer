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
            $isOpenOnly = $market->live_status === 'open_only';

            if ($lionMode === 'left') {
                $stageMode = 'single_left';
            } elseif ($lionMode === 'right') {
                $stageMode = 'single_right';
            } elseif (in_array($lionMode, ['both', 'alternate'], true)) {
                $stageMode = 'dual_both';
            } elseif ($istHour >= 22) {
                // 10:00 PM - 11:59 PM IST => ONLY Left Side Lion (10:00 PM Result)
                $stageMode = 'single_left';
            } elseif ($istHour < 2 || (! $isOpenOnly && $hasClose)) {
                // 12:00 AM onwards until 09:59 PM next night => BOTH Left & Right Lions simultaneously
                $stageMode = 'dual_both';
            } else {
                $stageMode = 'single_left';
            }

            $initialPhase = $stageMode === 'single_right' ? 'right' : ($stageMode === 'dual_both' ? 'both' : 'left');

            if ($stageMode === 'single_left') {
                $waveItems = array_fill(0, 4, ['patti' => $openPatti, 'ank' => $openAnk]);
            } elseif ($stageMode === 'single_right') {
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

            {{-- 3. Lion Roar Stage — 10 PM Single Left Lion; from 12 AM Both Left & Right Lions roar together --}}
            <div class="wb-roar-stage {{ $stageMode === 'single_right' ? 'is-right-phase' : '' }} {{ $stageMode === 'dual_both' ? 'is-dual-mode' : '' }}"
                 data-wb-roar-stage
                 data-lion-mode="{{ $lionMode }}"
                 data-stage-mode="{{ $stageMode }}"
                 data-has-close="{{ $hasClose ? '1' : '0' }}"
                 data-is-open-only="{{ $isOpenOnly ? '1' : '0' }}"
                 data-initial-phase="{{ $initialPhase }}"
                 data-open-patti="{{ $openPatti }}"
                 data-open-ank="{{ $openAnk }}"
                 data-close-patti="{{ $closePatti }}"
                 data-close-ank="{{ $closeAnk }}"
                 title="Tap to replay lion roar & sound effect">
                <div class="wb-roar-swipe-overlay" aria-hidden="true"></div>
                <div class="wb-roar-topbar">
                    <div class="wb-roar-time-tag" data-roar-label>
                        @if ($stageMode === 'dual_both')
                            10:00 PM LEFT &bull; 12:00 AM RIGHT LIVE ROAR
                        @elseif ($stageMode === 'single_right')
                            12:00 AM RIGHT ROAR RESULT
                        @else
                            10:00 PM LEFT ROAR RESULT
                        @endif
                    </div>
                    <button type="button" class="wb-roar-sound-btn" data-roar-sound-btn aria-label="Toggle Lion Roar Sound">
                        🔇 Tap Sound
                    </button>
                </div>

                {{-- Single Lion Layout (10:00 PM - 11:59 PM Left Only or Admin override) --}}
                <div class="wb-roar-layout wb-roar-single-layout">
                    <div class="wb-lion-wrap">
                        <video class="wb-lion-video" data-lion-video="single" autoplay muted playsinline preload="auto" aria-label="Roaring Lion">
                            <source src="{{ asset('images/lion-roar.webm') }}" type="video/webm">
                        </video>
                        <div class="wb-roar-waves wb-mouth-waves" aria-hidden="true">
                            <span class="wb-roar-ring r1"></span>
                            <span class="wb-roar-ring r2"></span>
                            <span class="wb-roar-ring r3"></span>
                        </div>
                        <svg class="wb-roar-arcs wb-mouth-arcs" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                            <path d="M6 12 Q16 22 6 32" stroke="#2563eb" stroke-width="3.5" stroke-linecap="round" />
                            <path d="M16 7 Q29 22 16 37" stroke="#f59e0b" stroke-width="3" stroke-linecap="round" />
                            <path d="M26 3 Q41 22 26 41" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="wb-roar-numbers wb-inline-result">
                        <span class="wb-hero-patti" data-roar-patti>{{ $stageMode === 'single_right' ? $closePatti : $openPatti }}</span>
                        <span class="wb-hero-eq" aria-hidden="true">=</span>
                        <span class="wb-hero-single" data-roar-single>{{ $stageMode === 'single_right' ? $closeAnk : $openAnk }}</span>
                    </div>
                </div>

                {{-- Simultaneous Dual Lion Layout (12:00 AM onwards: Both Left 189 = 8 & Right 130 = 4 together) --}}
                <div class="wb-roar-dual-layout">
                    <div class="wb-dual-side wb-dual-left">
                        <div class="wb-lion-wrap wb-dual-lion-wrap">
                            <video class="wb-lion-video wb-lion-face-right" data-lion-video="left" autoplay muted playsinline preload="auto" aria-label="10 PM Left Roaring Lion">
                                <source src="{{ asset('images/lion-roar.webm') }}" type="video/webm">
                            </video>
                            <div class="wb-roar-waves wb-mouth-waves" aria-hidden="true">
                                <span class="wb-roar-ring r1"></span>
                                <span class="wb-roar-ring r2"></span>
                                <span class="wb-roar-ring r3"></span>
                            </div>
                            <svg class="wb-roar-arcs wb-mouth-arcs" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                                <path d="M6 12 Q16 22 6 32" stroke="#2563eb" stroke-width="3.5" stroke-linecap="round" />
                                <path d="M16 7 Q29 22 16 37" stroke="#f59e0b" stroke-width="3" stroke-linecap="round" />
                                <path d="M26 3 Q41 22 26 41" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="wb-roar-numbers wb-dual-nums wb-dual-nums-left">
                            <span class="wb-dual-subtag">10:00 PM LEFT</span>
                            <div class="wb-dual-pair wb-inline-result">
                                <span class="wb-hero-patti wb-dual-patti" data-dual-open-patti>{{ $openPatti }}</span>
                                <span class="wb-hero-eq wb-dual-eq" aria-hidden="true">=</span>
                                <span class="wb-hero-single wb-dual-ank" data-dual-open-ank>{{ $openAnk }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="wb-dual-divider" aria-hidden="true">&bull;</div>

                    <div class="wb-dual-side wb-dual-right">
                        <div class="wb-roar-numbers wb-dual-nums wb-dual-nums-right">
                            <span class="wb-dual-subtag wb-dual-subtag-right">12:00 AM RIGHT</span>
                            <div class="wb-dual-pair wb-inline-result">
                                <span class="wb-hero-patti wb-dual-patti" data-dual-close-patti>{{ $closePatti }}</span>
                                <span class="wb-hero-eq wb-dual-eq" aria-hidden="true">=</span>
                                <span class="wb-hero-single wb-dual-ank" data-dual-close-ank>{{ $closeAnk }}</span>
                            </div>
                        </div>
                        <div class="wb-lion-wrap wb-dual-lion-wrap wb-lion-wrap-right">
                            <video class="wb-lion-video wb-lion-face-left" data-lion-video="right" autoplay muted playsinline preload="auto" aria-label="12 AM Right Roaring Lion">
                                <source src="{{ asset('images/lion-roar.webm') }}" type="video/webm">
                            </video>
                            <div class="wb-roar-waves wb-mouth-waves" aria-hidden="true">
                                <span class="wb-roar-ring r1"></span>
                                <span class="wb-roar-ring r2"></span>
                                <span class="wb-roar-ring r3"></span>
                            </div>
                            <svg class="wb-roar-arcs wb-mouth-arcs" viewBox="0 0 44 44" fill="none" aria-hidden="true">
                                <path d="M6 12 Q16 22 6 32" stroke="#dc2626" stroke-width="3.5" stroke-linecap="round" />
                                <path d="M16 7 Q29 22 16 37" stroke="#f59e0b" stroke-width="3" stroke-linecap="round" />
                                <path d="M26 3 Q41 22 26 41" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" />
                            </svg>
                        </div>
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

                    let roarAudioCtx = null;
                    let soundEnabled = true;

                    function unlockRoarAudio() {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return null;
                        if (!roarAudioCtx) {
                            roarAudioCtx = new AudioCtx();
                        }
                        if (roarAudioCtx.state === 'suspended') {
                            roarAudioCtx.resume().catch(() => {});
                        }
                        return roarAudioCtx;
                    }

                    function playLionRoarSound() {
                        if (!soundEnabled) return;
                        try {
                            const ctx = unlockRoarAudio();
                            if (!ctx || ctx.state !== 'running') return;
                            const now = ctx.currentTime;

                            // Deep Lion Roar Resonant Growl + Breath Noise
                            const osc = ctx.createOscillator();
                            const sub = ctx.createOscillator();
                            const gain = ctx.createGain();
                            const filter = ctx.createBiquadFilter();

                            osc.type = 'sawtooth';
                            osc.frequency.setValueAtTime(118, now);
                            osc.frequency.exponentialRampToValueAtTime(72, now + 0.45);
                            osc.frequency.exponentialRampToValueAtTime(52, now + 0.92);

                            sub.type = 'triangle';
                            sub.frequency.setValueAtTime(64, now);
                            sub.frequency.exponentialRampToValueAtTime(42, now + 0.9);

                            filter.type = 'lowpass';
                            filter.frequency.setValueAtTime(520, now);
                            filter.frequency.exponentialRampToValueAtTime(220, now + 0.9);
                            filter.Q.value = 4.2;

                            gain.gain.setValueAtTime(0.001, now);
                            gain.gain.linearRampToValueAtTime(0.16, now + 0.12);
                            gain.gain.exponentialRampToValueAtTime(0.08, now + 0.55);
                            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.95);

                            osc.connect(filter);
                            sub.connect(filter);
                            filter.connect(gain);
                            gain.connect(ctx.destination);

                            osc.start(now);
                            sub.start(now);
                            osc.stop(now + 0.96);
                            sub.stop(now + 0.96);
                        } catch (e) {}
                    }

                    document.querySelectorAll('[data-wb-roar-stage]').forEach(stage => {
                        const shell = stage.closest('[data-wb-fatafat-shell]');
                        const dateEl = shell ? shell.querySelector('[data-wb-ist-date]') : null;
                        const singleVideo = stage.querySelector('[data-lion-video="single"]');
                        const leftVideo = stage.querySelector('[data-lion-video="left"]');
                        const rightVideo = stage.querySelector('[data-lion-video="right"]');
                        const pattiEl = stage.querySelector('[data-roar-patti]');
                        const singleEl = stage.querySelector('[data-roar-single]');
                        const dualOpenPattiEl = stage.querySelector('[data-dual-open-patti]');
                        const dualOpenAnkEl = stage.querySelector('[data-dual-open-ank]');
                        const dualCloseAnkEl = stage.querySelector('[data-dual-close-ank]');
                        const dualClosePattiEl = stage.querySelector('[data-dual-close-patti]');
                        const labelEl = stage.querySelector('[data-roar-label]');
                        const soundBtn = stage.querySelector('[data-roar-sound-btn]');
                        if (!singleVideo || !pattiEl || !singleEl) return;

                        const updateSoundBtnUI = () => {
                            if (!soundBtn) return;
                            const unlocked = roarAudioCtx && roarAudioCtx.state === 'running';
                            if (!soundEnabled) {
                                soundBtn.textContent = '🔇 Muted';
                            } else if (unlocked) {
                                soundBtn.textContent = '🔊 Roar ON';
                            } else {
                                soundBtn.textContent = '🔊 Tap Sound';
                            }
                            soundBtn.classList.toggle('is-active', soundEnabled && !!unlocked);
                        };

                        if (soundBtn) {
                            soundBtn.addEventListener('click', (e) => {
                                e.stopPropagation();
                                if (!soundEnabled) {
                                    soundEnabled = true;
                                    unlockRoarAudio();
                                    playLionRoarSound();
                                } else if (!roarAudioCtx || roarAudioCtx.state !== 'running') {
                                    unlockRoarAudio();
                                    playLionRoarSound();
                                } else {
                                    soundEnabled = false;
                                }
                                updateSoundBtnUI();
                            });
                        }

                        const lionMode = stage.getAttribute('data-lion-mode') || 'auto';
                        const getHasClose = () => stage.getAttribute('data-has-close') === '1';
                        const getIsOpenOnly = () => stage.getAttribute('data-is-open-only') === '1';

                        const resolveStageMode = () => {
                            if (lionMode === 'left') return 'single_left';
                            if (lionMode === 'right') return 'single_right';
                            if (lionMode === 'both' || lionMode === 'alternate') return 'dual_both';

                            // Daily IST Schedule (auto):
                            // 10:00 PM - 11:59 PM (hour >= 22): Single Left Lion ONLY (10:00 PM Result)
                            // 12:00 AM - 09:59 PM (hour < 22):  Dual Both Lions Simultaneously (10:00 PM Left + 12:00 AM Right)
                            const hour = getIstHour();
                            if (hour >= 22) {
                                return 'single_left';
                            }
                            if (hour < 2 || (!getIsOpenOnly() && getHasClose())) {
                                return 'dual_both';
                            }
                            return 'single_left';
                        };

                        let stageMode = resolveStageMode();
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

                            shell.querySelectorAll('[data-wave-idx]').forEach(item => {
                                const idx = parseInt(item.getAttribute('data-wave-idx') || '0', 10);
                                const pEl = item.querySelector('[data-wave-patti]');
                                const aEl = item.querySelector('[data-wave-ank]');
                                if (!pEl || !aEl) return;

                                if (stageMode === 'single_left') {
                                    pEl.textContent = openP;
                                    aEl.textContent = openA;
                                } else if (stageMode === 'single_right') {
                                    pEl.textContent = closeP;
                                    aEl.textContent = closeA;
                                } else {
                                    const useClose = idx % 2 === 1;
                                    pEl.textContent = useClose ? closeP : openP;
                                    aEl.textContent = useClose ? closeA : openA;
                                }
                            });
                        };

                        const applyStageContent = () => {
                            stageMode = resolveStageMode();
                            const isDual = stageMode === 'dual_both';
                            const isRight = stageMode === 'single_right';
                            const openP = stage.getAttribute('data-open-patti') || '...';
                            const openA = stage.getAttribute('data-open-ank') || '-';
                            const closeP = stage.getAttribute('data-close-patti') || 'WAIT';
                            const closeA = stage.getAttribute('data-close-ank') || '?';

                            stage.setAttribute('data-stage-mode', stageMode);
                            stage.classList.toggle('is-dual-mode', isDual);
                            stage.classList.toggle('is-right-phase', isRight);

                            pattiEl.textContent = isRight ? closeP : openP;
                            singleEl.textContent = isRight ? closeA : openA;

                            if (dualOpenPattiEl) dualOpenPattiEl.textContent = openP;
                            if (dualOpenAnkEl) dualOpenAnkEl.textContent = openA;
                            if (dualCloseAnkEl) dualCloseAnkEl.textContent = closeA;
                            if (dualClosePattiEl) dualClosePattiEl.textContent = closeP;

                            if (labelEl) {
                                if (isDual) {
                                    labelEl.textContent = '10:00 PM LEFT \u2022 12:00 AM RIGHT LIVE ROAR';
                                } else if (isRight) {
                                    labelEl.textContent = '12:00 AM RIGHT ROAR RESULT';
                                } else {
                                    labelEl.textContent = '10:00 PM LEFT ROAR RESULT';
                                }
                            }
                        };

                        const getActiveVideos = () => {
                            if (stageMode === 'dual_both') {
                                return [leftVideo, rightVideo].filter(Boolean);
                            }
                            return [singleVideo].filter(Boolean);
                        };

                        const fireRoarPeak = () => {
                            if (roarTriggered) return;
                            roarTriggered = true;
                            clearTimeout(fallbackTimer);
                            stage.classList.remove('is-roar-peak');
                            void stage.offsetWidth;
                            stage.classList.add('is-roar-peak');
                            playLionRoarSound();
                            updateSoundBtnUI();
                            clearTimeout(swipeTimer);
                            swipeTimer = setTimeout(triggerSwipeLoop, 2800);
                        };

                        const resetVideoBehindCurtain = () => {
                            roarTriggered = false;
                            clearTimeout(fallbackTimer);
                            clearTimeout(swipeTimer);
                            stage.classList.remove('is-roar-peak');
                            applyStageContent();
                            syncWaveStrip();

                            [singleVideo, leftVideo, rightVideo].forEach(v => {
                                if (!v) return;
                                try {
                                    v.pause();
                                    v.currentTime = 0;
                                } catch (e) {}
                            });

                            const activeVideos = getActiveVideos();
                            activeVideos.forEach(v => {
                                try {
                                    v.currentTime = 0;
                                    const p = v.play();
                                    if (p && typeof p.catch === 'function') {
                                        p.catch(() => fireRoarPeak());
                                    }
                                } catch (e) {
                                    fireRoarPeak();
                                }
                            });
                            fallbackTimer = setTimeout(fireRoarPeak, 2200);
                        };

                        const triggerSwipeLoop = () => {
                            clearTimeout(swipeTimer);
                            clearTimeout(resetTimer);
                            clearTimeout(cleanupTimer);
                            stage.classList.remove('is-swiping');
                            void stage.offsetWidth;
                            stage.classList.add('is-swiping');
                            resetTimer = setTimeout(() => {
                                resetVideoBehindCurtain();
                            }, 330);
                            cleanupTimer = setTimeout(() => stage.classList.remove('is-swiping'), 700);
                        };

                        const replayStage = () => {
                            clearTimeout(swipeTimer);
                            clearTimeout(resetTimer);
                            clearTimeout(cleanupTimer);
                            stage.classList.remove('is-swiping');
                            resetVideoBehindCurtain();
                        };

                        [singleVideo, leftVideo, rightVideo].forEach(v => {
                            if (!v) return;
                            v.addEventListener('timeupdate', () => {
                                const isActive = getActiveVideos().includes(v);
                                if (isActive && !roarTriggered && v.currentTime >= 1.65) {
                                    fireRoarPeak();
                                }
                            });
                            v.addEventListener('ended', () => {
                                const isActive = getActiveVideos().includes(v);
                                if (isActive && !roarTriggered) {
                                    fireRoarPeak();
                                }
                            });
                        });

                        stage.addEventListener('click', () => {
                            unlockRoarAudio();
                            updateSoundBtnUI();
                            replayStage();
                        });

                        // Real-time IST boundary watcher (10:00 PM single_left <-> 12:00 AM dual_both + midnight date)
                        setInterval(() => {
                            if (dateEl) {
                                const formattedDate = formatIstDateLine();
                                if (formattedDate && dateEl.textContent.trim() !== formattedDate) {
                                    dateEl.textContent = formattedDate;
                                }
                            }
                            const nextMode = resolveStageMode();
                            if (nextMode !== stageMode) {
                                triggerSwipeLoop();
                            }
                        }, 2000);

                        document.addEventListener('visibilitychange', () => {
                            if (!document.hidden) {
                                const nextMode = resolveStageMode();
                                if (nextMode !== stageMode) {
                                    replayStage();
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

                            replayStage();
                        });

                        replayStage();
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
