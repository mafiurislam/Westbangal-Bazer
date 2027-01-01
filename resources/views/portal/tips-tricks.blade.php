@extends('layouts.portal')

@section('title', ($selectedMarket ? $selectedMarket->name . ' ' : '') . 'Tips & Tricks | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', ($selectedMarket ? $selectedMarket->name . ' ' : '') . 'TIPS & TRICKS')
@section('hero_subtitle', 'Daily 1st Turn, Running Turn, Fixx Dhamaka & Super Jodi Guessing Archive.')

@section('content')
    <div class="kc-panel-hero">
        <h1>{{ $selectedMarket ? $selectedMarket->name : 'WEST BENGAL BAZAR' }} TIPS &amp; TRICKS</h1>
    </div>

    <div class="wb-jump-row">
        @foreach ($allMarkets as $m)
            <a href="{{ route('tips.index', $m->slug) }}"
               class="wb-btn {{ $selectedMarket && $selectedMarket->id === $m->id ? 'wb-btn-gold' : 'wb-jump-btn' }}"
               style="padding:6px 12px; font-size:0.78rem;">
                {{ $m->name }}
            </a>
        @endforeach
    </div>

    @if ($selectedMarket)
        @include('partials.live-result-card', ['market' => $selectedMarket])
    @endif

    @forelse ($tips as $tip)
        @include('partials.tips-card', ['market' => $tip->market ?? $selectedMarket, 'tip' => $tip, 'showAllTipsButton' => false, 'isArchiveList' => ! $loop->first])
    @empty
        <div class="wb-para-box">
            <h2>No Tips &amp; Tricks Published Yet</h2>
            <p>Admin can publish daily 1st Turn, Running Turn &amp; Super Jodi cards from the Admin Dashboard.</p>
        </div>
    @endforelse

    <div style="margin:14px 0; text-align:center;">
        {{ $tips->links() }}
    </div>

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
