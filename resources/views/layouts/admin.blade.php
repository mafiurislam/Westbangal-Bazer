<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — {{ $settings['site_name'] ?? 'West Bengal Bazar' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(180deg, #f1f5f9 0%, #e0f2fe 100%);
            color: #0f172a;
        }
        .adm-shell {
            display: flex;
            min-height: 100vh;
        }
        .adm-sidebar {
            width: 265px;
            background: linear-gradient(180deg, #061024 0%, #1e1b4b 55%, #064e3b 100%);
            color: #e2e8f0;
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
            border-right: 3px solid #f59e0b;
        }
        .adm-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.14);
            margin-bottom: 8px;
        }
        .adm-brand-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .adm-brand img {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #f59e0b;
        }
        .adm-brand strong {
            display: block;
            color: #fde047;
            font-size: 0.96rem;
        }
        .adm-brand small {
            color: #6ee7b7;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .adm-mobile-toggle {
            display: none;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #0f172a;
            border: none;
            border-radius: 8px;
            padding: 7px 12px;
            font-weight: 800;
            cursor: pointer;
        }
        .adm-nav-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }
        .adm-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.87rem;
            font-weight: 700;
            transition: all 0.18s ease;
        }
        .adm-nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fde047;
            transform: translateX(2px);
        }
        .adm-nav-link.active {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        }
        .adm-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .adm-topbar {
            background: #ffffff;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .adm-content {
            padding: 18px;
            max-width: 1360px;
            width: 100%;
            margin: 0 auto;
        }
        .adm-grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .adm-stat {
            background: #ffffff;
            border-radius: 14px;
            padding: 14px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }
        .adm-stat-label {
            font-size: 0.76rem;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
        }
        .adm-stat-val {
            font-size: 1.65rem;
            font-weight: 900;
            color: #0f172a;
            margin-top: 4px;
        }
        .adm-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1.5px solid #cbd5e1;
            padding: 18px;
            margin-bottom: 18px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .adm-card h2, .adm-card h3 {
            margin-top: 0;
            font-size: 1.08rem;
            color: #0f172a;
        }
        .adm-input, .adm-select, .adm-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.9rem;
            background: #ffffff;
        }
        .adm-input:focus, .adm-select:focus, .adm-textarea:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
        }
        .adm-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.14);
        }
        .adm-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
        }
        .adm-btn:active { transform: translateY(0); }
        .adm-btn-primary { background: linear-gradient(135deg, #2563eb, #1e3a8a); color: #ffffff; }
        .adm-btn-gold { background: linear-gradient(135deg, #fbbf24, #d97706); color: #0f172a; }
        .adm-btn-emerald { background: linear-gradient(135deg, #10b981, #047857); color: #ffffff; }
        .adm-btn-magenta { background: linear-gradient(135deg, #ec4899, #a21caf); color: #ffffff; }
        .adm-btn-cyan { background: linear-gradient(135deg, #06b6d4, #0369a1); color: #ffffff; }
        .adm-btn-indigo { background: linear-gradient(135deg, #6366f1, #3730a3); color: #ffffff; }
        .adm-btn-danger { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #ffffff; }
        .adm-btn-sm { padding: 7px 12px; font-size: 0.78rem; border-radius: 8px; }
        .adm-quick-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .adm-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }
        .adm-table th {
            text-align: left;
            padding: 10px;
            background: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            color: #334155;
            font-weight: 800;
        }
        .adm-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .adm-alert-success {
            background: #d1fae5;
            border: 2px solid #10b981;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 700;
        }
        .adm-alert-error {
            background: #fee2e2;
            border: 2px solid #ef4444;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 700;
        }
        svg.w-5, svg.h-5, nav[aria-label="Pagination Navigation"] svg {
            width: 18px !important;
            height: 18px !important;
            max-width: 18px !important;
            max-height: 18px !important;
        }
        .wb-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 14px;
            padding: 10px 14px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
        }
        .wb-page-meta {
            font-size: 0.82rem;
            color: #475569;
        }
        .wb-page-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .wb-page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 800;
            text-decoration: none;
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            transition: all 0.15s ease;
        }
        .wb-page-btn:hover:not(.disabled):not(.active) {
            background: #1e3a8a;
            color: #ffffff;
            border-color: #1e3a8a;
        }
        .wb-page-btn.active {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #0f172a;
            border-color: #d97706;
        }
        .wb-page-btn.disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
        @media (max-width: 900px) {
            .adm-shell { flex-direction: column; }
            .adm-sidebar {
                width: 100%;
                padding: 12px 14px;
                border-right: none;
                border-bottom: 3px solid #f59e0b;
            }
            .adm-brand {
                margin-bottom: 0;
                padding-bottom: 0;
                border-bottom: none;
            }
            .adm-mobile-toggle { display: inline-flex; }
            .adm-nav-group {
                display: none;
                padding-top: 12px;
                margin-top: 10px;
                border-top: 1px solid rgba(255,255,255,0.14);
            }
            .adm-nav-group.open { display: flex; }
            .adm-content { padding: 12px; }
        }
    </style>
</head>
<body>
    <div class="adm-shell">
        <aside class="adm-sidebar">
            <div class="adm-brand">
                <div class="adm-brand-left">
                    <img src="{{ asset(ltrim($settings['logo_path'] ?? 'images/logo-emblem.jpg', '/')) }}" alt="Logo">
                    <div>
                        <strong>{{ $settings['site_name'] ?? 'West Bengal Bazar' }}</strong>
                        <small>Admin Control Center</small>
                    </div>
                </div>
                <button type="button" class="adm-mobile-toggle" onclick="document.getElementById('admNavGroup').classList.toggle('open')">
                    ☰ Menu
                </button>
            </div>

            <div id="admNavGroup" class="adm-nav-group">
                <div style="font-size:0.7rem; font-weight:800; letter-spacing:0.8px; color:#94a3b8; text-transform:uppercase; padding:4px 12px 2px;">
                    West Bengal Bazar
                </div>
                <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard Overview</a>
                <a href="{{ route('admin.today-result') }}" class="adm-nav-link {{ request()->routeIs('admin.today-result') ? 'active' : '' }}">⚡ WB Bazar Today Result</a>
                <a href="{{ route('admin.tips', ['market' => 'west-bengal-bazar']) }}" class="adm-nav-link {{ request()->routeIs('admin.tips') ? 'active' : '' }}">🔥 WB Bazar Super Jodi</a>
                <a href="{{ route('admin.panel-editor', ['market' => 'west-bengal-bazar']) }}" class="adm-nav-link {{ request()->routeIs('admin.panel-editor') ? 'active' : '' }}">📅 WB Bazar Panel Chart</a>

                <div style="font-size:0.7rem; font-weight:800; letter-spacing:0.8px; color:#94a3b8; text-transform:uppercase; padding:10px 12px 2px;">
                    Full Website Controls
                </div>
                <a href="{{ route('admin.sections') }}" class="adm-nav-link {{ request()->routeIs('admin.sections') ? 'active' : '' }}">🎛 Sections On/Off &amp; Custom</a>
                <a href="{{ route('admin.markets') }}" class="adm-nav-link {{ request()->routeIs('admin.markets') ? 'active' : '' }}">🏛 All Night Markets</a>
                <a href="{{ route('admin.result-widgets') }}" class="adm-nav-link {{ request()->routeIs('admin.result-widgets') ? 'active' : '' }}">⭐ Golden Ank &amp; Guessing</a>
                <a href="{{ route('admin.blog') }}" class="adm-nav-link {{ request()->routeIs('admin.blog') ? 'active' : '' }}">📰 Blog Articles</a>
                <a href="{{ route('admin.pages') }}" class="adm-nav-link {{ request()->routeIs('admin.pages') ? 'active' : '' }}">📄 Pages &amp; Messages</a>
                <a href="{{ route('admin.settings') }}" class="adm-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">⚙️ Settings &amp; Live Sync</a>

                <div style="margin-top:auto; padding-top:14px; border-top:1px solid rgba(255,255,255,0.14); display:grid; gap:8px;">
                    <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-cyan">🌐 View Live Website ↗</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="adm-btn adm-btn-danger" style="width:100%;">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="adm-main">
            <header class="adm-topbar">
                <div>
                    <strong style="font-size:1.05rem;">@yield('page_title', 'West Bengal Bazar Admin Dashboard')</strong>
                </div>
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; font-size:0.84rem; color:#475569;">
                    <span style="background:#f1f5f9; padding:5px 10px; border-radius:8px; font-weight:700; color:#0f172a;">📅 {{ now('Asia/Kolkata')->format('d M Y') }}</span>
                    <span>Admin: <strong>{{ auth()->user()->name }}</strong></span>
                    <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-magenta adm-btn-sm">🌐 Live Site ↗</a>
                </div>
            </header>

            <div class="adm-content">

                @if (session('success'))
                    <div class="adm-alert-success">✓ {{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="adm-alert-error">
                        <ul style="margin:0; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
