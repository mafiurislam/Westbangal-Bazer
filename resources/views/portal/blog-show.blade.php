@extends('layouts.portal')

@section('title', $post->title . ' | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', strtoupper($post->category))
@section('hero_subtitle', $post->title)

@section('content')
    <div class="wb-dir-card" style="padding:22px;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; font-size:0.82rem; font-weight:700; color:#047857; margin-bottom:10px;">
            <span>Category: {{ $post->category }}</span>
            <span style="color:#64748b;">Published: {{ optional($post->published_at)->format('d F Y') }}</span>
        </div>

        <h1 style="margin:0 0 14px; font-size:1.55rem; color:#0f172a;">{{ $post->title }}</h1>

        <img src="{{ asset(ltrim($post->image_path ?? 'images/hero-banner.jpg', '/')) }}" alt="{{ $post->title }}"
             style="width:100%; max-height:300px; object-fit:cover; border-radius:12px; margin-bottom:16px;">

        <div style="line-height:1.85; font-size:0.95rem; color:#1e293b;">
            {!! nl2br(e($post->content)) !!}
        </div>

        <div style="margin-top:20px;">
            <a href="{{ route('blog.index') }}" class="wb-jump-btn">← Back to All Articles</a>
        </div>
    </div>

    @if ($recentPosts->isNotEmpty())
        <div class="wb-pink-heading">📚 MORE GUIDES</div>
        <div class="wb-blog-grid">
            @foreach ($recentPosts as $rp)
                <a href="{{ route('blog.show', $rp->slug) }}" class="wb-blog-card">
                    <div style="padding:14px;">
                        <strong style="color:#1e3a8a;">{{ $rp->title }}</strong>
                        <p style="margin:6px 0 0; font-size:0.82rem; color:#475569;">{{ $rp->excerpt }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
