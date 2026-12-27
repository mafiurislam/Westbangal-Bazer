<div class="wb-chart-wrapper">
    <h3 class="wb-indigo-bar">{{ $market->name }} PANEL CHART</h3>
    <div class="wb-table-scroll">
        <table class="panel-record-table">
            <thead>
                <tr>
                    <th>Date</th>
                    @foreach ($market->day_headers as $dayName)
                        <th colspan="3">{{ $dayName }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($weeks as $week)
                    @php
                        $entriesByDay = $week->entries->keyBy('day_index');
                    @endphp
                    <tr>
                        <td class="date-col">
                            {{ $week->week_start->format('d/m/Y') }}<br>
                            to<br>
                            {{ $week->week_end->format('d/m/Y') }}
                        </td>
                        @for ($d = 1; $d <= $market->days_per_week; $d++)
                            @php
                                $entry = $entriesByDay->get($d);
                                $color = $entry ? $entry->resolved_color : 'black';
                                $colorClass = $color === 'red' ? 'cell-red' : ($color === 'green' ? 'cell-green' : '');
                                $liveClass = ($entry && $entry->is_live) ? 'cell-live-day' : '';
                                $tooltip = $entry
                                    ? ($entry->entry_date?->format('d M Y') . ' • ' . $entry->color_reason)
                                    : 'Pending';
                            @endphp

                            @if ($entry)
                                <td class="day-start {{ $colorClass }} {{ $liveClass }}" title="{{ $tooltip }}">
                                    <span class="patti-stack">
                                        @foreach (str_split($entry->open_patti ?? '***') as $digit)
                                            <span>{{ $digit }}</span>
                                        @endforeach
                                    </span>
                                </td>
                                <td class="jodi-cell {{ $colorClass }} {{ $liveClass }}" title="{{ $tooltip }}">
                                    {{ $entry->jodi ?? '--' }}
                                    @if ($entry->is_live)
                                        <span class="live-mini-tag">LIVE</span>
                                    @endif
                                </td>
                                <td class="{{ $colorClass }} {{ $liveClass }}" title="{{ $tooltip }}">
                                    <span class="patti-stack">
                                        @foreach (str_split($entry->close_patti ?? ($entry->open_patti ? '***' : '---')) as $digit)
                                            <span>{{ $digit }}</span>
                                        @endforeach
                                    </span>
                                </td>
                            @else
                                <td class="day-start" style="color:#cbd5e1;">-</td>
                                <td class="jodi-cell" style="color:#cbd5e1;">-</td>
                                <td style="color:#cbd5e1;">-</td>
                            @endif
                        @endfor
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 1 + ($market->days_per_week * 3) }}" style="padding:24px; color:#64748b;">
                            No panel chart records found for this filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
