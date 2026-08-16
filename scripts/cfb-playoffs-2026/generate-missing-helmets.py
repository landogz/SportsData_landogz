#!/usr/bin/env python3
"""Generate transparent CFB helmet PNGs for /cfbplayoffs2026 missing assets.

Uses public/img/helmets/helmet_white.png tinted with each blade's accent color,
composites the ESPN NCAA 500 logo, and writes public/img/CFB_Helmets/<file>.png.
"""

from __future__ import annotations

import json
import re
import urllib.request
from collections import Counter
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parents[2]
DST = ROOT / "public/img/CFB_Helmets"
# Clean side-shell template (Iowa shell with yellow branding stripped).
# Fall back to white NFL/CFB stock only if the blank is missing.
BLANK = ROOT / "public/img/CFB_Helmets/_blank-shell.png"
TEMPLATE_PATH = BLANK if BLANK.exists() else (ROOT / "public/img/helmets/helmet-grey.png")
TEMPLATE = Image.open(TEMPLATE_PATH).convert("RGBA")
LOGO_DIR = Path("/tmp/cfb-helmet-work/logos")
IDS_FILE = Path("/tmp/cfb-espn-ids.json")

NEUTRAL = {
    "#ffffff",
    "#000000",
    "#111705",
    "#6c757d",
    "#dee2e6",
    "#ced4da",
    "#adb5bd",
    "#f8f9fa",
    "#e9ecef",
    "#212529",
    "#343a40",
    "#495057",
}

ESPN_OVERRIDES = {
    "MIAMI-OH": "193",
    "NAVY": "242",
    "RICE": "2424",
    "TCU": "262",
    "UTSA": "2636",
    "SACRAMENTO-STATE": "16",
}


def hex_to_rgb(h: str) -> tuple[int, int, int]:
    h = h.lstrip("#")
    return tuple(int(h[i : i + 2], 16) for i in (0, 2, 4))


def colorize_helmet(template: Image.Image, accent_hex: str) -> Image.Image:
    ar, ag, ab = hex_to_rgb(accent_hex)
    out = template.copy()
    px = out.load()
    w, h = out.size
    for y in range(h):
        for x in range(w):
            r, g, b, a = px[x, y]
            if a < 10:
                continue
            lum = (0.299 * r + 0.587 * g + 0.114 * b) / 255.0
            if lum < 0.28:
                px[x, y] = (max(0, int(r * 0.5)), max(0, int(g * 0.5)), max(0, int(b * 0.5)), a)
                continue
            shade = 0.55 + 0.45 * lum
            nr = int(min(255, ar * shade))
            ng = int(min(255, ag * shade))
            nb = int(min(255, ab * shade))
            px[x, y] = (
                int(nr * 0.85 + r * 0.15),
                int(ng * 0.85 + g * 0.15),
                int(nb * 0.85 + b * 0.15),
                a,
            )
    return out


def fetch_logo(espn_id: str, dest: Path) -> bool:
    if dest.is_file() and dest.stat().st_size > 500:
        return True
    url = f"https://a.espncdn.com/i/teamlogos/ncaa/500/{espn_id}.png"
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    with urllib.request.urlopen(req, timeout=20) as resp:
        dest.write_bytes(resp.read())
    return dest.stat().st_size > 500


def compose(helmet_img: Image.Image, logo_img: Image.Image) -> Image.Image:
    canvas = helmet_img.copy()
    target_w = max(40, int(canvas.size[0] * 0.42))
    ratio = target_w / logo_img.size[0]
    target_h = int(logo_img.size[1] * ratio)
    logo = logo_img.resize((target_w, target_h), Image.LANCZOS)
    x = int(canvas.size[0] * 0.12)
    y = int(canvas.size[1] * 0.28)
    canvas.alpha_composite(logo, (x, y))
    return canvas


def main() -> None:
    LOGO_DIR.mkdir(parents=True, exist_ok=True)
    espn = json.loads(IDS_FILE.read_text()) if IDS_FILE.exists() else {}
    espn.update(ESPN_OVERRIDES)

    blade_helmet = {}
    accents = {}
    for blade in (ROOT / "resources/views/pages/sub-tables-cfb-2026").glob("*.blade.php"):
        key = blade.name.replace(".blade.php", "")
        src = blade.read_text(errors="ignore")
        m = re.search(r"img/CFB_Helmets/([^\"']+)", src)
        if not m:
            continue
        blade_helmet[key] = m.group(1)
        hexes = re.findall(r"#[0-9A-Fa-f]{6}", src)
        counts = Counter(h.lower() for h in hexes if h.lower() not in NEUTRAL)
        accents[key] = counts.most_common(1)[0][0] if counts else "#1a1a1a"

    missing = {k: v for k, v in blade_helmet.items() if not (DST / v).is_file()}
    print(f"Missing to generate: {len(missing)}")
    ok = fail = 0
    for key, filename in sorted(missing.items()):
        eid = espn.get(key)
        if not eid:
            print("NO ESPN ID", key)
            fail += 1
            continue
        logo_path = LOGO_DIR / f"{eid}.png"
        try:
            if not fetch_logo(str(eid), logo_path):
                fail += 1
                continue
            logo = Image.open(logo_path).convert("RGBA")
            helmet = colorize_helmet(TEMPLATE, accents.get(key, "#333333"))
            out = compose(helmet, logo)
            bbox = out.getbbox()
            if bbox:
                out = out.crop(bbox)
            out.save(DST / filename, "PNG", optimize=True)
            ok += 1
            print(f"OK {key} -> {filename}")
        except Exception as exc:
            print("FAIL", key, exc)
            fail += 1
    print(f"DONE generated={ok} failed={fail}")


if __name__ == "__main__":
    main()
