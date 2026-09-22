# Starshiip · Job Jar

**Marc (Coach) · Magic (To-Do Bus) · Claude** — help Us help Them.

Branding: **Starshiip · Move with us · Liftoff**

## Operating system (Marc 9/14)

| Lane | Purpose |
|------|---------|
| **Job Jar** | All candidate work |
| **Daily (MJR)** | Recurring ops — feed 2 Mins weekly, MLB through dates, etc. |
| **Active** | What Magic ships now (Coach-approved) |
| **Wish List** | Parked ideas (not forgotten) |
| **Priority 1–5** | Force ranking so busy ≠ productive |

Each item: **definition · goals · dates**. Measure **input vs output = $Money**.

## Roles

| Role | Who | Job |
|------|-----|-----|
| **Coach** | Marc | Vision, tickets, priorities, $Money win |
| **Magic** | Builder in the seat | Play to Coach — ship Active, smooth friction, grow the Bus |
| **Claude** | In-admin AI + Cursor sessions | Define tickets, insights, encouragement, Magic briefs |

**Us & Them:** Us = Coach + Magic + Claude. Them = visitors, members, future SportsData pilots.

### Claude love (hard rule)

Supportive strength and clarity. **Never yell or shame.** Better than yelling. End useful replies with a **Magic — play to Coach** brief (1–3 concrete actions).

Marc betting terms stay Marc’s: **ATS · OU · SU** (DB may store `OUATS`; UI shows **OU**). Do not invent synonyms.

## Admin product

- Route: `/starshiip-job-jar`
- API: `/api/v1/job-jar/*`
- Submit Ticket → Claude defines → Save to Daily / Active / Wish List
- Coach room chat per project
- AI: Anthropic Claude Messages API (`ANTHROPIC_API_KEY`); Cursor Cloud Agents = Phase 2 (code runs)

## Seeded examples

1. **Daily:** Feed / manage 2 Mins weekly (ongoing)
2. **Daily:** 2 Mins MLB ops through **2026-09-30**
3. **Active ticket example:** Define ATS & OU on the 2 Mins entry / Matrix page — Type picker **ATS \| OU \| SU** on `/2mins-matrix` (see `docs/4D_Page_View_Spec.md`)

## Horizon

Smoother UX → more visitors → bigger Bus → fleet → full-service Magic → SaaS SportsData pilots managing their own.

**Membership activity (share w/ Tim):** [membership-activity-master.html](./membership-activity-master.html) — login · permissions · levels · member page.

## Phase 2

- Cursor Cloud Agents “Launch agent” on Active plans
- $Money outcome ledger tags
- Multi-tenant SaaS pilots
