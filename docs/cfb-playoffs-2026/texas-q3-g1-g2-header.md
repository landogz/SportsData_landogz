# CFB Playoffs 2026 — Texas Q3 G1/G2 Header Layout

How we rebuilt the **Texas Longhorns** Q3 block on `/cfbplayoffs2026`, then copied the same pattern to every team card.

Reference team: **Texas Longhorns**  
File: `resources/views/pages/sub-tables-cfb-2026/TEXAS.blade.php`  
Related: `docs/cfb-playoffs-2026/su-ats-ou-team-card-mode.md` (SU / ATS / OU mode)

Shipped in commit `d6ee8a03`.

---

## What changed (vs old layout)

**Old right column**

```
┌─────────────────┐
│ 2025            │
│ RESULTS         │
└─────────────────┘
   [G1]   [G2]      ← tabs sat under the title, inside each column
   img     img
   img     img
   img     img
```

**New (mockup)**

```
┌──────────────┐   ┌────────────────────┐   ┌──────────┐
│ SU  ATS  OU  │   │ LONGHORNS Q3       │   │ G1   G2  │
└──────────────┘   │ TENDENCIES         │   └──────────┘
     helmet        └────────────────────┘      img
                   2-10 Favs -20 < off…        img
                   2-10 Ø Win & allow'd…       img
                   0-10 oU Ø Su$ W vs…
```

G1/G2 **replace** “2025 RESULTS”. They live **inside** the right outlined pill. Image rows sit under that pill. Only the active G column shows.

---

## Texas Q3 row (3 boxes)

| Column | Class | Contents |
|--------|--------|----------|
| Left | `cfb-texas-q3-mode-col` | SU / ATS / OU pill, then helmet |
| Center | `cfb-texas-tendencies-col` | `LONGHORNS Q3<br>TENDENCIES` pill, then 3 tendency lines |
| Right | `cfb-texas-results-col` | G1 / G2 tabs in the pill, then 3 result images |

Orange header above the row still reads:

- `LONGHORNS Q3 • ATS RESULTS Games 7-9 • 2022`
- `HOME: 2-3 • AWAY: 1-3 • FAVS: 3-6 • DOGS: 0-0`

Brand accent: **`#C55E18`** (burnt orange). Active G1/G2 and ATS tab use this color.

---

## HTML — Texas results column (copy this)

G1/G2 tabs go in the **header box**. Columns hold **images only**. G2 starts hidden.

```html
<div class="cfb-texas-results-col">
    <div class="outline-tendencies cfb-texas-g-header-box"
         style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 5px;">
        <div class="tendecies-score-data-flex texas-g1-header cfb-texas-g-tab is-active"
             role="button" tabindex="0" aria-pressed="true"
             onclick="toggleColumnsTexas('g1')">
            <h6>G1</h6>
        </div>
        <div class="tendecies-score-data-flex texas-g2-header cfb-texas-g-tab"
             role="button" tabindex="0" aria-pressed="false"
             onclick="toggleColumnsTexas('g2')">
            <h6>G2</h6>
        </div>
    </div>

    <div class="cfb-texas-g-tabs">
        <div id="texas-g1-column">
            <div id="texas-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
            <div id="texas-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
            <div id="texas-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
        </div>

        <div id="texas-g2-column" class="is-hidden">
            <div id="texas-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
            <div id="texas-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; display: none;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
            <div id="texas-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
            </div>
        </div>
    </div>
</div>
```

Do **not** put G1/G2 headers inside `#texas-g1-column` / `#texas-g2-column`.

Guest lock copy uses **G1 / G2**, not “2025 results”.

---

## HTML — Texas tendencies (no spacer)

Do **not** use the old empty spacer row (`margin-bottom: 30px`). Desktop uses CSS `margin-top: 53px` instead.

Title must wrap so it does not clip the pill border:

```html
<div class="outline-tendencies">
    <h6>LONGHORNS Q3<br>TENDENCIES</h6>
</div>

<div id="texas-tendencies-g1-data">
    <div class="tendecies-score-data-flex" style="justify-content: center;">
        <h6 style="height:20px;">2-10 Favs -20 &lt; off Away Gm</h6>
    </div>
    <div class="tendecies-score-data-flex" style="justify-content: center;">
        <h6 style="height:20px;">2-10 Ø Win &amp; allow'd 14 &lt; pts</h6>
    </div>
    <div class="tendecies-score-data-flex" style="justify-content: center;">
        <h6 style="height:20px;">0-10 oU Ø Su$ W vs 500- Foes</h6>
    </div>
</div>
```

`#texas-tendencies-g2-data` starts `display: none` (empty lines until G2 copy exists).

---

## CSS — Texas (required pieces)

### 1) Title does not overlap the pill

```css
.cfb-texas-tendencies-col > .outline-tendencies {
    padding: 0.2rem 1rem !important;
    overflow: hidden;
}
.cfb-texas-tendencies-col > .outline-tendencies h6 {
    color: #C55E18 !important;
    font-weight: 700 !important;
    font-size: 9px !important;
    white-space: normal;
    letter-spacing: 0;
    line-height: 1.15;
    padding: 0 2px;
    max-width: 100%;
}
```

On mobile, drop title to `8px` if needed.

### 2) G1/G2 sit inside the right pill

```css
.cfb-texas-g-header-box {
    gap: 8px !important;
    padding: 4px 8px !important;
}
.cfb-texas-g-header-box .cfb-texas-g-tab {
    flex: 0 0 auto;
    width: 36px;
    max-width: 40px;
    min-width: 34px;
    height: 32px;
    min-height: 32px;
    margin: 0 !important;
}
```

Active tab: background `#C55E18`, white text. Inactive: light grey.

### 3) Desktop: center lines with the helmet

```css
@media (min-width: 768px) {
    #texas-tendencies-g1-data,
    #texas-tendencies-g2-data {
        margin-top: 53px;
    }
    .cfb-texas-results-col .cfb-texas-g-tabs {
        margin-top: 53px;
    }
}
@media (max-width: 767px) {
    #texas-tendencies-g1-data,
    #texas-tendencies-g2-data { margin-top: 0; }
    .cfb-texas-results-col .cfb-texas-g-tabs { margin-top: 2px; }
}
```

### 4) Image columns stack; hide inactive G

```css
.cfb-texas-g-tabs {
    display: flex !important;
    flex-direction: column;
    align-items: center;
    width: 100%;
    margin-top: 2px;
}
.cfb-texas-g-tabs > div.is-hidden {
    display: none !important;
}
```

---

## JS — `toggleColumnsTexas`

Tabs moved out of the columns, so select them **globally**:

```js
const g1Tab = document.querySelector('.texas-g1-header');
const g2Tab = document.querySelector('.texas-g2-header');
```

Do **not** use `#texas-g1-column .texas-g1-header` — that selector finds nothing after the move.

On G1: show `#texas-g1-column`, hide `#texas-g2-column` (`is-hidden`), show G1 images + `#texas-tendencies-g1-data`.  
On G2: reverse.  
Default: `toggleColumnsTexas('g1')` on `DOMContentLoaded`.

---

## Copy Texas onto another team

Work **one file at a time**. Do not invent IDs.

1. Open `TEXAS.blade.php` and `{TEAM}.blade.php`.
2. Replace `2025 RESULTS` header with G1/G2 inside `cfb-{prefix}-g-header-box`.
3. Strip G1/G2 headers out of the g-columns; add `is-hidden` on g2-column.
4. Delete tendency spacer rows.
5. Add title padding + that team’s brand color (from `.cfb-{prefix}-g-tab.is-active`).
6. Add desktop `margin-top: 53px` on that team’s tendency IDs + g-tabs.
7. Switch g-tabs to column + `.is-hidden`.
8. Update toggle JS: global `.{slug}-g1-header` / `.{slug}-g2-header` + column `is-hidden`.
9. Guest lock text → `G1 / G2`.

Prefix examples:

| Team | Prefix | Toggle | Brand |
|------|--------|--------|-------|
| Texas | `cfb-texas` | `toggleColumnsTexas` | `#C55E18` |
| Penn ST | `cfb-penn-st` | `toggleColumnsPennSt` | `#00325B` |
| Ohio State | `cfb-ohio-state` | `toggleColumnsOhioState` | `#CD1446` |
| Georgia | `cfb-georgia` | `toggleColumnsGeorgia` | `#CD1735` |

All 30 cards under `resources/views/pages/sub-tables-cfb-2026/` already use this layout.

---

## Checklist (Texas / any team)

- [ ] No `2025 RESULTS` in the Q3 right pill
- [ ] G1/G2 live in `*-g-header-box` (not inside g-columns)
- [ ] G2 column has `is-hidden` by default
- [ ] Tendency title wraps (`Q3<br>TENDENCIES`) + extra horizontal padding
- [ ] No spacer row pushing lines down
- [ ] Desktop `margin-top: 53px` on tendencies **and** image rows
- [ ] Mobile: no extra 53px offset
- [ ] Toggle finds `.slug-g1-header` globally
- [ ] Click G2 swaps tendencies + images and paints the G2 tab
- [ ] Guest sees `G1 / G2`, not “2025 results”

---

## Common bugs

| Symptom | Cause | Fix |
|---------|--------|-----|
| Title `L` / `S` sits on the pill border | `white-space: nowrap` + tiny padding | Wrap title; `padding: 0.2rem 1rem` |
| Tendency lines sit too high vs helmet | Spacer removed, no desktop offset | `margin-top: 53px` from `768px` up |
| G1/G2 click does nothing | Tabs queried under the old column | `querySelector('.texas-g1-header')` |
| Both G1 and G2 images show | g-tabs still `flex-direction: row` | Column layout + `is-hidden` |
| 53px gap on phones | Desktop rule not scoped | Only `@media (min-width: 768px)` |
