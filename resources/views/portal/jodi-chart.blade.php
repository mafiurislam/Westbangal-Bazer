@extends('layouts.portal')

@section('title', $market->name . ' Jodi Result Chart | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', $market->name . ' JODI CHART')
@section('hero_subtitle', 'Complete ' . $market->name . ' Jodi Chart Record Grid with Red Double/Cut Highlights & Instant Panel Switch.')

@section('content')
    <div class="wb-pink-heading">{{ $market->name }} JODI CHART</div>

    <div class="wb-para-box">
        <h2>{{ $market->name }} JODI RESULT CHART RECORDS</h2>
        <p>Tap or hover any Jodi cell to inspect its exact calendar date and Open/Close Patti breakdown. Red cells indicate Doubles (Full Red), 5-Difference Cuts (Half Red), or Holidays (**).</p>
    </div>

    @include('partials.live-result-card', ['market' => $market])

    <div class="wb-jump-row">
        <a href="#bottom" class="wb-jump-btn">⬇ Go to Bottom</a>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-btn wb-btn-gold">📊 Switch to Panel Chart</a>
        <a href="{{ route('home') }}" class="wb-jump-btn">🏠 Back to Home</a>
    </div>

    <div class="wb-legend-bar">
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#dc2626;"></span> Red ({{ $stats['red'] }}) = Double / 5-Cut / Holiday</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#0f172a;"></span> Black ({{ $stats['black'] }}) = Regular Jodi</span>
        <span class="wb-legend-item"><span class="wb-swatch" style="background:#10b981;"></span> Green Ring = Latest Live Result</span>
    </div>

    <div class="wb-chart-wrapper">
        <h3 class="wb-indigo-bar">{{ $market->name }} JODI CHART ({{ $weeks->count() }} WEEKS)</h3>
        <div class="wb-table-scroll">
            <table class="jodi-record-table">
                <thead>
                    <tr>
                        @foreach ($market->day_headers as $dayName)
                            <th>{{ $dayName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($weeks as $week)
                        @php $entriesByDay = $week->entries->keyBy('day_index'); @endphp
                        <tr>
                            @for ($d = 1; $d <= $market->days_per_week; $d++)
                                @php
                                    $entry = $entriesByDay->get($d);
                                    $color = $entry ? $entry->resolved_color : 'black';
                                    $colorClass = $color === 'red' ? 'cell-red' : ($color === 'green' ? 'cell-green' : '');
                                    $liveClass = ($entry && $entry->is_live) ? 'cell-live-day' : '';
                                    $tooltip = $entry
                                        ? ($entry->entry_date?->format('d M Y') . ' | Patti: ' . ($entry->open_patti ?? '***') . '-' . ($entry->close_patti ?? '***'))
                                        : 'Pending';
                                @endphp
                                <td class="{{ $colorClass }} {{ $liveClass }}" title="{{ $tooltip }}">
                                    {{ $entry ? ($entry->jodi ?? '--') : '-' }}
                                    @if ($entry && $entry->is_live)
                                        <span class="live-mini-tag">LIVE</span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="bottom" class="wb-jump-row">
        <a href="#top" class="wb-jump-btn wb-jump-red">⬆ Go to Top</a>
        <a href="{{ route('panel.record', $market->slug) }}" class="wb-jump-btn">📊 View Panel Chart</a>
        <a href="{{ route('home') }}" class="wb-btn wb-btn-green">🏠 Back to Home</a>
    </div>

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
