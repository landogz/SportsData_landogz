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
- AI: Anthropic Claude Messages API (`ANTHROPIC_API_KEY`); Cursor Cloud Agents on Active (`CURSOR_API_KEY` + GitHub `JOB_JAR_CURSOR_REPO_URL`)

## Seeded examples

1. **Daily:** Feed / manage 2 Mins weekly (ongoing)
2. **Daily:** 2 Mins MLB ops through **2026-09-30**
3. **Active ticket example:** Define ATS & OU on the 2 Mins entry / Matrix page — Type picker **ATS \| OU \| SU** on `/2mins-matrix` (see `docs/4D_Page_View_Spec.md`)

## Phase 2 (shipped)

### Cursor Cloud Agents — Launch on Active

- Active plan cards: **Launch Cursor** → `POST /api/v1/job-jar/plans/{id}/launch-agent`
- Refresh status → `POST /api/v1/job-jar/plans/{id}/refresh-agent`
- Env:
  - `CURSOR_API_KEY` — Cursor Dashboard → Integrations / API Keys (not Anthropic)
  - `JOB_JAR_CURSOR_REPO_URL` — **GitHub** clone URL Cursor can access (GitLab-only remotes need a GitHub mirror)
  - `JOB_JAR_CURSOR_STARTING_REF` (default `main`)
  - `JOB_JAR_CURSOR_AUTO_PR` (default true)
  - `JOB_JAR_CURSOR_ENABLED` (default true)
- Stored in `job_jar_agent_runs` (agent id, run id, URL, status)

### $Money outcome ledger tags

- Plan fields: `money_tag` · `money_result` · `money_outcome`
- Tags: `friction` | `visitor` | `revenue` | `retention` | `ops`
- Results: `pending` | `win` | `lose` | `unknown`
- UI: **$Money** on each card → `POST /api/v1/job-jar/plans/{id}/money`
- Ledger table: `job_jar_money_ledger` (appended on each tag)

### Multi-tenant SaaS pilots (scaffold)

- `job_jar_projects.tenant_slug`
- `JOB_JAR_PILOTS_ENABLED=true` filters board by `?tenant=` / `JOB_JAR_DEFAULT_TENANT`
- Full SaaS isolation (auth domains, billing) = later

## Env cheat sheet

```bash
# Coach room (Claude)
ANTHROPIC_API_KEY=sk-ant-...

# Phase 2 Launch agent (Cursor)
CURSOR_API_KEY=crsr_...   # or key from cursor.com/dashboard
JOB_JAR_CURSOR_REPO_URL=https://github.com/org/sportsdata-odds
JOB_JAR_CURSOR_STARTING_REF=main
```

## Horizon

Smoother UX → more visitors → bigger Bus → fleet → full-service Magic → SaaS SportsData pilots managing their own.

**Membership activity (share w/ Tim):** [membership-activity-master.html](./membership-activity-master.html) — login · permissions · levels · member page.
