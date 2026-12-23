#!/usr/bin/env python3
"""Build Marc interpreted CBB schedule from ESPN D1 scoreboard.

Output: Team/Foe/Date/Site/TConf/FConf/RVNG
- Non-Z edit teams (CB_Teams.txt) only as subjects
- Non-edit foes get Z prefix
- Site H#/A# counted from season start; N for neutral
- Emit only WINDOW_START..WINDOW_END
"""
from __future__ import annotations

import json
import re
import sys
import time
import urllib.request
from collections import defaultdict
from datetime import date, timedelta
from pathlib import Path

HERE = Path(__file__).resolve().parent
TEAMS_PATH = HERE.parents[2] / "resources" / "cbb-schedule-builder" / "CB_Teams.txt"
OUT_PATH = HERE / "CBB_2026Claude_schedule_1103_1211.txt"

SEASON_START = date(2026, 11, 1)
WINDOW_START = date(2026, 11, 3)
WINDOW_END = date(2026, 12, 11)

ALIASES = {
    "BYU": "BYU", "BRIGHAM YOUNG": "BYU",
    "UCONN": "CONNECTICUT", "CONNECTICUT": "CONNECTICUT",
    "USC": "USC", "SOUTHERN CALIFORNIA": "USC", "SOUTHERN CAL": "USC",
    "UNLV": "UNLV", "NEVADA LAS VEGAS": "UNLV",
    "SAINT JOHNS": "ST JOHNS", "ST JOHNS": "ST JOHNS",
    "BOSTON COLLEGE": "BOSTON COLLEGE",
    "CENTRAL FLORIDA": "C FLORIDA", "UCF": "C FLORIDA",
    "CENTRAL MICHIGAN": "C MICHIGAN",
    "MIAMI": "MIAMI FL", "MIAMI FL": "MIAMI FL", "MIAMI FLORIDA": "MIAMI FL",
    "MIAMI OH": "MIAMI OH", "MIAMI OHIO": "MIAMI OH", "MIAMI (OH)": "MIAMI OH",
    "NC STATE": "NC STATE", "NORTH CAROLINA STATE": "NC STATE",
    "NORTH CAROLINA": "N CAROLINA", "N CAROLINA": "N CAROLINA",
    "OLE MISS": "MISSISSIPPI", "MISSISSIPPI": "MISSISSIPPI",
    "MISSISSIPPI STATE": "MISSISSIPPI ST", "MISSISSIPPI ST": "MISSISSIPPI ST",
    "LSU": "LSU", "LOUISIANA STATE": "LSU",
    "TEXAS AM": "TEXAS A&M", "TEXAS A&M": "TEXAS A&M",
    "TEXAS CHRISTIAN": "TCU", "TCU": "TCU",
    "SMU": "SMU", "SOUTHERN METHODIST": "SMU",
    "VCU": "VCU", "VIRGINIA COMMONWEALTH": "VCU",
    "SAINT MARYS": "ST MARYS", "ST MARYS CA": "ST MARYS", "SAINT MARYS (CA)": "ST MARYS",
    "SAINT JOSEPHS": "ST JOSEPHS", "ST JOSEPHS": "ST JOSEPHS",
    "SAINT BONAVENTURE": "ST BONAVENTURE", "ST BONAVENTURE": "ST BONAVENTURE",
    "MIDDLE TENNESSEE": "MID TENN ST", "MIDDLE TENNESSEE STATE": "MID TENN ST",
    "FLORIDA ATLANTIC": "FLORIDA ATLANTIC", "FAU": "FLORIDA ATLANTIC",
    "FLORIDA INTERNATIONAL": "FLORIDA INTL", "FIU": "FLORIDA INTL",
    "UTSA": "TEXAS SAN ANTONIO", "TEXAS SAN ANTONIO": "TEXAS SAN ANTONIO",
    "CAL STATE FULLERTON": "FULLERTON ST", "CSU FULLERTON": "FULLERTON ST",
    "CAL POLY": "CAL POLY SLO", "CAL POLY SLO": "CAL POLY SLO",
    "UC SAN DIEGO": "CAL SAN DIEGO", "UC IRVINE": "CAL IRVINE",
    "UC DAVIS": "CAL DAVIS", "UC RIVERSIDE": "CAL RIVERSIDE",
    "CAL STATE BAKERSFIELD": "CAL BAKERSFIELD",
    "LONG BEACH STATE": "LONG BEACH ST",
    "DETROIT MERCY": "DETROIT",
    "GREEN BAY": "WISCONSIN GB", "WISCONSIN GREEN BAY": "WISCONSIN GB",
    "MILWAUKEE": "WISCONSIN MILW", "WISCONSIN MILWAUKEE": "WISCONSIN MILW",
    "COLLEGE OF CHARLESTON": "CHARLESTON COLL", "CHARLESTON": "CHARLESTON COLL",
    "LITTLE ROCK": "ARKANSAS LR", "ARKANSAS LITTLE ROCK": "ARKANSAS LR",
    "PENN": "PENN", "PENNSYLVANIA": "PENN", "U PENN": "PENN",
    "UMASS": "MASSACHUSETTS", "MASSACHUSETTS": "MASSACHUSETTS",
    "JAMES MADISON": "J MADISON",
    "APP STATE": "APPALACHIAN ST", "APPALACHIAN STATE": "APPALACHIAN ST",
    "GEORGIA SOUTHERN": "GEO SOUTHERN", "GA SOUTHERN": "GEO SOUTHERN",
    "SOUTHERN MISS": "S MISSISSIPPI", "SOUTHERN MISSISSIPPI": "S MISSISSIPPI",
    "SOUTH FLORIDA": "S FLORIDA",
    "NORTH TEXAS": "N TEXAS", "NORTHERN ILLINOIS": "N ILLINOIS",
    "EASTERN MICHIGAN": "E MICHIGAN", "WESTERN MICHIGAN": "W MICHIGAN",
    "WESTERN KENTUCKY": "W KENTUCKY", "EASTERN KENTUCKY": "E KENTUCKY",
    "SAM HOUSTON": "SAM HOUSTON ST", "SAM HOUSTON STATE": "SAM HOUSTON ST",
    "UL MONROE": "LA MONROE", "LOUISIANA MONROE": "LA MONROE",
    "LOUISIANA": "LA LAFAYETTE", "LOUISIANA LAFAYETTE": "LA LAFAYETTE", "UL LAFAYETTE": "LA LAFAYETTE",
    "KENT STATE": "KENT ST", "BALL STATE": "BALL ST",
    "OHIO": "OHIO U", "OHIO UNIVERSITY": "OHIO U",
    "PURDUE FORT WAYNE": "IUPU-FT WAYNE", "IPFW": "IUPU-FT WAYNE",
    "IU INDIANAPOLIS": "IUPUI",
    "QUEENS": "QUEENS NC", "QUEENS (NC)": "QUEENS NC", "QUEENS UNIVERSITY": "QUEENS NC",
    "GARDNER WEBB": "GARDNER-WEBB", "GARDNER-WEBB": "GARDNER-WEBB",
    "CHARLESTON SOUTHERN": "CHARLESTON STHRN",
    "GEORGE MASON": "G MASON", "GEORGE WASHINGTON": "G WASHINGTON",
    "SAINT LOUIS": "ST LOUIS", "ST LOUIS": "ST LOUIS",
    "LOYOLA CHICAGO": "LOYOLA CHI", "LOYOLA MARYMOUNT": "LOYOLA CAL",
    "NORTHERN IOWA": "N IOWA",
    "ILLINOIS CHICAGO": "ILLINOIS CHI", "UIC": "ILLINOIS CHI",
    "ILLINOIS STATE": "ILLINOIS ST", "INDIANA STATE": "INDIANA ST",
    "MISSOURI STATE": "MISSOURI ST", "SOUTHERN ILLINOIS": "S ILLINOIS",
    "WEBER STATE": "WEBER ST", "MONTANA STATE": "MONTANA ST",
    "NORTH DAKOTA STATE": "N DAKOTA ST", "SOUTH DAKOTA STATE": "S DAKOTA ST",
    "SOUTH DAKOTA": "S DAKOTA", "NORTH DAKOTA": "N DAKOTA",
    "OMAHA": "NEBRASKA OMAHA", "NEBRASKA OMAHA": "NEBRASKA OMAHA",
    "KANSAS CITY": "UMKC",
    "WESTERN ILLINOIS": "W ILLINOIS",
    "SIU EDWARDSVILLE": "SIU EDWARDSVILLE", "SIUE": "SIU EDWARDSVILLE",
    "NEW MEXICO STATE": "NEW MEXICO ST",
    "JACKSONVILLE STATE": "JACKSONVILLE ST",
    "KENNESAW STATE": "KENNESAW", "KENNESAW": "KENNESAW",
    "ARKANSAS PINE BLUFF": "ARKANSAS PB",
    "MISSISSIPPI VALLEY STATE": "MISS VALLEY ST",
    "BETHUNE COOKMAN": "BETHUNE COOKMAN",
    "FLORIDA AM": "FLORIDA A&M", "FLORIDA A&M": "FLORIDA A&M",
    "ALABAMA STATE": "ALABAMA ST", "ALABAMA AM": "ALABAMA A&M",
    "GRAMBLING": "GRAMBLING ST", "GRAMBLING STATE": "GRAMBLING ST",
    "PRAIRIE VIEW AM": "PRAIRIE VIEW", "PRAIRIE VIEW A&M": "PRAIRIE VIEW",
    "TARLETON STATE": "TARLETON ST", "TARLETON": "TARLETON ST",
    "UT RIO GRANDE VALLEY": "UT RIO GRANDE", "UTRGV": "UT RIO GRANDE",
    "LSU NEW ORLEANS": "NEW ORLEANS",
    "EAST TENNESSEE STATE": "E TENNESSEE ST", "ETSU": "E TENNESSEE ST",
    "TENNESSEE STATE": "TENNESSEE ST",
    "UT MARTIN": "TENNESSEE MARTIN",
    "NORFOLK STATE": "NORFOLK ST", "MORGAN STATE": "MORGAN ST",
    "SOUTH CAROLINA STATE": "S CAROLINA ST", "DELAWARE STATE": "DELAWARE ST",
    "NORTH CAROLINA CENTRAL": "NC CENTRAL", "NC CENTRAL": "NC CENTRAL",
    "MD EASTERN SHORE": "MD EASTERN SHORE", "UMES": "MD EASTERN SHORE",
    "COPPIN STATE": "COPPIN ST", "JACKSON STATE": "JACKSON ST",
    "ALCORN STATE": "ALCORN ST",
    "MOUNT ST MARYS": "MOUNT ST MARYS", "MOUNT SAINT MARYS": "MOUNT ST MARYS",
    "LIU": "LONG ISLAND", "LONG ISLAND UNIVERSITY": "LONG ISLAND",
    "UMASS LOWELL": "MASS LOWELL",
    "FGCU": "FLORIDA GULF COAST", "FLORIDA GULF COAST": "FLORIDA GULF COAST",
    "NORTH FLORIDA": "N FLORIDA", "NORTH ALABAMA": "N ALABAMA",
    "CENTRAL ARKANSAS": "C ARKANSAS",
    "SACRAMENTO STATE": "SACRAMENTO ST", "PORTLAND STATE": "PORTLAND ST",
    "EASTERN WASHINGTON": "E WASHINGTON", "IDAHO STATE": "IDAHO ST",
    "NORTHERN COLORADO": "N COLORADO",
    "NORTHERN ARIZONA": "N ARIZONA",
    "SEATTLE U": "SEATTLE", "SEATTLE": "SEATTLE",
    "UTAH TECH": "UTAH TECH", "UTAH VALLEY": "UTAH VALLEY", "SOUTHERN UTAH": "S UTAH",
    "MCNEESE": "MCNEESE ST", "MCNEESE STATE": "MCNEESE ST",
    "NICHOLLS": "NICHOLLS ST", "NICHOLLS STATE": "NICHOLLS ST",
    "NORTHWESTERN STATE": "NORTHWESTERN ST",
    "SOUTHEASTERN LOUISIANA": "SE LOUISIANA",
    "STEPHEN F AUSTIN": "STEPHEN F AUSTIN", "SFA": "STEPHEN F AUSTIN",
    "INCARNATE WORD": "INCARNATE WORD", "HOUSTON CHRISTIAN": "HOUSTON CHRISTIAN",
    "ABILENE CHRISTIAN": "ABILENE CHRISTIAN",
    "THE CITADEL": "CITADEL", "CITADEL": "CITADEL",
    "WESTERN CAROLINA": "W CAROLINA", "EASTERN ILLINOIS": "E ILLINOIS",
    "UNC ASHEVILLE": "UNC ASHEVILLE", "USC UPSTATE": "USC UPSTATE",
    "CHARLESTON SO": "CHARLESTON STHRN",
    "BOSTON UNIVERSITY": "BOSTON U", "LOYOLA MARYLAND": "LOYOLA MD",
}


def norm(s: str) -> str:
    s = s.upper().strip()
    s = s.replace(".", "").replace("'", "").replace("’", "")
    s = s.replace("-", " ")
    s = re.sub(r"\s*\(.*?\)\s*", " ", s)
    s = re.sub(r"\s+", " ", s).strip()
    s = s.replace(" STATE", " ST")
    if s.startswith("SAINT "):
        s = "ST " + s[6:]
    s = s.replace(" SAINT ", " ST ")
    return s.strip()


def load_teams(path: Path) -> dict[str, str]:
    out: dict[str, str] = {}
    for i, line in enumerate(path.read_text(encoding="utf-8").splitlines()):
        line = line.strip()
        if not line:
            continue
        parts = line.split("\t")
        name = parts[0].strip().upper()
        if i == 0 and name == "TEAM":
            continue
        conf = parts[1].strip().upper() if len(parts) > 1 else ""
        if conf in ("???", "CONFERENCE"):
            conf = ""
        out[name] = conf
    return out


def build_lookup(teams: dict[str, str]) -> dict[str, str]:
    lookup: dict[str, str] = {}
    for name in teams:
        lookup[norm(name)] = name
    for alias, canon in ALIASES.items():
        if canon in teams:
            lookup[norm(alias)] = canon
    return lookup


def z_name(raw: str) -> str:
    base = norm(raw)
    base = re.sub(r"[^A-Z0-9 &]", "", base)
    base = re.sub(r"\s+", " ", base).strip()
    return "Z" + base


def map_team(raw: str, lookup: dict[str, str]) -> tuple[str, bool]:
    n = norm(raw)
    if n in lookup:
        return lookup[n], True
    return z_name(raw), False


def fetch_day(day: date) -> list[dict]:
    ds = day.strftime("%Y%m%d")
    url = (
        "https://site.api.espn.com/apis/site/v2/sports/basketball/"
        f"mens-college-basketball/scoreboard?dates={ds}&groups=50&limit=400"
    )
    req = urllib.request.Request(url, headers={"User-Agent": "sportsdata-odds-cbb-schedule/1.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        data = json.loads(resp.read().decode("utf-8"))
    return data.get("events") or []


def espn_location(comp: dict) -> str:
    t = comp.get("team") or {}
    return t.get("location") or t.get("displayName") or t.get("shortDisplayName") or ""


def main() -> int:
    teams = load_teams(TEAMS_PATH)
    lookup = build_lookup(teams)
    print(f"edit_teams={len(teams)}", file=sys.stderr)

    site_h: dict[str, int] = defaultdict(int)
    site_a: dict[str, int] = defaultdict(int)
    rows: list[str] = []
    unmatched: set[str] = set()
    games_window = 0

    day = SEASON_START
    while day <= WINDOW_END:
        try:
            events = fetch_day(day)
        except Exception as e:
            print(f"retry {day}: {e}", file=sys.stderr)
            time.sleep(1.0)
            try:
                events = fetch_day(day)
            except Exception as e2:
                print(f"skip {day}: {e2}", file=sys.stderr)
                day += timedelta(days=1)
                continue

        print(f"{day.isoformat()} events={len(events)}", file=sys.stderr)
        for ev in events:
            comps = ((ev.get("competitions") or [None])[0]) or {}
            clist = comps.get("competitors") or []
            if len(clist) < 2:
                continue
            neutral = bool(comps.get("neutralSite"))
            home = next((c for c in clist if c.get("homeAway") == "home"), clist[0])
            away = next((c for c in clist if c.get("homeAway") == "away"), clist[1])
            h_raw, a_raw = espn_location(home), espn_location(away)
            h_name, h_edit = map_team(h_raw, lookup)
            a_name, a_edit = map_team(a_raw, lookup)
            if not h_edit:
                unmatched.add(h_raw)
            if not a_edit:
                unmatched.add(a_raw)

            if neutral:
                h_site = a_site = "N"
            else:
                if h_edit:
                    site_h[h_name] += 1
                    h_site = f"H{site_h[h_name]}"
                else:
                    h_site = "H1"
                if a_edit:
                    site_a[a_name] += 1
                    a_site = f"A{site_a[a_name]}"
                else:
                    a_site = "A1"

            if day < WINDOW_START:
                continue

            games_window += 1
            dstr = day.strftime("%m/%d/%y")

            if h_edit:
                foe = a_name if a_edit else a_name  # already Z-prefixed when not edit
                tconf = teams.get(h_name, "")
                fconf = "" if foe.startswith("Z") else teams.get(foe, "")
                rows.append("\t".join([h_name, foe, dstr, h_site if not neutral else "N", tconf, fconf, "Z0"]))
            if a_edit:
                foe = h_name if h_edit else h_name
                tconf = teams.get(a_name, "")
                fconf = "" if foe.startswith("Z") else teams.get(foe, "")
                rows.append("\t".join([a_name, foe, dstr, a_site if not neutral else "N", tconf, fconf, "Z0"]))

        time.sleep(0.12)
        day += timedelta(days=1)

    # unique preserve order
    seen: set[str] = set()
    unique: list[str] = []
    for r in rows:
        if r in seen:
            continue
        seen.add(r)
        unique.append(r)

    OUT_PATH.write_text(
        "Team\tFoe\tDate\tSite\tTConf\tFConf\tRVNG\n" + "\n".join(unique) + "\n",
        encoding="utf-8",
    )
    subjects = {r.split("\t")[0] for r in unique}
    zfoes = sum(1 for r in unique if r.split("\t")[1].startswith("Z"))
    print(
        f"wrote {len(unique)} rows → {OUT_PATH}\n"
        f"games_window={games_window} subjects={len(subjects)} z_foe_rows={zfoes}",
        file=sys.stderr,
    )
    # flag edit-list teams that never got a subject row in window
    missing_subjects = sorted(set(teams) - subjects)
    print(f"edit_teams_with_no_row_in_window={len(missing_subjects)}", file=sys.stderr)
    print("unmatched_espn_sample:", sorted(unmatched)[:50], file=sys.stderr)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
