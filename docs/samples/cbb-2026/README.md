# CBB 2026 — interpreted schedule (bare bones)

Marc-ready schedule for **Logs Lite (4DC)**. Not a `/twominutes-4d` Rot/TC import.

Marc adds DonBest Rots himself later. This file does **not** invent Rot numbers.

## Use this file

Open / upload **[`CBB_2026Claude_schedule.txt`](CBB_2026Claude_schedule.txt)** in Logs Lite.

Do **not** upload [`CB-NEW_3.txt`](CB-NEW_3.txt) (or the Claude schedule) to `/twominutes-4d` — that page requires a `Rot` column and will show `Missing column: Rot`.

## Output shape (same as CFB)

```text
Team	Foe	Date	Site	TConf	FConf	RVNG
```

- Non-Z teams only as **subjects**.
- Z teams only as **foes**.
- `RVNG` defaults to `Z0`.

## Inputs

| File | Role |
|------|------|
| [`CB-NEW_3.txt`](CB-NEW_3.txt) | Marc CBB dump (source) |
| [`CB_Teams.txt`](CB_Teams.txt) | Canonical non-Z edit list + conf |

## Re-convert

```bash
python3 convert_to_interpreted.py CB-NEW_3.txt CB_Teams.txt CBB_2026Claude_schedule.txt
```

Stdlib only. No Rot columns.
