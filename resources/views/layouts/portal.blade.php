<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['site_name'] ?? 'West Bengal Bazar') . ' | Live Result & Panel Chart')</title>
    <meta name="description" content="@yield('meta_description', $settings['seo_summary'] ?? 'West Bengal Bazar Live Results and Panel Chart Records')">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ filemtime(public_path('css/portal.css')) }}">
    @stack('styles')
</head>
<body>
    <header class="wb-header">
        <div class="wb-header-inner">
            <a href="{{ route('home') }}" class="wb-brand">
                <div class="wb-brand-icon-wrap">
                    <img src="{{ asset(ltrim($settings['logo_path'] ?? 'images/logo-emblem.jpg', '/')) }}" alt="{{ $settings['site_name'] ?? 'West Bengal Bazar' }} Logo">
                </div>
                <div class="wb-brand-text">
                    <span class="wb-brand-title">{{ $settings['site_name'] ?? 'West Bengal Bazar' }}</span>
                    <span class="wb-brand-sub">{{ $settings['site_tagline'] ?? 'Fastest Live Day & Night Market Results & Panel Charts' }}</span>
                </div>
            </a>

            <button type="button" class="wb-menu-toggle" onclick="document.getElementById('wbNav').classList.toggle('open')">
                ☰ Menu
            </button>

            <nav id="wbNav" class="wb-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home (Live Results)</a>
                <a href="{{ route('panel.record', 'west-bengal-bazar') }}" class="wb-nav-results {{ request()->routeIs('panel.record') ? 'active' : '' }}">📊 Panel Chart</a>
                <a href="{{ route('jodi.record', 'west-bengal-bazar') }}" class="{{ request()->routeIs('jodi.record') ? 'active' : '' }}">🔢 Jodi Chart</a>
                <a href="{{ route('search') }}" class="{{ request()->routeIs('search') ? 'active' : '' }}">🔍 Search</a>
                <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                <a href="{{ route('admin.dashboard') }}" class="wb-nav-admin">⚙ Admin</a>
            </nav>
        </div>
    </header>

    <div class="wb-ticker-bar">
        <div class="wb-ticker-track">
            ★ {{ $settings['ticker_notice'] ?? 'Welcome to West Bengal Bazar Live Result & Panel Chart Portal!' }} ★ &nbsp;&nbsp;&nbsp; FINAL ANK: {{ $settings['final_ank_ticker'] ?? '' }} ★
        </div>
    </div>

    <section class="wb-hero">
        <div class="wb-hero-card">
            <img class="wb-hero-bg" src="{{ asset(ltrim($settings['banner_path'] ?? 'images/hero-banner.jpg', '/')) }}" alt="West Bengal Bazar Banner">
            <div class="wb-hero-overlay"></div>
            <div class="wb-hero-content">
                <div class="wb-hero-text">
                    <div class="wb-live-pill">
                        <span class="wb-live-dot"></span>
                        Day &amp; Night Live Results &bull; {{ now()->format('d M Y') }}
                    </div>
                    <h1 class="wb-hero-title">@yield('hero_title', $settings['hero_title'] ?? 'WEST BENGAL BAZAR')</h1>
                    <p class="wb-hero-sub">@yield('hero_subtitle', $settings['hero_subtitle'] ?? 'Official Live Results, West Bengal Bazar Panel Chart & Jodi Records')</p>
                    <div class="wb-hero-actions">
                        <a href="{{ route('panel.record', 'west-bengal-bazar') }}" class="wb-btn wb-btn-gold">📊 West Bengal Panel Chart</a>
                        <a href="{{ route('jodi.record', 'west-bengal-bazar') }}" class="wb-btn wb-btn-green">🔢 West Bengal Jodi Chart</a>
                        <a href="{{ route('home') }}#live-board" class="wb-btn wb-btn-outline">⚡ All Live Results</a>
                    </div>
                </div>

                <div class="wb-hero-badge-box">
                    <img src="{{ asset(ltrim($settings['badge_path'] ?? 'images/live-badge.jpg', '/')) }}" alt="Live Analytics Badge">
                    <div style="color: #fff;">
                        <div style="font-size: 0.72rem; color: #fde047; font-weight: 800; text-transform: uppercase;">Golden Ank</div>
                        <div style="font-size: 1.25rem; font-weight: 900; letter-spacing: 1px;">{{ $settings['golden_ank'] ?? '6 - 7 - 9 - 0' }}</div>
                        <div style="font-size: 0.72rem; color: #6ee7b7; font-weight: 700;">Auto-Sync Day &amp; Night</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="wb-container" id="top">
        @yield('content')
    </main>

    <footer class="wb-footer">
        <div class="wb-footer-inner">
            <div class="wb-disclaimer-box">
                <strong style="color: #fde047;">-: DISCLAIMER :-</strong><br>
                {{ $settings['disclaimer_text'] ?? '' }}
            </div>

            <div class="wb-footer-links">
                <a href="{{ route('page.show', 'terms-and-conditions') }}">Terms</a>
                <a href="{{ route('contact.show') }}">Contact Us</a>
                <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>
                <a href="{{ route('page.show', 'cookie-policy') }}">Cookie Policy</a>
                <a href="{{ route('page.show', 'about-us') }}">About Us</a>
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            </div>

            <div style="font-size: 0.8rem; color: #94a3b8;">
                POWERED BY <strong style="color: #fde047;">{{ strtoupper($settings['site_name'] ?? 'WEST BENGAL BAZAR') }}</strong><br>
                {{ $settings['copyright_text'] ?? 'Copyright © 2024 - 2026 West Bengal Bazar. All Rights Reserved.' }}
            </div>
        </div>
    </footer>

    <div class="wb-floating-actions">
        <button type="button" class="wb-float-btn wb-float-refresh" onclick="window.location.reload()">↻ Refresh</button>
        <a href="#top" class="wb-float-btn wb-float-top" style="text-align:center;">▲ Top</a>
    </div>

    <script>
        function refreshLiveMarket(slug, btn) {
            const card = btn ? btn.closest('[data-live-card]') : null;
            const numEl = card ? card.querySelector('[data-live-number]') : null;
            const timeEl = card ? card.querySelector('[data-live-updated]') : null;
            if (btn) btn.classList.add('spinning');

            fetch('/api/live-result/' + encodeURIComponent(slug), {
                headers: { 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                if (numEl) {
                    numEl.textContent = data.formatted_result;
                    numEl.style.transform = 'scale(1.08)';
                    setTimeout(() => numEl.style.transform = 'scale(1)', 220);
                }
                if (timeEl) {
                    timeEl.textContent = 'Updated: ' + data.updated_at;
                }
            })
            .catch(() => window.location.reload())
            .finally(() => {
                if (btn) setTimeout(() => btn.classList.remove('spinning'), 450);
            });
        }

        function filterMarketsUI(sessionFilter, searchTerm) {
            const cards = document.querySelectorAll('[data-filterable-market]');
            const term = (searchTerm || '').toLowerCase().trim();
            cards.forEach(card => {
                const s = card.getAttribute('data-session') || 'day';
                const text = (card.getAttribute('data-search-text') || '').toLowerCase();
                const sessionOk = (sessionFilter === 'all') || (s === sessionFilter);
                const textOk = !term || text.includes(term);
                card.style.display = (sessionOk && textOk) ? '' : 'none';
            });
        }

        (function initAutoLive() {
            const bar = document.querySelector('[data-autolive-root]');
            if (!bar) return;
            const toggleBtn = bar.querySelector('[data-autolive-toggle]');
            const countdownEl = bar.querySelector('[data-autolive-countdown]');
            const timeStampEl = bar.querySelector('[data-autolive-time]');
            let enabled = true;
            let sec = 30;

            function syncAll() {
                fetch('/api/live-results', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(payload => {
                        if (timeStampEl) timeStampEl.textContent = payload.server_time;
                        const map = {};
                        (payload.markets || []).forEach(m => { map[m.slug] = m; });
                        document.querySelectorAll('[data-market-slug]').forEach(el => {
                            const slug = el.getAttribute('data-market-slug');
                            if (map[slug]) {
                                const num = el.querySelector('[data-live-number]');
                                if (num && num.textContent.trim() !== map[slug].formatted_result) {
                                    num.textContent = map[slug].formatted_result;
                                    num.style.transform = 'scale(1.1)';
                                    setTimeout(() => num.style.transform = 'scale(1)', 300);
                                }
                            }
                        });
                    })
                    .catch(() => {});
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    enabled = !enabled;
                    toggleBtn.textContent = enabled ? '● Auto-Live: ON' : '○ Auto-Live: OFF';
                    toggleBtn.style.background = enabled ? '#059669' : '#475569';
                });
            }

            setInterval(() => {
                if (!enabled) return;
                sec--;
                if (sec <= 0) {
                    sec = 30;
                    syncAll();
                }
                if (countdownEl) countdownEl.textContent = sec + 's';
            }, 1000);
        })();
    </script>
    @stack('scripts')
</body>
</html>
