@extends('layouts.default')
@section('content')

<style>
.cfb2026-wrapper {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}
.cfb2026-season-header {
    text-align: center;
    padding: 18px 0 10px;
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: 1px;
    color: #555;
    border-bottom: 2px solid #ccc;
    margin-bottom: 24px;
}
.cfb2026-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 20px;
}
.cfb2026-team-card {
    border: 1px solid #ddd;
    border-radius: 6px;
    overflow: hidden;
    background: #fff;
}
.cfb2026-team-title {
    background: #1a1a2e;
    color: #fff;
    padding: 8px 12px;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.cfb2026-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.78rem;
}
.cfb2026-table thead tr {
    background: #2c3e50;
    color: #fff;
}
.cfb2026-table thead th {
    padding: 5px 6px;
    text-align: left;
    white-space: nowrap;
    font-weight: 600;
    font-size: 0.72rem;
}
.cfb2026-table tbody tr:nth-child(even) { background: #f7f8fa; }
.cfb2026-table tbody td {
    padding: 4px 6px;
    white-space: nowrap;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}
.cfb2026-table td.date-col { color: #888; font-size: 0.72rem; }
.cfb2026-table td.line-col { text-align: right; font-family: monospace; }
.cfb2026-table td.role-col { font-weight: 600; color: #c0392b; }
.cfb2026-table td.ou-col   { color: #2980b9; }
.cfb2026-table tr.ats-row  { background: #C55E18 !important; }
.cfb2026-table tr.ats-row td {
    color: #fff;
    font-size: 0.72rem;
    font-weight: 600;
    border-bottom: none;
}
.cfb2026-table tr.ats-data-row td { font-size: 0.73rem; color: #333; }
.cfb2026-empty { padding: 10px 12px; font-size: 0.78rem; color: #aaa; font-style: italic; }
</style>

<div class="cfb2026-wrapper">

    <div class="cfb2026-season-header">
        CFB 2026&ndash;2027 Season &nbsp;|&nbsp; Upcoming Schedule
    </div>

    @if($teamStats->isEmpty())
        <p style="text-align:center;color:#aaa;padding:40px 0;">No 2026&ndash;2027 schedule data yet. Check back once the sync runs.</p>
    @else
    <div class="cfb2026-grid">

        @foreach($teamStats as $teamName => $games)
        <div class="cfb2026-team-card">

            <div class="cfb2026-team-title">{{ strtoupper($teamName) }}</div>

            @if($games->isEmpty())
                <div class="cfb2026-empty">No games scheduled yet.</div>
            @else
            <table class="cfb2026-table">
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA</th>
                        <th>LINE</th>
                        <th>ROLE</th>
                        <th>OU</th>
                        <th>RVNG</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($games as $g)
                    <tr>
                        <td>{{ $g->opponent }}</td>
                        <td class="date-col">{{ $g->game_date ? \Carbon\Carbon::parse($g->game_date)->format('m/d') : '' }}</td>
                        @auth
                        <td>{{ $g->su }}</td>
                        <td>{{ $g->pf_pa }}</td>
                        <td class="line-col">{{ $g->line }}</td>
                        <td class="role-col">{{ $g->role }}</td>
                        <td class="ou-col">{{ $g->ou }}</td>
                        @else
                        <td style="color:#bbb;">-</td>
                        <td style="color:#bbb;">-</td>
                        <td class="line-col">{{ $g->line }}</td>
                        <td style="cursor:pointer;" onclick="window.location.href='{{ route('login') }}'">🔒</td>
                        <td style="color:#bbb;">-</td>
                        @endauth
                        <td>{{ $g->rvng }}</td>
                    </tr>
                    @endforeach

                    @php $hasAts = $games->contains(fn($g) => $g->ats_series !== '' || $g->game_no_mrt !== ''); @endphp
                    @if($hasAts)
                    <tr class="ats-row">
                        <td></td><td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        <td colspan="3">GAME NO. MRT</td>
                        <td></td>
                    </tr>
                    @foreach($games->filter(fn($g) => $g->ats_series !== '' || $g->game_no_mrt !== '') as $g)
                    <tr class="ats-data-row">
                        <td>{{ $g->opponent }}</td>
                        <td class="date-col">{{ $g->game_date ? \Carbon\Carbon::parse($g->game_date)->format('m/d') : '' }}</td>
                        <td colspan="2">{{ $g->ats_series }}</td>
                        <td colspan="3">{{ $g->game_no_mrt }}</td>
                        <td>{{ $g->rvng }}</td>
                    </tr>
                    @endforeach
                    @endif

                </tbody>
            </table>
            @endif

        </div>
        @endforeach

    </div>
    @endif

</div>

@endsection
