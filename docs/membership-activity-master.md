# Membership Activity Master

Open the rendered page:

**Local / repo:** [`docs/membership-activity-master.html`](membership-activity-master.html)

**Live (after server pull/deploy):**  
https://sportsdata.com/docs/membership-activity-master.html  

(also works without `.html`: `/docs/membership-activity-master`)

Served by Laravel route `docs.show` from `public/docs/` or `docs/` — not a bare static path. If you see 404, the server has not pulled the latest `main` yet.

Coach / Tim map of **login · permissions · levels · member page**.

## Sections

1. Tim play path — `https://devexperts.sportsdataodds.com/login`
2. Login · permissions — privilege vs session
3. Levels — guest / member / paid / admin · plans · `permission_level`
4. Member pages + `/api/v1/member-center/*`
5. Product gates (ATS · OU · SU)
6. Full circle with Tim’s app (entitlements · Phase 2 VIP/Sanctum)
7. Admin tools + Magic brief

## Related docs

| Doc | Role |
|-----|------|
| [member-access-ecosystem.html](./member-access-ecosystem.html) | Phase 1–3 build plan |
| [member-access-ecosystem.md](./member-access-ecosystem.md) | Phase 1 engineering spine |
| [CFB_NFL_2026_Master.md](./CFB_NFL_2026_Master.md) | Two-tier access note |
| [starshiip-job-jar.md](./starshiip-job-jar.md) | Coach / Magic / Claude OS |
| [4D_Sports_Analyzer_Master_Spec.md](./4D_Sports_Analyzer_Master_Spec.md) | Free / Member / Premium |
| [mlb2026-matrix-v2.0.md](./mlb2026-matrix-v2.0.md) | MLB soft-gate board |
| [plasma-views-master.html](./plasma-views-master.html) | Related chrome master |

Live note: `MEMBER_ACCESS_ENFORCE` defaults `false` (legacy login ≈ access) until Coach flips.
