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

## 3a. What the 4D window already gives us

Each `[NBA_Games]` query result carries a header panel above the grid. Read off
three of Marc's screenshots:

| Team | Num. of Games | SU record | ATS record | OUATS record | **ATS W/L %** |
|---|---|---|---|---|---|
| Detroit | 20 | 12-7-0 | 11-6-2 | 11O 8U 0T | 64.7 |
| San Antonio | 24 | 17-6-0 | 15-8-0 | 12O 13U 0T | 65.2 |
| New York | 20 | 16-3-0 | 14-6-0 | 12O 9U 0T | **73.6** |

**`ATS W/L %` is the qualifier readout.** New York's 73.6 clears Marc's 72.3;
Detroit and San Antonio do not. That is the elimination step he describes,
performed by eye today — run the four queries, read the percentage, keep the
teams that clear.

### The grid is the raw-games table

The columns under that header are:

```
Team | Foe | Date | Site | Line | OULine | Team(score) | Foe(score) | SU | ATS | OUATS
```

That is, one row per team per game, with the line, the total, both scores and
all three graded results. It maps almost exactly onto `wnba_raw_games`, and it
is the richest thing in this whole picture: **it is not a report, it is the
source data.** `Site` carries `H1…H11` / `A1…A11`, so it encodes both the site
and the game number the `GameNum between 1 and 20` filter uses.

This matters because it changes what we should ask Marc for.

## 4. Where the records come from — the one real blocker

The admin screen at `/nba4` (`AdminController@nba4`) is where `Home 12-1`,
`Away 7-2` and the rest are typed today. Automating it means computing those
records, and **we cannot, because we hold no NBA history.**

What we actually have:

| Source | NBA content |
|---|---|
| `upcoming_events` | **none** — only league 1 (NFL) and 2 (CFB) |
| `odds` | 66 rows, 2026-10-16 → 2026-12-25 — a rolling feed window, not an archive |
| `scores` | 24 NBA games joined to odds |
| `nba4s` | today's and yesterday's board only |

Marc's sample lives in his 4D `[NBA_Games]` file — 90,776 records — not in our
MySQL. A record like `Home 12-1` over `Date between 8/1/24 and 10/20/26` needs
two seasons of games with lines and results, and none of that is here.

### How WNBA solved it

`wnba_raw_games` holds 2,169 rows, accumulated **one date at a time** from the
odds feed: `WnbaRawGameController::syncFromOdds` takes a single `date` and calls
`WnbaInmateExchangeSyncService::syncForDate()`. The history was built up day by
day as the season ran. Nothing back-fills it.

### So there are two paths, and they are a product decision, not a technical one

**(a) Accumulate going forward.** Add `nba_raw_games` mirroring
`wnba_raw_games`, sync it nightly from `odds` + `scores`, and compute the Cores
from it. Everything else in this brief then applies unchanged.
*Cost:* the board shows nothing meaningful until enough of the season has
accrued, and Marc's "Since 2024" window is never reachable retroactively.

**(b) Import Marc's 4D output.** He exports the qualifier set — team, core,
record, line, foe, play-on — and a command ingests it, exactly as
`import:marc-schedule` does for NFL and CFB. The repo already has that pattern.
*Cost:* the board is only as fresh as his last export, and the elimination step
stays in 4D rather than in code.

**(c) Both.** Import for history, accumulate for the live season — which is what
`ImportMarcSchedule` plus the odds pipeline already does on the football side.

**(d) Import the 4D grid once, then accumulate.** Marc exports `[NBA_Games]`
itself — the Team/Foe/Date/Site/Line/OULine/scores/SU/ATS/OUATS grid — for
2024 onward. We load it into `nba_raw_games` and compute the four Cores, the
elimination and the Play On side in our own code. From then on the nightly odds
sync keeps it current, exactly as WNBA does.

Recommendation: **(d)**, and it is clearly better than (b).

Importing his *qualifier output* leaves the elimination step inside 4D, so the
board can only ever be as fresh as his last manual export, and we could never
recompute a different window — Q2, or a different sample — without asking him
again. Importing his *raw grid* gives us the same data his queries run against,
so every one of the four Cores, the inverse, the 4-series tier and any future
window is computable here. Marc's own instruction was that the elimination
happens "before final display"; (d) is the only option that puts it in code.

It is also a smaller ask of him: one export of a table he already has, rather
than an ongoing feed of derived results.## 5. Build plan

1. **`nba_raw_games`** — migration mirroring `wnba_raw_games`, plus the fields
   the 4D grid carries that WNBA's does not: `game_num`, `line` and `ou_line`
   as decimals, and `su` / `ats` / `ou_ats` as graded letters. Unique on
   (team, season, game_date). The 4D column order is the import contract:
   `Team | Foe | Date | Site | Line | OULine | TeamScore | FoeScore | SU | ATS | OUATS`.
   `Site` gives both the home/away flag (`H`/`A` prefix) and the game number.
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

## 6. What the `/nba4` admin screen settled

Its header editor reads **`Q1 • Since 2024` / `Games 1 thru 20`**, which answers
three of the questions this brief previously left open:

1. **The window is the banner.** `Q1 = games 1 thru 20` — so NBA quarters are
   game-number ranges of roughly 20, matching the `GameNum between 1 and 20` in
   the 4D queries. The `Q5 · Playoffs Round 4` on the public board is a stale
   header left over from last season's playoffs, not a different scheme.
2. **The sample is "Since 2024"**, matching the queries' `8/1/24` start. The
   `Since 2000` on the public board is likewise stale.
3. **"Series" is the qualifier tier, not a playoff round.** Every qualifying row
   on the admin screen carries `Series 5`, and each one passes the min-5 test:
   New York `Home 12-1`, Philadelphia `Away 7-2`, Detroit `Home 6-2`. That maps
   to `Wnba4CoreQualificationHelper`'s `'5series'` / `'4series'` return values,
   and to the controller's `$series5Teams` / `$series4Teams` grouping. So NBA
   **does** use the 4-series tier.

The admin screen is also the output contract: the command must fill `Active`,
`Line`, `Foe`, `Home`, `Favs`, `Away`, `Dogs`, `Play On`, `Series` and leave
`Status` to a human, since Ghost and the result icons are editorial.

### Answered since — Marc, 20 Oct

**What an MRT is.** *"Most Recent Trend. We start from the most recent entry
(in the 4D at the bottom) and count up — hoping to find a bunch of W's in a
string or a bunch of L's."*

So an MRT is the current run: take the latest game and walk backwards while
the result holds. A streak with a direction, not a record. The machinery
exists already — `SlateMetrics::longestStreak()` and the streak counting in
`compute:revenge-flags` walk a game log the same way for football.

**The quarters advance themselves, and he wants that automated.** *"YES —
exactly. Just like the Qx panel you and Ian built... it would be nifty if you
can move these from Q1 to Q2 when each team reaches 21 games. This is tedious
for a human because it's staggered over 5-7 days and the board has the Q1-Q2
designations intermixed."* The model he points at is `/nfl-quarterly-stats`.

**NBA quarters are 20 / 20 / 20 / 22.** Eighty-two does not quarter evenly, so
the last twenty-two are lumped into Q4 rather than split: by the closing ten
days three quarters of the league is resting. Now in `SeasonQuarters`, and
corroborated by his own stored window, `Q4 ATS RESULTS GAMES 61-82`.

### Still open

1. **What is an MRT?** Marc pairs this with *"how to count MRTs (2 Mins)"* and
   calls it *"the upfront data"*. The definition is not in this codebase.
2. **Which quarter does the board show, and when does it advance?** Q1 is games
   1-20; nothing currently moves the banner to Q2 at game 21.
3. **Does `Day` matter?** The admin has a `Day` column the public board does not
   render.
## 7. Acceptance

- `/nba4core` and `/nba4corey` render from computed data, no hand entry.
- `nba4core:build` run twice in a row reports `changed 0` and moves no
  `updated_at`.
- A team qualifying on Home, Away, Favs or Dogs appears with its record and a
  Play On side; the inverse appears as a fade.
- Divisions are correct after rows are inserted or deleted.
- The qualifier rule is identical to WNBA's, verified against the same inputs.
