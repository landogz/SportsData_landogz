@extends('layouts.default')
@section('content')
@php
    $dayLabels = ['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'];
    $columnGroups = [];
    foreach ($statColumns as $col) {
        $matched = false;
        foreach (array_keys($dayLabels) as $d) {
            if (str_starts_with($col, $d . '_')) {
                $columnGroups[$d][] = $col;
                $matched = true;
                break;
            }
        }
        if (! $matched) {
            $columnGroups['_other'][] = $col;
        }
    }
    if (isset($columnGroups['_other']) && $columnGroups['_other'] === []) {
        unset($columnGroups['_other']);
    }
@endphp
<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<style>
    .mlb-audit-page {
        --audit-bg: #f1f5f9;
        --audit-card: #ffffff;
        --audit-border: #e2e8f0;
        --audit-heading: #0f172a;
        --audit-muted: #64748b;
        --audit-accent: #b45309;
        --audit-accent-hover: #d97706;
        --audit-thead: #1e293b;
        --audit-zebra: #f8fafc;
        min-height: 60vh;
        background: linear-gradient(180deg, var(--audit-bg) 0%, #e2e8f0 100%);
        padding: 1.5rem 1rem 3rem;
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    .mlb-audit-inner {
        max-width: 1400px;
        margin: 0 auto;
    }
    .mlb-audit-hero {
        background: var(--audit-card);
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.08);
        border: 1px solid var(--audit-border);
        padding: 1.75rem 1.5rem 1.5rem;
        margin-bottom: 1.25rem;
    }
    .mlb-audit-hero h1 {
        font-size: clamp(1.35rem, 2.5vw, 1.75rem);
        font-weight: 700;
        color: var(--audit-heading);
        letter-spacing: -0.02em;
        margin: 0 0 0.5rem;
        line-height: 1.2;
    }
    .mlb-audit-hero .mlb-audit-sub {
        color: var(--audit-muted);
        font-size: 0.9rem;
        line-height: 1.55;
        max-width: 52rem;
        margin: 0 0 1.25rem;
    }
    .mlb-audit-hero .mlb-audit-sub code {
        font-size: 0.8em;
        background: #f1f5f9;
        padding: 0.1rem 0.35rem;
        border-radius: 4px;
        color: #475569;
    }
    .mlb-audit-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem 1rem;
        justify-content: space-between;
    }
    .mlb-audit-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .mlb-audit-nav a {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        color: #fff;
        background: var(--audit-accent);
        border: 1px solid rgba(0,0,0,.06);
        transition: background 0.15s ease, transform 0.15s ease;
    }
    .mlb-audit-nav a:hover {
        background: var(--audit-accent-hover);
        color: #fff;
        transform: translateY(-1px);
    }
    .mlb-audit-nav a.secondary {
        background: #fff;
        color: var(--audit-heading);
        border: 1px solid var(--audit-border);
    }
    .mlb-audit-nav a.secondary:hover {
        background: var(--audit-zebra);
        color: var(--audit-heading);
    }
    .mlb-audit-date {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #334155;
        background: #f1f5f9;
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--audit-border);
    }
    .mlb-audit-search {
        flex: 1 1 200px;
        max-width: 280px;
    }
    .mlb-audit-search input {
        width: 100%;
        padding: 0.5rem 0.75rem 0.5rem 2.25rem;
        border: 1px solid var(--audit-border);
        border-radius: 10px;
        font-size: 0.875rem;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z'/%3E%3C/svg%3E") no-repeat 0.65rem center;
        background-color: #fff;
    }
    .mlb-audit-search input:focus {
        outline: none;
        border-color: var(--audit-accent);
        box-shadow: 0 0 0 3px rgba(180, 83, 9, 0.15);
    }
    .mlb-audit-table-card {
        background: var(--audit-card);
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.08);
        border: 1px solid var(--audit-border);
        overflow: hidden;
    }
    .mlb-audit-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        max-width: 100%;
    }
    .mlb-audit-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.75rem;
        font-variant-numeric: tabular-nums;
    }
    .mlb-audit-table thead th {
        background: var(--audit-thead);
        color: #f8fafc;
        font-weight: 600;
        text-align: center;
        padding: 0.45rem 0.35rem;
        border-bottom: 2px solid #0f172a;
        white-space: nowrap;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .mlb-audit-table thead tr.mlb-audit-group-row th {
        padding: 0.55rem 0.35rem;
        font-size: 0.7rem;
        letter-spacing: 0.06em;
        border-bottom: 1px solid #334155;
    }
    .mlb-audit-table tbody td {
        padding: 0.55rem 0.35rem;
        text-align: center;
        border-bottom: 1px solid var(--audit-border);
        color: #334155;
    }
    .mlb-audit-table tbody tr:nth-child(even) td {
        background: var(--audit-zebra);
    }
    .mlb-audit-table tbody tr:hover td {
        background: #fff7ed;
    }
    .mlb-audit-table tbody tr:hover td.mlb-audit-team {
        background: #fffbeb;
    }
    .mlb-audit-table th.mlb-audit-col-highlight,
    .mlb-audit-table td.mlb-audit-col-highlight {
        background: #dbeafe !important;
        box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.28);
    }
    .mlb-audit-table thead th.mlb-audit-col-highlight {
        background: #2563eb !important;
        color: #fff !important;
        box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.15);
    }
    .mlb-audit-table tbody tr:hover td.mlb-audit-col-highlight {
        background: #bfdbfe !important;
    }
    .mlb-audit-table tbody tr:hover td.mlb-audit-team.mlb-audit-col-highlight {
        background: #bfdbfe !important;
    }
    .mlb-audit-table .mlb-audit-team {
        position: sticky;
        left: 0;
        z-index: 2;
        text-align: left;
        white-space: nowrap;
        background: #fff;
        box-shadow: 4px 0 12px rgba(15, 23, 42, 0.06);
        border-right: 1px solid var(--audit-border);
        min-width: 11rem;
        padding-left: 0.75rem !important;
    }
    .mlb-audit-table tbody tr:nth-child(even) td.mlb-audit-team {
        background: var(--audit-zebra);
    }
    .mlb-audit-table tbody tr:hover td.mlb-audit-team {
        background: #fffbeb;
    }
    .mlb-audit-team-inner {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .mlb-audit-team-inner img {
        width: 32px;
        height: 32px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .mlb-audit-team-text {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
        min-width: 0;
    }
    .mlb-audit-team-text .nick {
        font-weight: 700;
        font-size: 0.8125rem;
        color: var(--audit-heading);
        line-height: 1.2;
    }
    .mlb-audit-team-text .full {
        font-size: 0.65rem;
        color: var(--audit-muted);
        font-weight: 500;
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mlb-audit-q {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.25rem 0.45rem;
        border-radius: 6px;
        display: inline-block;
        min-width: 2.75rem;
    }
    .mlb-audit-q-good { background: #dcfce7; color: #166534; }
    .mlb-audit-q-bad { background: #fee2e2; color: #991b1b; }
    .mlb-audit-q-misc { background: #f1f5f9; color: #475569; }
    .mlb-audit-q-recert { background: #ffedd5; color: #9a3412; }
    .mlb-audit-q-none { background: #f8fafc; color: #94a3b8; }
    .mlb-audit-table thead th.mlb-audit-team-h {
        position: sticky;
        left: 0;
        z-index: 4;
        text-align: left;
        padding-left: 0.75rem !important;
        box-shadow: 4px 0 12px rgba(0, 0, 0, 0.2);
    }
    .visually-hidden {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    @media (max-width: 640px) {
        .mlb-audit-toolbar { flex-direction: column; align-items: stretch; }
        .mlb-audit-search { max-width: none; }
        .mlb-audit-team-text .full { display: none; }
    }
</style>

<div class="mlb-audit-page">
    <div class="mlb-audit-inner">
        <header class="mlb-audit-hero">
            <h1>MLB 2026 — Team audit</h1>
            <p class="mlb-audit-sub">
                Full 30-team metrics for season <strong>2026</strong>. Teams respect <code>audit_public</code>.
                Data from <code>mlb_team_stats</code>; <strong>Today Q</strong> shows today&rsquo;s qualifier direction when a row exists (no filter on who qualifies).
            </p>
            <div class="mlb-audit-toolbar">
                <div class="mlb-audit-nav">
                    <a href="{{ route('mlb2026.index') }}" class="secondary"><i class="fas fa-table" aria-hidden="true"></i> Main board</a>
                    <a href="{{ route('mlb2026.qualifications') }}"><i class="fas fa-id-card" aria-hidden="true"></i> Qualifications</a>
                </div>
                <span class="mlb-audit-date"><i class="far fa-calendar-alt" aria-hidden="true"></i> {{ $viewDate }}</span>
                <div class="mlb-audit-search">
                    <label for="mlb-audit-filter" class="visually-hidden">Filter teams</label>
                    <input type="search" id="mlb-audit-filter" placeholder="Filter by team…" autocomplete="off">
                </div>
            </div>
        </header>

        <div class="mlb-audit-table-card">
            <div class="mlb-audit-scroll">
                <table class="mlb-audit-table" id="mlb-audit-table">
                    <thead>
                        <tr class="mlb-audit-group-row">
                            <th rowspan="2" class="mlb-audit-team-h" data-col="0" style="vertical-align: bottom; padding-bottom: 0.65rem;">Team</th>
                            @php $run = 1; @endphp
                            @foreach ($columnGroups as $day => $cols)
                                @continue($day === '_other')
                                @php $gStart = $run; $run += count($cols); @endphp
                                <th colspan="{{ count($cols) }}" data-col-start="{{ $gStart }}" data-col-end="{{ $run - 1 }}">{{ $dayLabels[$day] ?? strtoupper($day) }}</th>
                            @endforeach
                            @if(isset($columnGroups['_other']))
                                @php $gStart = $run; $run += count($columnGroups['_other']); @endphp
                                <th colspan="{{ count($columnGroups['_other']) }}" data-col-start="{{ $gStart }}" data-col-end="{{ $run - 1 }}">Other</th>
                            @endif
                            @php $todayCol = count($statColumns) + 1; @endphp
                            <th rowspan="2" data-col="{{ $todayCol }}" style="vertical-align: bottom; padding-bottom: 0.65rem;">Today Q</th>
                        </tr>
                        <tr>
                            @foreach ($statColumns as $i => $col)
                                <th title="{{ $col }}" data-col="{{ $i + 1 }}">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody id="mlb-audit-tbody">
                        @foreach ($teams as $team)
                            @php
                                $st = $statsByTeam->get($team->team_id);
                                $q = $qualsByTeam->get($team->team_id);
                                $nick = $team->team_nickname ?? $team->name;
                                $dir = $q ? strtolower((string) ($q->direction ?? '')) : '';
                                $qClass = 'mlb-audit-q-none';
                                $qLabel = '—';
                                if ($q) {
                                    if ($q->recertify_flag ?? false) {
                                        $qClass = 'mlb-audit-q-recert';
                                        $qLabel = 'Flag';
                                    } elseif ($dir === 'good') {
                                        $qClass = 'mlb-audit-q-good';
                                        $qLabel = 'Good';
                                    } elseif ($dir === 'bad') {
                                        $qClass = 'mlb-audit-q-bad';
                                        $qLabel = 'Bad';
                                    } elseif ($dir === 'misc') {
                                        $qClass = 'mlb-audit-q-misc';
                                        $qLabel = 'Misc';
                                    } elseif ($dir !== '') {
                                        $qLabel = strtoupper($dir);
                                    }
                                }
                            @endphp
                            <tr data-team-search="{{ strtolower($nick . ' ' . $team->name . ' ' . $team->team_id) }}">
                                <td class="mlb-audit-team" data-col="0">
                                    <div class="mlb-audit-team-inner">
                                        <img src="{{ asset('img/mlblogo/' . $team->team_id . '.png') }}" alt="" width="32" height="32" loading="lazy" onerror="this.src='{{ asset('img/logos/mlb.png') }}'">
                                        <div class="mlb-audit-team-text">
                                            <span class="nick">{{ $nick }}</span>
                                            <span class="full">{{ $team->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                @foreach ($statColumns as $i => $col)
                                    <td data-col="{{ $i + 1 }}">{{ $st ? ($st->{$col} ?? '—') : '—' }}</td>
                                @endforeach
                                <td data-col="{{ count($statColumns) + 1 }}"><span class="mlb-audit-q {{ $qClass }}">{{ $qLabel }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mlb-audit-foot">
                <i class="fas fa-info-circle" aria-hidden="true"></i>
                Scroll horizontally for all splits. Hover a column (or weekday group) to highlight it; hover a row for the warm row tint. Sticky team column stays fixed while you scroll.
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var input = document.getElementById('mlb-audit-filter');
    var tbody = document.getElementById('mlb-audit-tbody');
    if (!input || !tbody) return;
    input.addEventListener('input', function () {
        var q = (input.value || '').trim().toLowerCase();
        tbody.querySelectorAll('tr').forEach(function (row) {
            var hay = row.getAttribute('data-team-search') || '';
            row.style.display = (!q || hay.indexOf(q) !== -1) ? '' : 'none';
        });
    });
})();

(function () {
    var table = document.getElementById('mlb-audit-table');
    if (!table) return;

    function clearColHighlight() {
        table.querySelectorAll('.mlb-audit-col-highlight').forEach(function (el) {
            el.classList.remove('mlb-audit-col-highlight');
        });
    }

    function highlightRange(min, max) {
        clearColHighlight();
        for (var c = min; c <= max; c++) {
            table.querySelectorAll('[data-col="' + c + '"]').forEach(function (el) {
                el.classList.add('mlb-audit-col-highlight');
            });
        }
        table.querySelectorAll('thead th[data-col-start]').forEach(function (th) {
            var s = parseInt(th.getAttribute('data-col-start'), 10);
            var e = parseInt(th.getAttribute('data-col-end'), 10);
            if (isNaN(s) || isNaN(e)) return;
            if (!(e < min || s > max)) {
                th.classList.add('mlb-audit-col-highlight');
            }
        });
    }

    table.addEventListener('mousemove', function (e) {
        var cell = e.target.closest('th, td');
        if (!cell || !table.contains(cell)) {
            clearColHighlight();
            return;
        }
        if (cell.hasAttribute('data-col')) {
            var n = parseInt(cell.getAttribute('data-col'), 10);
            if (!isNaN(n)) {
                highlightRange(n, n);
            }
            return;
        }
        if (cell.hasAttribute('data-col-start')) {
            var a = parseInt(cell.getAttribute('data-col-start'), 10);
            var b = parseInt(cell.getAttribute('data-col-end'), 10);
            if (!isNaN(a) && !isNaN(b)) {
                highlightRange(Math.min(a, b), Math.max(a, b));
            }
        }
    });

    table.addEventListener('mouseleave', function () {
        clearColHighlight();
    });
})();
</script>
@endsection
