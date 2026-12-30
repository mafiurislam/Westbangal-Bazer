@extends('layouts.admin')

@section('title', 'Branding, Settings & Admin Users')
@section('page_title', 'Branding, Logo, Hero Banner, Settings & Admin Users CRUD')

@section('content')
    <div class="adm-card">
        <h2>Customize Website Identity, Banner &amp; Lucky Numbers</h2>
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" style="display:grid; gap:14px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px;">
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Site / Logo Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'West Bengal Bazar' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Primary Featured Market on Home</label>
                    <select name="primary_market_slug" class="adm-select">
                        @foreach ($markets as $m)
                            <option value="{{ $m->slug }}" {{ ($settings['primary_market_slug'] ?? 'west-bengal-bazar') === $m->slug ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:12px;">
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Hero Banner Title</label>
                    <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Golden Ank</label>
                    <input type="text" name="golden_ank" value="{{ $settings['golden_ank'] ?? '' }}" class="adm-input">
                </div>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Hero Banner Subtitle</label>
                <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" class="adm-input">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Scrolling Ticker Notice</label>
                <input type="text" name="ticker_notice" value="{{ $settings['ticker_notice'] ?? '' }}" class="adm-input">
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Final Ank Ticker Strip</label>
                <input type="text" name="final_ank_ticker" value="{{ $settings['final_ank_ticker'] ?? '' }}" class="adm-input">
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px;">
                <div style="border:1.5px dashed #cbd5e1; padding:12px; border-radius:10px;">
                    <label style="font-size:0.8rem; font-weight:700; display:block; margin-bottom:6px;">Upload New Logo Emblem</label>
                    <img src="{{ asset(ltrim($settings['logo_path'] ?? 'images/logo-emblem.jpg', '/')) }}" alt="Current Logo" style="height:56px; border-radius:8px; margin-bottom:8px; display:block;">
                    <input type="file" name="logo_file" accept="image/*">
                </div>

                <div style="border:1.5px dashed #cbd5e1; padding:12px; border-radius:10px;">
                    <label style="font-size:0.8rem; font-weight:700; display:block; margin-bottom:6px;">Upload New Hero Banner Image</label>
                    <img src="{{ asset(ltrim($settings['banner_path'] ?? 'images/hero-banner.jpg', '/')) }}" alt="Current Banner" style="height:56px; border-radius:8px; margin-bottom:8px; display:block;">
                    <input type="file" name="banner_file" accept="image/*">
                </div>

                <div style="border:1.5px dashed #cbd5e1; padding:12px; border-radius:10px;">
                    <label style="font-size:0.8rem; font-weight:700; display:block; margin-bottom:6px;">Upload Live Badge Image</label>
                    <img src="{{ asset(ltrim($settings['badge_path'] ?? 'images/live-badge.jpg', '/')) }}" alt="Current Badge" style="height:56px; border-radius:8px; margin-bottom:8px; display:block;">
                    <input type="file" name="badge_file" accept="image/*">
                </div>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">Disclaimer Text</label>
                <textarea name="disclaimer_text" rows="3" class="adm-textarea">{{ $settings['disclaimer_text'] ?? '' }}</textarea>
            </div>

            <div>
                <label style="font-size:0.8rem; font-weight:700;">SEO Summary Text</label>
                <textarea name="seo_summary" rows="2" class="adm-textarea">{{ $settings['seo_summary'] ?? '' }}</textarea>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px;">
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Copyright Text</label>
                    <input type="text" name="copyright_text" value="{{ $settings['copyright_text'] ?? '' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Contact Email</label>
                    <input type="text" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:700;">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="adm-input">
                </div>
            </div>

            <div>
                <button type="submit" class="adm-btn adm-btn-gold">Save All Settings</button>
            </div>
        </form>
    </div>

    {{-- Admin Accounts CRUD --}}
    <div class="adm-card" style="border:2px solid #1e3a8a;">
        <h2>🔐 Admin Users Manager (Create, Update Password/Username, Delete)</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:10px; align-items:end; margin-bottom:16px;">
            @csrf
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Full Name</label>
                <input type="text" name="name" placeholder="Staff Admin" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Username</label>
                <input type="text" name="username" placeholder="username" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Email</label>
                <input type="email" name="email" placeholder="staff@westbengalbazar.local" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Password</label>
                <input type="password" name="password" placeholder="Min 4 chars" class="adm-input" required>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">+ Add Admin</button>
            </div>
        </form>

        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr><th>Name</th><th>Username</th><th>Email</th><th>New Password (optional)</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <form method="POST" action="{{ route('admin.users.update', $u) }}">
                                @csrf
                                @method('PUT')
                                <td><input type="text" name="name" value="{{ $u->name }}" class="adm-input" required></td>
                                <td><input type="text" name="username" value="{{ $u->username }}" class="adm-input" required></td>
                                <td><input type="email" name="email" value="{{ $u->email }}" class="adm-input" required></td>
                                <td><input type="password" name="password" placeholder="Leave blank to keep" class="adm-input"></td>
                                <td style="white-space:nowrap;">
                                    <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Update</button>
                            </form>
                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.delete', $u) }}" style="display:inline;" onsubmit="return confirm('Delete admin {{ $u->username }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                        </form>
                                    @else
                                        <span style="font-size:0.74rem; color:#059669; font-weight:800; margin-left:4px;">Current</span>
                                    @endif
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
