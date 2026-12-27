@extends('layouts.portal')

@section('title', 'Blog & Chart Guides | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', 'WEST BENGAL BAZAR BLOG')
@section('hero_subtitle', 'Numeric Chart Tutorials, Day & Night Market Schedules, Formula Guides & Updates.')

@section('content')
    <div class="wb-pink-heading">📰 WEST BENGAL BAZAR GUIDES &amp; BLOG</div>

    <div class="wb-blog-grid">
        @foreach ($posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="wb-blog-card">
                <img src="{{ asset(ltrim($post->image_path ?? 'images/hero-banner.jpg', '/')) }}" alt="{{ $post->title }}">
                <div style="padding:14px; display:flex; flex-direction:column; gap:6px; flex:1;">
                    <div style="display:flex; justify-content:space-between; font-size:0.74rem; font-weight:800; color:#047857;">
                        <span>{{ strtoupper($post->category) }}</span>
                        <span style="color:#64748b;">{{ optional($post->published_at)->format('d M Y') }}</span>
                    </div>
                    <h3 style="margin:0; font-size:1.02rem; color:#0f172a;">{{ $post->title }}</h3>
                    <p style="margin:0; font-size:0.84rem; color:#475569;">{{ $post->excerpt }}</p>
                    <span style="margin-top:auto; padding-top:8px; font-size:0.8rem; font-weight:800; color:#1e3a8a;">Read Article →</span>
                </div>
            </a>
        @endforeach
    </div>

    <div style="margin:14px 0;">
        {{ $posts->links() }}
    </div>

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
