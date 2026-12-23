#!/usr/bin/env python3
"""Convert Marc CBB dump (NBA-NEW / CB-NEW_* layout) → CFB Claude bare-bones schedule.

Input cols (no header): Team, Foe, Date, Line, Site, ... TConf@9, FConf@10
Output: Team\\tFoe\\tDate\\tSite\\tTConf\\tFConf\\tRVNG

Usage:
  python3 convert_to_interpreted.py [dump.txt] [teams.txt] [out.txt]
Defaults: CB-NEW_3.txt, CBB_2026Claude_schedule.txt (same folder), CB_Teams.txt (resources/cbb-schedule-builder).
"""
from __future__ import annotations

import re
import sys
from datetime import datetime
from pathlib import Path

HERE = Path(__file__).resolve().parent
DEFAULT_DUMP = HERE / "CB-NEW_3.txt"
DEFAULT_TEAMS = HERE.parents[2] / "resources" / "cbb-schedule-builder" / "CB_Teams.txt"
DEFAULT_OUT = HERE / "CBB_2026Claude_schedule.txt"

HEADER = "Team\tFoe\tDate\tSite\tTConf\tFConf\tRVNG"


def is_z(name: str) -> bool:
    return name.lstrip().upper().startswith("Z")


def load_teams(path: Path) -> dict[str, str]:
    """Team -> Conf (uppercase keys). Blank conf allowed."""
    out: dict[str, str] = {}
    if not path.exists():
        return out
    for i, line in enumerate(path.read_text(encoding="utf-8", errors="replace").splitlines()):
        line = line.strip()
        if not line:
            continue
        parts = line.split("\t")
        if len(parts) < 1:
            continue
        name = parts[0].strip().upper()
        if i == 0 and name == "TEAM":
            continue
        conf = parts[1].strip().upper() if len(parts) > 1 else ""
        if conf in ("???", "CONFERENCE"):
            conf = ""
        if name and not is_z(name):
            out[name] = conf
    return out


def normalize_name(name: str) -> str:
    # Keep leading Z for foes; collapse weird spacing; upper for Marc board style.
    name = re.sub(r"\s+", " ", name.strip())
    if not name:
        return name
    if name[0] in ("z", "Z") and len(name) > 1 and not name[1].isspace():
        return "Z" + name[1:].upper()
    return name.upper()


def normalize_date(raw: str) -> str:
    raw = raw.strip()
    for fmt in ("%m/%d/%Y", "%m/%d/%y", "%Y-%m-%d"):
        try:
            return datetime.strptime(raw, fmt).strftime("%m/%d/%y")
        except ValueError:
            continue
    # last resort: pad single-digit month/day if already short year
    m = re.match(r"^(\d{1,2})/(\d{1,2})/(\d{2,4})$", raw)
    if m:
        mm, dd, yy = int(m.group(1)), int(m.group(2)), m.group(3)
        if len(yy) == 4:
            yy = yy[2:]
        return f"{mm:02d}/{dd:02d}/{yy}"
    return raw


def resolve_conf(raw: str, team: str, teams: dict[str, str]) -> str:
    conf = (raw or "").strip().upper()
    if conf in ("", "???", "ZZZ"):
        if is_z(team):
            return ""
        return teams.get(normalize_name(team), "")
    return conf


def convert(dump_path: Path, teams_path: Path) -> list[str]:
    teams = load_teams(teams_path)
    rows_out: list[str] = []
    kept = skipped_z = skipped_not_edit = 0

    text = dump_path.read_text(encoding="utf-8", errors="replace").replace("\r\n", "\n").replace("\r", "\n")
    for line in text.split("\n"):
        if not line.strip():
            continue
        cols = line.split("\t")
        if len(cols) < 5:
            continue
        team = normalize_name(cols[0])
        foe = normalize_name(cols[1])
        if not team or not foe:
            continue
        if is_z(team):
            skipped_z += 1
            continue
        if teams and team not in teams:
            skipped_not_edit += 1
            continue

        date = normalize_date(cols[2])
        site = cols[4].strip() or ""
        tconf_raw = cols[9].strip() if len(cols) > 9 else ""
        fconf_raw = cols[10].strip() if len(cols) > 10 else ""
        tconf = resolve_conf(tconf_raw, team, teams)
        fconf = resolve_conf(fconf_raw, foe, teams)
        rows_out.append("\t".join([team, foe, date, site, tconf, fconf, "Z0"]))
        kept += 1

    print(
        f"kept={kept} skipped_z_subject={skipped_z} "
        f"skipped_not_in_teams={skipped_not_edit} teams_loaded={len(teams)}",
        file=sys.stderr,
    )
    return rows_out


def main() -> int:
    dump = Path(sys.argv[1]) if len(sys.argv) > 1 else DEFAULT_DUMP
    teams = Path(sys.argv[2]) if len(sys.argv) > 2 else DEFAULT_TEAMS
    out = Path(sys.argv[3]) if len(sys.argv) > 3 else DEFAULT_OUT

    if not dump.exists():
        print(f"missing dump: {dump}", file=sys.stderr)
        return 1

    body = convert(dump, teams)
    # self-check: no Z subjects
    bad = [r for r in body if is_z(r.split("\t", 1)[0])]
    assert not bad, f"Z subjects leaked: {bad[:3]}"

    out.write_text(HEADER + "\n" + "\n".join(body) + ("\n" if body else ""), encoding="utf-8")
    print(f"wrote {len(body)} rows → {out}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
