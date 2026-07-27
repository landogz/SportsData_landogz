{{-- Marquee all-time risk & return — data from /spotlight_alltime (alltimes.sport = spotlight) --}}
<div
  class="rm-qual-overlay"
  id="rm-marquee-qualifications"
  hidden
  aria-hidden="true"
  data-rm-risk-api="{{ url('/api/v1/romper-marquee/risk-return') }}"
>
  <div class="rm-qual-backdrop" data-rm-qual-close tabindex="-1"></div>
  <div
    class="rm-qual-dialog"
    role="dialog"
    aria-modal="true"
    aria-labelledby="rm-qual-title"
  >
    <button type="button" class="rm-qual-close" data-rm-qual-close aria-label="Close">&times;</button>

    <div class="rm-qual-header">
      <div class="rm-qual-banner">
        <div class="rm-qual-banner-row">
          <div class="rm-qual-banner-title">SDXPERTS</div>
          <div class="rm-qual-banner-logo">
            <img src="{{ asset('img/MLBGroupOrange.png') }}" alt="SportsData Odds">
          </div>
          <div class="rm-qual-banner-title">MARQUEE</div>
        </div>
        <h2 class="rm-qual-banner-sub" id="rm-qual-title">All-Time Risk &amp; Return</h2>
      </div>
    </div>

    <div class="rm-qual-body rm-dash" data-rm-dash>
      <div class="rm-dash-filters" data-rm-dash-filters>
        <label class="rm-dash-filter">
          <span>Year</span>
          <select data-rm-filter-year aria-label="Filter by year">
            <option value="">All years</option>
          </select>
        </label>
        <label class="rm-dash-filter">
          <span>Month</span>
          <select data-rm-filter-month aria-label="Filter by month">
            <option value="">All months</option>
          </select>
        </label>
        <button type="button" class="rm-dash-filter-reset" data-rm-filter-reset>Reset</button>
      </div>

      <p class="rm-dash-status" data-rm-dash-status>Loading spotlight all-time…</p>

      <div class="rm-dash-content" data-rm-dash-content hidden>
        <div class="rm-dash-kpi-row">
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label" data-rm-kpi-label="record">All-time record</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="record">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="win_rate">—</div>
          </div>
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">Net units</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="net_units">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="total_picks">—</div>
          </div>
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">ROI on capital</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="roi">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="risked_sub">—</div>
          </div>
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">Monthly ledger</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="monthly_ledger">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="monthly_ledger_sub">—</div>
          </div>
        </div>

        <div class="rm-dash-kpi-row rm-dash-kpi-row--3">
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">Profit days</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="profit_days">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="profit_days_sub">—</div>
          </div>
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">Best day</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="best_day">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="best_day_sub">—</div>
          </div>
          <div class="rm-dash-kpi">
            <div class="rm-dash-kpi-label">Worst day</div>
            <div class="rm-dash-kpi-val" data-rm-kpi="worst_day">—</div>
            <div class="rm-dash-kpi-sub" data-rm-kpi="worst_day_sub">—</div>
          </div>
        </div>

        <div class="rm-dash-section-label" data-rm-chart-label>Net units by month</div>
        <div class="rm-dash-chart-wrap">
          <canvas
            id="rm-dash-bar-chart"
            role="img"
            aria-label="Bar chart of Marquee net units by month"
          ></canvas>
        </div>

        <div class="rm-dash-section-label">Monthly breakdown</div>
        <div class="rm-dash-month-grid" data-rm-month-grid></div>
      </div>
    </div>

    <div class="rm-qual-footer">
      <p>May The Ball Bounce Our Way</p>
    </div>
  </div>
</div>
