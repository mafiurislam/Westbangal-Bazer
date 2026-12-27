@extends('layouts.portal')

@section('title', $page->title . ' | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', strtoupper($page->title))

@section('content')
    <div class="wb-pink-heading">{{ strtoupper($page->title) }}</div>
    <div class="wb-dir-card" style="padding:24px; line-height:1.8; font-size:0.95rem;">
        {!! nl2br(e($page->content)) !!}
    </div>
    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
