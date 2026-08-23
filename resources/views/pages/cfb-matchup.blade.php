@extends('layouts.default')

@section('content')
@section('seo_title', $seoTitle)
@section('seo_desc', $seoDesc)
@push('seo')
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<link rel="canonical" href="{{ route('cfb.matchup', $team1Slug . '-vs-' . $team2Slug) }}">
@endpush

<style>
.mu-hero {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    padding: 40px 0 30px; text-align: center; color: #fff;
}
.mu-teams { display: flex; align-items: center; justify-content: center; gap: 30px; flex-wrap: wrap; }
.mu-team { text-align: center; }
.mu-team img { width: 90px; height: 90px; object-fit: contain; }
.mu-team h2 { font-size: 1.3rem; font-weight: 800; margin: 8px 0 2px; }
.mu-team .conf { font-size: .85rem; opacity: .7; }
.mu-vs-circle { width: 56px; height: 56px; border-radius: 50%; background: #e94560; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.1rem; }
.mu-game-info { margin-top: 14px; font-size: .95rem; opacity: .85; }

.mu-wrap { max-width: 1100px; margin: 0 auto; padding: 24px 15px 40px; }
.mu-section { margin-bottom: 28px; }
.mu-section h3 { font-size: 1.15rem; font-weight: 700; color: #1a1a2e; margin-bottom: 12px; border-bottom: 2px solid #e94560; padding-bottom: 6px; }

.ats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.ats-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); padding: 18px; }
.ats-card h4 { font-size: .95rem; font-weight: 700; color: #16213e; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
.ats-card h4 img { width: 28px; height: 28px; }

.sit-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
.sit-table th { background: #1a1a2e; color: #fff; padding: 6px 8px; text-align: center; font-weight: 600; font-size: .8rem; }
.sit-table td { padding: 5px 8px; text-align: center; border-bottom: 1px solid #eee; }
.sit-table tr:nth-child(even) td { background: #f8f9fa; }
.sit-label { text-align: left !important; font-weight: 600; color: #333; }
.sit-win { color: #27ae60; font-weight: 700; }
.sit-loss { color: #e94560; font-weight: 700; }

.tend-card { background: #f0f4f8; border-radius: 8px; padding: 14px 16px; margin-bottom: 10px; }
.tend-card h5 { font-weight: 700; font-size: .9rem; margin-bottom: 6px; color: #16213e; }
.tend-line { font-size: .85rem; color: #444; margin-bottom: 3px; }
.tend-results { display: flex; gap: 8px; margin-top: 6px; }
.tend-r { display: inline-block; padding: 2px 10px; border-radius: 4px; font-size: .8rem; font-weight: 600; }
.tend-r.win { background: #d4edda; color: #155724; }
.tend-r.loss { background: #f8d7da; color: #721c24; }
.tend-r.push { background: #fff3cd; color: #856404; }

.games-table { width: 100%; border-collapse: collapse; font-size: .82rem; }
.games-table th { background: #1a1a2e; color: #fff; padding: 5px 6px; text-align: center; font-size: .78rem; }
.games-table td { padding: 4px 6px; text-align: center; border-bottom: 1px solid #eee; }
.games-table tr:nth-child(even) td { background: #f8f9fa; }

.mu-back { display: inline-block; margin-bottom: 16px; color: #e94560; font-weight: 600; font-size: .9rem; text-decoration: none; }
.mu-back:hover { color: #c0392b; text-decoration: none; }

.related-matchups { display: flex; flex-wrap: wrap; gap: 10px; }
.rel-link { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 10px 14px; text-decoration: none; color: #1a1a2e; font-size: .85rem; font-weight: 600; transition: border-color .15s; }
.rel-link:hover { border-color: #e94560; color: #e94560; text-decoration: none; }

@media (max-width: 768px) {
    .ats-grid { grid-template-columns: 1fr; }
    .mu-team img { width: 60px; height: 60px; }
    .mu-team h2 { font-size: 1rem; }
    .mu-teams { gap: 16px; }
}
</style>

<div class="mu-hero">
    <div class="mu-teams">
        <div class="mu-team">
            <img src="{{ asset('img/CFB_Helmets/' . $team1['helmet']) }}" alt="{{ $team1['name'] }}">
            <h2>{{ $team1['name'] }}</h2>
            <div class="conf">{{ $team1['conf'] }} • {{ $team1['abbr'] }}</div>
        </div>
        <div class="mu-vs-circle">VS</div>
        <div class="mu-team">
            <img src="{{ asset('img/CFB_Helmets/' . $team2['helmet']) }}" alt="{{ $team2['name'] }}">
            <h2>{{ $team2['name'] }}</h2>
            <div class="conf">{{ $team2['conf'] }} • {{ $team2['abbr'] }}</div>
        </div>
    </div>
    @if ($event)
    <div class="mu-game-info">
        {{ \Carbon\Carbon::parse($event->game_date)->format('l, M j, Y \a\t g:i A') }}
        @if ($event->line1 || $event->line2)
            &nbsp;•&nbsp; Line: {{ $event->line1 ?: $event->line2 }}
        @endif
        @if ($event->ou)
            &nbsp;•&nbsp; O/U: {{ $event->ou }}
        @endif
    </div>
    @endif
</div>

<div class="mu-wrap">
    <a href="{{ route('cfb.matchups') }}" class="mu-back">← All CFB Matchups</a>

    {{-- ATS Situational Records --}}
    <div class="mu-section">
        <h3>ATS Situational Records</h3>
        <div class="ats-grid">
            @foreach ([['t' => $team1, 's' => $sit1], ['t' => $team2, 's' => $sit2]] as $_p) @php $team = $_p['t']; $sit = $_p['s']; @endphp
            <div class="ats-card">
                <h4><img src="{{ asset('img/CFB_Helmets/' . $team['helmet']) }}" alt="">{{ $team['abbr'] }} ATS Records</h4>
                <table class="sit-table">
                    <thead><tr><th>Situation</th><th>W</th><th>L</th><th>ATS</th></tr></thead>
                    <tbody>
                        @php
                        $rows = [
                            ['Overall', $sit['home_w'] + $sit['away_w'], $sit['home_l'] + $sit['away_l']],
                            ['Home', $sit['home_w'] ?? 0, $sit['home_l'] ?? 0],
                            ['Away', $sit['away_w'] ?? 0, $sit['away_l'] ?? 0],
                            ['Home Fav', $sit['hfav_w'] ?? 0, $sit['hfav_l'] ?? 0],
                            ['Home Dog', $sit['hdog_w'] ?? 0, $sit['hdog_l'] ?? 0],
                            ['Away Fav', $sit['afav_w'] ?? 0, $sit['afav_l'] ?? 0],
                            ['Away Dog', $sit['adog_w'] ?? 0, $sit['adog_l'] ?? 0],
                            ['Off a Win', $sit['offwin_w'] ?? 0, $sit['offwin_l'] ?? 0],
                            ['Off a Loss', $sit['offloss_w'] ?? 0, $sit['offloss_l'] ?? 0],
                            ['H Revenge', $sit['hrvng_w'] ?? 0, $sit['hrvng_l'] ?? 0],
                            ['A Revenge', $sit['arvng_w'] ?? 0, $sit['arvng_l'] ?? 0],
                        ];
                        @endphp
                        @foreach ($rows as $r)
                        <tr>
                            <td class="sit-label">{{ $r[0] }}</td>
                            <td class="sit-win">{{ $r[1] }}</td>
                            <td class="sit-loss">{{ $r[2] }}</td>
                            <td>
                                @php $total = $r[1] + $r[2]; @endphp
                                {{ $total > 0 ? round($r[1] / $total * 100) . '%' : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Q3 Header Stats --}}
    <div class="mu-section">
        <h3>{{ $sit1['q3_nickname'] ?? $team1['abbr'] }} vs {{ $sit2['q3_nickname'] ?? $team2['abbr'] }} — ATS Results {{ $sit1['q3_game_range'] ?? '' }}</h3>
        <div class="ats-grid">
            @foreach ([['t' => $team1, 's' => $sit1], ['t' => $team2, 's' => $sit2]] as $_p) @php $team = $_p['t']; $sit = $_p['s']; @endphp
            <div class="ats-card">
                <h4><img src="{{ asset('img/CFB_Helmets/' . $team['helmet']) }}" alt="">{{ $sit['q3_nickname'] ?? $team['abbr'] }} {{ $sit['q3_year'] ?? '' }}</h4>
                <table class="sit-table">
                    <thead><tr><th>Split</th><th>W</th><th>L</th></tr></thead>
                    <tbody>
                        <tr><td class="sit-label">HOME</td><td class="sit-win">{{ $sit['q3_home_w'] ?? 0 }}</td><td class="sit-loss">{{ $sit['q3_home_l'] ?? 0 }}</td></tr>
                        <tr><td class="sit-label">AWAY</td><td class="sit-win">{{ $sit['q3_away_w'] ?? 0 }}</td><td class="sit-loss">{{ $sit['q3_away_l'] ?? 0 }}</td></tr>
                        <tr><td class="sit-label">FAVS</td><td class="sit-win">{{ $sit['q3_favs_w'] ?? 0 }}</td><td class="sit-loss">{{ $sit['q3_favs_l'] ?? 0 }}</td></tr>
                        <tr><td class="sit-label">DOGS</td><td class="sit-win">{{ $sit['q3_dogs_w'] ?? 0 }}</td><td class="sit-loss">{{ $sit['q3_dogs_l'] ?? 0 }}</td></tr>
                    </tbody>
                </table>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Tendencies --}}
    @if (!empty($sit1['tend_g1_line1']) || !empty($sit2['tend_g1_line1']))
    <div class="mu-section">
        <h3>Tendencies</h3>
        <div class="ats-grid">
            @foreach ([['t' => $team1, 's' => $sit1], ['t' => $team2, 's' => $sit2]] as $_p) @php $team = $_p['t']; $sit = $_p['s']; @endphp
            <div class="ats-card">
                <h4><img src="{{ asset('img/CFB_Helmets/' . $team['helmet']) }}" alt="">{{ $sit['q3_nickname'] ?? $team['abbr'] }} {{ $sit['tend_quarter'] ?? 'Q3' }} Tendencies</h4>
                @foreach (['g1' => 'Game 1', 'g2' => 'Game 2', 'g3' => 'Game 3'] as $g => $label)
                @continue (empty(array_filter(array_map(fn ($n) => $sit["tend_{$g}_line{$n}"] ?? '', range(1, 6)))))
                <div class="tend-card">
                    <h5>{{ $label }}</h5>
                    @foreach (range(1, 6) as $n)
                        @php $val = $sit["tend_{$g}_line{$n}"] ?? ''; @endphp
                        @if ($val)
                        <div class="tend-line">{{ $val }}</div>
                        @endif
                    @endforeach
                    <div class="tend-results">
                        @foreach (range(1, 6) as $n)
                            @php $r = $sit["tend_{$g}_r{$n}"] ?? ''; @endphp
                            @if ($r)
                            <span class="tend-r {{ $r }}">{{ $r === 'win' ? '💰 Win' : ($r === 'loss' ? '🗑 Loss' : '➡ Push') }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Team Stats --}}
    <div class="mu-section">
        <h3>Team Stats Comparison</h3>
        <div class="ats-card">
            <table class="sit-table">
                <thead>
                    <tr>
                        <th>Stat</th>
                        <th><img src="{{ asset('img/CFB_Helmets/' . $team1['helmet']) }}" style="width:22px;height:22px;vertical-align:middle;"> {{ $team1['abbr'] }}</th>
                        <th><img src="{{ asset('img/CFB_Helmets/' . $team2['helmet']) }}" style="width:22px;height:22px;vertical-align:middle;"> {{ $team2['abbr'] }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="sit-label">Record</td><td>{{ ($sit1['wins'] ?? 0) }}-{{ ($sit1['losses'] ?? 0) }}</td><td>{{ ($sit2['wins'] ?? 0) }}-{{ ($sit2['losses'] ?? 0) }}</td></tr>
                    <tr><td class="sit-label">Ranking</td><td>{{ ($sit1['ranking'] ?? '-') ?: '-' }}</td><td>{{ ($sit2['ranking'] ?? '-') ?: '-' }}</td></tr>
                    <tr><td class="sit-label">Rush Off</td><td>{{ $sit1['rush_off'] ?? '-' }}</td><td>{{ $sit2['rush_off'] ?? '-' }}</td></tr>
                    <tr><td class="sit-label">Pass Off</td><td>{{ $sit1['pass_off'] ?? '-' }}</td><td>{{ $sit2['pass_off'] ?? '-' }}</td></tr>
                    <tr><td class="sit-label">Off YPR</td><td>{{ $sit1['oypr'] ?? '-' }}</td><td>{{ $sit2['oypr'] ?? '-' }}</td></tr>
                    <tr><td class="sit-label">Rush Def</td><td>{{ $sit1['rush_def'] ?? '-' }}</td><td>{{ $sit2['rush_def'] ?? '-' }}</td></tr>
                    <tr><td class="sit-label">Pass Def</td><td>{{ $sit1['pass_def'] ?? '-' }}</td><td>{{ $sit2['pass_def'] ?? '-' }}</td></tr>
                    <tr><td class="sit-label">Def YPR</td><td>{{ $sit1['dypr'] ?? '-' }}</td><td>{{ $sit2['dypr'] ?? '-' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Games --}}
    <div class="mu-section">
        <h3>Recent Games</h3>
        <div class="ats-grid">
            @foreach ([['t' => $team1, 'g' => $games1], ['t' => $team2, 'g' => $games2]] as $_gp) @php $team = $_gp['t']; $games = $_gp['g']; @endphp
            <div class="ats-card">
                <h4><img src="{{ asset('img/CFB_Helmets/' . $team['helmet']) }}" alt="">{{ $team['abbr'] }} Schedule</h4>
                <table class="games-table">
                    <thead><tr><th>Date</th><th>Opp</th><th>Role</th><th>SU</th><th>PF-PA</th><th>Line</th><th>O/U</th></tr></thead>
                    <tbody>
                        @forelse ($games as $g)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($g->game_date)->format('M j') }}</td>
                            <td>{{ $g->opponent ?? '-' }}</td>
                            <td>{{ $g->role ?? '-' }}</td>
                            <td>{{ $g->su ?? '-' }}</td>
                            <td>{{ $g->pf_pa ?? '-' }}</td>
                            <td>{{ $g->line ?? '-' }}</td>
                            <td>{{ $g->ou ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" style="text-align:center;color:#999;">No games yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Related Matchups --}}
    <div class="mu-section">
        <h3>More CFB Matchups</h3>
        <div class="related-matchups">
            @php
                $teams = \App\Http\Controllers\MatchupController::getCfbTeams();
                $shown = 0;
            @endphp
            @foreach ($teams as $slug => $t)
                @if ($slug !== $team1Slug && $slug !== $team2Slug && $shown < 10)
                    <a href="{{ route('cfb.matchup', $team1Slug . '-vs-' . $slug) }}" class="rel-link">{{ $team1['abbr'] }} vs {{ $t['abbr'] }}</a>
                    @php $shown++; @endphp
                @endif
            @endforeach
        </div>
    </div>
</div>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "SportsEvent",
    "name": "{{ $team1['name'] }} vs {{ $team2['name'] }}",
    "description": "{{ $seoDesc }}",
    "url": "{{ route('cfb.matchup', $team1Slug . '-vs-' . $team2Slug) }}",
    "homeTeam": { "@type": "SportsTeam", "name": "{{ $team2['name'] }}" },
    "awayTeam": { "@type": "SportsTeam", "name": "{{ $team1['name'] }}" },
    "sport": "American Football",
    "location": { "@type": "Place", "name": "College Football" }
    @if ($event)
    ,"startDate": "{{ \Carbon\Carbon::parse($event->game_date)->toIso8601String() }}"
    @endif
}
</script>
@endsection
