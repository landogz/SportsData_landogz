{{--
    Division ATS / OU splits — fills the empty half of the last team row.
    Data: config('nba_division_splits.{divisionKey}'). Renders nothing when missing.
--}}
@php
    $split = config('nba_division_splits.' . ($divisionKey ?? ''));

    $ndsPct = function ($rec) {
        if (! is_string($rec) || ! preg_match('/^(\d+)-(\d+)$/', trim($rec), $m)) {
            return null;
        }
        $total = (int) $m[1] + (int) $m[2];
        return $total > 0 ? ((int) $m[1] / $total) * 100 : null;
    };
    $atsClass = function ($rec) use ($ndsPct) {
        $p = $ndsPct($rec);
        if ($p === null) return '';
        return $p >= 55 ? ' is-good' : ($p <= 45 ? ' is-bad' : '');
    };
    $ouLean = function ($rec) use ($ndsPct) {
        $p = $ndsPct($rec);
        if ($p === null) return '';
        return $p >= 55 ? 'O' : ($p <= 45 ? 'U' : '');
    };

    $stripe = '';
    if ($split) {
        $colors = $split['colors'] ?? [];
        $n = count($colors);
        $stops = [];
        foreach ($colors as $i => $c) {
            $stops[] = $c . ' ' . round($i * 100 / $n, 2) . '% ' . round(($i + 1) * 100 / $n, 2) . '%';
        }
        $stripe = $stops ? 'linear-gradient(90deg,' . implode(',', $stops) . ')' : '';
    }
@endphp

@once
<style>
    .bulk-various-color-table-wrapper > .nba-div-splits {
        grid-column: 3 / span 2 !important;
        align-self: stretch;
        height: auto;
        /* Matches the 20px bottom margin on each team's Days · Game · Insights bar. */
        margin-bottom: 20px;
    }
    .nba-div-splits {
        --nds-ink: #0b1a33;
        --nds-ink-soft: #3d4a60;
        --nds-line: rgba(11, 26, 51, .10);
        display: flex; flex-direction: column; gap: 8px;
        min-width: 0; box-sizing: border-box; padding: 10px;
        background: #c8955a url('/img/nbaback.jpg') repeat center / 260px auto;
        border: 1px solid rgba(11, 26, 51, .28); border-radius: 12px; overflow: hidden;
        font-family: Poppins, sans-serif; color: var(--nds-ink);
    }
    .nba-div-splits .nds-glass {
        background: rgba(255, 255, 255, .9);
        border: 1px solid rgba(255, 255, 255, .95);
        border-radius: 10px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), 0 6px 18px rgba(70, 40, 10, .22);
    }
    @supports ((-webkit-backdrop-filter: blur(1px)) or (backdrop-filter: blur(1px))) {
        .nba-div-splits .nds-glass {
            background: rgba(255, 255, 255, .84);
            -webkit-backdrop-filter: blur(8px) saturate(1.15);
            backdrop-filter: blur(8px) saturate(1.15);
        }
    }

    .nba-div-splits .nds-head {
        position: relative; overflow: hidden; flex: 0 0 auto;
        padding: 14px 16px 12px; text-align: center;
    }
    .nba-div-splits .nds-stripe { position: absolute; left: 0; right: 0; top: 0; height: 4px; }
    .nba-div-splits .nds-kicker {
        display: block; margin: 0 0 2px;
        font-size: 11px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase;
        color: var(--nds-ink-soft);
    }
    .nba-div-splits .nds-title {
        margin: 0; padding: 0; color: var(--nds-ink) !important;
        font-family: Oswald, Poppins, sans-serif; font-weight: 700;
        font-size: clamp(20px, 1.9vw, 26px); line-height: 1.15;
        letter-spacing: .06em; text-transform: uppercase;
    }

    .nba-div-splits .nds-body { flex: 1 1 auto; min-height: 0; display: flex; overflow: hidden; padding: 2px 0; }
    .nba-div-splits .nds-table {
        width: 100% !important; height: 100%; margin: 0 !important;
        border-collapse: collapse; table-layout: fixed;
        font-variant-numeric: tabular-nums;
    }
    .nba-div-splits .nds-table th,
    .nba-div-splits .nds-table td {
        width: auto !important; padding: 0 6px !important;
        border: 0; border-bottom: 1px solid var(--nds-line);
        text-align: center !important; vertical-align: middle;
        white-space: nowrap; line-height: 1.2; background: transparent;
    }
    .nba-div-splits .nds-table col.nds-col-label { width: 24%; }
    .nba-div-splits .nds-table .nds-mid {
        background: rgba(11, 26, 51, .045);
        border-left: 1px solid rgba(11, 26, 51, .16) !important;
        border-right: 1px solid rgba(11, 26, 51, .16) !important;
    }
    .nba-div-splits .nds-table thead tr.nds-conf th {
        height: 38px; font-size: 13px; font-weight: 700; color: var(--nds-ink);
    }
    .nba-div-splits .nds-table thead tr.nds-conf th.nds-mid {
        font-size: 11px; color: var(--nds-ink-soft); text-transform: uppercase; letter-spacing: .12em;
    }
    .nba-div-splits .nds-table thead tr.nds-sub th {
        height: 34px; border-bottom: 1px solid rgba(11, 26, 51, .18);
    }
    .nba-div-splits .nds-chip {
        display: inline-block; min-width: 72%; box-sizing: border-box; padding: 3px 8px;
        border-radius: 6px; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
    }
    .nba-div-splits .nds-chip--ats { background: #e2f3e8; color: #0c5c31; border: 1px solid #a6d9b8; }
    .nba-div-splits .nds-chip--ou  { background: #fbe6ea; color: #9b1328; border: 1px solid #efb0bb; }

    .nba-div-splits .nds-table tr.nds-group th {
        height: 26px; background: rgba(11, 26, 51, .07); color: var(--nds-ink);
        font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase;
        text-align: left !important; padding-left: 14px !important;
    }
    .nba-div-splits .nds-table tbody th[scope="row"] {
        font-size: 14px; font-weight: 700; color: var(--nds-ink);
        white-space: normal; overflow-wrap: anywhere;
    }
    .nba-div-splits .nds-table tbody td { font-size: 15px; font-weight: 600; color: #1d2433; }

    .nba-div-splits .nds-pill {
        display: inline-block; min-width: 64px; box-sizing: border-box;
        padding: 5px 10px; border-radius: 8px; border: 1px solid transparent;
    }
    .nba-div-splits .nds-pill.is-good {
        background: #dcf2e4; border-color: #8fd1a8; color: #0c5c31;
        box-shadow: 0 0 10px rgba(46, 160, 90, .28);
    }
    .nba-div-splits .nds-pill.is-bad {
        background: #fde2e7; border-color: #ef9fae; color: #9b1328;
        box-shadow: 0 0 10px rgba(214, 60, 80, .24);
    }

    .nba-div-splits .nds-lean {
        display: inline-block; margin-left: 6px; padding: 1px 5px; border-radius: 3px;
        font-size: 10px; font-weight: 800; line-height: 1.4; vertical-align: 1px;
        border: 1px solid var(--nds-ink);
    }
    .nba-div-splits .nds-ou { position: relative; display: inline-block; }
    @media (min-width: 768px) {
        .nba-div-splits .nds-ou .nds-lean {
            position: absolute; left: 100%; top: 50%; transform: translateY(-50%);
        }
    }
    .nba-div-splits .nds-lean--o { background: var(--nds-ink); color: #fff; }
    .nba-div-splits .nds-lean--u { background: #fff; color: var(--nds-ink); }

    .nba-div-splits .nds-foot {
        flex: 0 0 auto; display: flex; flex-wrap: wrap; align-items: center;
        gap: 6px 16px; padding: 9px 14px;
        font-size: 11px; font-weight: 500; color: var(--nds-ink-soft);
    }
    .nba-div-splits .nds-key { display: inline-flex; align-items: center; gap: 6px; }
    .nba-div-splits .nds-swatch { width: 12px; height: 12px; border-radius: 3px; }
    .nba-div-splits .nds-swatch--good { background: #dcf2e4; border: 1px solid #8fd1a8; }
    .nba-div-splits .nds-swatch--bad { background: #fde2e7; border: 1px solid #ef9fae; }
    .nba-div-splits .nds-note { margin-left: auto; font-weight: 600; letter-spacing: .04em; }

    @media (max-width: 1200px) {
        .bulk-various-color-table-wrapper > .nba-div-splits {
            grid-column: 1 / -1 !important;
            margin-bottom: 0;
        }
    }
    @media (max-width: 767px) {
        .nba-div-splits { padding: 6px; gap: 6px; border-radius: 10px; }
        .nba-div-splits .nds-head { padding: 12px 10px 10px; }
        .nba-div-splits .nds-table th,
        .nba-div-splits .nds-table td { padding: 0 3px !important; }
        .nba-div-splits .nds-table col.nds-col-label { width: 26%; }
        .nba-div-splits .nds-table thead tr.nds-conf th { font-size: 11px; white-space: normal; height: 40px; }
        .nba-div-splits .nds-chip { min-width: 0; padding: 2px 6px; font-size: 10px; }
        .nba-div-splits .nds-table tbody th[scope="row"] { font-size: 12px; }
        .nba-div-splits .nds-table tbody td { font-size: 13px; height: 44px; }
        .nba-div-splits .nds-pill { min-width: 0; padding: 4px 6px; }
        .nba-div-splits .nds-lean { margin-left: 3px; padding: 0 3px; font-size: 9px; }
        .nba-div-splits .nds-note { margin-left: 0; width: 100%; }
    }
    @media (max-width: 360px) {
        .nba-div-splits .nds-table tbody td { font-size: 12px; }
        .nba-div-splits .nds-pill { padding: 3px 4px; }
        .nba-div-splits .nds-lean { display: block; width: max-content; margin: 2px auto 0; }
    }
</style>
@endonce

@if($split)
<section class="nba-div-splits" id="division_splits_{{ $divisionKey }}" aria-label="{{ $split['title'] }} ATS and OU splits">
    <header class="nds-head nds-glass">
        @if($stripe !== '')
            <div class="nds-stripe" style="background: {{ $stripe }};" aria-hidden="true"></div>
        @endif
        <span class="nds-kicker">{{ $split['season'] ?? '' }} · ATS · OU</span>
        <h3 class="nds-title">{{ $split['title'] }}</h3>
    </header>

    <div class="nds-body nds-glass">
        <table class="nds-table">
            <colgroup>
                <col><col>
                <col class="nds-col-label">
                <col><col>
            </colgroup>
            <thead>
                <tr class="nds-conf">
                    <th scope="colgroup" colspan="2">{{ $split['east_label'] ?? 'vs Eastern Conf' }}</th>
                    <th class="nds-mid" scope="col">Situation</th>
                    <th scope="colgroup" colspan="2">{{ $split['west_label'] ?? 'vs Western Conf' }}</th>
                </tr>
                <tr class="nds-sub">
                    <th scope="col"><span class="nds-chip nds-chip--ats">ATS</span></th>
                    <th scope="col"><span class="nds-chip nds-chip--ou">OU</span></th>
                    <th scope="col" class="nds-mid"></th>
                    <th scope="col"><span class="nds-chip nds-chip--ats">ATS</span></th>
                    <th scope="col"><span class="nds-chip nds-chip--ou">OU</span></th>
                </tr>
            </thead>
            @foreach(['home' => 'Home', 'away' => 'Away', 'role' => 'Role'] as $groupKey => $groupLabel)
                @continue(empty($split['groups'][$groupKey]))
                <tbody>
                    <tr class="nds-group">
                        <th scope="rowgroup" colspan="5">{{ $groupLabel }}</th>
                    </tr>
                    @foreach($split['groups'][$groupKey] as $row)
                        @php
                            [$rowLabel, $eAts, $eOu, $wAts, $wOu] = array_pad(array_values($row), 5, '0-0');
                            $eLean = $ouLean($eOu);
                            $wLean = $ouLean($wOu);
                        @endphp
                        <tr>
                            <td><span class="nds-pill{{ $atsClass($eAts) }}">{{ $eAts }}</span></td>
                            <td><span class="nds-ou">{{ $eOu }}@if($eLean !== '')<span class="nds-lean nds-lean--{{ strtolower($eLean) }}" title="{{ $eLean === 'O' ? 'Over' : 'Under' }} lean">{{ $eLean }}</span>@endif</span></td>
                            <th scope="row" class="nds-mid">{{ $rowLabel }}</th>
                            <td><span class="nds-pill{{ $atsClass($wAts) }}">{{ $wAts }}</span></td>
                            <td><span class="nds-ou">{{ $wOu }}@if($wLean !== '')<span class="nds-lean nds-lean--{{ strtolower($wLean) }}" title="{{ $wLean === 'O' ? 'Over' : 'Under' }} lean">{{ $wLean }}</span>@endif</span></td>
                        </tr>
                    @endforeach
                </tbody>
            @endforeach
        </table>
    </div>

    <footer class="nds-foot nds-glass">
        <span class="nds-key"><span class="nds-swatch nds-swatch--good"></span>ATS 55%+</span>
        <span class="nds-key"><span class="nds-swatch nds-swatch--bad"></span>ATS 45% or less</span>
        <span class="nds-key"><span class="nds-lean nds-lean--o">O</span><span class="nds-lean nds-lean--u">U</span>OU lean 55%+</span>
        <span class="nds-note">Static sample · {{ $split['season'] ?? '' }}</span>
    </footer>
</section>
@endif
