@extends('layouts.admin')

@section('title', 'Branding & Site Settings')
@section('page_title', 'Branding, Logo, Hero Banner & Global Site Settings')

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

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:12px;">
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
@endsection
