# 4D Page View Spec
**SportsData Odds / SDXperts / Inside Scores**
*Surface: `/2mins-matrix` (Matrix chrome board) · `/2mins-complex` (legacy teaser) | Chrome: recycled from `/mlb2026`*
*Prepared for Rolan | August 2026*

---

## 1. The One-Line Brief

`/2mins-matrix` is the Bloomberg terminal for sports singularities — curated, graded, P&L-proven intelligence across NBA / NFL / CFB / CBB, displayed in the MLB2026 Matrix chrome, universal across all sports. (`/2mins-complex` remains the earlier free-slice teaser surface.)

---

## 2. Chrome (Rolan's current pass — confirmed)

Recycle `/mlb2026` Matrix chrome onto `/2mins-matrix` (new primary board). `/2mins-complex` stays as legacy teaser.

| Keep from Complex | Adopt from `/mlb2026` |
|-------------------|------------------------|
| Sport P&L tabs | Sticky `.matrix-global-header` |
| Premium graded cards | Dark `#0D0D0D` + sport accent bar |
| Full-file Line Sequence + free-slice lock | SportsData shield + brand + subtitle |
| Classic `*mins` sub-route links | Right W-L squares (Season W / L) |
| Axios board/file APIs | Barlow / Barlow Condensed typography |

**Sport accent bar colors (header):**

| Sport | Accent | Notes |
|-------|--------|-------|
| ⚾ MLB | Brown `#5C3A1E` (existing) | Locked |
| 🏀 NBA | Orange `#F57C00` | Locked |
| 🏈 NFL | Navy `#1A2744` | Locked |
| 🏈 CFB | Deep Red `#8B1A1A` | Marc sprinkle alt: cherry/purple-red `#6B0F2A` (config swap) |
| 🏀 CBB | Dark Blue `#1A3A5C` | Marc sprinkle alt: midnight `#0D47A1` or sky `#4FC3F7` (config swap) |

Config: `config/twominutes_matrix.php` → `accent`.

---

## 3. Three-Tab Structure (all sports)

```
[ Main Board ]  [ Matchup ]  [ Smart Moves ]
```

Tab keys remain `mainboard` / `matchup` / `smoves`. Public label for SMoves is **Smart Moves** (clearer for new visitors). Content adapts per sport. Tabs are always visible; access gates live inside the tab content, not on the tab itself.

---

## 4. Tab 1 — Main Board (League View)

### 4.1 Row Schema

**MLB (unique):**  
`LOGO | Line | Day/Week | Site/Day | [DIV HEADER] | Series MRT | Series Site | Line | +/-`

**Universal (NBA / NFL / CFB / CBB — classic Excel chrome on `/2mins-matrix`):**  
`Team | MRT | One Loss | Two Loss | Type | The Good | Line | Avg Line | Avg LDiff | YTD | Play`

- Left **Team** + right **Play**: helmet **and** name under logo  
- **MRT / One Loss / Two Loss**: stacked headers; **circle badge** cells (the “3 pieces”)  
- **Avg Line** + **Avg LDiff** required (classic Excel — do not drop)  
- **No Foe / +/- on Main** (Foe lives on SMoves / Matchup)  
- **YTD** = `this_year` (may show L≥3; loss-band columns still filter)
- **Header literals are fixed** — mid column is always **The Good**, never the group title  
- **Group / division title** (Premium · Hot / Conflict · count) sits on a **banner above** the orange Excel header (collapse control lives there)

> **Juan / Marc:** Headers must match the site Excel row Marc has used for years. Do not invent column swaps. Type picker already uses Marc’s **ATS | OU | SU**.

Admin Raw (`/twominutes-4d`) must expose the same classic pieces from import: **MRT · One Loss · Two Loss · Type · Avg Line · Avg LDiff · YTD** (plus ops: Date/Wk/Rot/TC/Streak/Bucket/TV/T24/Role/grades).
### 4.1a Loss bands (display filter — Marc)

Shared helper: `Twominutes4dLossBands` (wired into Main + SMoves + Complex premium).

| Column | Show when |
|--------|-----------|
| **MRT** | Any undefeated `x-0` |
| **One Loss** | `3-1` … `8-1`, plus playdough undefeated short `3-0` … `8-0` |
| **Two Loss** | From `5-2` upward (`6-2`, `7-2`, …) |
| **Three Loss** | e.g. `10-3` / `11-3` — **hidden from customer boards**, still **graded** in admin |

- **TC** is **not** shown on Main chrome. On **SMoves**, TC is replaced by **Foe** helmet (opponent logo from consecutive rot / slate pair). Empty placeholder if no foe. On 2-point plays, Foe reads as **Px**.
- **Play** (far right on Main) = Play-on subject helmet + name.
- Stacked header labels: **One / Loss**, **Two / Loss**, **Avg / Line**, **Avg / LDiff**.

- **Shown on Main:** Line, Avg Line, Avg LDiff, YTD (classic Excel — always visible)
- **Hidden by default:** Overall, PCT (analyst expand on Matchup / fold)
- **Grouped by:** Premium · Hot / On Deck / Playdough / **Conflict**
- **Sorted within group:** Alphabetical by team name
- Column header **Excel funnels** filter distinct values + A–Z / Z–A sort

### 4.1b Conflict / $Smart engine (Week 2 RAW)

Resolver: `Twominutes4dConflictResolver` (wired into Matrix Main / Matchup / SMoves).

| Placement | Rule |
|-----------|------|
| **Conflict** | Both sides Good / Overall $Smart (esp. Top24 or TV) — Conflict zone, not clean Smart |
| **Nullified** | Foe Misc `9-x` hidden when opposite side is Overall $Smart |
| **Schizo** | Same team has pos + neg actives → Conflict / disqualify |
| **2-Point** | Play-on vs foe fade (Px), or OU both sides same direction (e.g. both Under) |
| **Marquee** | Best streak shown in The Good; other actives in foldable More stats |
| **Top 24** | Auto-flag `is_top24` from CFB Playoff Top 24 slots (`twominutes4d:sync-top24`). Static anchor = Playoff Top 24 page (`/cfb-top-24`). Saving that roster re-syncs 4D flags. Admin Add/Edit auto-ticks Top 24 from the same roster (`GET /api/v1/twominutes-4d/top24`). |
| **TV** | Marc allow-list ∩ ESPN scoreboard API (`php artisan twominutes4d:sync-tv --week=2` or `--date=YYYY-MM-DD`) — **not** HTML scrape of espn.com/schedule. Soft-fails if ESPN unreachable. Admin checkbox override. Conference nets (ACCN/SECN/BTN) out unless Marc expands list. Stations: ESPN/ESPN2/ESPNU/ESPNEWS · FOX/FS1 · USA · CW · TNT/TRUTV/TBS · CBS/ABC/NBC · Peacock/Prime/Netflix · Nickelodeon. |
| **Banana splits** | Per-team graded W-L scoops (not exclusive buckets): **Overall** · **Top 24** (`is_top24`) · **On TV** (`is_national_tv`) · **P√** (play-on / pos shape) · **Px** (fade / `2-10` neg shape). Service: `Twominutes4dBananaSplitsService`. API: `GET /api/v1/twominutes-4d/banana-splits?sport=cfb&team=ALABAMA&type=ats` (optional `week` / `from` / `to`). Admin peek on `/twominutes-4d`. **Deferred:** Favs · home/road · conference · Matrix card chrome. |

### 4.2 Active Files Summary (per team row)

Each team row shows a compact summary tile:

```
LOGO  |  Line  |  Active Files (count)  |  YTD W-L  |  Premium Moves
                                                        Good / Bad / Ugly / Misc
```

### 4.3 Data Groups — The Two Bands

| Band | Label | Display |
|------|-------|---------|
| 1–8 | Playdough | Background context — collapsed by default |
| 9-x | On Deck | **Free view** — surfaced when no 10+ qualifiers exist |
| 10-x | Premium | **Member/VIP** — primary display trigger |

> **Marc $Smart placement (locked 9/9/26):** Always exact **`10-0` · `10-1` · `10-2`** (loss fork 0–1–2; no `xx-3`).
> - **Overall** = all of those
> - **TV** = Overall + National TV (“HI Mom” — college)
> - **Top 24** = Overall + Top 24 flag (usually TV; foe often is not)
> - **Misc** = all **`9-x`** (still losses &lt; 3)
> - **Discard** = **`xx-3`** (3+ losses) — drop, not a product path
> - **Weeks:** Tuesday → Monday = 1 week for **CFB and NFL**
> - **Grading:** SU = scoreboard; ATS = Odds tech (Tim); OU = soar/sore — via `upcoming_events` / `twominutes4d:grade`
> - Admin: `/twominutes-4d` — replace by **filename**, CRUD, Grade week

> 9s surface as free content ONLY when no 10-qualifier matchups exist that day. Conflict cases fall into misc/free bucket.

### 4.4 Conditional Formatting — Hover States

Controlled by **Hover toggle** (top right of board — default: OFF).

| Shade | Trigger | Signal |
|-------|---------|--------|
| 🟠 Orange | 10-x pos/neg AND x-10 pos/neg both present and aligned | **Congruence** — strongest signal |
| 🟢 Light Green | Single clean 10-x qualifier | **Clean** — good signal |
| 🩷 Pink | Single x-10 qualifier | **Reverse** — fade candidate |
| ⬜ Light Grey | Opposing signals present | **Conflict** — avoid or misc |

### 4.5 Type picker — ATS | OU | SU (Main Board)

Marc model: **Type** is ATS / OU / SU (not a separate Su|Ou side).

| Control | DB type | Meaning |
|---------|---------|---------|
| **ATS** (default) | `ATS` | Against the spread |
| **OU** | `OUATS` (shown as **OU**) | Totals |
| **SU** | `SU` | Straight up |
| **Clear** | → ATS | Reset pills/chips/search/funnels + return to ATS |

- Segmented on/off choose-one: **ATS | OU | SU**
- Type column displays **ATS / OU / SU** (never raw `OUATS`)
- Type funnel ▾ always lists ATS / OU / SU (switches board type)
- **Colors (Marc):** inactive = **white**; active = sport **2 Mins accent** fill (`--tmm-accent`) + light accent outline on the segment
- **Complex (`/2mins-complex`):** same Type control — white inactive; active = **navy blue fill** (`#12243d`) + **orange outline** (`#e85d24`) — page chrome pattern
- URL: `?type=ats|ou|su`
- Meta line: `· ATS` / `· OU` / `· SU`

---

## 5. Tab 2 — Matchup

**Marc principle (Juan shell / Marc wagering read):** MLB chrome stays. Each team owns their stats. Lead with signal quality — not qty.

| Lens | Question | UI |
|------|----------|-----|
| **Edge / Equality** | Who has the edge, or even? | `Edge · TEAM` / `Equality` + conviction tug |
| **Rhythm** | Is the stat in rhythm (efficacy)? | Actives: In rhythm / Mid / Cold |
| **Collision** | How does my rhythm hit the foe? | Strip when both sides share a label/TC |

Hierarchy on each card: Collision → Edge/Equality → top owned-stat rows (rest behind expand) → Rhythm actives (per side).

### 5.1 Top Half — Side by Side Conviction

```
[ Collision · SITE ]  or  [ No collision — separate rhythms ]

[AWAY LOGO]  Team Name          Team Name  [HOME LOGO]
      -2    ←   Edge / Equality   →    +40

    11-9        TUE              16-4   ← top edge rows only
    …
    [ More stats ]
```

- Conviction circles carry avg line differential calculations
- Left = away / underdog | Right = home / favorite
- Rows = key stat categories ranked by edge magnitude (top 3–4 shown)
- **10-x only** in this view — premium filter auto-applied

### 5.2 Bottom Half — Rhythm Actives (Shaded)

Tan/cream shaded section below conviction card. Lists each team's **active singularities independently** — no opponent required for ownership; intersection feeds Collision.

```
[AWAY] RHYTHM              [HOME] RHYTHM
─────────────────────────────────────────
11-9  In rhythm  TUE       8-3  In rhythm  TUE
4-6   Mid        AW SITE   6-1  Cold       HM SITE
```

Toggle tabs: `[AWAY ABBR]` | `Both` | `[HOME ABBR]` — mobile switches between, desktop shows side by side.

### 5.3 Search / Full File (Matchup Tab)

Below the matchup card — the full file search panel with scope toggle:

| Mode | Scope | Access |
|------|--------|--------|
| **This day** (default) | Current `game_date` only | Free teaser / member full |
| **Overall DB** | Cross-date `twominutes_4d_records` for sport | Premium (Ed-style; members until Ian tier) |

```
SCOPE: [This day] [Overall DB]
SEARCH: [Team, streak, criteria...]  TC: [All ▼]  TEAM: [Filter team]  [Search]

Showing X of Y rows · DATE | Overall DB

ROT | TEAM | TC | ROLE | STREAK | CURRENT LINE | AVG LINE | AVG LD | GAP
```

**Free users:** see top rows, then glass paywall.  
**Members:** full day table + Overall DB when `premium_overall_search` is enabled.

---

## 6. Tab 3 — SMoves (Good / Bad / Ugly / Misc)

MLB **$Moves** chrome on `/2mins-matrix`: pill section headers (**Core** | title | **MRT Streaks**), 10-col table rows. MRT Streaks is disabled (coming soon). Labels stay **Good / Bad / Ugly / Misc** (not Pure/White/Black rename).

### 6.1 Classification (PCT-mapped until dual-qual engine)

| Display | PCT tone | Meaning |
|---------|----------|---------|
| **Good** | elite (≥54) | Play side |
| **Bad** | strong (≥52) | Caution / secondary play |
| **Ugly** | watch (&lt;50) | Fade / avoid |
| **Misc** | lean (≥50) | You decide (Dirty White Balls cousin) |

### 6.2 Display Format

Each section: Core | title | MRT (disabled) → table columns:

`Team | Line | Foe | Role | Streak | Signal (PCT) | MRT | Gap | Play | LD`

- **Foe** = opponent helmet (rot-paired); **Px** title when 2-point fade side.
- **Play** = Play-on subject helmet.
- **Conflict** section when resolver tags dual-Smart / schizo rows.
- Three-loss / discard / nullified streaks are filtered out of SMoves paint (still graded elsewhere).

Empty copy per section (e.g. “No Misc plays today — clean slate”). Free guests: Misc hook teaser + login. Members: full four tables.

**Access gate:** SMoves tab member-unlock for full boards; free see Misc hook + login CTA.

---

## 7. Access Tier Matrix

| Tier | Main Board | Matchup | SMoves | Full File |
|------|-----------|---------|--------|-----------|
| **Free** | 9-x only (when no 10+) | Top 3 rows | Login prompt | Locked |
| **Member** | 10-x + 9-x | Full table | Full | Full |
| **Premium/VIP** | All + Playdough expand | Full + MRT | Full + Danger Zone alerts | Full |
| **TV** | Top 24 CFB & CBB only | — | — | — |

---

## 8. Personalization Layer (seed — build after chrome)

From Marc's sketch — confirmed design, build sequenced after chrome recycle:

### 8.1 Hide / Remove

1. User marks a row or qualifier → hits **[remove]**
2. Modal: **Today** or **Forever**
3. Undo available via "Hidden items" tray in header tools

| Choice | Storage |
|--------|---------|
| Today | `localStorage` / session keyed by date + user |
| Forever | Member preference API (Axios) when logged in; local fallback for guests |

### 8.2 User Conditional Formatting Matrix

Users can assign their own color states at user level — overrides platform defaults when Hover is ON. Accessed via settings/preferences panel.

### 8.3 User-Editable Criteria Text

Middle column text (role/criteria description) is editable per user. Platform maintains a library of canonical criteria text. User edits save to member preferences. Canonical text always restorable.

### 8.4 Ignore Lists

Users can maintain ignore lists for:
- Teams (hide from all views)
- Stat categories (suppress from file)
- Conflict states (auto-hide grey rows)

---

## 9. Pricing / Access Gates (reference — Ian/Anthony)

| Product | Price | Access |
|---------|-------|--------|
| Free | $0 | 9-x qualifiers only when no 10+ present |
| Early Access Daily | $3/day | Single sport, all views |
| Daily Full | $5/day | All sports, all views |
| Weekly | TBD (target ~$14–17) | All sports, full week |
| VIP Monthly | ~$25–30/mo | All sports + Danger Zone alerts + Grower tracking |

Member Center connection → subscription gateway → Ian/Eric (in progress).

---

## 10. URL / Routing Confirmed

| Surface | URL | Status |
|---------|-----|--------|
| Matrix chrome board (primary) | `/2mins-matrix` | Active |
| Legacy teaser complex | `/2mins-complex` | Active |
| Classic NBA board | `/nba2mins` | Active (separate table) |
| Classic CFB board | `/cfb2mins` | Target for 8/29 |
| Classic NFL board | `/nfl2mins` | Week 1 ~9/9 |
| Admin ingest | `/twominutes-4d` | Active (TXT only) |

4D ingest feeds `twominutes_4d_records` → `/2mins-complex`.
Classic boards (`*mins` tables) remain separate for now — bridge decision deferred post-chrome.

---

## 11. Open Items for Marc

| Item | Question | Owner |
|------|----------|-------|
| CFB conference grouping | Power vs Group of 5 fork? | Marc |
| CBB | Conference quick-link on mobile? | Marc |
| File format | TXT confirmed or xlsx also needed? | Marc → Rolan |
| TV tier | Confirm top 24 CFB/CBB selection logic | Marc |
| Weekly price point | $14? $17? $19? | Marc |

---

## 12. Build Sequence (Rolan)

1. ✅ Chrome recycle — MLB2026 header onto `/2mins-complex` shell
2. ✅ Mobile pass (320–1440 / iOS)
3. ⬜ Sport accent bar theming (5 sports)
4. ⬜ Three-tab structure (Main Board / Matchup / SMoves)
5. ⬜ Main Board — row schema + conditional formatting hover states
6. ⬜ Matchup tab — conviction card + MRT streaks shaded
7. ⬜ SMoves tab — Good/Bad/Ugly/Misc MLB $Moves chrome tables
8. ⬜ Access gates (free slice lock, login prompts)
9. ⬜ SU toggle (NFL)
10. ⬜ Personalization layer (hide Today/Forever + undo)
11. ⬜ User conditional formatting matrix
12. ⬜ Subscription gateway connection (Ian/Eric/Anthony)

---

*End of Page View Spec | Reconciled from: 4D_Sports_Analyzer_Master_Spec.md + recycle_mlb2026_layout plan + Marc sessions Aug 24–25 2026*
*Next: Rolan executes §12 sequence top to bottom*
