# CFB Playoffs 2026 — SU / ATS / OU Team Card Mode

How we add the **SU · ATS · OU** selector and Q3 layout (mode + helmet | tendencies | G1/G2) to a team card on `/cfbplayoffs2026`.

Q3 G1/G2 header (Texas mockup): `docs/cfb-playoffs-2026/texas-q3-g1-g2-header.md`

Reference team: **Texas Longhorns**  
`resources/views/pages/sub-tables-cfb-2026/TEXAS.blade.php`

---

## What the UI does

| Piece | Behavior |
|--------|----------|
| **SU / ATS / OU tabs** | Switch labels + column highlight for that team only |
| **Mode labels** | Titles like `LONGHORNS ATS RESULTS…` change to SU / OU wording |
| **Column highlight** | Schedule columns `SU`, `LINE`/`ROLE`, or `OU` get brand tint |
| **Q3 block** | Left: mode tabs + helmet · Center: Q3 tendencies · Right: G1/G2 tabs in the outline pill |
| **Independence** | Changing Texas mode does **not** change Penn / Georgia / etc. |

Default mode is always **ATS**.

---

## Files involved

| File | Role |
|------|------|
| `resources/views/pages/sub-tables-cfb-2026/{TEAM}.blade.php` | Team card markup + team CSS |
| `resources/views/pages/cfbplayoffs2026.blade.php` | Shared mode-tab CSS + per-team column highlight colors |
| `public/js/modules/cfb-playoffs/page-mode.js` | Per-team mode logic + `sessionStorage` |

Script include (page):

```blade
<script src="{{ asset('js/modules/cfb-playoffs/page-mode.js') }}?v=5"></script>
```

Bump `?v=` when you change the JS.

---

## Step-by-step (add / fix one team)

Use a stable team key matching the include name, e.g. `TEXAS`, `PENN-ST`, `OHIO-STATE`.

### 1) Mark both card wrappers

Put **both** the schedule (outline) table **and** the Q3 (solid) table on the same team key:

```html
<div class="…-table" data-cfb-team-card="TEXAS" data-cfb-card-mode="ats">
  <!-- schedule / SITE-FOE table -->
</div>

<div class="…-solid-table-…" data-cfb-team-card="TEXAS" data-cfb-card-mode="ats">
  <!-- Q3 header + tendencies + results -->
</div>
```

**Required:** the SU/ATS/OU buttons must live **inside** a node that has `data-cfb-team-card`.  
If the selector is on Q3 but Q3 lacks the attribute, clicks do nothing.

### 2) Add schedule column hooks

```html
<th class="cfb-col-su">SU</th>
<th class="cfb-col-ats">LINE</th>
<th class="cfb-col-ats">ROLE</th>
<th class="cfb-col-ou">OU</th>
```

Mirror the same classes on the matching `<td>` cells (auth + locked cells if present).

Page CSS then highlights by mode:

```css
[data-cfb-card-mode="su"] .cfb-col-su { … }
[data-cfb-card-mode="ats"] .cfb-col-ats { … }
[data-cfb-card-mode="ou"] .cfb-col-ou { … }
```

Optional brand override:

```css
[data-cfb-team-card="TEXAS"][data-cfb-card-mode="ats"] .cfb-col-ats {
  background: rgba(197, 94, 24, 0.12);
  font-weight: 700;
}
```

### 3) Add mode labels (attributes on the opening tag)

Labels must be **HTML attributes**, not text inside the element.

✅ Correct:

```html
<h6 style="text-align:center;"
    data-cfb-mode-label
    data-label-su="LONGHORNS SU RESULTS vs ALL FOES SINCE 2022"
    data-label-ats="LONGHORNS ATS RESULTS vs ALL FOES SINCE 2022"
    data-label-ou="LONGHORNS OU RESULTS vs ALL FOES SINCE 2022">
  LONGHORNS ATS RESULTS vs ALL FOES SINCE 2022
</h6>
```

❌ Wrong (attributes become visible text):

```html
<h6 style="text-align:center;">
    data-cfb-mode-label
    data-label-su="…">LONGHORNS ATS RESULTS…
</h6>
```

Typical label spots:

- Series row: `ATS SERIES` → SU / ATS / OU SERIES  
- All-foes heading  
- Conference foes heading  
- Q3 solid header: `LONGHORNS Q3 • ATS RESULTS Games 7-9 • 2022`

### 4) Build the Q3 row (mode · tendencies · G1/G2)

Full Texas G1/G2 header spec: `docs/cfb-playoffs-2026/texas-q3-g1-g2-header.md`

Structure:

```
[ SU | ATS | OU ]     LONGHORNS Q3          [ G1 ] [ G2 ]
[   helmet.png  ]     TENDENCIES            img
                      line 1                img
                      line 2                img
                      line 3
```

G1/G2 live **inside** the right outline pill (they replaced “2025 RESULTS”). Image rows sit under that pill. Desktop uses `margin-top: 53px` so tendency lines + images align with the helmet.

Tendency lines (Texas example):

- `2-10 Favs -20 < off Away Gm`
- `2-10 Ø Win & allow'd 14 < pts`
- `0-10 oU Ø Su$ W vs 500- Foes`

### 5) Brand the active tab color

Team-local CSS (example Texas orange):

```css
.cfb-texas-q3-row .cfb-mode-tab.is-active {
  background: #C55E18;
  color: #fff;
}
```

Examples used elsewhere:

| Team | Accent |
|------|--------|
| Texas | `#C55E18` |
| Penn ST | `#00325B` |
| Georgia | `#CD1735` |
| Ohio State | `#CD1446` |

On light-blue tendency shells (e.g. Ole Miss), set inactive tab text to white so SU/OU stay readable.

### 6) Q3 header font size (13px)

Page rule in `cfbplayoffs2026.blade.php` sets:

```css
.border-…-solid-header… .fourteen-px { font-size: 13px !important; }
```

If a team’s Q3 title looks smaller than others, its **solid-header class** is missing from that selector list. Add it (see Tech / UNLV / Memphis / Georgia Tech fix).

### 7) Avoid horizontal scrollbars

On team card wrappers prefer:

```css
overflow-x: hidden;
```

Do not force `min-width: 320px` on the schedule table unless you intentionally want scroll.

---

## How JS works (do not make page-wide)

`page-mode.js`:

1. Finds `[data-cfb-mode-selector] [data-cfb-mode]` clicks  
2. Reads team from `closest('[data-cfb-team-card]')`  
3. Sets `data-cfb-card-mode` on **all** cards for that team  
4. Updates `[data-cfb-mode-label]` text from `data-label-{mode}`  
5. Stores `sessionStorage['cfbplayoffs2026_card_mode:' + TEAM]`

Event: `cfb:card-mode` with `{ team, mode }`.

---

## Checklist (per team)

- [ ] Outline + solid wrappers both have `data-cfb-team-card="{TEAM}"` and `data-cfb-card-mode="ats"`
- [ ] Mode selector is **inside** a card with that attribute
- [ ] `cfb-col-su` / `cfb-col-ats` / `cfb-col-ou` on headers + cells
- [ ] Mode labels use attributes on the opening tag (not inner text)
- [ ] Q3 layout: mode+helmet | tendencies | G1/G2 results
- [ ] Brand color on `.cfb-mode-tab.is-active`
- [ ] Team highlight CSS on page (optional but preferred)
- [ ] Solid-header class listed in page `.fourteen-px` 13px rule
- [ ] No unwanted `overflow-x: auto` scrollbar under the card
- [ ] Modes stay independent when switching another team

---

## Common bugs

| Symptom | Cause | Fix |
|---------|--------|-----|
| Can’t click SU/ATS/OU | Selector not inside `data-cfb-team-card` | Add attribute to Q3 solid wrapper |
| Mode syncs across teams | Old page-wide mode | Use per-card `page-mode.js` |
| Raw `data-label-su=…` visible | Attributes closed after `>` | Move attrs onto opening `<h6 …>` |
| Wrong tab color (Texas orange) | Default global active CSS | Team accent override |
| Q3 title too small | Missing from `.fourteen-px` list | Add solid-header class on page |
| Horizontal scrollbar under card | `overflow-x: auto` | Use `hidden` |

---

## Copy from Texas

When adding a new season team card:

1. Copy Q3 + mode pattern from `TEXAS.blade.php`  
2. Rename CSS prefixes (`cfb-texas-*` → `cfb-{slug}-*`)  
3. Swap nicknames, helmet path, tendency lines, G1/G2 toggle IDs  
4. Wire page brand highlight + `.fourteen-px` header class  
5. Smoke-test: click SU/ATS/OU on this team, then another team — modes must stay separate
