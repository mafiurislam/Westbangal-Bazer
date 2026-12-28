@extends('layouts.portal')

@section('title', $meta['title'] . ' | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', $meta['title'])
@section('hero_subtitle', $meta['subtitle'])

@section('content')
    <div class="kc-panel-hero">
        <h1>{{ $meta['title'] }} ({{ $totalCount }} PANAS)</h1>
    </div>

    <div class="wb-jump-row">
        <a href="{{ route('pana.220') }}" class="wb-btn {{ $type === '220' ? 'wb-btn-gold' : 'wb-jump-btn' }}">220 Pana Chart</a>
        <a href="{{ route('pana.sp') }}" class="wb-btn {{ $type === 'sp' ? 'wb-btn-gold' : 'wb-jump-btn' }}">SP Pana Chart</a>
        <a href="{{ route('pana.dp') }}" class="wb-btn {{ $type === 'dp' ? 'wb-btn-gold' : 'wb-jump-btn' }}">DP Pana Chart</a>
        <a href="{{ route('pana.tp') }}" class="wb-btn {{ $type === 'tp' ? 'wb-btn-gold' : 'wb-jump-btn' }}">TP Pana Chart</a>
        <a href="{{ route('jodi.family') }}" class="wb-btn wb-btn-green">Jodi Family Chart</a>
        <a href="{{ route('final.ank') }}" class="kc-red-btn" style="padding:7px 16px; font-size:0.84rem;">Final Ank</a>
    </div>

    <div class="wb-para-box">
        <h2>{{ $meta['subtitle'] }}</h2>
        <p>{{ $meta['desc'] }}</p>
    </div>

    @foreach ($groups as $ank => $panas)
        <div class="kc-panna-group">
            <div class="kc-panna-head">ANK {{ $ank }} ({{ count($panas) }} PANAS)</div>
            <div class="kc-panna-body">
                @foreach ($panas as $pana)
                    <span class="kc-panna-chip {{ $type === 'tp' ? 'is-red' : '' }}">{{ $pana }}</span>
                @endforeach
            </div>
        </div>
    @endforeach

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
