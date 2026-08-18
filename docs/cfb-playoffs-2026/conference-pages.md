# CFB Playoffs 2026 — Conference pages

How `/cfbplayoffs2026` switches between the **Top 24 / CFB Playoff** board and the **11 FBS conference pages**.

Same team-card layout and actions on every view. Filter only changes **which teams are visible**.

---

## What you get

| Piece | Behavior |
|--------|----------|
| **Wordmark** | `CFB` metal gradient + `PLAYOFF` ember orange (`#FF5A1F`). Oswald. |
| **Year dropdown** | JetBrains Mono scoreboard readout. 2026 / 2025 / 2024 / 2023 / Playoffs 2024. |
| **Conference dropdown** | Defaults to **CFB Playoff · Top 24**. Axios filter, no page reload. |
| **Gold badge** | Prestige pill on Top 24. Conference pages drop gold and use ember. |
| **Conference strip** | Bottom nav. Active conference lit, others dim. Same Axios filter as the dropdown. |
| **Conference header** | Logo · conference name · SU/ATS/OU. Same banner on Top 24 and every conference page. Top 24 left icon is `/img/SportsData_NFL.png`. |
| **SU free / ATS+OU paid** | Guests see SU results. ATS and OU stay locked until login. |
| **URL** | `/cfbplayoffs2026` always opens Top 24. `?conference=acc` is shareable. Back/forward works. |

Master roster (ESPN order): ACC · American · Big 12 · Big Ten · CUSA · FBS Indep. · MAC · Mountain West · Pac-12 · SEC · Sun Belt  
(`docs/CFB_NFL_2026_Master.md`)

---

## Files

| File | Role |
|------|------|
| `resources/views/pages/cfb-playoffs-2026/conference-branding.blade.php` | Dark scoreboard card: gold badge, year + conference selects, strip |
| `resources/views/pages/cfb-playoffs-2026/conference-header.blade.php` | Shared conference banner: logo · badge · SU/ATS/OU (all 11 conferences) |
| `public/js/modules/cfb-playoffs/conference-filter.js` | Axios filter + branding. Default is Top 24 unless `?conference=` is set. |
| `public/js/modules/cfb-playoffs/page-mode.js` | Blocks ATS/OU for guests; defaults them to SU |
| `app/Http/Controllers/Api/CfbPlayoffs2026/CfbConferenceController.php` | `GET /api/v1/cfb-playoffs-2026/conferences` |
| `app/Services/CfbPlayoffs2026/CfbConferenceService.php` | Catalog + access flags |
| `app/Repositories/CfbPlayoffs2026/CfbConferenceRepository.php` | 11 conferences + team keys |
| `public/img/cfb-playoffs-2026/conferences/*.png` | Official conference logos shown on the selected strip chip |
| `resources/css/app.css` | Conference bar + hide utilities |
| `docs/cfb-playoffs-2026/helmet-audit.md` | Manual list of **79** cards that still need a proper helmet |

---

## Dropdown options

1. **CFB Playoff · Top 24** (`playoff`) — **default view**. Original 30 cards. Same 3-column header as conferences (SportsData mark · TOP 24 · SU/ATS/OU). Old First Four / division banners are removed.  
2. ACC · American · Big 12 · Big Ten · CUSA · FBS Indep. · MAC · Mountain West · Pac-12 · SEC · Sun Belt  

Conference extras appear **only** on that conference page, not on Top 24.

---

## Access split

| Mode | Guest | Member |
|------|--------|--------|
| **SU** | Visible on the schedule | Visible |
| **ATS** | Locked + toast → login | Full |
| **OU** | Locked + toast → login | Full |
| Tendencies / G1 G2 | Still login-gated | Full |

Default mode: **SU** for guests, **ATS** for members.

---

## Add a team to a conference later

1. Create the 2026 blade (Texas Q3 G1/G2 pattern).  
2. Add the team key to `CfbConferenceRepository::teamsByConference()`.  
3. Wrap the include:

```blade
<div class="cfb-team-bundle" data-cfb-conference="aac">
    @include('pages.sub-tables-cfb-2026.ARMY', [...])
</div>
```

4. Set `data-cfb-playoff="1"` only if it also belongs on Top 24.

---

## Replace a conference logo

Drop an official file at:

`public/img/cfb-playoffs-2026/conferences/{id}.png`

IDs: `playoff` `acc` `sec` `big10` `big12` `aac` `cusa` `indep` `mac` `mwst` `sbt` `pac10`

Selected strip chips swap the short label for that logo, including Top 24 (CFP football).
