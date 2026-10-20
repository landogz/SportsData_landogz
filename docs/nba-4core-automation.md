# NBA 4 Core — automation brief

Build prompt for replacing the hand-fed `/nba4core` board with a computed one.
Marc's rules are quoted verbatim; everything else is what the codebase already
holds. Read this before writing code.

---

## 1. The short version

**Port the WNBA 4 Core services to NBA.** Marc's qualifier rule is already
implemented and in production for WNBA — do not re-derive it.

```php
// app/Services/Wnba4Core/Wnba4CoreQualificationHelper.php
public function qualifies(int $w, int $l): string
{
    if ($w + $l === 0)                               return 'none';
    if ($w >= 5 && $l * 2.5 < $w)                    return '5series';   // qualifier
    if ($l >= 5 && $w * 2.5 < $l)                    return '5series';   // the inverse (fade)
    if (($w === 4 && $l <= 1) || ($l === 4 && $w <= 1)) return '4series';
    return 'none';
}
```

That matches Marc exactly: *"min 5-0 or > and the inverse (( any win loss within
the metric below )) % of > 2.5 to 1 or 72.3% or more"*. The ratio test
`$l * 2.5 < $w` puts the boundary between 71.4% (5-2, fails) and 72.7% (8-3,
passes) — which is the 72.3% he quotes.

---

## 2. Marc's rules, verbatim

> we are going to learn a couple of things here …
> how to count MRTs ( 2 Mins )
> how to identify 4 Core qualifiers ( **requires an elimination step of the
> process before final display** )

> these are the 4 Queries to derive the data. we can confirm **each team will
> carry 2 roles ( site & line )** — either category that produces a qualifier is
> valid (( sometimes the 2 accompany each other — sometimes the line is a carry
> over from both sites ))

> **qualify** — min 5-0 or > and the inverse (( any win loss within the metric
> below )) % of > 2.5 to 1 or 72.3% or more. **same rules as MLB CORE matrix**

> the NBA 4core works a lot — actually pretty much exactly like we were going to
> do the MLB MRT's. MLB has the Core ( YTD ) and the MRT … **MRT is the upfront
> data**

### The four queries

From Marc's 4D `[NBA_Games]` screens. All four share:

| Field | Condition |
|---|---|
| `Date` | is between `8/1/24` and `10/20/26` |
| `GameNum` | is between `1` and `20` |
| `Team` | is `san@` (the team, wildcard) |

and then one of:

| Core | Condition |
|---|---|
| **Home** | `Site is h@` |
| **Away** | `Site is a@` |
| **Dogs** | `Line is greater than or equal to 0` |
| **Favs** | `Line is strictly lower than 0` |

Notes that follow from the queries, not from guesswork:

- `h@` / `a@` are prefix wildcards: the Site codes are `H1…H11`, `A1…A11`.
- A **pick 'em (line = 0) counts as a Dog**, since Dogs is `>= 0`.
- Site and line are independent. A team qualifying on *either* is a qualifier,
  so each team is tested four times and may qualify more than once.

---

## 3. What exists today

### The board
`/nba4core` → `NBAmins@nba4core`, reading `nba4s` where `game = 'today'`.
`/nba4corey` is the same for `game = 'yesterday'`.

### `nba4s` is hand-fed, and carries more than teams
- `team_id = 0` is a **header row**: its `line` column holds the banner text
  (`Q5 • Since 2000<br>Playoffs Round 4`, `<br>` included) and `home` holds the
  Y'Day date.
- `team_id = -1` is a **totals row**: `line` / `home` / `favs` / `away` / `dogs`
  hold aggregate records.
- Real rows carry `line`, `foe`, `home`, `favs`, `away`, `dogs`, `foe_play`
  (the Play On side), `status`, `series`, `Active`.

### Known defects to fix while porting, not to reproduce
1. **Divisions are positional.** The controller assigns them by row order —
   `if ($index % 5 == 0) $divisionIndex++` — against a fixed list. Insert or
   delete a row and teams silently land in the wrong division. The two pseudo-
   team rows are inside the same ordering. Divisions must come from the team
   record.
2. **The banner is free text** and nothing advances it. `Q5`, `Since 2000` and
   `Playoffs Round 4` are typed by hand and can contradict the `series` column
   on the rows beneath.
3. **`SeasonQuarters` has no NBA entry** and `ranges()` falls back to CFB, which
   would silently give basketball football's game ranges. Add NBA explicitly or
   keep NBA out of that service.

### Status vocabulary (keep as-is)
`Win` → `money.png`, `Loss` → `trash.png`, `Push`, `Rain`, `Rain1`, and
`Ghost` → `ghost.png`. Per `docs/2mins-admin-plan.html`: *"`status = 'Ghost'`
swaps the logo for ghost.png and suppresses the nickname. The row stays on the
board."* Ghost is a display state, not a result, and does not hide a row.

### Marc's notation
A trailing apostrophe is a half point: `+5'` is +5½. Handled already by
`GenerateScoreBuzz::parseLine()`.

---

## 4. The gap

**There is no NBA game table.** `wnba_raw_games` holds 2,169 rows and is the
model; the NBA equivalent does not exist. `nba4s` stores only today's and
yesterday's board, so there is no history to compute a Core from.

```
wnba_raw_games: team, season, game_date, month, opponent, score,
                ats, ats_result, ou, is_home, is_favorite
```

That shape already carries both of Marc's roles: `is_home` is the Site test and
`is_favorite` is the Line test. An `nba_raw_games` of the same shape, plus a
`game_num` column for the `GameNum between 1 and 20` window, is the first build
item.

---

## 5. Build plan

1. **`nba_raw_games`** — migration mirroring `wnba_raw_games`, plus `game_num`.
   Unique on (team, season, game_date).
2. **Ingest** — populate it. Source to confirm: the existing `nba:fetch-games`
   command (already on the Kernel every minute) or the odds feed, as
   `WnbaRawGameController::syncFromOdds` does for WNBA.
3. **`App\Services\Nba4Core\*`** — port the six WNBA services. Reuse
   `Wnba4CoreQualificationHelper`'s rule unchanged; extract it to a shared class
   if both leagues will call it.
4. **The elimination step** — Marc is explicit that it happens *before* display.
   Compute all four Cores per team, keep only qualifiers, and persist the
   result. Non-qualifying teams still render as empty rows.
5. **Command** `nba4core:build`, following the rules in CLAUDE.md:
   - bound by `--days` / season; the Kernel passes the window
   - compare before writing; use `App\Support\UpsertTouch`
   - no query inside a per-row loop
   - print `new / changed / unchanged` so a repeat run visibly writes nothing
   - prove it: two consecutive runs must move no `updated_at`
6. **Divisions from the team record**, not row position.
7. **Keep the board's markup.** This is a data change; `/nba4core` should render
   the same.

---

## 6. Open questions for Marc — do not guess these

1. **Which window?** The four queries use `GameNum 1–20`, which is the first
   fifth of an 82-game season, but the board banner says `Q5 · Playoffs Round 4`.
   Does the window advance per quarter (1–20, 21–41, 42–61, 62–82, then
   postseason), and does the board show the current one?
2. **Which date range?** The queries say `8/1/24 – 10/20/26`, about two seasons.
   The banner says `Since 2000`. Which is the sample the records are drawn from?
3. **Does NBA use the `4series` tier?** The WNBA code qualifies 4-0 and 4-1 as a
   weaker `4series`. Marc's message mentions only the min-5 rule.
4. **Series vs Round.** Rows carry `series = 'Series 5'` while the banner says
   `Playoffs Round 4`. Two numbering schemes on one screen — which is which?
5. **What is the MRT count?** Marc pairs this work with *"how to count MRTs
   (2 Mins)"* and says *"MRT is the upfront data"*. The MRT definition is not in
   this codebase and is needed before that half can be built.

---

## 7. Acceptance

- `/nba4core` and `/nba4corey` render from computed data, no hand entry.
- `nba4core:build` run twice in a row reports `changed 0` and moves no
  `updated_at`.
- A team qualifying on Home, Away, Favs or Dogs appears with its record and a
  Play On side; the inverse appears as a fade.
- Divisions are correct after rows are inserted or deleted.
- The qualifier rule is identical to WNBA's, verified against the same inputs.
