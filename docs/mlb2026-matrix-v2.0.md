# MLB 2026 Matrix — Master Product Spec v2.0

Sandbox route: `/mlb2mins-test`  
Production board (Phase 2): `/mlb2026`

## Implemented (v2.0 pass)

### CH-1 — Global header (locked)
- Single black `matrix-global-header` on all pages
- Left: Y'Day text link + current date (+ Today Live badge)
- Center: SportsData Odds shield logo
- Right: Wins · Loss YTD panel (sole public W-L display)
- Page tabs (Main Board / Matchup / Qualifications) + Division/Column Grid toggle flanking header
- Oval Today/Y'Day pills removed

### CH-2 — Scoreboard consolidation (locked)
- Per-page grading P&L panels removed from Qualifications
- Admin W-L drawer (collapsible) for Daily / Weekly / YTD / P&L — link to `/mlb2026/admin` for full grid
- Grading engine state preserved in JS (`qualState`) for admin workflows
- **`/mlb2026/admin` Win-Loss Panel + Admin Grid** — header Daily/Weekly/YTD/P&L; manual grid (Date, Team, Section, Tab, Core W-L, MRT W-L); Save/Delete; issue log with Display Y/N; import qualifiers; API `/api/v1/mlb2026-admin/*`

### Main Board
- Core values only (no Core ↔ MRT toggle)
- Conviction row colors: green=congruence, orange=single, red=conflict, grey=neutral
- Series MRT pipe column (Core | MRT) from presenter / `mrt_dual_display`
- Default division collapse: **AL East only** open
- Division row hover: team + foe W-L combined tooltip
- Column Grid hover: own category W-L (default) or **Div peer hover** toggle for team vs foe layout
- Active rows (green/orange/red): click row or tooltip nav → Matchup / Qualifications with focus scroll
- **CH-3** Division standings hover on division header bars (season W-L, PCT, GB)

### Matchup
- Page-level Core Values / MRT Streaks tabs
- Game Number column fixed (was incorrectly using Series MRT in core mode)
- Series MRT pipe row shown only in MRT/Streaks mode
- MRT sidecar: independent left/right triangles + **Both** / **Close** sync (CH-4 partial)

### Qualifications tab
- **Restored** classic dove table layout (user preference):
  - Pure Doves → White Doves (Good) → White Doves (Bad) → Dirty White Balls
- Columns: Team · Line · Day Week · Site Day · **Foe** · Good/Bad · Series MRT · Series Site · Play (Game Number removed — same data as Good/Bad center)
- **Grading Metrics** panel with **Today** / **Y'Day** tabs (Daily · Weekly · YTD · P&L click-to-grade)
- Matchup-style event cards remain on **Matchup** page only
- Core / MRT sub-nav; header admin drawer retained (CH-2)
- Hard exclusion: ML ≤ -225 auto-disqualified (engine)

## Queued (not in this pass)

| ID | Item |
|----|------|
| CH-3 | ~~Division standings hover~~ — implemented on Division View header bars |
| CH-4 | Full sidecar polish (animation, black streak boxes) |
| CH-5 | $Moves polish — **partial**: indented pill headers, section hovers, foe W-L tooltip, plateau `!` badge |
| CH-6 | **Pokieman / 2nd Half Reverse** — pathway live on `$Moves` RH button; shared admin auto-reverse ledger still open — `docs/mlb2026-pokieman-inverse.md` |

## Open knobs (pending Mjr + Rolan)

- **Zero-foe conviction**: color threshold when foe conviction = 0
- **MRT stop rule**: stop at first vs highest qualifying streak (current: highest)
- **Pokieman nav placement**: `$Moves` sibling tab vs separate route (lock before build)

## Key files

| File | Role |
|------|------|
| `resources/views/pages/mlb2mins-test.blade.php` | Matrix SPA shell + CSS |
| `public/js/modules/mlb2mins-test-board.js` | Three-page client logic |
| `app/Services/Mlb2minsTest/Mlb2minsTestDataService.php` | Payload: games, qualifications, P&L |
| `app/Services/MlbQualificationEngine.php` | Core/MRT qualify + line sync |
| `app/Services/Mlb2026/Mlb2026MainBoardPresenter.php` | Main board API rows |

## EC2 refresh

```bash
cd /var/www/html/sportsdata-odds
git pull origin main
php artisan config:clear
php artisan mlb:qualify
```

Verify lines: `mlb_qualifiers.moneyline` populated for today's date.
