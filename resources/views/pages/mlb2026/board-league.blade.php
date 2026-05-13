@php
    /** @var string $leagueKey nl|al */
    /** @var string $title */
    /** @var \Illuminate\Support\Collection<int, object> $rows */
@endphp
<h2 class="mlb2026-league-title" style="text-align:center;font-size:1.35rem;margin:1.25rem 0 0.5rem;font-weight:700;color:#1f2937;">
    {{ $title }}
</h2>
<div class="nba-container06 mlb2026-board-head" data-league="{{ $leagueKey }}"
     style="{{ $rows->isEmpty() ? 'display:none;' : '' }}">
    <div class="nba-container07">
        <div class="nba-container08"><h1 class="nba-text025"></h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="line" role="button" tabindex="0">Line</h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="day"><span>Day Week</span></h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="day_site"><span>Site Day</span></h1></div>
        <div class="nba-container13"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="good"><span>The Good</span></h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="mrt">Series MRT</h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="site">Series Site</h1></div>
        <div class="nba-container08"><h1 class="nba-text025 mlb2026-th-sortable" data-sort="line2"><span>Line</span></h1></div>
        <div class="nba-container08 dupimage"><h1 class="nba-text018 mlb2026-th-sortable sorted-desc" data-sort="conviction">+ / −</h1></div>
    </div>
</div>

<div id="mlb-{{ $leagueKey }}-rows" class="mlb2026-rows" data-league="{{ $leagueKey }}">
    @foreach ($rows as $r)
        <div class="nba-container18 mlb2026-board-row"
             data-sort-line="{{ $r->sort_line ?? '' }}"
             data-sort-day="{{ $r->sort_day ?? '' }}"
             data-sort-day_site="{{ $r->sort_day_site ?? '' }}"
             data-sort-good="{{ $r->sort_good ?? '' }}"
             data-sort-mrt="{{ $r->sort_mrt ?? '' }}"
             data-sort-site="{{ $r->sort_site ?? '' }}"
             data-sort-line2="{{ $r->sort_line ?? '' }}"
             data-sort-conviction="{{ $r->sort_conviction ?? '' }}"
             data-lane="{{ $r->lane }}">
            <div class="nba-container19">
                @if ($r->lane === 'good')
                    <span class="mlb-lane" title="Good" style="font-size:10px;color:#2b8a3e;font-weight:800;margin-right:4px;">●</span>
                @elseif ($r->lane === 'bad')
                    <span class="mlb-lane" title="Bad" style="font-size:10px;color:#c92a2a;font-weight:800;margin-right:4px;">●</span>
                @elseif ($r->lane === 'misc')
                    <span class="mlb-lane" title="Misc" style="font-size:10px;color:#868e96;font-weight:800;margin-right:4px;">●</span>
                @elseif ($r->lane === 'recertify')
                    <span class="mlb-lane" title="Recertify" style="font-size:10px;color:#f08c00;font-weight:800;margin-right:4px;">!</span>
                @endif
                <img alt="{{ $r->team_id }}" src="{{ $r->logo }}"
                     class="nba-image1 image-left"
                     onerror="this.src='/img/logos/mlb.png'">
                <span class="team-name team-name-custom-font-size desktop">{{ $r->team_name }}</span>
            </div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->line }}</h1></div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->day }}</h1></div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->day_site }}</h1></div>
            <div class="nba-container24"><h1 class="nba-text052">{!! $r->middle !!}</h1></div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->mrt }}</h1></div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->site }}</h1></div>
            <div class="nba-container20"><h1 class="nba-text044">{{ $r->line }}</h1></div>
            <div class="nba-container19 dupimage">
                @if (!empty($r->game_result))
                    @if ($r->game_result === 'W')
                        <img alt="Win" src="{{ asset('img/adds/money.png') }}" class="nba-image1 image-right">
                    @elseif ($r->game_result === 'L')
                        <img alt="Loss" src="{{ asset('img/adds/trash.png') }}" class="nba-image1 image-right">
                    @else
                        <img height="50" src="https://sportsdata.com/img/adds/push.png" alt="Push" class="nba-image1 image-right">
                    @endif
                @elseif ($r->off_day)
                    <span class="conviction-badge" style="background:#dee2e6;color:#495057;font-size:14px;">Off</span>
                @else
                    <span class="conviction-badge {{ $r->cs_class }}">
                        {{ $r->cs !== null ? (($r->cs > 0 ? '+' : '') . $r->cs) : '—' }}
                    </span>
                @endif
            </div>
        </div>
    @endforeach
</div>
