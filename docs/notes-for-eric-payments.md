# Notes for Eric — picks payments, tokens, and the Experts integration

Consolidated **2026-12-17** by Ian. Supersedes nothing — it collects what was
scattered across six documents and adds two findings from 2026-12-17.

**Revised later the same day:** PayPal sandbox credentials arrived and were
verified against PayPal's servers. See §7 — it is the only section that
changed.

**Nothing is live.** The hold from the 2026-12-02 group review stands, and
production keys are still to be regenerated at go-live.

Every config value quoted here was read from the running application on
2026-12-17, not recalled.

---

## 1. The short version

| | |
|---|---|
| **Blocking everything** | the storefront **signing secret** on devexperts — one column, four things unblocked |
| **Needs building upstream** | `settle_purchase` endpoint · token-colour columns on `sd_purchases` |
| **Needs a decision from you** | a public host for two webhooks · who holds the production Authorize.Net keys |
| **Sandbox proven, production empty** | PayPal — sandbox verified end to end 2026-12-17; **no live credentials anywhere** |

There is no code waiting to be written on the sportsdata.com side. Everything
below is a secret, a server setting, a host, or work in the `SportsDataExperts`
repo.

---

## 2. Do these in order

The order matters: each prompt is untestable until the one above it is done.

| # | Task | Where | Document |
|---|---|---|---|
| 1 | **Signing secret** on the storefront `api_keys` row | devexperts, SSH + DB | `prompt-devexperts-signing-secret.md` |
| 2 | **`settle_purchase` endpoint** + net capper share | `SportsDataExperts` repo | `prompt-devexperts-settle-purchase.md` |
| 3 | **Token-colour columns** on `sd_purchases` | `SportsDataExperts` repo | **new — see §5, no prompt written yet** |
| 4 | **`pick.graded` webhook** + drain cron | devexperts | `prompt-devexperts-webhook-registration.md` |
| 5 | **Authorize.Net webhook** | merchant portal | `prompt-authorizenet-webhook-registration.md` |

Items 2 and 3 touch the same table and the same report. **Do them together** —
see the collision warning in §5.

### Why 1 blocks so much

```
signing_secret  ──┬── record_purchase        (sales + capper share)
                  ├── get_pick_content       (upstream delivery)
                  ├── get_purchase_results   (reconciliation)
                  └── pick.graded webhook    (events are signed with it)
```

Without it every signed call returns `403 This key is read-only`. The Experts
repo already has the runbook: `deploy/RUNBOOK-storefront-signing-secret.md`,
and the signed-write path was exercised against that code on 2026-12-03. The
only thing missing is the value.

Hand the value over by **password manager or in person — not chat.**

---

## 3. Server environment — sportsdata.com

`.env` is per-server. Nothing set on the dev box carries to production.

### Must be SET at go-live

| Variable | Why |
|---|---|
| `PICKS_STOREFRONT_SIGNING_SECRET` | the other half of §2 item 1 — both sides need the same value |
| `PICKS_PURCHASE_API_ACTIVE=true` | otherwise sales are recorded locally and cappers never see them. **Read §5 first** |
| `PICKS_ALLOW_PAW_ON_CARD=true` | unset defaults to **off** while the gateway is enabled. Without it checkout refuses Pay After Win by card outright |
| `PAYPAL_CLIENT_ID`, `PAYPAL_SECRET` | **live** values from the PayPal dashboard. The dev box has sandbox ones; they do not carry (§7) |
| `PAYPAL_MODE=live` | puts token packs **and** InsideScore checkout live in the same instant |
| `PAYPAL_WEBHOOK_ID` | `verifyWebhook()` cannot verify without it |
| `APP_ENV=production`, `APP_DEBUG=false` | debug pages expose config and stack traces |

**`PICKS_ALLOW_PAW_ON_CARD` has a precondition.** `picks:collect-paw` must be
running on that server's scheduler. The flag lets a hold be placed; the
collector is the only thing that ever captures or releases it. Confirm first:

```bash
sudo -u www-data php artisan schedule:list | grep collect-paw
```

### Must be ABSENT or false in production

| Variable | What it does if set |
|---|---|
| `PICKS_ALLOW_UNPAID_RECORD` | reopens a route that hands out picks for free |
| `PICKS_ALLOW_SAMPLE_PRICING` | prices picks from a bundled fixture — **real cards charged invented amounts** |
| `PICKS_SAMPLE_WHEN_EMPTY` | shows invented picks with real Buy buttons |

The last two are on the dev box deliberately and are dangerous with a live
gateway.

### Confirm the picks connection is the graded database

Not verifiable from a workstation — the RDS endpoint is a private VPC address.
One command on the box settles it:

```bash
sudo -u www-data php artisan picks:db-check
```

Expect `database = sd_experts_stgdb`, `username = odds_stg`. Anything else and
the collector finds no graded rows, reports `waiting`, and PAW is quietly free.

---

## 4. Where the dev box stands today

For contrast, so nothing here is mistaken for a production reading:

```
APP_ENV                    local
ANET_ENV                   sandbox
ANET_ENABLED               true
PAYPAL_MODE                sandbox
paypal client_id           NOT SET
paypal webhook_id          NOT SET
catalogue_api_active       true
purchase_api_active        false
storefront_api_key         set
storefront_signing_secret  NOT SET
allow_paw_on_card          true
allow_unpaid_record        NULL
sdxperts_api_base          https://sportsdataexperts.test
```

---

## 5. New 2026-12-17 — token colour never reaches the Experts app

**This is the one thing on this page nobody has seen before.** It changes what
cappers are paid, and it has to be fixed before §3's
`PICKS_PURCHASE_API_ACTIVE=true`.

### The rule

A pick bought with **cash or Green tokens** earns the capper a cut. One bought
with **Yellow or Blue** does not — they are playbucks, no money came in for
them, so there is nothing to pass on. One token is one dollar.

Documented at `docs/picks/tokens-rules.md`, section *"What a capper earns on"*.

### This side already enforces it

`picks_orders` carries the split per line — `cash_cents`, `tokens_green`,
`tokens_yellow`, `tokens_blue` — and `PicksOrder::capperBasisCents()` is
`cash_cents + tokens_green × 100`.

### The Experts app has no idea

`record_purchase` builds its row from a fixed whitelist: `order_ref`,
`member_ref`, `pick_id`, `group_key`, `purchase_type`, `amount_cents`,
`currency`, `payment_ref`. Nothing else.

Searching `application/controllers/Api.php` and `deploy/sql-storefront-api.sql`
for `channel`, `token`, `green`, `yellow`, `blue` or `tender` returns **zero
hits in either file**.

So `sd_purchases.amount_cents` is the full price, and `Admin::capper_sales()`
sums exactly that:

```sql
SUM(sd.amount_cents) / 100  AS gross
GROUP BY sd.ecapper_id
```

A $30 pick paid entirely in Blue reports **$30 of capper gross upstream** while
this side says the basis is **$0**.

Nothing has been sent yet, so no report is wrong today. Turning reporting on is
what makes it wrong.

### What needs doing in the Experts repo

- [ ] Add `cash_cents`, `tokens_green`, `tokens_playbucks` to `sd_purchases`, nullable — old rows have no split
- [ ] Read all three in `record_purchase`, defaulting to `amount_cents` in cash when absent, so existing callers are unchanged
- [ ] Change `capper_sales` gross to `cash_cents + tokens_green`, falling back to `amount_cents` where the split is null
- [ ] Carry the Green/Yellow/Blue rule into that repo's own notes

The sportsdata.com side already holds every number. Sending them is a small
change to `StorefrontCatalogueService::recordPurchase()` — Ian's, not yours.

### ⚠ Collision with prompt 2

`prompt-devexperts-settle-purchase.md` carries the hard rule:

> **No schema change.** Every column needed already exists.

That was true when it was written and **is no longer true.** The capper share
cannot be computed correctly without the three columns above. Whoever runs that
prompt needs to know the rule has been superseded, or they will correctly refuse
to add them.

---

## 6. Also confirmed 2026-12-17 — `settle_purchase` still does not exist

Already known; repeated here because it is in the same path and easy to lose.

On the Experts branch checked out locally — `feature/picks-matchup-and-delegation`,
in sync with its remote — `Api.php` defines `get_picks`, `record_purchase`,
`get_pick_content` and `get_purchase_results`. There is no `settle_purchase`.
`StorefrontCatalogueService::settlePurchase()` would get a 404.

Consequence: a PAW order is filed `PENDING` upstream and never moves, so
`capper_sales` counts **every PAW order's full amount in gross whether the play
won or lost** — inflating the share of exactly the cappers whose plays lose.

`prompt-devexperts-settle-purchase.md` specifies the fix in full. It has never
been run because it is untestable before the signing secret.

---

## 7. PayPal — sandbox working, production still empty

**Changed 2026-12-17, after this page was first written.** Sandbox credentials
for the PayPal app named **ODDS** arrived and are now on the dev box only.

| | Dev box | Production |
|---|---|---|
| `PAYPAL_MODE` | `sandbox` | — |
| `PAYPAL_CLIENT_ID` | set | **not set** |
| `PAYPAL_SECRET` | set | **not set** |
| `PAYPAL_WEBHOOK_ID` | **not set** | **not set** |

`.env` is per-server and gitignored, so none of this carries anywhere. You will
need separate **live** credentials from the PayPal dashboard at go-live, in the
server environment only.

### Verified against PayPal's own servers, not just configured

| Check | Result |
|---|---|
| OAuth to `api-m.sandbox.paypal.com` | **token returned** |
| Real order created for the $25 pack | id `0BH0424246187263Y`, **2500 cents** |
| Tokens credited by that | **none** — 0 ledger `PP-%` entries, balances unchanged |
| SDK renders on the member page | 1 script tag, `SD_PAYPAL` present |
| **Secret in page source** | **absent** — client id only, which is public by design |
| Token test suite | 56 passed |

**Still unproven:** an actual capture. That needs a sandbox buyer account
signing in through PayPal's own UI. The guards around capture — amount match,
currency match, `COMPLETED` status, double-credit — are covered by nine tests
with a mocked client, but the round trip itself has never run.

### This also lit up InsideScore checkout

`/insidescore/checkout` previously displayed *"Online checkout is coming soon —
contact mjr@sportsdata.com"*, because it is gated on the same `client_id`. It
now renders live PayPal buttons in sandbox. Nothing real can be charged there,
but the page changed without anyone asking it to — worth knowing if that dev
box is reachable by anyone else.

**One switch drives two surfaces.** `PAYPAL_MODE` is read by both the token
packs on `/token` and the InsideScore checkout at
`/insidescore/checkout` — they share `config/services.php`. Setting it to
`live` puts **both** live in the same instant, and InsideScore checkout has
never taken a real payment either.

**Token purchases have no webhook.** Only InsideScore has one. If PayPal
captures but our capture call dies in flight, the member is charged and no
tokens are credited, and nothing reconciles it afterwards. The double-credit
guard is keyed on the ledger so a manual retry is safe — but somebody has to
notice first. Decision needed: add a webhook, or accept manual reconciliation
and name who watches for it.

---

## 8. Decisions I need from you

1. **A public host for the two webhooks** — staging or production. Both
   receivers are built; neither can be registered without a reachable URL.
2. **Who sets the production Authorize.Net keys**, and when they are
   regenerated. Note that generating a new Signature Key **invalidates the old
   one immediately**, so the `.env` must change in the same breath.
3. **Which branch the deployed devexperts runs.** Everything in §5 and §6 was
   read from the checkout on Ian's machine. If production runs something else,
   both findings need re-checking against it.
4. **PayPal: webhook or manual reconciliation** for token packs (§7).

---

## 9. What is safe about the current state

- `ANET_ENV` points at **sandbox**; the collector stops with "Gateway not
  configured" before reaching a gateway when `ANET_ENABLED` is false.
- Pricing is **server-side** and refuses to price from the sample fixture, so a
  broken catalogue connection cannot charge an invented amount.
- The unpaid-record route is shut, and upstream reporting is off. Each is a
  deliberate gate, not an oversight.
- No card number, expiry or CVV is stored or ever reaches our server —
  Accept.js tokenises in the browser.
- Token packs charge **first** and credit only after capture. The route that
  used to credit without charging now throws.

---

## 10. Other notes addressed to you

Still open, different subject — not folded in here because it is unrelated to
payments:

- `docs/db-changes-2026-11-24.md` — the three 24 Nov migrations, the 876-row
  backfill, and the finding that **three of the twenty-three backlog migrations
  would actually create eight missing tables** rather than fail as duplicates.
  The backlog cannot simply be marked as applied.

---

## Sources consolidated here

`go-live-payments.md` · `picks-payments-blocker-status.md` ·
`prompt-devexperts-signing-secret.md` · `prompt-devexperts-settle-purchase.md` ·
`prompt-devexperts-webhook-registration.md` ·
`prompt-authorizenet-webhook-registration.md` · `picks/tokens-rules.md`

Each remains the authority on its own detail. This page is the index and the
running order.
