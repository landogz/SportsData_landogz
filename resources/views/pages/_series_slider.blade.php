{{--
    Series slider — the "ATS SERIES / GAME NO. MRT" strip (the pink box) rebuilt
    as a sliding, card-styled panel. Reuses the .gt-* classes and paging JS that
    pages._game_tabs already ships, so style + slider come for free.

    Expects: $games (collection).
    Optional:
      $seriesPageSize (default 3)
      $seriesTitle    (default 'Series')
      $accent         team color for pager outline / chevrons (e.g. '#BF5700')
      $rvngPos        'last' (default, CFB — RVNG is the last column) or
                      'second' (NFL — RVNG sits right after Site/Foe, matching
                      the NFL game-log table above it).
--}}
@php
    $seriesRows     = $games ?? [];
    $seriesPageSize = $seriesPageSize ?? 3;
    $seriesTitle    = $seriesTitle ?? 'Series';
    $rvngPos        = $rvngPos ?? 'last';
    $rvngSecond     = $rvngPos === 'second';
    $accent         = $accent ?? null;
@endphp

@if(count($seriesRows) > 0)
<div class="gt-wrap gt-on-schedule gt-series {{ $rvngSecond ? 'gt-series--rvng2' : '' }}"
     @if($accent) style="--gt-accent: {{ $accent }};" @endif>
    <div class="gt-body">
        <div class="gt-panel is-active" data-gt-panel="series" role="tabpanel" aria-label="{{ $seriesTitle }}">
            <div style="overflow-x:auto;">
                <table class="gt-sched" data-gt-page-size="{{ $seriesPageSize }}" data-gt-page="0">
                    <thead>
                        <tr>
                            <th>Site/Foe</th>
                            @if($rvngSecond)<th>RVNG</th>@endif
                            <th>Date</th>
                            <th data-cfb-mode-label
                                data-label-su="SU Series"
                                data-label-ats="ATS Series"
                                data-label-ou="OU Series">ATS Series</th>
                            <th>Game No. MRT</th>
                            @unless($rvngSecond)<th>RVNG</th>@endunless
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seriesRows as $g)
                            <tr>
                                <td>{{ $g->team_name }} &bull;</td>
                                @if($rvngSecond)<td>{{ $g->rvng ?? '' }}</td>@endif
                                <td>{{ \Carbon\Carbon::parse($g->event_datetime_input ?? $g->game_date)->format('m/d') }}</td>
                                <td>{{ $g->ats_series }}</td>
                                <td>{{ $g->game_no_mrt }}</td>
                                @unless($rvngSecond)<td>{{ $g->rvng ?? '' }}</td>@endunless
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
