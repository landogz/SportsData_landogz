# MLB 2026 — Pokieman (Inverse Money Moves)

**Status:** View pathway built (2026-07-29) · shared admin auto-reverse ledger still queued  
**Discussed:** 2026-07-29 (Marc / Rolan job jar)  
**Parent:** `$Moves` on `/mlb2026` (= `/mlb2mins-test`)  
**Mock:** `docs/pokieman_page_mock.html`

---

## Pathway (shipped)

On **$Moves** tab → RH button **2nd Half Reverse** → Pokieman inverse view (same data, opposite actions).

| Matrix / $Moves | Pokieman (2nd Half Reverse) |
|-----------------|----------------------------|
| White Doves (Good) | Pokieman Bad — fade them (play foe) |
| Black Doves (Bad) | Pokieman Good — play them |
| Pure / Dirty White Balls | Still shown (duals unchanged) |

Button toggles **Back to $Moves**. Text labels can change; function is the flip.

---

## One-liner

**Pokieman = 100% inverse of Money Moves.** Same scoreboard shape, reversed entries. One grading admin feeds both pages (ledger auto-reverse still next).

---

## Product rule

| Matrix / $Moves | Pokieman |
|-----------------|----------|
| White Doves (Good) | Black (inverse) |
| White Doves (Bad) / Black side | White (inverse) |
| Win graded | Loss on Pokieman ledger |
| Loss graded | Win on Pokieman ledger |

- Reuse the **existing $Moves scoreboard / grading boxes** layout.
- Entries **reverse and populate Pokieman in real time**.
- **No double data entry.** Ever.
- When Matrix is cold → Pokieman is hot (and vice versa) — both W-L panels tell the full story side by side.

---

## Admin / pipeline (locked intent)

```
One grading admin panel
        │
        ├─► Matrix / $Moves  (as today)
        │
        └─► Pokieman         (auto-posted inverse of the same entry)
```

- Save / grade once on Matrix → inverse posts to Pokieman automatically.
- Shared pipeline; reverse-mirror logic lives in the same admin path (not a second manual grid).
- Display overrides / issue-log Display Y|N behavior should stay consistent unless Marc says otherwise.

---

## Scope lock (avoid another 10-day tab war)

**In scope**
- New Pokieman view/page that **mirrors `$Moves` only**
- Section color/label flip (White ↔ Black)
- W-L / ledger flip from the same grade events
- Wire into existing `/mlb2026/admin` (or current $Moves grading) so one write updates both

**Out of scope (unless Marc reopens)**
- New Main Board / Matchup / Quals architecture
- New tab systems or `<-- -->` navigation experiments
- Separate daily data-entry workflow for Pokieman

---

## Estimate (revised 2026-07-29 · Marc)

Marc: the **entire first Matrix post was a 1-day shot** — not multi-day stacked slices. Same bar here. Machine: **M4** (faster local iteration).

| Target | Estimate |
|--------|----------|
| **Pokieman v1 (mirror UI + shared admin auto-reverse)** | **~1 day shot** (same order of magnitude as first Matrix post) |
| Internal slices (not separate calendar days) | UI flip + admin wire in the same day |
| Post-ship polish | Short tweak cycles only — **no new tab/`<-- -->` architecture** |

Do **not** quote 3–5 days. Do **not** treat the two ~2–4h slices as sequential multi-day work.

---

## Implementation notes (for build session)

Likely touch points (confirm when building):

| Area | Files / routes |
|------|----------------|
| `$Moves` UI | `resources/views/pages/mlb2mins-test.blade.php`, `public/js/modules/mlb2mins-test-board.js` |
| Qual / dove sections | `MlbQualificationRules`, `Mlb2minsTestDataService` |
| Admin grid / overrides | `/mlb2026/admin`, `Mlb2026AdminGridService`, `Mlb2026MoneyMovesOverrideService` |
| API | `/api/v1/mlb2026-admin/*` |

Suggested approach:
1. Clone `$Moves` render path → `pokieman` mode/page.
2. Map section buckets to inverse buckets (White Good ↔ Black, etc.).
3. On grade save, write Matrix row + mirrored Pokieman ledger row (W↔L) in one transaction/service call.
4. Keep one nav entry (e.g. `$Moves` | `Pokieman`) — no new board shell.

---

## Job jar (exact)

> Pokieman page = 100% inverse of Money Moves. Single shared admin. Entries auto-reverse to populate Pokieman. Same grading pipeline, mirrored output. Rolan's playground.
