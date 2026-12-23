#!/usr/bin/env python3
"""11/3 test file: interpreted schedule + scores + lines (no Rot).

Header:
Team  Foe  Date  Site  Line  OULine  TScore  FScore  TConf  FConf  RVNG

Uses ESPN scoreboard + per-event summary pickcenter for spread/OU.
"""
from __future__ import annotations

import importlib.util
import json
import sys
import time
import urllib.request
from datetime import date
from pathlib import Path

HERE = Path(__file__).resolve().parent
OUT = HERE / "CBB_2026Claude_schedule_1103_scores_lines.txt"
DAY = date(2026, 11, 3)

# reuse mapping from main builder
spec = importlib.util.spec_from_file_location(
    "espn_sched", HERE / "build_espn_interpreted_schedule.py"
)
mod = importlib.util.module_from_spec(spec)
assert spec.loader is not None
spec.loader.exec_module(mod)


def get_json(url: str) -> dict:
    req = urllib.request.Request(url, headers={"User-Agent": "sportsdata-odds-cbb/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return json.loads(resp.read().decode("utf-8"))


def fetch_odds(event_id: str) -> tuple[float | None, float | None]:
    """Return (home_spread, ou) from pickcenter. home_spread negative if home favored."""
    url = (
        "https://site.api.espn.com/apis/site/v2/sports/basketball/"
        f"mens-college-basketball/summary?event={event_id}"
    )
    try:
        data = get_json(url)
    except Exception as e:
        print(f"  odds fail {event_id}: {e}", file=sys.stderr)
        return None, None

    picks = data.get("pickcenter") or []
    if not picks:
        odds = data.get("odds") or []
        if odds and isinstance(odds[0], dict):
            # fallback shape varies
            spread = odds[0].get("spread")
            ou = odds[0].get("overUnder")
            try:
                return (float(spread) if spread is not None else None), (
                    float(ou) if ou is not None else None
                )
            except (TypeError, ValueError):
                return None, None
        return None, None

    p0 = picks[0]
    spread = p0.get("spread")
    ou = p0.get("overUnder")
    # ESPN spread is typically home-team line (negative = home favorite)
    try:
        home_spread = float(spread) if spread is not None else None
    except (TypeError, ValueError):
        home_spread = None
    try:
        ou_v = float(ou) if ou is not None else None
    except (TypeError, ValueError):
        ou_v = None
    return home_spread, ou_v


def main() -> int:
    teams = mod.load_teams(HERE.parents[2] / "resources" / "cbb-schedule-builder" / "CB_Teams.txt")
    lookup = mod.build_lookup(teams)

    sb = get_json(
        "https://site.api.espn.com/apis/site/v2/sports/basketball/"
        "mens-college-basketball/scoreboard?dates=20261103&groups=50&limit=400"
    )
    events = sb.get("events") or []
    print(f"events={len(events)}", file=sys.stderr)

    site_h: dict[str, int] = {}
    site_a: dict[str, int] = {}
    # site counts: only this day for test file (H1/A1 style for single-day test)
    rows: list[str] = []
    odds_ok = 0
    scores_ok = 0

    for ev in events:
        eid = str(ev.get("id") or "")
        comps = ((ev.get("competitions") or [None])[0]) or {}
        clist = comps.get("competitors") or []
        if len(clist) < 2:
            continue
        neutral = bool(comps.get("neutralSite"))
        home = next((c for c in clist if c.get("homeAway") == "home"), clist[0])
        away = next((c for c in clist if c.get("homeAway") == "away"), clist[1])

        h_raw = mod.espn_location(home)
        a_raw = mod.espn_location(away)
        h_name, h_edit = mod.map_team(h_raw, lookup)
        a_name, a_edit = mod.map_team(a_raw, lookup)

        h_score = home.get("score")
        a_score = away.get("score")
        try:
            h_sc = int(float(h_score)) if h_score not in (None, "") else 0
            a_sc = int(float(a_score)) if a_score not in (None, "") else 0
        except (TypeError, ValueError):
            h_sc, a_sc = 0, 0
        if h_sc or a_sc:
            scores_ok += 1

        home_spread, ou = fetch_odds(eid)
        time.sleep(0.12)
        if home_spread is not None:
            odds_ok += 1

        if neutral:
            h_site = a_site = "N"
        else:
            if h_edit:
                site_h[h_name] = site_h.get(h_name, 0) + 1
                h_site = f"H{site_h[h_name]}"
            else:
                h_site = "H1"
            if a_edit:
                site_a[a_name] = site_a.get(a_name, 0) + 1
                a_site = f"A{site_a[a_name]}"
            else:
                a_site = "A1"

        dstr = DAY.strftime("%m/%d/%y")
        ou_s = "" if ou is None else (str(int(ou)) if float(ou).is_integer() else str(ou))

        def line_for(is_home: bool) -> str:
            if home_spread is None:
                return ""
            # home gets home_spread; away gets opposite
            val = home_spread if is_home else -home_spread
            if float(val).is_integer():
                return str(int(val))
            return str(val)

        def emit(team: str, foe: str, site: str, t_sc: int, f_sc: int, is_home: bool) -> None:
            tconf = teams.get(team, "")
            fconf = "" if foe.startswith("Z") else teams.get(foe, "")
            rows.append(
                "\t".join(
                    [
                        team,
                        foe,
                        dstr,
                        site,
                        line_for(is_home),
                        ou_s,
                        str(t_sc),
                        str(f_sc),
                        tconf,
                        fconf,
                        "Z0",
                    ]
                )
            )

        if h_edit:
            emit(h_name, a_name, "N" if neutral else h_site, h_sc, a_sc, True)
        if a_edit:
            emit(a_name, h_name, "N" if neutral else a_site, a_sc, h_sc, False)

    hdr = "Team\tFoe\tDate\tSite\tLine\tOULine\tTScore\tFScore\tTConf\tFConf\tRVNG"
    OUT.write_text(hdr + "\n" + "\n".join(rows) + "\n", encoding="utf-8")
    print(
        f"wrote {len(rows)} rows → {OUT}\n"
        f"games_with_scores={scores_ok} games_with_odds={odds_ok}",
        file=sys.stderr,
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
