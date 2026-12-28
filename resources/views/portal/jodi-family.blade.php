@extends('layouts.portal')

@section('title', 'Jodi Family Chart & Group Jodi | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', 'JODI FAMILY CHART')
@section('hero_subtitle', 'Complete 10 Matka Jodi Families, Half Red (5-Cut) & Full Red (Double) Reference Groups.')

@section('content')
    <div class="kc-panel-hero">
        <h1>JODI FAMILY CHART</h1>
    </div>

    <div class="wb-jump-row">
        <a href="{{ route('pana.220') }}" class="wb-btn wb-btn-gold">220 Pana Chart</a>
        <a href="{{ route('pana.sp') }}" class="wb-jump-btn">SP Pana Chart</a>
        <a href="{{ route('pana.dp') }}" class="wb-jump-btn">DP Pana Chart</a>
        <a href="{{ route('pana.tp') }}" class="wb-jump-btn">TP Pana Chart</a>
        <a href="{{ route('final.ank') }}" class="kc-red-btn" style="padding:7px 16px; font-size:0.84rem;">Final Ank</a>
    </div>

    @foreach ($families as $fam)
        <div class="kc-panna-group">
            <div class="kc-panna-head">{{ $fam['title'] }}</div>
            <div class="kc-panna-body">
                @foreach ($fam['jodis'] as $jodi)
                    <span class="kc-panna-chip {{ !empty($fam['is_red']) ? 'is-red' : '' }}">{{ $jodi }}</span>
                @endforeach
            </div>
        </div>
    @endforeach

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
