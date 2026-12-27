@extends('layouts.portal')

@section('title', 'Search Markets, Jodi & Patti | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', 'SEARCH MARKETS & RECORDS')
@section('hero_subtitle', 'Find Day or Night Markets, Live Results, Specific Jodi (e.g. 84), or 3-Digit Patti (e.g. 189) Across All Charts.')

@section('content')
    <div class="wb-pink-heading">🔍 SEARCH MARKETS, JODI &amp; PATTI</div>

    <div class="wb-search-strip">
        <form method="GET" action="{{ route('search') }}" class="wb-search-form" style="flex-wrap:wrap;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search market name, Jodi (e.g. 84), or Patti (e.g. 189)..." class="wb-search-input">
            <select name="session" class="wb-search-input" style="max-width:170px;">
                <option value="all" {{ $session === 'all' ? 'selected' : '' }}>All Sessions</option>
                <option value="morning" {{ $session === 'morning' ? 'selected' : '' }}>🌅 Morning</option>
                <option value="day" {{ $session === 'day' ? 'selected' : '' }}>☀️ Day</option>
                <option value="night" {{ $session === 'night' ? 'selected' : '' }}>🌙 Night</option>
            </select>
            <button type="submit" class="wb-btn wb-btn-gold">Search</button>
        </form>
    </div>

    <div class="wb-dir-card">
        <div class="wb-dir-pill">Matched Markets ({{ $matchedMarkets->count() }})</div>
        <div class="wb-market-list">
            @forelse ($matchedMarkets as $m)
                <div class="wb-market-card {{ $m->is_highlighted ? 'is-highlighted' : '' }}">
                    <div style="margin-bottom:4px;">
                        <span class="wb-session-tag wb-tag-{{ $m->session_type }}">{{ strtoupper($m->session_type) }}</span>
                    </div>
                    <div class="wb-market-card-name">{{ $m->name }}</div>
                    <div class="wb-market-flex">
                        <a href="{{ route('jodi.chart', $m->slug) }}" class="wb-card-side-btn">Jodi</a>
                        <div>
                            <div class="wb-card-result">{{ $m->formatted_result }}</div>
                            <div class="wb-card-time">{{ $m->open_time }} - {{ $m->close_time }}</div>
                        </div>
                        <a href="{{ route('panel.chart', $m->slug) }}" class="wb-card-side-btn">Panel</a>
                    </div>
                </div>
            @empty
                <p style="color:#64748b;">No markets matched your search.</p>
            @endforelse
        </div>
    </div>

    @if ($matchedEntries->isNotEmpty())
        <div class="wb-chart-wrapper">
            <h3 class="wb-indigo-bar">MATCHED HISTORICAL ENTRIES FOR "{{ $q }}"</h3>
            <div class="wb-table-scroll">
                <table class="jodi-record-table" style="font-size:0.9rem;">
                    <thead>
                        <tr><th>Date</th><th>Market</th><th>Open</th><th>Jodi</th><th>Close</th><th>Chart</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($matchedEntries as $entry)
                            <tr>
                                <td style="font-size:0.84rem;">{{ optional($entry->entry_date)->format('d/m/Y') }}</td>
                                <td style="font-size:0.88rem; color:#1e3a8a;">{{ $entry->market?->name }}</td>
                                <td style="font-size:1rem;">{{ $entry->open_patti }}</td>
                                <td class="{{ $entry->resolved_color === 'red' ? 'cell-red' : '' }}" style="font-size:1.25rem;">{{ $entry->jodi }}</td>
                                <td style="font-size:1rem;">{{ $entry->close_patti ?? '***' }}</td>
                                <td style="font-size:0.78rem;">
                                    @if ($entry->market)
                                        <a href="{{ route('panel.chart', $entry->market->slug) }}" class="wb-card-side-btn">Open Chart</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @include('partials.directory', ['allMarkets' => $allMarkets])
@endsection
