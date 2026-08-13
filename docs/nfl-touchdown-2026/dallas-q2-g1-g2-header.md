# NFL Touchdown 2026 — Dallas Cowboys Q2 G1/G2 Header

How we ported the **Texas Longhorns Q3** mockup onto **Dallas Cowboys • NFC East** on `/nfltouchdown2026`.

CFB reference: `docs/cfb-playoffs-2026/texas-q3-g1-g2-header.md`  
Dallas file: `resources/views/pages/sub-tables-2026_dynamic/dallas-cowboys.blade.php`

NFL uses **Q2** (Games 5-8), not Q3.

---

## What the card does

```
┌──────────────┐   ┌────────────────────┐   ┌──────────┐
│ SU  ATS  OU  │   │ COWBOYS Q2         │   │ G1 G2 G3 │
└──────────────┘   │ TENDENCIES         │   └──────────┘
     helmet        └────────────────────┘      img
                   10-2 +500 vs Foe…           img
                   10-2 Aw ØDvison Gm          img
                   F Ø Dog: 18-7…              img
```

| Piece | Behavior |
|--------|----------|
| **SU / ATS / OU** | Per-card mode (Dallas only; other NFL teams unchanged) |
| **Default** | ATS |
| **G1 / G2 / G3** | Live in the right outline pill (replaced **2025 RESULTS**). NFL uses 3 G tabs; CFB uses 2. |
| **Images** | One G column at a time under the pill |
| **Desktop** | `margin-top: 53px` so lines + images center with the helmet |
| **Brand** | Cowboys navy `#003594` |

---

## Files

| File | Role |
|------|------|
| `resources/views/pages/sub-tables-2026_dynamic/dallas-cowboys.blade.php` | Card markup + Dallas CSS + `toggleColumnsDallas` |
| `resources/views/pages/nfltouchdown2026.blade.php` | Shared `.nfl-mode-tab` CSS + Dallas column tint |
| `public/js/modules/nfl-touchdown/page-mode.js` | Per-team mode + `sessionStorage` |

Script on the page:

```blade
<script src="{{ asset('js/modules/nfl-touchdown/page-mode.js') }}?v=1"></script>
```

Bump `?v=` when the JS changes.

---

## Card hooks

Both wrappers use the same team key:

```html
<div class="blue-table" data-nfl-team-card="DALLAS-COWBOYS" data-nfl-card-mode="ats">
<div class="blue-solid-table" data-nfl-team-card="DALLAS-COWBOYS" data-nfl-card-mode="ats">
```

Schedule columns:

```html
<th class="nfl-col-su">SU</th>
<th class="nfl-col-ats">LINE</th>
<th class="nfl-col-ats">ROLE</th>
<th class="nfl-col-ou">OU</th>
```

Mode labels (attributes on the opening tag):

- `COWBOYS Q2 • ATS RESULTS GAMES 5-8 • 2022`
- `ATS SERIES` → SU / ATS / OU SERIES
- `COWBOYS ATS RESULTS VS ALL FOES SINCE 2021`

---

## G1/G2 header (copy pattern)

Tabs belong in `nfl-dallas-g-header-box`. Columns hold images only. G2 starts `is-hidden`.

```html
<div class="outline-tendencies nfl-dallas-g-header-box">
  <div class="dallas-g1-header nfl-dallas-g-tab is-active" onclick="toggleColumnsDallas('g1')"><h6>G1</h6></div>
  <div class="dallas-g2-header nfl-dallas-g-tab" onclick="toggleColumnsDallas('g2')"><h6>G2</h6></div>
  <div class="dallas-g3-header nfl-dallas-g-tab" onclick="toggleColumnsDallas('g3')"><h6>G3</h6></div>
</div>
```

JS selects `.dallas-g1-header` **globally** (tabs are not inside the columns).

Dallas keeps **4** tendency lines and **4** image rows (NFL Q2 had 4 rows; Texas CFB had 3).

---

## Copy onto the next NFL team

1. Copy Dallas Q2 + mode pattern.
2. Rename `nfl-dallas-*`, IDs, `toggleColumnsDallas`, `data-nfl-team-card`.
3. Swap nickname, helmet, brand hex, tendency lines.
4. Add that team’s column tint on `nfltouchdown2026.blade.php`.
5. Smoke-test: Dallas mode must stay independent from the new team.

---

## Checklist

- [ ] Outline + solid wrappers both have `data-nfl-team-card`
- [ ] Mode selector lives inside a card with that attribute
- [ ] `nfl-col-su` / `nfl-col-ats` / `nfl-col-ou` on headers + cells
- [ ] Labels use `data-nfl-mode-label` + `data-label-su|ats|ou` on the opening tag
- [ ] Q2 row: mode+helmet \| tendencies \| G1/G2/G3
- [ ] No `2025 RESULTS` in the right pill
- [ ] Guest lock copy says `G1 / G2 / G3`
- [ ] Desktop `margin-top: 53px`; mobile `0`
- [ ] Title wraps so it does not clip the pill
- [ ] Guest lock copy says `G1 / G2 / G3`
