# Homepage V2 / Romper Lobby — Progress Log (for Claude)

**Coach** = Marc · **Magic** = builder · Share this when Claude needs context.

Updated: **2026-10-05**

---

## Two “Command Centers” (don’t confuse)

| Name | What it is |
|------|------------|
| **SD Command Center** (Claude artifact) | Marc’s **ops board** for the week — Mjr priorities, Moving, Up next, Blocked. Paste below. |
| **Lobby Command Center** (product) | **Today’s Lobby** UI — homepage-v2 mirror + `/romper-lobby`. Footnote: `SPORTSDATA ODDS · COMMAND CENTER`. |

Marc’s “Command center?” message points at the **ops board**. The lobby is the visitor-facing command surface that the **Romper Lobby & Growth** lane is polishing.

---

## SD Command Center — Week of Oct 5 – Oct 9

**Snapshot (pasted from Claude artifact 2026-10-05)**

Counts: **3** Mjr priorities · **7** Moving · **10** Up next · **2** Blocked · **0** Overdue

### SportsData Platform — 10 open

| Task | Status | Owner | Notes |
|------|--------|-------|-------|
| ★ CFB / NFL pages: button up what's left | Moving | Mjr | due Oct 7 — Mjr lists leftovers; Claude → closeout list |
| Token app API access (David’s API) | Blocked | Mjr | David holds API — ask again vs Rolan rebuild |
| CBB team pages live on ODDS | Moving | Jocel | Confirm how many of 25 teams done |
| Auto email template | Moving | Rolan | ULTRA important — share draft for sign-off |
| Season-aware system 2026–27 | Moving | Jocel | URL season fetch done; finish reusable engine |
| Homepage intro | Up next | Mjr | due Oct 9 — write Friday once Lobby, 2 Mins, CFB/NFL set |
| AWS consolidation 8→3 | Up next | Eric | Plan documented; pick first server to retire |
| Don Best security notice | Up next | Eric | Forwarded Sep 26; confirm + act |
| NBA Fastbreak team pages (30) | Up next | Aris | Confirm progress; set due before tip-off |
| Picks / VIP: what VIP includes | Up next | Mjr | Scope this week; build next; payments need Token API |

### 4Core / 4D Engine — 3 open

| Task | Status | Owner | Notes |
|------|--------|-------|-------|
| CBB 4Core model for basketball season | Moving | Mjr | Top Claude priority — lock qualifying rules |
| 4D database naming glossary | Up next | Juan | One sheet: field names → meanings |
| Connect Claude to the 4D app | Up next | Eric | Start read access to 4D DB on AWS |

### Inmate Exchange / Corrlinks — 1 open

| Task | Status | Owner | Notes |
|------|--------|-------|-------|
| Corrlinks automation: act on code review | Blocked | Aris | Waiting Rolan + Mjr alignment on review doc |

### Romper Lobby & Growth — 5 open

| Task | Status | Owner | Notes |
|------|--------|-------|-------|
| ★ Lobby / marquee polish | Moving | Mjr | due Oct 8 — Mjr settling text this week |
| ★ 2 Mins construct: build the slider | Up next | Rolan | due Oct 9 — midweek w/ Lobby text; Rolan + Claude |
| GA4 analytics story for advertiser rate card | Moving | Diana | Weekly snapshot: sessions, time on page, top MLB/WNBA |
| Logo and YouTube channel art | Up next | Hassan | Fiverr — send brief |
| Hire YouTube video presenter | Up next | Mjr | PH shortlist of 2 |

---

## Shipped on Lobby (Magic — this week)

### Options weather vanes — default + auto-fit (2026-10-06)

- Shared `_game_tabs`: **Weather** is default Options tab (signed-in)
- Vane **auto-fits** Options box when Weather is active (`gt-on-weather`)
- Auto-load weather on init; calmer empty/error fill states
- Verify first on `/nfltouchdown2026` · **Dallas Cowboys · NFC East** (same partial powers CFB 2026 too)

### Weather vane TLC (2026-10-06)

- Options Weather matches **/romper-lobby** glass card
- Banner gradient from **romper_lobby daypart hue wheel** by condition (rain→midnight, sun→midday, storm→dusk, …)
- Shorter-arc HSL sweep `--gt-wx-h0…h3`; lobby row + Rain/Wind · place · forecast detail
- File: `resources/views/pages/_game_tabs.blade.php`

### Daytime sky blues (2026-10-07)

- Partly Cloudy / Clear / Sunny no longer map to **evening magenta**
- Day sky uses cyan→azure sweep (~212→198) + `.gt-wx.is-day` brighter lightness stops
- Night wording (`night` / `tonight`) still uses evening wheel
- File: `resources/views/pages/_game_tabs.blade.php`

### Weather glass align (2026-10-07)

- Glass card = temp · condition · Rain/Wind · place only (same for dome + outdoor)
- **Expand** + forecast detail sit outside the glass; **expand-slot** always reserved (30px) so dome + outdoor banners share the same bottom height
- Banner centers the stack; icon vertically centered on the card
- File: `resources/views/pages/_game_tabs.blade.php`

### Options compact Weather + flush bottom (2026-10-07)

- **1A:** Weather default = compact (temp · condition); click **Weather** tab again to expand/collapse Rain/Wind · place · forecast detail (no Expand button)
- Weather API: **once per team after page reload** (in-memory cache); board poll restore reuses cache — no refetch
- **2C:** Outline card is a flex column — schedule natural height, Options `flex: 1` fills leftover; board `align-items: stretch` so outline bottoms flush with tendencies
- **Score Buzz:** same Expand/Collapse — compact = scopes + summary; expand shows foe chips + game list
- All Options tabs fill the **same** Options box height (active panel `flex: 1` + overflow scroll)
- Files: `_game_tabs.blade.php`, `resources/css/app.css`, `public/css/app.css`, `public/css/nfltouchdown2.css`
- Verify: `/nfltouchdown2026` Dallas + outdoor team with detail; CFB same `_game_tabs`

### Weather white sleeves + warm backlight (2026-10-08)

- Compact = one **white sleeve** (icon · temp · condition)
- Expand = **2 sleeves** same row — left Rain/Wind/place/detail · right LAST MTG / Live (hidden until expand; full-width left if no `$mtg`)
- Banner: **warm amber** default (incl. dome); **cool blue** only for rain / storm / snow
- `gtPlaceMatchup` clones strip into right sleeve slot (cache-safe)
- Mobile ≤480px stacks sleeves; File: `_game_tabs.blade.php`

### Weather survive odds refresh + hero meta (2026-10-09)

- **Default tab:** Live Odds (Weather not underlined)
- **Weather first view (Marc mock):** compact hero only — icon · temp/condition · city · `1:00 pm est` · `Dallas -6 | 48`. Re-click Weather → expand (details | LAST MTG)
- **Marc locked (dimes):** City + Time on the caramel hero — keep the laugh; line|OU stays as the third meta row
- **Board poll:** NFL/CFB `applyCards` snapshots painted `.gt-wx` before swap and restores HTML + expand + rematchup + meta — odds refresh no longer kills the vane
- **Hero meta:** `data-gt-wx-kickoff` / team / line / total on `.gt-wrap` + `gtApplyWxMeta` (live wrap after swap); `TeamLiveOdds` `kickoffLabel` · `team_short` · `total`
- Mobile ≤480px stacks meta under condition; empty odds fields omitted; meta column does not flex-shrink away on desktop
- Files: `_game_tabs.blade.php`, `TeamLiveOdds.php`, `nfltouchdown2026.blade.php`, `cfbplayoffs2026.blade.php`
- Verify: `/nfltouchdown2026` Dallas — Live Odds → Weather = City · Time · line|OU; re-click expands; poll keeps weather; CFB same

### Game Odds — Live | Yday rotate packs (2026-10-05)

- **Live Odds → Game Odds**; bigger panel; Live Picks compact
- **Live | Yday** tabs; packs **NFL 1 · NBA 2 · NHL 2**; rotate **12s**
- Live: line only (no money/trash from sign)
- Yday: graded ATS → **💵** / trash / push
- Files: `RomperLiveOddsService.php`, `game-odds-card.blade.php`, `game-odds-carousel.js`, `config/romper_lobby.php`
- **Tempo (2026-10-06):** pack rotate **20s** per view (`live_odds_rotate_ms => 20000`)

### Inmate Exchange (same day)

- Double blank between blocks → **single** blank (all leagues)

### Earlier same arc

- Game Odds enlarge + type; romper-marquee remap + dark theme

---

## Next on Lobby (queued with Coach)

### Updates section — ring with live ops

After Game Odds settles, coordinate **Updates** to ring with:

1. Win / loss updates  
2. Page updates  
3. New entries  

Maps under **★ Lobby / marquee polish** (Moving · Mjr · due Oct 8).

---

## Magic — play to Coach

1. Confirm Game Odds Live|Yday on homepage (hard refresh).
2. Treat **SD Command Center** as the weekly ops board; Lobby polish stays under **Romper Lobby & Growth**.
3. When ready: lock Updates “ring” sources → Active under Lobby / marquee polish.
