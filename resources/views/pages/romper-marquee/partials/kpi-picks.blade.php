{{--
    Today's Picks + Key Performance Indicators.

    $kpi     — App\Services\RomperMarquee\RomperMarqueeKpiService::build()
    $experts — already built by RomperMarqueePageService ($P['experts'])
--}}
<style>
.rmk {
    --rmk-ink: #0f2544;
    --rmk-muted: #8a94a3;
    --rmk-line: #e8ebf0;
    --rmk-green: #0f7a4a;
    --rmk-red: #d32f2f;
    --rmk-gold: #b7892b;
    font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
    max-width: 720px;
    margin: 18px auto 0;
}
.rmk-card {
    background: #fff;
    border: 1px solid var(--rmk-line);
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(16,24,40,.05);
    overflow: hidden;
    margin-bottom: 18px;
}

/* ── Today's Picks ─────────────────────────────────────────────── */
.rmk-picks-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 14px 16px 10px;
}
.rmk-picks-title {
    font-size: 12px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: var(--rmk-green); margin: 0;
}
.rmk-yday {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--rmk-ink); color: #fff;
    border-radius: 999px; padding: 5px 12px;
    font-size: 11px; font-weight: 700; white-space: nowrap;
}
.rmk-yday .w { color: #6ee7a8; }
.rmk-yday .l { color: #ff8b8b; }
.rmk-row {
    display: flex; align-items: center; gap: 12px;
    padding: 9px 14px; margin: 0 10px 6px;
    background: #f6f7f9; border-radius: 8px;
}
.rmk-row-icon { width: 26px; flex: 0 0 26px; text-align: center; font-size: 17px; line-height: 1; }
.rmk-row-main { flex: 1 1 auto; min-width: 0; }
.rmk-row-name { font-size: 13px; font-weight: 700; color: var(--rmk-ink); }
.rmk-row-sub  { font-size: 11px; color: var(--rmk-muted); margin-top: 1px;
                white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.rmk-badge {
    flex: 0 0 auto; min-width: 46px; text-align: center;
    padding: 4px 9px; border-radius: 5px;
    font-size: 11px; font-weight: 700; color: #fff; background: var(--rmk-muted);
}
.rmk-badge.is-win  { background: var(--rmk-green); }
.rmk-badge.is-loss { background: var(--rmk-red); }
.rmk-picks-foot { height: 8px; }

/* ── KPI panel ─────────────────────────────────────────────────── */
.rmk-kpi-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px; border-bottom: 1px solid var(--rmk-line);
}
.rmk-kpi-head h3 { margin: 0; font-size: 13px; font-weight: 700; color: var(--rmk-ink); }
.rmk-kpi-head .rmk-ep { font-size: 11px; font-weight: 700; font-style: italic; color: #7a1f2b; }
.rmk-tabs { display: flex; gap: 20px; padding: 10px 16px 0; }
.rmk-tab {
    appearance: none; background: none; border: 0; cursor: pointer;
    padding: 4px 0 8px; font: inherit; font-size: 12px; font-style: italic;
    font-weight: 700; color: var(--rmk-muted);
    border-bottom: 2px solid transparent;
}
.rmk-tab.is-active { color: #7a1f2b; border-bottom-color: #7a1f2b; }
.rmk-tab[disabled] { cursor: default; }
.rmk-kpi-body { display: flex; align-items: center; gap: 14px; padding: 14px 16px 6px; }
.rmk-donut { flex: 0 0 62px; }
.rmk-groups { flex: 1 1 auto; min-width: 0; }
.rmk-group { border-left: 3px solid var(--rmk-gold); padding-left: 10px; margin-bottom: 12px; }
.rmk-group.is-pleasure { border-left-color: var(--rmk-green); }
.rmk-group-label {
    font-size: 11px; font-weight: 700; font-style: italic;
    color: var(--rmk-gold); margin-bottom: 6px;
}
.rmk-group.is-pleasure .rmk-group-label { color: var(--rmk-green); }
.rmk-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rmk-stat { background: #f6f7f9; border-radius: 8px; padding: 12px 8px; text-align: center; }
.rmk-stat-value { font-size: 19px; font-weight: 700; color: var(--rmk-ink); letter-spacing: .01em; }
.rmk-stat-value.is-neg { color: var(--rmk-red); }
.rmk-stat-label { font-size: 10px; letter-spacing: .1em; color: var(--rmk-muted); margin-top: 3px; }
.rmk-kpi-foot { padding: 6px 16px 14px; font-size: 11px; color: var(--rmk-muted); }
@media (max-width: 520px) {
    .rmk-stats { grid-template-columns: 1fr; }
    .rmk-kpi-body { flex-direction: column; align-items: flex-start; }
}
</style>

<div class="rmk">

    {{-- ── Today's Picks ── --}}
    <section class="rmk-card" aria-label="Today's picks">
        <div class="rmk-picks-head">
            <h3 class="rmk-picks-title">Today's Picks</h3>
            @if(!empty($kpi['yday_label']))
                <span class="rmk-yday">{{ $kpi['yday_label'] }}</span>
            @endif
        </div>

        @forelse(($picks ?? []) as $p)
            @php
                // icon + badge colour follow result (win|loss), same as the home page
                $isWin  = $p['result'] === 'win';
                $isLoss = $p['result'] === 'loss';
                $cls    = $isWin ? 'is-win' : ($isLoss ? 'is-loss' : '');
                $sub    = trim(($p['title'] ?? '').(($p['title'] ?? '') && ($p['matchup'] ?? '') ? ' — ' : '').($p['matchup'] ?? ''));
            @endphp
            <div class="rmk-row">
                <span class="rmk-row-icon">{!! $isLoss ? '&#128465;' : '&#128176;' !!}</span>
                <div class="rmk-row-main">
                    <div class="rmk-row-name">{{ $p['name'] }}</div>
                    @if($sub !== '')
                        <div class="rmk-row-sub" title="{{ $sub }}">{{ $sub }}</div>
                    @endif
                </div>
                @if(($p['badge'] ?? '') !== '')
                    <span class="rmk-badge {{ $cls }}">{{ $p['badge'] }}</span>
                @endif
            </div>
        @empty
            <div class="rmk-row"><div class="rmk-row-main"><div class="rmk-row-sub">No picks available.</div></div></div>
        @endforelse
        <div class="rmk-picks-foot"></div>
    </section>

    {{-- ── Key Performance Indicators ── --}}
    <section class="rmk-card" aria-label="Key performance indicators">
        <div class="rmk-kpi-head">
            <h3>Key Performance Indicators</h3>
            <span class="rmk-ep">Energy &middot; Pleasure</span>
        </div>

        <div class="rmk-tabs" role="tablist">
            <button type="button" class="rmk-tab is-active" role="tab" aria-selected="true">Marquee</button>
            <button type="button" class="rmk-tab" role="tab" aria-selected="false" disabled>2 Mins</button>
            <button type="button" class="rmk-tab" role="tab" aria-selected="false" disabled>4 Core</button>
            <button type="button" class="rmk-tab" role="tab" aria-selected="false" disabled>Tendencies</button>
        </div>

        <div class="rmk-kpi-body">
            <div class="rmk-donut" aria-hidden="true">
                <svg viewBox="0 0 42 42" width="62" height="62" role="img">
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#e8ebf0" stroke-width="5"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#f0a020" stroke-width="5"
                            stroke-dasharray="25 75" stroke-dashoffset="0"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#e8622a" stroke-width="5"
                            stroke-dasharray="25 75" stroke-dashoffset="-25"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#1a7f4b" stroke-width="5"
                            stroke-dasharray="25 75" stroke-dashoffset="-50"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#1f3f7a" stroke-width="5"
                            stroke-dasharray="25 75" stroke-dashoffset="-75"></circle>
                    <text x="21" y="22.6" text-anchor="middle" font-size="7" font-weight="700" fill="#0f2544">4C</text>
                </svg>
            </div>

            <div class="rmk-groups">
                <div class="rmk-group">
                    <div class="rmk-group-label">Energy</div>
                    <div class="rmk-stats">
                        <div class="rmk-stat">
                            <div class="rmk-stat-value">{{ $kpi['energy']['risk'] ?? '$0' }}</div>
                            <div class="rmk-stat-label">RISK</div>
                        </div>
                        <div class="rmk-stat">
                            <div class="rmk-stat-value">{{ $kpi['energy']['potential'] ?? '$0' }}</div>
                            <div class="rmk-stat-label">POTENTIAL</div>
                        </div>
                    </div>
                </div>

                <div class="rmk-group is-pleasure">
                    <div class="rmk-group-label">Pleasure</div>
                    <div class="rmk-stats">
                        <div class="rmk-stat">
                            <div class="rmk-stat-value {{ !empty($kpi['pleasure']['is_negative']) ? 'is-neg' : '' }}">{{ $kpi['pleasure']['actual'] ?? '$0' }}</div>
                            <div class="rmk-stat-label">ACTUAL</div>
                        </div>
                        <div class="rmk-stat">
                            <div class="rmk-stat-value {{ !empty($kpi['pleasure']['is_negative']) ? 'is-neg' : '' }}">{{ $kpi['pleasure']['roi'] ?? '0.0%' }}</div>
                            <div class="rmk-stat-label">ROI</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rmk-kpi-foot">{{ $kpi['range']['label'] ?? '' }}</div>
    </section>

</div>
