# Member Access Ecosystem — Phase 1

Companion to [member-access-ecosystem.html](./member-access-ecosystem.html). Phase 1 ships behind `MEMBER_ACCESS_ENFORCE=false` until Marc approves the flip.

**Coach / Tim activity master:** [membership-activity-master.html](./membership-activity-master.html) · [membership-activity-master.md](./membership-activity-master.md) — login · permissions · levels · member page.

## Environment

```env
MEMBER_ACCESS_ENFORCE=false
MEMBER_ACCESS_GRACE_UNTIL=2026-10-01
```

| Flag | Default | Purpose |
|------|---------|---------|
| `MEMBER_ACCESS_ENFORCE` | `false` | When `false`, logged-in users keep legacy full-board access. When `true`, paid subscription (or admin) is required for gated products. |
| `MEMBER_ACCESS_GRACE_UNTIL` | `2026-10-01` | Documented cutoff for migration grace; referenced by the grace artisan command. |

## Spine

- **Config:** `config/member_access.php` — product registry, sport codes, enforce flag.
- **Migration:** `users.permission_level` (tinyint, default `0`), `users.entitled_sports` (JSON).
- **Service:** `App\Services\MemberAccess\MemberAccessService`
  - `accessLevel()` → `guest` \| `member` \| `paid` \| `admin`
  - `canView($user, $product, $view)` — `full`, `preview`, `su`, `ats`, `ou`
  - `canViewSport()` — early plan single-sport check
  - `columnAccessTier()` — CFB/NFL blade `paid` \| `free`
  - `entitlementsPayload()` — mobile-ready JSON for dashboard/API
- **User helpers:** `isPaid()`, `canAccessProduct()`, `entitledSportsList()`

## Single grant path

All subscription grants flow through `MemberCenterService::grantSubscription()`:

| Caller | Path |
|--------|------|
| Member subscribe | `POST /api/v1/member-center/subscribe` |
| Promo redeem | `POST /api/v1/member-center/promo` → `PromoCodeService` |
| Admin grant | `PUT /api/v1/users/{id}/subscription` |

Sets `subscription_plan`, `subscription_expires_at`, `permission_level`, `entitled_sports`.

Early plan (`early`) requires one sport: `mlb`, `nfl`, `cfb`, `cbb`, `nba`.

## Products (Phase 1)

| Product | Route | Gate | Free slice |
|---------|-------|------|------------|
| 2 Mins Matrix | `/2mins-matrix` | paid | Guest preview + 9 misc hook |
| 2 Mins Complex | `/2mins-complex` | paid | Guest preview |
| CFB Playoffs 2026 | `/cfbplayoffs2026` | column | SU only |
| NFL Touchdown 2026 | `/nfltouchdown2026` | column | SU only |
| MLB 2026 | `/mlb2026` | soft | Public; inline lock UI (enforce later) |

**Marc Q2:** No hard redirect on page load for unpaid users — preview on board; redirect only on Subscribe/Unlock click.

## APIs

- `GET /api/v1/member-center/entitlements` — plan, expiry, products with `locked` + `cta`
- `PUT /api/v1/users/{id}/subscription` — admin grant / extend / revoke
- `GET|POST|PUT|DELETE /api/v1/member-promo-codes/*` — promo CRUD (admin)

## Admin

- **User Accounts** (`/users`) — subscription modal: plan, expiry, permission level, entitled sport, quick Grant 1d/7d/Revoke. Audit log: `users_subscription_audit`.
- **Promo Codes** (`/member-promo-codes`) — DB-backed promos; seeds `EARLY3`, `WEEK15`, `WELCOME` from config on migrate.

## Promo redeem rules

`PromoCodeService::validateAndRedeem()` checks DB promos first, then config fallback:

- Date range (`starts_at` / `ends_at`)
- Max total redemptions
- Max per user
- Daily time window (`daily_start_time` / `daily_end_time`) when set

## Migration grace

Before flipping `MEMBER_ACCESS_ENFORCE=true`, run:

```bash
php artisan member-access:grant-grace --dry-run
php artisan member-access:grant-grace --days=30
```

Grants `weekly` for 30 days to User-privilege accounts without active subscription. Logs `member_orders.kind = migration_grace`. Skips users already granted.

## Middleware (optional)

`product.access:{product}` → `EnsureProductAccess` — hard redirect when enforce is on. Not wired to routes by default in Phase 1.

## Testing checklist (before enforce flip)

- [ ] Guest: Matrix capped + 9 misc hook; CFB/NFL SU visible; ATS/OU blocked
- [ ] Logged-in, no plan: preview only; Subscribe → `/subscriptions?redirect=...`
- [ ] Promo WEEK15: `permission_level=1`, boards unlock
- [ ] Admin grant on `/users` → immediate unlock on refresh
- [ ] Admin revoke → locked on next gated action
- [ ] `MEMBER_ACCESS_ENFORCE=false`: legacy login=access preserved
- [ ] Mobile 320px: dashboard cards, admin modal, tap targets ≥ 44px

## Out of Phase 1

- 4D premium add/remove panel (`/twominutes-4d`) — Phase 1b
- EC4 store + devexperts VIP sync — Phase 2
- Picks React port — Phase 3
- Real Auth.net / Ian DonBest long-poll — Phase 2
