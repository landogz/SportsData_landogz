# MLB 2026 Matrix — Master Specification v1.3

SportsData Odds · sportsdata.com · Rolan Benavidez · Marc Lawrence Jr · June 2026

**Implementation route:** `GET /mlb2mins-test` (`MLBmins@indexTest`)

---

## 1. Global Settings

- **Font:** 14pt globally
- **Nav tabs:** Main Board · Matchup · $Moves (placeholder TBD)
- **Colors:** Green (dual qualify) · Orange (single positive) · Pink (single negative) · Cream (conflict/neutral) · White (off day) · Cherry (Black Doves duals on $Moves)
- **Qual metrics:** Orange box = positive; Red box = negative; Conviction = bordered circle only (green/red)
- **Admin grading:** Daily / Weekly / YTD / P&L in header; format `4-5 +$65`
- **ML disqualifier:** Money line **-225 or worse** (more negative) → team does not qualify

## 2. Main Board

### Division view (default)

- Remove 2nd-row nav `[Main Board | League Hover | Team vs Foe]`
- Bottom nav: **Collapse** | **Expanded** (default Collapsed = AL East only open)
- **Team vs Foe:** toggle for hover box only (foe logo, 4 core W-L, orange/red text)
- Conviction sort option within divisions
- Row colors per global schema

### League view

- **AL | NL** tabs; AL/ALL or NL/ALL sub-toggle
- Single header row; cream/white bands per 5 teams; all columns sortable; text-only qual colors

## 3. Matchup Page

- **Inside the Park:** congruence (one ON + one AGAINST)
- **Solid Singles:** one side positive
- **Swing N Miss:** one side negative
- 2 cards per row; rotation sort; black sidecar triangles for MRT
- Empty messages per group (see bug queue)

## 4. Qualifications Page

- White Doves Good / Bad (full W-L in The Good column)
- Dirty White Balls (1 good + 1 bad); 💰 / 🗑️ icons
- Ugly section when pattern matches

## 5. MRT / Streaks Waterfall

1. Core qualifier (5+ games, 5-0 or >2.5:1)
2. MRT ratio hunt (peak ≥ 2.5:1)
3. Continuous W or L string
4. Floor 1-0 / 0-1

Applied per category: Day/Week, Site Day, Game Number, Series Site.

## 6. Bug Queue (Rolan)

| # | Issue | Fix |
|---|--------|-----|
| 1 | Series MRT right side mirrors left | Right = continuous streak only (`0-{L}` or `{W}-0`) |
| 2 | Series Site truncated | Full-season game#+site stats; series games g1–g4+ |
| 3 | Tampa Bay missing AL East | Normalize `TBR`/`TAM` → `TB` in board keys |
| 4 | Good column shows label only | Bind `game_number_record` in qual rows |
| 5 | Wrong empty matchup messages | Per-group strings + correct grouping logic |

## 7. Version Changelog

| Ver | Date | Notes |
|-----|------|-------|
| v1.0 | Early 2026 | Classic mlb2mins |
| v1.1 | May 2026 | Division / League / Matchup scaffolding |
| v1.2 | May 2026 | Qualifications + grading + sidecars |
| v1.3 | June 2026 | Nav rename, color schema, hover foe tech, MRT waterfall, bug fixes |

Restore pre-v1.3 files from `backups/mlb2mins-test/2026-06-02/`.
