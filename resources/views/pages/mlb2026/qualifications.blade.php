@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<style>
    .mlbq-wrap { max-width: 1100px; margin: 0 auto; padding: 1rem; font-family: Georgia, 'Times New Roman', serif; }
    .mlbq-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (max-width: 991px) {
        .mlbq-grid { grid-template-columns: 1fr; }
    }
    .mlbq-card { border: 1px solid #d1d5db; border-radius: 10px; padding: 1rem; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
    .mlbq-card.good { border: 3px solid #2b8a3e; border-top-width: 6px; }
    .mlbq-card.bad { border: 3px solid #c92a2a; border-top-width: 6px; }
    .mlbq-card.misc { border-top: 4px solid #868e96; }
    .mlbq-card.ugly { border: 3px solid #f08c00; border-top-width: 6px; }
    .mlbq-card h3 { margin: 0 0 0.35rem; font-size: 1.1rem; }
    .mlbq-card .play { font-weight: 800; margin: 0.5rem 0; letter-spacing: 0.02em; }
    .mlbq-card .play.on { color: #2b8a3e; }
    .mlbq-card .play.against { color: #c92a2a; }
    .mlbq-card .play.ugly-flag { color: #d9480f; }
    .mlbq-card dl { margin: 0; font-size: 0.85rem; }
    .mlbq-card dt { float: left; clear: left; width: 42%; color: #555; }
    .mlbq-card dd { margin: 0 0 0.2rem 44%; }
    .mlbq-section { margin-top: 2rem; }
    .mlbq-section h2 { font-size: 1.05rem; padding: 0.5rem 0.75rem; border-radius: 6px 6px 0 0; margin: 0; font-weight: 700; }
    .mlbq-section .bar-good { background: #2b8a3e; color: #fff; }
    .mlbq-section .bar-bad { background: #c92a2a; color: #fff; }
    .mlbq-section .bar-misc { background: #868e96; color: #fff; }
    .mlbq-section .bar-ugly { background: #f08c00; color: #1f2937; }
    .mlbq-section .bar-wash { background: #212529; color: #fff; }
    .mlbq-conv-pos { display: inline-block; min-width: 2rem; padding: 2px 8px; border-radius: 10px; background: #1864ab; color: #fff; font-weight: 700; }
    .mlbq-conv-neg { display: inline-block; min-width: 2rem; padding: 2px 8px; border-radius: 10px; background: #c92a2a; color: #fff; font-weight: 700; }
    .mlbq-misc-line { font-size: 0.88rem; color: #374151; padding: 0.35rem 0; border-bottom: 1px solid #f3f4f6; }
</style>
<div class="mlbq-wrap">
    <h1>MLB 2026 — Qualifications</h1>
    <p style="color:#555;font-size:0.9rem;">
        {{ $viewDate }} · <a href="{{ route('mlb2026.index') }}">Main board</a> · <a href="{{ route('mlb2026.teams') }}">30-team audit</a>
    </p>

    @php
        $oppName = function ($q) {
            if (! $q->game) return 'TBD';
            if ($q->site === 'home') {
                return optional($q->game->awayTeam)->name ?? $q->game->away_team_id;
            }
            return optional($q->game->homeTeam)->name ?? $q->game->home_team_id;
        };
        $line = function ($q) {
            $ml = $q->moneyline;
            if ($q->game) {
                $x = $q->site === 'home' ? $q->game->moneyline_home : $q->game->moneyline_away;
                if ($x !== null) $ml = $x;
            }
            if ($ml === null) return '—';
            return ($ml > 0 ? '+' : '') . $ml;
        };
        $convHtml = function ($q) {
            $cs = (int) $q->conviction_score;
            $cls = $cs < 0 ? 'mlbq-conv-neg' : 'mlbq-conv-pos';
            return '<span class="' . $cls . '">' . ($cs > 0 ? '+' : '') . $cs . '</span>';
        };
    @endphp

    <div class="mlbq-section">
        <h2 class="bar-good">THE GOOD</h2>
        <div class="mlbq-grid">
            @forelse ($good as $q)
                <div class="mlbq-card good">
                    <h3>{{ $q->team->team_nickname ?? $q->team->name }}</h3>
                    <div class="play on">PLAY ON</div>
                    <dl>
                        <dt>Day/Week</dt><dd>{{ $q->day_record }}</dd>
                        <dt>Site Day</dt><dd>{{ $q->day_site_record }}</dd>
                        <dt>The Good</dt><dd>{!! $q->game_number_record !!}</dd>
                        <dt>Series MRT</dt><dd>{{ $q->mrt_dual_display ?: $q->series_mrt_record }}</dd>
                        <dt>Series Site</dt><dd>{{ $q->series_site_record }}</dd>
                        <dt>Line</dt><dd>{{ $line($q) }}</dd>
                        <dt>Conviction</dt><dd>{!! $convHtml($q) !!}</dd>
                    </dl>
                    <p style="margin:0.5rem 0 0;font-size:0.85rem;"><strong>vs</strong> {{ $oppName($q) }}</p>
                </div>
            @empty
                <p>No good qualifiers this day.</p>
            @endforelse
        </div>
    </div>

    <div class="mlbq-section">
        <h2 class="bar-bad">THE BAD</h2>
        <div class="mlbq-grid">
            @forelse ($bad as $q)
                <div class="mlbq-card bad">
                    <h3>{{ $q->team->team_nickname ?? $q->team->name }}</h3>
                    <div class="play against">PLAY AGAINST</div>
                    <dl>
                        <dt>Day/Week</dt><dd>{{ $q->day_record }}</dd>
                        <dt>Site Day</dt><dd>{{ $q->day_site_record }}</dd>
                        <dt>The Good</dt><dd>{!! $q->game_number_record !!}</dd>
                        <dt>Series MRT</dt><dd>{{ $q->mrt_dual_display ?: $q->series_mrt_record }}</dd>
                        <dt>Series Site</dt><dd>{{ $q->series_site_record }}</dd>
                        <dt>Line</dt><dd>{{ $line($q) }}</dd>
                        <dt>Conviction</dt><dd>{!! $convHtml($q) !!}</dd>
                    </dl>
                    <p style="margin:0.5rem 0 0;font-size:0.85rem;"><strong>vs</strong> {{ $oppName($q) }}</p>
                </div>
            @empty
                <p>No bad qualifiers this day.</p>
            @endforelse
        </div>
    </div>

    <div class="mlbq-section">
        <h2 class="bar-ugly">THE UGLY</h2>
        <p style="font-size:0.85rem;color:#555;margin:0 0 0.5rem;">20-x / x-20 anomaly patterns (rare in MLB).</p>
        <div class="mlbq-grid">
            @forelse ($ugly as $q)
                <div class="mlbq-card ugly">
                    <h3>{{ $q->team->team_nickname ?? $q->team->name }}</h3>
                    <div class="play ugly-flag">UGLY</div>
                    <dl>
                        <dt>Day/Week</dt><dd>{{ $q->day_record }}</dd>
                        <dt>Site Day</dt><dd>{{ $q->day_site_record }}</dd>
                        <dt>The Good</dt><dd>{!! $q->game_number_record !!}</dd>
                        <dt>Series MRT</dt><dd>{{ $q->mrt_dual_display ?: $q->series_mrt_record }}</dd>
                        <dt>Series Site</dt><dd>{{ $q->series_site_record }}</dd>
                        <dt>Line</dt><dd>{{ $line($q) }}</dd>
                    </dl>
                    <p style="margin:0.5rem 0 0;font-size:0.85rem;"><strong>vs</strong> {{ $oppName($q) }}</p>
                </div>
            @empty
                <p>None flagged this day.</p>
            @endforelse
        </div>
    </div>

    <div class="mlbq-section">
        <h2 class="bar-misc">THE MISC</h2>
        <p style="font-size:0.85rem;color:#555;margin:0 0 0.5rem;">Clean MRT / metrics with one congruence drag — reader context applies.</p>
        @forelse ($misc as $q)
            <div class="mlbq-misc-line">
                <strong>{{ $q->team->team_nickname ?? $q->team->name }}</strong>
                {{ $line($q) }} · {{ $q->day_record }} · {{ $q->day_site_record }} · {{ strip_tags($q->game_number_record) }} ·
                {{ $q->mrt_dual_display ?: $q->series_mrt_record }} · {{ $q->series_site_record }}
                · <em>vs</em> {{ $oppName($q) }}
            </div>
        @empty
            <p>None.</p>
        @endforelse
    </div>

    <div class="mlbq-section">
        <h2 class="bar-wash">CONFLICTS / WASHOUTS</h2>
        <p style="font-size:0.85rem;color:#555;">Good vs bad same game — manual list for now (Phase 2: auto-detect).</p>
        <ul style="margin:0;padding-left:1.2rem;">
            <li class="text-muted" style="list-style:none;margin-left:-1.2rem;">—</li>
        </ul>
    </div>

    <p style="text-align:center;margin-top:2rem;">
        <a href="{{ url('qualifications') }}">2 Mins Game Rules</a>
    </p>
</div>
@endsection
