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

    .mlb2026-rows {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: stretch;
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

    .mlb2026-th-sortable {
        cursor: pointer;
        user-select: none;
    }
    .mlb2026-th-sortable:hover { opacity: 0.92; }
    .mlb2026-th-sortable.sorted-asc::after { content: ' ▲'; font-size: 10px; }
    .mlb2026-th-sortable.sorted-desc::after { content: ' ▼'; font-size: 10px; }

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
    $dateLabel = \Carbon\Carbon::parse($viewDate)->format('m/d');
@endphp

<div>
    <div class="nba-container">
        <div class="nba-container01" style="padding:0px !important;">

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

            <div class="mlb2026-status-bar" style="margin-top:8px;background:#f8fafc;border-color:#e5e7eb;font-size:12px;">
                Board calendar day ({{ config('app.timezone') }}):
                <strong>{{ $calendarToday }}</strong>
                · Server clock: {{ \Carbon\Carbon::now()->format('M j, Y g:i A T') }}
            </div>

            @if (!empty($scoreboard))
            <div class="mlb2026-status-bar" style="margin-top:8px;background:#fff;border-color:#e5e7eb;">
                <strong>P&amp;L</strong> ($100 base, lays capped −240) ·
                Yesterday: {{ (int) $scoreboard->yesterday_w }}-{{ (int) $scoreboard->yesterday_l }}
                ({{ number_format((float) $scoreboard->yesterday_units, 2) }} u) ·
                Season: {{ (int) $scoreboard->season_w }}-{{ (int) $scoreboard->season_l }}
                ({{ number_format((float) $scoreboard->season_units, 2) }} u)
                @if ($scoreboard->season_win_pct !== null)
                    · Win% {{ number_format((float) $scoreboard->season_win_pct * 100, 1) }}%
                @endif
                @if (!empty($scoreboard->updated_at))
                    · Grading refreshed {{ \Carbon\Carbon::parse($scoreboard->updated_at)->format('M j, g:i A T') }}
                @endif
            </div>
            @endif

            @include('pages.mlb2026.board-league', ['leagueKey' => 'nl', 'title' => 'National League', 'rows' => $boardNl])
            @include('pages.mlb2026.board-league', ['leagueKey' => 'al', 'title' => 'American League', 'rows' => $boardAl])

            <div class="nba-container18" style="margin-top: 0px; margin-bottom: 0px;">
                <p><a href="{{ url('mlb2mins') }}">Classic 2Mins</a></p>
            </div>

            <div class="" style="text-align: center; width: 100%;">
                <p style="padding: 10px 20px;">
                    <a href="{{ route('mlb2026.qualifications') }}">Qualifications spotlight</a>
                    &nbsp;|&nbsp;
                    <a href="{{ route('mlb2026.teams') }}">All 30 teams</a>
                </p>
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
