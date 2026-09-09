# 4D Sports Analyzer — Master Spec
**SportsData Odds / SDXperts / Inside Scores**
*Platform: sportsdata.com | playbooksports.com/sdexperts*
*Prepared for Rolan | Last Updated: July 2026*

---

## 1. What We're Building

A multi-sport statistical intelligence engine that:

1. **Runs statistical routines** to isolate team singularities (sequential win/loss patterns that carry predictive force) across NBA, CBB, NFL, and CFB.
2. **Displays this intelligence** on dedicated website pages with tiered access:
   - Free View
   - National TV / Member login view
   - Full filtered report access
   - Premium isolated qualification match-ups (Pure Doves / Single White Doves / Black Doves — in our language: **Good / Bad / Ugly**)
3. **Maintains P&L** for product display and social media marketing (YouTube construct).
4. **Monitors and grades** each singularity category in real time, building a win/loss record at every level of resolution.

---

## 2. The Four-Layer Intelligence Structure *(Most Proprietary Element)*

For any stat class, we understand performance across four resolution layers:

| Layer | Question |
|-------|----------|
| **1 — Category Overall** | How does this stat class perform overall? |
| **2 — Record Band** | How does it perform at a specific record (e.g., 4-1)? |
| **3 — Team at Record** | How does THIS team perform at that record in this role? |
| **4 — All Teams at Record** | How do all teams perform at that record in this stat class? |

> Example: LA Lakers are 4-1 off SU Home Loss. We record the result for:
> - The 4-1 singularity across all teams
> - The 4-1 singularity within this stat category
> - The Lakers specifically at 4-1 in this role
> - Eventually: where is the Lakers' integral composition breakpoint in this role? (4-0 → 4-1 → 6-1 … where does the team find weakpoints?)

---

## 3. The Physics of Singularities — Band Framework

### 3.1 The Lifecycle Bands

```
PHYSICS GATEWAY FOLD:  1–8
  (Where all the baking happens — the 5 male stats take charge)
  3 = logic set
  4 = the stat analyzing itself
  5 = male + curve (female at bottom 2)
  
JELLYROLL BAND:        6–9
  (The children growing into double digits)

DOUBLE DIGIT SERIES:   10+
  (Where qualification triggers — the public-facing threshold)

DANGER / FORBIDDEN ZONE: 18–25
  (The brain forbids occurrence > 25 — chemical regulation ceiling)
  Pay EXTRA attention here — high predictive signal

SNAP / RESET:          25+
  (Full reset — Redo)
```

### 3.2 The Three Singularity Origin Types

| Type | Description | Behavior |
|------|-------------|----------|
| **Grower** | Sequential progression through bands | Tracks from physics fold → jellyroll → double digit. We see the whole climb. |
| **Comet** | Appears at high numbers with no prior trail | Enters at 10+ with no traceable lineage. Random? Or pattern? TBD. |
| **Belt** | Oscillates within a band without breaking through | Stays in a range (e.g., 6-9) without hitting 10. May signal ceiling behavior. |

### 3.3 Lineage Tracking Schema (Proposed Fields)

```
- entry_point:    first recorded value in this stat/role/team
- current_value:  today's number
- path:           [4-0, 4-1, 5-1, 6-1, ...] array of progression
- source_type:    GROWER | COMET | BELT
- band_current:   FOLD | JELLYROLL | DD | DANGER | SNAP
- last_result:    W | L
- last_updated:   timestamp
```

---

## 4. Singularity Grading / Monitoring Engine

### 4.1 What We're Tracking at Each Level

For every singularity we surface, we maintain a live win/loss record at:

- **Stat class level overall** (e.g., "OFF SU Road Loss teams" — all instances)
- **Band level** (how do 4-1s perform vs. 6-1s vs. 10-2s)
- **Team level** (this team specifically in this role)
- **Category + team + record** combined

### 4.2 Weekly Report Structure

Every week, the system produces:

1. **Win/Loss breakdown** by category and singularity band
2. **Team breakdown** — which teams' singularities are firing, which are cooling
3. **Risk matrix** — average amount of play:
   - Football / Basketball: standard 11/10
   - MLB: variable — is it 13/10? 3/2? 8/5? (This is where MLB reveals its true avg line differential — HIGH VALUE)
4. **Marketing-ready summary** for social push

---

## 5. Page View Architecture (Tiered Access)

### 5.1 View Tiers

| Tier | Content | Access |
|------|---------|--------|
| **Free / TV** | Misc `9-x` when no `10-0/1/2`; TV = Overall + Natl TV | Open |
| **Login / Member** | National TV game qualifiers, full date-filtered views | Paid login |
| **Full Report** | All filters active — Team, Matchup/Team vs Foe, TV, sortable | Member |
| **Overall `10-0/1/2`** | Exact 10 wins, losses ≤2 (no `xx-3`); Top 24 = same + rank flag | Member/VIP |
| **Premium 10-0+ Qualifiers** | Pure isolation — Good / Bad / Ugly classification (SMoves PCT) | VIP |

### 5.2 The Dove Classification (Platform Language)

| Internal Term | Platform Label | Meaning |
|---------------|----------------|---------|
| Pure Dove | **Good** | Clean singularity — all signals align |
| Single White Dove | **Bad** (use with caution) | Partial signal — proceed carefully |
| Black Dove | **Ugly** | Conflict state — avoid or fade |

### 5.3 Three-State Toggle (Conflict / Clean / Congruence)

Each displayed qualifier shows one of three states:
- **CONFLICT** — opposing signals present
- **CLEAN** — no conflict detected
- **CONGRUENCE** — multiple reinforcing signals aligned

---

## 6. Monetization Structure

| Tier | Price | Access |
|------|-------|--------|
| **Free** | $0 | 9-0 qualifiers only (when no 10+ present) |
| **Daily Single-Sport** | $5/day | One sport, all views for that day |
| **VIP Monthly** | ~$25–30/month | All sports + danger zone alerts + Grower tracking |

### 6.1 Tiered Subscription Reveal Model

- **Free users** see singularities AFTER they reach 10+
- **Premium subscribers** see real-time jellyroll-band progression (7 → 8 → 9) as it builds
- **MLB flagged** as the strongest acquisition hook

---

## 7. 4D Sports Analyzer — NFL Week 1 Data (2026 File)

The attached `2026_NFL_WK1_2Mins.xlsx` is live and loaded. Confirmed columns:

```
Rot | TC | Date | Team | MRT | Streak | 1-Loss | 2-Loss | 3-Loss |
Type | Role | Current Line | AVG Line | AVG LD | This Year | Overall |
PCT | String | TY String | Criteria# | Criteria Code
```

**Week 1 matchups confirmed:**
- **NENG (451) vs SEAT (452)** — Sept 9, 2026
- **SFRN (453) vs SLOU (454)** — Sept 10, 2026

> **Notable singularities for Rolan to wire in:**
>
> NENG (ATS Road Dogs): 5-0 / 106-92 overall → Strong Grower signal, jellyroll range → qualifier for premium view
>
> SEAT (ATS Home Fav): 3-1 Lost last / 128-128 → Conflict state — UGLY flag pending
>
> SFRN (OUATS Neutral Site): 3-1 / 9-5 / .64 PCT → Small sample Comet — monitor
>
> SLOU (OUATS Neutral Fav): 0-5 / 0-5 / .00 PCT → BLACK DOVE / UGLY — hard avoid or strong fade signal

---

## 8. Connection to 2 Mins / All Time Database

The 4D Analyzer reads from the same database as the 2 Mins engine.

- **Architectural separation confirmed**: 2 Mins can operate as an independent display layer
- **All Time records** from the existing alltime page feed into singularity lineage tracking
- NFL, NBA, MLB, NCAAF, NCAAB all pooled — sport filter dropdown already live (confirmed in screenshots: Rolan's implementation is functional)

---

## 9. The GL Admin Panel Integration (Future Upgrade)

- Daily grading triggers a singularity result log
- Each result updates the 4-layer win/loss structure
- Today/Y'Day toggle (amber active / muted dingy amber for Y'Day) carries over from GL Admin design
- This Week resets Sunday midnight; prior week rolls to Last Week tile
- Connecting GL Admin Y'Day grading metrics to the singularity engine = next major backend priority

---

## 10. NFL Week 1 — 2 Mins File Notes

- **2026_NFL_WK1_2Mins.xlsx** is confirmed loaded and structured
- Covers Week 1 openers: NENG/SEAT (Sept 9), SFRN/SLOU (Sept 10)
- Full string arrays (W/L/O/U per game back through history) are present per category
- Avg Line and Avg LD columns are populated — MLB-style line differential analysis can be run immediately
- **Priority action for Rolan**: Wire the Streak column as the primary singularity trigger for display thresholds

---

## 11. CFB / NFL Build Priority (Next Up After This Spec)

- CFB page comes **before** 2 Mins architecture work (confirmed priority)
- CFB: Power vs. Group of 5 fork under consideration
- CBB: Conference quick-link across all pages (especially mobile)
- NFL: Week 1 2-minute file is the immediate active deliverable

---

## 12. Open Items / Pending Decisions

| Item | Status | Owner |
|------|--------|-------|
| NFL WK1 2Mins display wiring | IN PROGRESS | Rolan |
| CFB page build | NEXT | Rolan |
| Singularity lineage schema (DB fields) | SPEC READY | Juan / Tim |
| Page View Spec doc (formal) | NEXT DOC | Claude → Rolan |
| Tiered subscription payment page | NEAR-TERM | Anthony |
| Inside Scores DB "Inmate architecture" | NEAR-TERM | Tim |
| GL Admin Y'Day grading → singularity log | FUTURE | Eric K |
| Social / YouTube marketing construct | PENDING | Diana |
| Danger Zone alert push (25+ snap/reset) | VIP FEATURE | TBD |

---

## 13. Notes on Physics / Singularity Behavior

> *"From 18 more like 19 thru 25 is the danger forbidden zone where the brain forbids an occurrence more than 25x — Snap — Reset — Redo. It has something to do with chemical regulation — too high, too low, unless you do some real mind-altering intervention. The team is not functioning at the right level — pay extra special attention to these singularities."*

This maps directly to real behavioral patterns:
- Cognitive/team-chemistry regulation creates natural ceilings
- Breakpoints at known inflection points (6-1, 8-1, 10-2, ~19, ~25) are where our singularity lifecycle predicts snap behavior
- Comets appearing in the Danger Zone deserve immediate flagging — they didn't climb here, they landed — high volatility
- Belts oscillating near the 18-25 ceiling are watching the wall — watch for the snap

---

*End of Master Spec | Ready for Rolan handoff*
*Next deliverable: Formal Page View Spec document*
