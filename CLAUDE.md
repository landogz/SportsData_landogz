# CLAUDE.md — sportsdata-odds

Project memory for Claude / Cursor sessions. Keep this short; deep specs live in `docs/`.

## MLB 2026 Matrix

- **Master product spec:** `docs/mlb2026-matrix-v2.0.md`
- **Sandbox board:** `/mlb2mins-test`
- **Admin:** `/mlb2026/admin` · API `/api/v1/mlb2026-admin/*`
- **Queued job — Pokieman (inverse $Moves):** `docs/mlb2026-pokieman-inverse.md`

### Pokieman (do not reinvent)

Pokieman is **not** a new Main/Matchup/Quals board.

Pathway live: `/mlb2026` → **$Moves** → RH **2nd Half Reverse**.
- White Doves ↔ Black (opposite actions)
- Matrix Bad → Pokieman Good (play them)
- Matrix Good → Pokieman Bad (fade them)
- Shared admin auto-reverse ledger still queued — see `docs/mlb2026-pokieman-inverse.md`
- UI mock: `docs/pokieman_page_mock.html`

## 4D Sports Analyzer

- **Master spec:** `docs/4D_Sports_Analyzer_Master_Spec.md`
- **Page View Spec:** `docs/4D_Page_View_Spec.md`
- Multi-sport singularity engine (NBA / CBB / NFL / CFB) — Free / Member / Premium dove filters + P&L grading
- **Matrix chrome board:** `/2mins-matrix` (Main / Matchup / SMoves · recycled `/mlb2026` header)
- **SMoves:** MLB $Moves chrome · sections **Good / Bad / Ugly / Misc** (PCT buckets; Misc = lean / you decide; MRT Streaks disabled)
- Public teaser: `/2mins-complex` (default sport CFB) · Admin ingest: `/twominutes-4d`
- Sample: `docs/samples/2Mins_Week1_CFB2026.txt`
- Admin import accepts **TXT / CSV / XLSX** (`phpoffice/phpspreadsheet`)
- **Open TODO (Ian):** `docs/todo-twominutes4d-team-name-matching.md` — ~10% of CFB rows never grade because Marc's team shorthand doesn't match the feed

### Juan / Marc role split (Matrix chrome)

- **Juan** = napkin/roadmap → headers, layout, UX structure on `/2mins-matrix` (not a complaint — structure stays)
- **Marc** = wagering language source of truth (ATS · OU · SU · line · role · singularity terms)
- Prefer Marc’s betting terms over generic UI English; if labels feel wrong to bettors, ask Marc — do not invent synonyms
- Type segment colors: **white inactive** · **sport 2 Mins accent** (`--tmm-accent`) for active
- Do not mass-rename columns (`MRT`, `The Good`, etc.) until Marc sends a preferred glossary; DB codes stay `ATS` / `OUATS` / `SU`

### Matchup lens (Marc) — Edge · Rhythm · Collision

MLB shells/tech stay; each team **owns their own stats**. Pairing is for collision, not a wall of equal-weight numbers.

| Lens | Question |
|------|----------|
| **Edge / Equality** | Who has the edge, or is it even? |
| **Rhythm** | Is the stat *in rhythm* (efficacy)? |
| **Collision** | How does my rhythm hit the foe’s position? |

A card should answer in ~3s: edge/even → key rhythm live? → where do they collide?

- **Master project brief:** `docs/CFB_NFL_2026_Master.md`
- Pages: `/nfltouchdown2026` · `/cfbplayoffs2026`
- Related year docs: `docs/nfltouchdown2025.md` · `docs/cfbplayoffs2025.md`

## Stack conventions (this repo)

- Laravel API-style features under `/api/v1/` when adding new modules
- Axios for SPA admin/board actions (no full-page reload on save)
- Toast (SweetAlert2 toast) for success/error where the module already uses Swal
- Prefer Service + Repository + thin controller for new features

## Scheduled commands (Kernel.php) — read before adding or changing one

- **Incident record:** `docs/incident-2026-09-21-binlog-growth.md` — the odds pipeline rewrote the whole season's 4D rows every 5 min; 150 MB/h of binlog, 700 s runs, pipeline disabled in prod. Second occurrence (first: 2024).
- A timer-driven command must **bound its scope** to rows that can still change (`--days`, `--week`); the Kernel passes the window.
- **Write only what changed.** Do not stamp `updated_at` / `graded_at` before deciding to write — set real attributes and let `isDirty()` decide. `updated_at => now()` in an `upsert()` update list forces a write for every row, every run - use `App\Support\UpsertTouch::updateList()` (conditional timestamp) or `::differs()` for plain updates.
- No query inside a per-row loop; prefetch and match in PHP. No `whereDate()` on hot paths (kills index use) — `whereBetween` with day bounds.
- Every scheduled command prints counts (`graded / unchanged / skipped`) so a repeat run visibly does no writes.
- When adding a command to the `odds-pipeline` closure, re-read and re-verify the comment on it (run time, write pattern) — it went stale once already.

## Deploy — never `php artisan config:cache` in production

- **Do not tell anyone to run `php artisan config:cache` (or `route:cache`) on production.** Parts of the app call `env()` outside `config/`; once config is cached those return nothing. It broke `/picks` (500s) and the WeatherAPI key. Decision + detail: `docs/server-rebuild-ubuntu-2026.md` ("Config is not cached").
- A `.env` edit takes effect on the next request. If it doesn't, use `php artisan config:clear`.
- Do not add `config:cache` to deploy notes, messages for Eric, or PR text. New settings go in `config/*.php` via `env()` there, and are read with `config()`.

## NBA 4 Core

- **Automation brief:** `docs/nba-4core-automation.md` — port of the WNBA 4 Core services; Marc's qualifier rule is already live in `Wnba4CoreQualificationHelper`
- Board: `/nba4core` (today) · `/nba4corey` (yesterday), hand-fed from `nba4s`
- Open questions for Marc are listed in the brief; do not guess the game-number window or the sample range

## Romper (related)

- Lobby: `/romper-lobby`
- Marquee photos admin: `/romper-lobby-marquee-photos` (Settings → Marquee Photos)
- Marquee risk/return modal on `/romper-marquee`
- **Pillar days (11 / 22 · 30 vs 31 months):** `docs/2mins/marquee-pillar-11-22-study.md` · NFL 2 Mins shares in `docs/2mins/samples/`

## Romper Marquee → VIP (selling)

- **Plan:** `docs/romper-marquee-vip-plan.md` — phases, scope boundary, open decisions
- Sale box is **config-driven** (`config/romper_marquee.php` → `purchase_special`); Marc wants it edited in code, not bridged to an API
- Payout inputs already logged in `romper_marquee_indications` (capper · is_win · is_loss · actual)
- **Blocker before any payout:** `capper` is free text, 37 spellings for ~15 people — needs ids first
- The Marquee button goes to register, **not** a checkout, until payments exist

## Picks Tokens (Green / Yellow / Blue)

- **Reconciled spec:** `docs/picks/tokens-rules.md` — Marc's five files in `docs/picks/tokens-source/`
- **Two colour vocabularies share every word.** Green = Win when grading, Green = redeemable token in a wallet. Kept in separate classes on purpose — do not merge them into one enum
- Green `tokens_purchased` · Yellow `tokens_bonus` · Blue `tokens_makeup` — **1 token = $1**
- Spend order **green → yellow → blue**; blue is picks-only (store: category 3 / PKG)
- Built & wired: `TokenColour`, `TokenSpendPlanner`, `TokenLedgerService`, `token_ledger_entries`, `TokenPurchaseService`
- **Buy** packs on `/token` by card (Authorize.Net) or PayPal — charge first, credit only after capture. Never grant without payment
- **Spend** on `/picks` via Checkout Tokens; members may cap each colour (slider + box). A cart with no Green is **pre-paid**, which changes capper payout
- PayPal buys tokens only — it cannot hold a PAW authorization for days. Tokens then buy any pick
- **Before this takes real money:** `docs/go-live-payments.md`
- Capper payout is capped by **real money** (card + green), not by the nominal outcome — example 7 is the case that proves it
- **Open for Marc:** example 8 pays a losing-PAW capper, example 3 doesn't. Code follows example 3
- Phase 2 needs `ecapper_id` stamped on the order at checkout — never the name

## Membership Activity (login · permissions · levels · member page)

- **Master (share w/ Tim):** `docs/membership-activity-master.html` · live `https://sportsdata.com/docs/membership-activity-master.html` · pointer `docs/membership-activity-master.md`
- **Access map (who sees what):** `docs/member-access-map.html` — gate matrix per surface, enforce on/off. Read before gating a new page.
- **Play path:** `https://devexperts.sportsdataodds.com/login` → `/member` (User privilege)
- **Phase 1 engineering:** `docs/member-access-ecosystem.md` · build plan `docs/member-access-ecosystem.html`
- **Admin:** `/member` · `/users` (grant/revoke) · `/member-promo-codes` · API `/api/v1/member-center/*`
- **Enforce:** `MEMBER_ACCESS_ENFORCE` (default `false` = legacy login≈access until Coach flips)
- Tim’s app / VIP / Sanctum bearer = Phase 2 (handshake in the master HTML)

## Starshiip · Job Jar

- **Master OS:** `docs/starshiip-job-jar.md`
- **Admin:** `/starshiip-job-jar` · API `/api/v1/job-jar/*`
- **Coach** = Marc · **Magic** = builder · **Claude** = define tickets + encourage (never yell) + Magic briefs
- Lanes: **Daily (MJR)** · **Active** · **Wish List** · priority **1–5** · definition · goals · dates · input vs **$Money**
- Marc manages 2 Mins MLB daily items through **2026-09-30**; weekly 2 Mins feed is the operating example
- Prefer Marc terms (**ATS · OU · SU**); Us help Them (visitors / pilots)
- AI chat: Anthropic (`ANTHROPIC_API_KEY`); Cursor Agents = Phase 2
