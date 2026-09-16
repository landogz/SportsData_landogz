{{--
    Series slider — the "ATS SERIES / GAME NO. MRT" strip (the pink box) rebuilt
    as a sliding, card-styled panel. It reuses the .gt-* classes and the paging
    JS that already ship with pages._game_tabs (still included on the card), so
    the style and the slider come for free: gtRenderPage() auto-inits every
    .gt-sched[data-gt-page-size] inside a .gt-panel, and one delegated handler
    drives the .gt-pg chevrons.

    Expects: $games (collection). Optional: $seriesPageSize (default 3),
    $seriesTitle (default 'Series').
--}}
@php
    $seriesRows     = $games ?? [];
    $seriesPageSize = $seriesPageSize ?? 3;
    $seriesTitle    = $seriesTitle ?? 'Series';
@endphp

@if(count($seriesRows) > 0)
<div class="gt-wrap gt-on-schedule gt-series">
    <div class="gt-body">
        <div class="gt-panel is-active" data-gt-panel="series" role="tabpanel" aria-label="{{ $seriesTitle }}">
            <div style="overflow-x:auto;">
                {{-- All rows render; the pager shows one window of $seriesPageSize at a time. --}}
                <table class="gt-sched" data-gt-page-size="{{ $seriesPageSize }}" data-gt-page="0">
                    <thead>
                        <tr>
                            <th>Site/Foe</th>
                            <th>Date</th>
                            <th data-cfb-mode-label
                                data-label-su="SU Series"
                                data-label-ats="ATS Series"
                                data-label-ou="OU Series">ATS Series</th>
                            <th>Game No. MRT</th>
                            <th>RVNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seriesRows as $g)
                            <tr>
                                <td>{{ $g->team_name }} &bull;</td>
                                <td>{{ \Carbon\Carbon::parse($g->event_datetime_input ?? $g->game_date)->format('m/d') }}</td>
                                <td>{{ $g->ats_series }}</td>
                                <td>{{ $g->game_no_mrt }}</td>
                                <td>{{ $g->rvng ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($seriesRows) > $seriesPageSize)
                @php $seriesPages = (int) ceil(count($seriesRows) / $seriesPageSize); @endphp
                <div class="gt-pager">
                    <button type="button" class="gt-pg" data-gt-page-step="-1" aria-label="Previous games">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <span class="gt-dots" aria-hidden="true">
                        @for($i = 0; $i < $seriesPages; $i++)
                            <span class="gt-dot {{ $i === 0 ? 'is-on' : '' }}"></span>
                        @endfor
                    </span>
                    <button type="button" class="gt-pg" data-gt-page-step="1" aria-label="Next games">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
