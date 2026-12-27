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
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }
        .adm-shell {
            display: flex;
            min-height: 100vh;
        }
        .adm-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0c1229 0%, #1e1b4b 100%);
            color: #e2e8f0;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-shrink: 0;
        }
        .adm-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 8px;
        }
        .adm-brand img {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #f59e0b;
        }
        .adm-brand strong {
            display: block;
            color: #fde047;
            font-size: 0.96rem;
        }
        .adm-brand small {
            color: #94a3b8;
            font-size: 0.72rem;
        }
        .adm-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }
        .adm-nav-link:hover, .adm-nav-link.active {
            background: rgba(245, 158, 11, 0.18);
            color: #fde047;
        }
        .adm-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .adm-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .adm-content {
            padding: 24px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
        }
        .adm-grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }
        .adm-stat {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .adm-stat-label {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 600;
        }
        .adm-stat-val {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 4px;
        }
        .adm-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .adm-card h2, .adm-card h3 {
            margin-top: 0;
            font-size: 1.1rem;
            color: #0f172a;
        }
        .adm-input, .adm-select, .adm-textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 9px;
            font-family: inherit;
            font-size: 0.88rem;
            background: #ffffff;
        }
        .adm-input:focus, .adm-select:focus, .adm-textarea:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.16);
        }
        .adm-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 9px;
            border: none;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .adm-btn-primary { background: #1e3a8a; color: #ffffff; }
        .adm-btn-primary:hover { background: #1e40af; }
        .adm-btn-gold { background: linear-gradient(135deg, #f59e0b, #d97706); color: #ffffff; }
        .adm-btn-gold:hover { filter: brightness(1.06); }
        .adm-btn-danger { background: #dc2626; color: #ffffff; }
        .adm-btn-sm { padding: 5px 10px; font-size: 0.78rem; }
        .adm-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .adm-table th {
            text-align: left;
            padding: 10px;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            color: #475569;
            font-weight: 700;
        }
        .adm-table td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .adm-alert-success {
            background: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-weight: 600;
        }
        .adm-alert-error {
            background: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-weight: 600;
        }
        @media (max-width: 900px) {
            .adm-shell { flex-direction: column; }
            .adm-sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; align-items: center; }
        }
    </style>
</head>
<body>
    <div class="adm-shell">
        <aside class="adm-sidebar">
            <div class="adm-brand">
                <img src="{{ asset(ltrim($settings['logo_path'] ?? 'images/logo-emblem.jpg', '/')) }}" alt="Logo">
                <div>
                    <strong>{{ $settings['site_name'] ?? 'West Bengal Bazar' }}</strong>
                    <small>Management Console</small>
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard &amp; Publish</a>
            <a href="{{ route('admin.markets') }}" class="adm-nav-link {{ request()->routeIs('admin.markets') ? 'active' : '' }}">🏛 Markets Manager</a>
            <a href="{{ route('admin.panel-editor') }}" class="adm-nav-link {{ request()->routeIs('admin.panel-editor') ? 'active' : '' }}">📅 Panel Chart Editor</a>
            <a href="{{ route('admin.result-widgets') }}" class="adm-nav-link {{ request()->routeIs('admin.result-widgets') ? 'active' : '' }}">⚡ Starline, Fix &amp; Guessing</a>
            <a href="{{ route('admin.blog') }}" class="adm-nav-link {{ request()->routeIs('admin.blog') ? 'active' : '' }}">📰 Blog Articles</a>
            <a href="{{ route('admin.settings') }}" class="adm-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">🎨 Branding &amp; Settings</a>
            <a href="{{ route('admin.pages') }}" class="adm-nav-link {{ request()->routeIs('admin.pages') ? 'active' : '' }}">📄 Pages &amp; Messages</a>

            <div style="margin-top:auto; padding-top:16px; border-top:1px solid rgba(255,255,255,0.12); display:grid; gap:8px;">
                <a href="{{ route('home') }}" target="_blank" class="adm-nav-link">🌐 View Public Website ↗</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="adm-btn adm-btn-danger" style="width:100%;">Logout</button>
                </form>
            </div>
        </aside>

        <div class="adm-main">
            <header class="adm-topbar">
                <div>
                    <strong style="font-size:1.05rem;">@yield('page_title', 'Admin Dashboard')</strong>
                </div>
                <div style="font-size:0.84rem; color:#475569;">
                    Signed in as <strong>{{ auth()->user()->name }}</strong>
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
