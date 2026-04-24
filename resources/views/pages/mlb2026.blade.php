@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">

<style>
    body { font-family: 'Times New Roman', sans-serif; }
    h1, h2, h3, h4, h5, h6, span { font-family: 'Times New Roman', sans-serif; }
    span a { font-family: 'Times New Roman', sans-serif; }

    .nba-container02 {
        background-image: url(/img/helmets/mlb2.png) !important;
        background-position: center;
        background-size: contain;
        background-repeat: no-repeat;
        padding: 3.5rem 0;
    }
    a:hover { color: #f28500; }
    a.mlb2026-day-toggle { cursor: pointer; text-decoration: none; }

    .nba-container08 { width: 8.75% !important; }
    .nba-container20 {
        width: 8.75% !important;
        border-color: #975737;
    }
    .nba-container24 { border-color: #975737; }
    .nba-container07 { background-color: #975737; }

    /* Section wrappers must stretch full width so .nba-container18 rows
       inherit 100% from a parent that is itself 100% of the flex column. */
    .mlb2026-rows {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    #mlb-good-rows {
        width: 100%;
    }

    .conviction-badge {
        display: inline-block;
        min-width: 40px;
        padding: 4px 10px;
        border-radius: 14px;
        color: #fff;
        font-weight: bold;
        background: #868e96;
        font-size: 18px;
    }
    .conviction-badge.score-pos { background: #2b8a3e; }
    .conviction-badge.score-neg { background: #c92a2a; }
    .conviction-badge.score-strong { background: #1864ab; }

    .mlb2026-status-bar {
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 12px;
        margin: auto auto;
        margin-top: 20px;
    }

    @media (max-width: 991px) {
        .nba-container13, .nba-container24 { width: 25%; }
    }
    @media (max-width: 479px) {
        .nba-container03 { width: 30% !important; }
        .nba-container04 { width: 40% !important; }
        .nba-container05 { width: 30% !important; }
        .nba-container20 { width: 8.75% !important; }
    }
</style>

@php
    $goodRows = $qualifiers->get('good', collect());
    $badRows  = $qualifiers->get('bad',  collect());
    $miscRows = $qualifiers->get('misc', collect());

    $dateLabel = \Carbon\Carbon::parse($viewDate)->format('m/d');

    // Prepare a uniform row array used both server-side and by the JS template.
    $prepare = function ($rows) {
        return $rows->map(function ($q) {
            $team     = $q->team;
            $teamName = $team->team_nickname ?? $team->name ?? $q->team_id;
            $logo     = $team && $team->logo_path
                ? (str_starts_with($team->logo_path, '/') ? $team->logo_path : '/' . $team->logo_path)
                : '/img/mlblogo/' . $q->team_id . '.png';
            $ml = $q->moneyline;
            if ($q->game) {
                $line = $q->site === 'home' ? $q->game->moneyline_home : $q->game->moneyline_away;
                if ($line !== null) {
                    $ml = $line;
                }
            }
            $mlDisplay = $ml === null ? '—' : (($ml > 0 ? '+' : '') . $ml);
            $cs       = (int) $q->conviction_score;
            $csClass  = $cs >= 4 ? 'score-strong' : ($cs > 0 ? 'score-pos' : ($cs < 0 ? 'score-neg' : ''));
            $result   = $q->teamResultCode();

            return (object) [
                'team_id'      => $q->team_id,
                'team_name'    => $teamName,
                'logo'         => $logo,
                'line'         => $mlDisplay,
                'day'          => $q->day_record,
                'day_site'     => $q->day_site_record,
                'middle'       => $q->game_number_record,
                'mrt'          => $q->series_mrt_record,
                'site'         => $q->series_site_record,
                'cs'           => $cs,
                'cs_class'     => $csClass,
                'game_result'  => $result,
            ];
        });
    };

    $good = $prepare($goodRows);
    $bad  = $prepare($badRows);
    $misc = $prepare($miscRows);
@endphp

<div>
    <div class="nba-container">
        <div class="nba-container01" style="padding:0px !important;">

            <!-- Top banner -->
            <div class="nba-container02">
                <div class="nba-container03">
                    <span class="nba-text">
                        <span>&nbsp;</span><br>
                        <span><a href="#" id="mlb-day-toggle" class="mlb2026-day-toggle" role="button">{{ $dayToggleLabel }}</a></span><br>
                        <span>&nbsp;</span>
                    </span>
                </div>
                <div class="nba-container04"></div>
                <div class="nba-container05">
                    <span class="nba-text009">
                        <span>&nbsp;</span><br>
                        <span id="mlb-date-label">{{ $dateLabel }}</span><br>
                        <span>&nbsp;</span>
                    </span>
                </div>
            </div>

            <div class="mlb2026-status-bar" id="mlb-status">Connecting…</div>

            @php
                $sections = [
                    ['key' => 'good', 'label' => 'The Good', 'rows' => $good],
                    ['key' => 'bad',  'label' => 'The Bad',  'rows' => $bad],
                    ['key' => 'misc', 'label' => 'Misc',     'rows' => $misc],
                ];
            @endphp

            @foreach ($sections as $section)
                <!-- {{ $section['label'] }} header -->
                <div class="nba-container06" id="mlb-{{ $section['key'] }}-header"
                     style="{{ $section['rows']->isEmpty() ? 'display:none;' : '' }}">
                    <div class="nba-container07">
                        <div class="nba-container08"><h1 class="nba-text025"></h1></div>
                        <div class="nba-container08"><h1 class="nba-text025">Line</h1></div>
                        <div class="nba-container08"><h1 class="nba-text025"><span>Day Week</span></h1></div>
                        <div class="nba-container08"><h1 class="nba-text025"><span>Site Day</span></h1></div>
                        <div class="nba-container13"><h1 class="nba-text025"><span>{{ $section['label'] }}</span></h1></div>
                        <div class="nba-container08"><h1 class="nba-text025">Series MRT</h1></div>
                        <div class="nba-container08"><h1 class="nba-text025">Series Site</h1></div>
                        <div class="nba-container08"><h1 class="nba-text025"><span>Line</span></h1></div>
                        <div class="nba-container08 dupimage"><h1 class="nba-text018"></h1></div>
                    </div>
                </div>

                <!-- {{ $section['label'] }} rows -->
                <div id="mlb-{{ $section['key'] }}-rows" class="mlb2026-rows">
                    @foreach ($section['rows'] as $r)
                        <div class="nba-container18">
                            <div class="nba-container19">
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
                                @else
                                    <span class="conviction-badge {{ $r->cs_class }}">
                                        {{ $r->cs > 0 ? '+' : '' }}{{ $r->cs }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <!-- Navigation Links -->
            <div class="nba-container18" style="margin-top: 0px; margin-bottom: 0px;">
                <p><a href="{{ url('mlb2mins') }}">Classic 2Mins</a></p>
            </div>

            <div class="" style="text-align: center; width: 100%;">
                <p style="padding: 10px 20px;">
                    <a href="{{ url('qualifications') }}">2 Mins Game Rules</a>
                </p>
            </div>

            <div class="" style="text-align: center; width: 100%;">
                <p style="padding: 10px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
            </div>
        </div>
    </div>
</div>

@php
    $mlb2026Client = [
        'viewDate' => $viewDate,
        'calendarToday' => $calendarToday,
        'calendarYesterday' => $calendarYesterday,
        'isViewingToday' => $isViewingToday,
    ];
@endphp
<script>
window.mlb2026 = @json($mlb2026Client);
</script>
<script src="{{ asset('js/mlb2mins.js') }}?v={{ time() }}"></script>
@endsection
