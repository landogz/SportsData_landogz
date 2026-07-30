@extends('layouts.default')

@section('content')
@section('seo_title', $seoTitle)
@section('seo_desc', $seoDesc)
@push('seo')
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<link rel="canonical" href="{{ url('/cfb-matchups') }}">
@endpush

<style>
.matchup-hero {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    padding: 50px 0 40px;
    text-align: center;
    color: #fff;
}
.matchup-hero h1 { font-size: 2.2rem; font-weight: 800; margin-bottom: 8px; }
.matchup-hero p { font-size: 1.1rem; opacity: .85; max-width: 600px; margin: 0 auto; }
.matchup-grid { max-width: 1100px; margin: 30px auto; padding: 0 15px; }
.matchup-card {
    display: flex; align-items: center; justify-content: space-between;
    background: #fff; border-radius: 12px; padding: 18px 24px; margin-bottom: 14px;
    box-shadow: 0 2px 8px rgba(0,0,0,.08); transition: transform .15s, box-shadow .15s;
    text-decoration: none; color: #1a1a2e;
}
.matchup-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.12); color: #1a1a2e; text-decoration: none; }
.mc-team { display: flex; align-items: center; gap: 12px; flex: 1; }
.mc-team img { width: 48px; height: 48px; object-fit: contain; }
.mc-team-name { font-weight: 700; font-size: 1rem; }
.mc-team-conf { font-size: .75rem; color: #888; }
.mc-vs { font-weight: 800; font-size: 1rem; color: #e94560; padding: 0 16px; flex-shrink: 0; }
.mc-info { text-align: right; flex-shrink: 0; min-width: 140px; }
.mc-date { font-size: .85rem; color: #666; }
.mc-line { font-size: .8rem; color: #444; margin-top: 2px; }
.mc-cta { font-size: .75rem; color: #e94560; font-weight: 600; margin-top: 4px; }
.no-matchups { text-align: center; padding: 60px 20px; color: #888; font-size: 1.1rem; }
@media (max-width: 600px) {
    .matchup-card { flex-wrap: wrap; padding: 14px 16px; gap: 8px; }
    .mc-team img { width: 36px; height: 36px; }
    .mc-info { text-align: left; min-width: auto; width: 100%; border-top: 1px solid #eee; padding-top: 8px; }
}
</style>

<div class="matchup-hero">
    <h1>CFB ATS Matchups {{ $season }}</h1>
    <p>Tap any matchup for full ATS breakdowns, situational records, and tendencies</p>
</div>

<div class="matchup-grid">
    @forelse ($matchups as $m)
        @php
            $slug1 = $idToSlug[$m->team1_id] ?? null;
            $slug2 = $idToSlug[$m->team2_id] ?? null;
            $teams = \App\Http\Controllers\MatchupController::getCfbTeams();
            $t1 = $teams[$slug1] ?? null;
            $t2 = $teams[$slug2] ?? null;
        @endphp
        @if ($slug1 && $slug2 && $t1 && $t2)
        <a href="{{ route('cfb.matchup', $slug1 . '-vs-' . $slug2) }}" class="matchup-card">
            <div class="mc-team">
                <img src="{{ asset('img/CFB_Helmets/' . $t1['helmet']) }}" alt="{{ $t1['name'] }}">
                <div>
                    <div class="mc-team-name">{{ $t1['name'] }}</div>
                    <div class="mc-team-conf">{{ $t1['conf'] }}</div>
                </div>
            </div>
            <div class="mc-vs">VS</div>
            <div class="mc-team" style="justify-content:flex-end; text-align:right;">
                <div>
                    <div class="mc-team-name">{{ $t2['name'] }}</div>
                    <div class="mc-team-conf">{{ $t2['conf'] }}</div>
                </div>
                <img src="{{ asset('img/CFB_Helmets/' . $t2['helmet']) }}" alt="{{ $t2['name'] }}">
            </div>
            <div class="mc-info">
                <div class="mc-date">{{ \Carbon\Carbon::parse($m->game_date)->format('M j, Y') }}</div>
                @if ($m->line1)
                <div class="mc-line">Line: {{ $m->line1 }} | O/U: {{ $m->ou ?? 'TBD' }}</div>
                @endif
                <div class="mc-cta">VIEW ATS MATCHUP →</div>
            </div>
        </a>
        @endif
    @empty
        <div class="no-matchups">No upcoming CFB matchups found for {{ $season }}.</div>
    @endforelse
</div>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "{{ $seoTitle }}",
    "description": "{{ $seoDesc }}",
    "url": "{{ url('/cfb-matchups') }}"
}
</script>
@endsection
