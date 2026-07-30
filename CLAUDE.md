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
- Multi-sport singularity engine (NBA / CBB / NFL / CFB) — Free / Member / Premium dove filters + P&L grading

## 2 Mins Complex

- **Public page:** `/2mins-complex`
- **API:** `GET /api/v1/twominutes-complex`
- **Data source:** `alltimes` where `sport=2minutes` + `category=2minutes` (same as `/twominutes_overall`)
- **Mock:** `docs/2mins_complex_preview.html`

## Stack conventions (this repo)

- Laravel API-style features under `/api/v1/` when adding new modules
- Axios for SPA admin/board actions (no full-page reload on save)
- Toast (SweetAlert2 toast) for success/error where the module already uses Swal
- Prefer Service + Repository + thin controller for new features

## Romper (related)

- Lobby: `/romper-lobby`
- Marquee photos admin: `/romper-lobby-marquee-photos` (Settings → Marquee Photos)
- Marquee risk/return modal on `/romper-marquee`
