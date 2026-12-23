# CBB 2026 — interpreted schedule (bare bones)

Marc-ready schedule for **Logs Lite / local 4D** — not a `/twominutes-4d` Rot/TC import.

Marc adds DonBest Rots in Logs Lite. These files do **not** invent Rot numbers.

## Test import first (11/3 only)

| File | What’s in it |
|------|----------------|
| [`CBB_2026Claude_schedule_1103.txt`](CBB_2026Claude_schedule_1103.txt) | Bare bones (no Line/scores) — **31 rows** |
| [`CBB_2026Claude_schedule_1103_scores_lines.txt`](CBB_2026Claude_schedule_1103_scores_lines.txt) | **+ Line · OULine · TScore · FScore** (ESPN; ~24/31 have lines) |

```text
Team	Foe	Date	Site	Line	OULine	TScore	FScore	TConf	FConf	RVNG
```

```bash
python3 build_1103_with_scores_lines.py
```

Still **no Rot**. Test one of these in Logs Lite / local 4D before the full window.

## Full window (11/3 → 12/11)

**[`CBB_2026Claude_schedule_1103_1211.txt`](CBB_2026Claude_schedule_1103_1211.txt)** — ~2054 rows

- Built from ESPN D1 scoreboard + [`CB_Teams.txt`](../../../resources/cbb-schedule-builder/CB_Teams.txt) edit list
- Non-Z subjects only; Z foes when opponent is not on the edit list
- Site `H#` / `A#` counted from season start (11/1); neutrals `N`
- `RVNG` = `Z0`

Rebuild full window, then re-slice 11/3:

```bash
python3 build_espn_interpreted_schedule.py
```

## Output shape (same as CFB Claude schedule)

```text
Team	Foe	Date	Site	TConf	FConf	RVNG
```

## Early dump convert (Nov 1–2 samples only)

```bash
python3 convert_to_interpreted.py CB-NEW_3.txt ../../../resources/cbb-schedule-builder/CB_Teams.txt CBB_2026Claude_schedule.txt
```

Dump files (`CB-NEW_*.txt`) are Marc’s schedule-export shape (Line/Site/scores) — convert offline; do not upload dumps to `/twominutes-4d` (that panel wants Rot/TC 2 Mins files).
