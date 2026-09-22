# CFB / NFL 2026 — Master Project Brief
### Handoff Document · Mjr + Ian + Claude Collaboration

---

## PLATFORM OVERVIEW

A sports analytics automation platform covering **NFL** and **CFB (130+ FBS teams)**, hosted on Mjr's infrastructure at **inmateexchange.com**. The platform features a fully built script runner with league selection, script types, and query submission. Core database environment: **4D**.

Three independent tracking views per page:
- **SU** — Straight Up
- **ATS** — Against the Spread *(default)*
- **OU** — Over/Under

---

## PAGE MODE ARCHITECTURE — THE 3-WINDOW SELECTOR

**Critical design decision — funnel collision prevention.**

The "2025 Results" panel on each team card serves as the **page-level mode selector**:
- Default lands on **ATS** (underlined)
- User selects **SU** or **OU** → that tab underlines → **entire page re-renders** in that mode
- Every box reads the mode flag on render — no box owns its own mode state
- Rolan's originals remain intact as manual backup

**Why this is right:**
- One mode flag at the page/session level
- Every box accepts mode as an input parameter only
- Eliminates the need to track which box is in which mode (vital)
- Ian's refactored boxes stay clean — they receive mode, they don't store it

---

## TWO-TIER ACCESS / MEMBER CENTER PERMISSION SYSTEM

**Activity master (login · permissions · levels · member page):** [membership-activity-master.html](./membership-activity-master.html) · Phase 1 engineering: [member-access-ecosystem.md](./member-access-ecosystem.md)

### Free View (Public)
- Schedule shell visible — teams, dates, game times
- Static data only — no ATS lines, no tendency data, no results
- Teaser enough to show the product, locked enough to drive upgrades

### Paid View (Member Center Key)
- Full page unlocks — all 3 modes (SU / ATS / OU) active
- All 4 schedule books accessible (NFL, CFB, NBA, MLB)
- Tendency boxes, All Foes, Division data — everything live
- Page is **unreachable without token** — not CSS-hidden, server-enforced

### How the Key Works
- Member Center generates a **session token** on login
- Token travels with the user across all protected pages
- Every protected page checks for token on load
- No token → clean redirect to free shell or login prompt (never a 404)
- **Same page, two render states** — one codebase, permission layer controls what renders

### Database Requirement
One field per user: **permission_level**
- `0` = Free (schedule shell only)
- `1` = Paid (full access, all books)
- Expandable for tiered access (e.g., NFL-only, CFB-only, all-access)

### Scope of Permission Items
- NFL Touchdown (all 4 schedule books)
- CFB (all 11 conferences, 130+ FBS teams)
- Any future permission item added to Member Center scope list

---

## THE 7-BOX SYMPHONY

| Box | Name | Notes |
|-----|------|-------|
| 1 | Team Stats | |
| 2 | Quarterly | |
| 3 | Schedule | Reverse bug fixed — home/away flip + fav/dog sign convention |
| 4 | Tendencies | |
| 5 | vs Conference | C1-4 qualifying logic — look back one week to set qualifier, apply current result to fire write; ~50% of boxes update any given week |
| 6 | vs All Foes | CFB headers A4/B4 to match confirmed file structure |
| 7 | vs CFB Playoff Participants | Driven by proprietary 4D chart |

---

## PAGE AUTOMATION — 12-CODE RESULT ALPHABET

| Code | Meaning |
|------|---------|
| HFW | Home Favorite Win |
| HFL | Home Favorite Loss |
| HDW | Home Dog Win |
| HDL | Home Dog Loss |
| NFW | Neutral Favorite Win |
| NFL | Neutral Favorite Loss |
| NDW | Neutral Dog Win |
| NDL | Neutral Dog Loss |
| AFW | Away Favorite Win |
| AFL | Away Favorite Loss |
| ADW | Away Dog Win |
| ADL | Away Dog Loss |
| @@T | Push / No Action |

**Service Chain:** `RecordConversionService → ResultCodeService → BoxesDataUpdateService`
Idempotency via stored `event_id` — prevents double-counting.

---

## DATA SOURCES

| Source | Role |
|--------|------|
| **DonBest** | Primary — all SU, ATS, OU column data for every FBS team, no gaps |
| **TeamRankings** | Established data paths, direct tunnel access for Ian |
| **AP Top 25** | CFB data assignments |
| **Covers.com** | Formally removed from Phase 4 scope |

---

## SIX-PHASE ROADMAP

| Phase | Description | Status |
|-------|-------------|--------|
| 1 | Data integrity | ✅ |
| 2 | New page architecture — 3 independent tab views (SU/ATS/OU) | ✅ |
| 3 | CFB conference build — all 130+ FBS teams, 11 conferences | 🔄 |
| 4 | Schedule box automation + stat/revenge data (DonBest self-contained) | 🔄 |
| 5 | Issue Board — feed interruption management + manual overrides | ⏳ |
| 6 | 2025 margin capture → 2027 rolling calculation engine | ⏳ |

---

## CFB CONFERENCE SCOPE (130+ FBS Teams)

SEC · BIG10 · BIG12 · ACC · AAC · MWST · MAC · SBT · PAC10 · CUSA · INDEP

**All 130 teams built from the start** — complete coverage, no future patching.

---

## KEY COLLABORATORS

- **Ian** — Lead engineer; compiles constructs, builds automation code, database tunnel access; Claude subscription covered by Mjr; revenue-generation partner
- **Rolan** — Milestone confirmation; brings production discipline to sessions
- **Juan** — Building repeater script in 4D — any query titled, saved, run, recalled on demand
- **Claude** — Architecture, automation logic, session documentation

---

## GUIDING PRINCIPLES

- **"Thrift shop" efficiency** — use what's already in the files, don't rebuild unnecessarily
- **Event ID is the spine** — all automation flows from Event ID
- **Poach vs count** — new layout avoids funnel collisions; easier to poach wins than count every box state
- **Free/Paid split** — same page, two render states; one codebase
- **Rolan's originals = manual backup** — never destroyed, always available

---

*Last updated: August 4, 2026 · Claude Sonnet 4.6*
