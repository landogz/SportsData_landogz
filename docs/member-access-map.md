# Member Center Access Map

Open the rendered page:

**Local / repo:** [`docs/member-access-map.html`](member-access-map.html)

**Live (after server pull/deploy):**
https://sportsdata.com/docs/member-access-map.html

(also works without `.html`: `/docs/member-access-map`)

Who sees what on every gated surface, in both `MEMBER_ACCESS_ENFORCE` states. Read off
`MemberAccessService` and `config/member_access.php` by calling them, not from the plan docs.

## Why it exists

Build pages against the matrix, not against the tier names. The headline:

> While `MEMBER_ACCESS_ENFORCE` is false, `hasPaidEntitlement()` returns true for **every** logged-in
> user, so `accessLevel()` never returns `member`. The free-member state cannot be seen on the live
> site today — it appears all at once when Coach flips enforce.

## Sections

1. Read this first — the member tier is unreachable today
2. The two axes — `privilege` vs entitlement
3. Who sees what — per surface, enforce off and on
4. Gate types — `paid` · `column` · `soft`
5. Sport entitlement — early vs daily/weekly
6. Reading the `/users` screen — stored state vs effective state
7. Where it is enforced — and the two surfaces that bypass the service
8. Open gaps — dead middleware, team cards on `@auth`, 884 accounts
9. Rules for building — do / don't, and the CTA ladder

## Related docs

| Doc | Role |
|-----|------|
| [membership-activity-master.html](./membership-activity-master.html) | Coach / Tim activity map |
| [member-access-ecosystem.html](./member-access-ecosystem.html) | Phase 1–3 build plan |
| [member-access-ecosystem.md](./member-access-ecosystem.md) | Phase 1 engineering spine |

Served by Laravel route `docs.show`; new pages must be added to the whitelist in
`app/Http/Controllers/Docs/DocsPageController.php` or the URL 404s.
