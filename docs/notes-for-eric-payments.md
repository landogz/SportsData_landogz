# Notes for Eric — picks payments, tokens, and the Experts integration

Consolidated **2026-12-17** by Ian. Supersedes nothing — it collects what was
scattered across six documents and adds two findings from 2026-12-17.

**Revised later the same day**, twice. PayPal sandbox credentials arrived and
were verified against PayPal's servers (§7). Then main was merged, which
brought a working PayPal webhook for token packs — so §7's "no webhook" is
gone — and Marc raised breakage, which is now §8. Sections 9–11 are the old
8–10, renumbered.

**Nothing is live.** The hold from the 2026-12-02 group review stands, and
production keys are still to be regenerated at go-live.

**Revised 2026-12-20** after your second review. The five items you raised are
done, and so is the capper basis: the storefront now sends
`capper_basis_cents` with every reported sale, which shrinks the upstream job
in §5 from three columns to one. Your checklist there has been rewritten —
re-read it rather than working from the earlier version.

Every config value quoted here was read from the running application on
**2026-12-20**, not recalled.

---

## 1. The short version

| | |
|---|---|
| **Blocking everything** | the storefront **signing secret** on devexperts — one column, four things unblocked |
| **Needs building upstream** | `settle_purchase` endpoint · one `capper_basis_cents` column on `sd_purchases` |
| **Needs a decision from you** | a public host for two webhooks · who holds the production Authorize.Net keys |
| **Sandbox proven, production empty** | PayPal — sandbox verified end to end 2026-12-17; **no live credentials anywhere** |
| **Unsized** | the Green token float — a real-money liability with no report and no expiry policy (§8) |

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
| 3 | **`capper_basis_cents` column** on `sd_purchases` | `SportsDataExperts` repo | **see §5 — our half shipped 2026-12-20, no prompt written yet** |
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
| `PICKS_TOKEN_CHECKOUT_ACTIVE` | starts token sales — independent of the card gateway, so this is the only thing holding them |

The middle two are on the dev box deliberately and are dangerous with a live
gateway.

`PICKS_TOKEN_CHECKOUT_ACTIVE` is listed for completeness rather than as a
chore: unset already means off, and it deliberately does not inherit from
`PICKS_API_ACTIVE`, so there is nothing to do unless somebody sets it. It is
here so that when picks do go live, turning token sales on is a decision
somebody makes on purpose.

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

For contrast, so nothing here is mistaken for a production reading. Re-read
from the running application on **2026-12-20**:

```
APP_ENV                    local
ANET_ENV                   sandbox
ANET_ENABLED               true
PAYPAL_MODE                sandbox
paypal client_id           set          <- sandbox, arrived 2026-12-17
paypal secret              set          <- sandbox
paypal webhook_id          NOT SET      <- so the webhook rejects everything
catalogue_api_active       true
purchase_api_active        false
token_checkout_active      false        <- new 2026-12-20, see below
storefront_api_key         set
storefront_signing_secret  NOT SET      <- the one that blocks four things
allow_paw_on_card          true
allow_unpaid_record        NULL
sdxperts_api_base          https://sportsdataexperts.test
```

Two of these are the whole story: `storefront_signing_secret` is §2 item 1,
and `paypal webhook_id` is what makes §7's webhook inert.

**`token_checkout_active` is new**, added 2026-12-20 after you pointed out that
token checkout works with the card gateway off. `PICKS_TOKEN_CHECKOUT_ACTIVE`
defaults to **off** and does not inherit from `PICKS_API_ACTIVE`, so there is
nothing to set in production to keep it off — leaving it unset is the safe
state, and turning `PICKS_CATALOGUE_API_ACTIVE` on no longer starts token
sales. It is listed under *Must be ABSENT or false* in §3 for the same reason.

---

## 5. Token colour and the capper cut — our half is now built

> **Updated 2026-12-20.** The storefront now sends the capper basis with every
> sale (`6f93e2a7`). What follows is unchanged in substance — the Experts app
> still cannot use it — but **the upstream job got smaller, and the checklist
> below has been rewritten.** If you read the 2026-12-17 version of this
> section, read the checklist again: it asked for three columns and now asks
> for one.

It still changes what cappers are paid, and it still has to be settled before
§3's `PICKS_PURCHASE_API_ACTIVE=true`.

### The rule

A pick bought with **cash or Green tokens** earns the capper a cut. One bought
with **Yellow or Blue** does not — they are playbucks, no money came in for
them, so there is nothing to pass on. One token is one dollar.

Documented at `docs/picks/tokens-rules.md`, section *"What a capper earns on"*.

### This side already enforces it, and now sends it

`picks_orders` carries the split per line — `cash_cents`, `tokens_green`,
`tokens_yellow`, `tokens_blue` — and `PicksOrder::capperBasisCents()` is
`cash_cents + tokens_green × 100`.

Since `6f93e2a7`, both reporting paths send that figure as
**`capper_basis_cents`**: the checkout itself, and the Retry button on
`/picks-sales`. One pre-computed number rather than the raw split, which is
why the upstream checklist is now one column instead of three.

**It is left off the request entirely when the split cannot be trusted** —
`knownCapperBasisCents()` returns null for a row whose funding does not add up
to its price, and for the legacy unpaid route, which has no split at all. That
distinction is the point: an all-Blue sale reconciles and sends a real `0`,
whereas a row with nothing recorded against its price sends **nothing**, because
a zero there would assert that no money came in when the truth is that nobody
knows. Absent means "use the old behaviour"; `0` means "genuinely no cash or
Green".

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

Rewritten 2026-12-20. Shorter than the version you may have read: because the
storefront sends one pre-computed figure, the Experts app never has to know
what a token colour is.

- [ ] Add **one** nullable column to `sd_purchases` — `capper_basis_cents`. Nullable matters: every existing row has no split, and null has to keep meaning "fall back to the full price"
- [ ] Read `capper_basis_cents` in `record_purchase` when present, and store it. When absent, leave it null rather than writing `amount_cents` into it — a stored fallback cannot later be told apart from a real figure
- [ ] Change `capper_sales` gross to `COALESCE(sd.capper_basis_cents, sd.amount_cents) / 100`, so old rows and callers that do not send it behave exactly as today
- [ ] Carry the Green/Yellow/Blue rule into that repo's own notes, so the column's meaning survives this conversation

Treat `0` and null as different values throughout. `0` is a real all-playbucks
sale that owes the capper nothing; null is an unknown split that must behave as
it does today. Collapsing them is the one mistake that would quietly change
what cappers are paid.

Our side is done — this is now entirely yours.

### ⚠ Collision with prompt 2

`prompt-devexperts-settle-purchase.md` carries the hard rule:

> **No schema change.** Every column needed already exists.

That was true when it was written and **is no longer true.** The capper share
cannot be computed correctly without the column above. Whoever runs that prompt
needs to know the rule has been superseded, or they will correctly refuse to
add it.

Still a collision, but a smaller one than on 2026-12-17: one nullable column,
not three.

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

**Token purchases now have a webhook — but it is inert.** This changed with
the merge of main on 2026-12-17. `PayPalWebhookController` verifies once and
dispatches the same event to both InsideScore and the member centre, so a
token pack whose capture call dies in flight is finished by the webhook
instead of being lost. Refunds and chargebacks take the tokens back.

What stops it working is one missing value:

```php
$webhookId = (string) config('services.paypal.webhook_id');
if ($webhookId === '') {
    return false;          // fails closed - every event rejected 400
}
```

`PAYPAL_WEBHOOK_ID` is unset in every environment, so **every event is
rejected before it reaches either handler**. Failing closed is the right
behaviour — an unverified webhook could credit tokens on a forged payload —
but it does mean the recovery path is built, wired, tested and switched off.

- [ ] Register the webhook in the PayPal dashboard and set `PAYPAL_WEBHOOK_ID`
- [ ] Send one test event and confirm a 2xx rather than a 400

---

## 8. The token float — an open-ended liability nobody has sized

Raised by Marc on 2026-12-17, in the context of gift-card **breakage**: the
share of stored value that is bought and never redeemed. His recollection was
an industry average around 12%.

That matters here because **one token is one dollar**, so unspent tokens are
money taken for a product not yet delivered. It is a liability on the books,
not revenue.

### Only Green is real

| Colour | Column | Breakage costs us |
|---|---|---|
| **Green** | `tokens_purchased` | **yes** — cash came in |
| Yellow | `tokens_bonus` | no — never was money |
| Blue | `tokens_makeup` | no — never was money |

So the exposure is the Green column alone. Dev box today (test data, but the
shape of the report somebody will have to produce):

```
green 228   yellow 70   blue 0   across 3 holders
real-money liability = $228
```

There is **no report of this anywhere** in the application. Producing one is a
sum over a column, but nothing does it today.

### Our design leaks far less than a gift card

Marc's mechanic is that people strand a remainder rather than reach for cash
to top it up. Measured against a real board (picks at 12/14/15/21/28), tokens
only:

```
pack      tokens  spendable  stranded   rate
tok_25        25         21         4    16%
tok_60        60         57         3     5%
tok_140      140         90        50    36%
```

The $25 pack does strand 16%. (The 140 figure is an artefact of a five-pick
board costing only 90 — that rolls to tomorrow, it is not breakage.)

But a gift card strands value because the card is the *only* tender. Picks
checkout takes **tokens and card on the same line**, so a leftover 4 tokens
still buys a $12 pick with $8 on the card. The member never faces the
"reach for more cash" decision as a separate act. The remainder stays
spendable down to the last token.

### Three things that need deciding, none of them yours alone

1. **Tokens never expire.** Verified — no expiry, no dormancy, no mention of
   breakage anywhere in the token services or `docs/picks/tokens-rules.md`.
   That is the member-friendly and legally safest answer, but it was never a
   decision, just an absence. It leaves the Green float open-ended.
2. **Breakage cannot be booked as income on sale.** Under ASC 606 it is
   recognised in proportion to actual redemptions. An accountant's call, not
   ours.
3. **Escheatment.** Some states require unredeemed stored value to be remitted
   — reportedly New York and Georgia in full. I could not verify that against
   a primary source and would not act on it without one. Worth putting to
   whoever handles the company's filings **before** tokens take real money,
   not after.

- [ ] Build a Green-float report before go-live, so the liability is visible
- [ ] Put expiry, ASC 606 and escheatment to Marc and the accountant together

---

## 9. Decisions I need from you

1. **A public host for the two webhooks** — staging or production. Both
   receivers are built; neither can be registered without a reachable URL.
2. **Who sets the production Authorize.Net keys**, and when they are
   regenerated. Note that generating a new Signature Key **invalidates the old
   one immediately**, so the `.env` must change in the same breath.
3. **Which branch the deployed devexperts runs.** Everything in §5 and §6 was
   read from the checkout on Ian's machine. If production runs something else,
   both findings need re-checking against it.
4. **How long unspent tokens stay on the books** (§8). Not a technical
   question — it decides a liability, and nobody has made the call.

---

## 10. What is safe about the current state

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

## 11. Other notes addressed to you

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
