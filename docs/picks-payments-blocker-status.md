# Picks payments — blocker status

Updated **2026-12-07**. The work sits on branch `development`, open as
MR !1623 (Draft) and not merged to `main`. **Nothing is live.** The go-live hold from the
2026-12-02 group review stands, and production keys are still to be
regenerated at go-live.

Every state below was checked against the running code, not recalled.

---

## The five review items

| # | Item | Status | Blocked on |
|---|---|---|---|
| 1 | Unpaid record-purchase route | **Closed** | — |
| 2 | Analysis in page source | **Closed** | — |
| 3 | PAW capture / void | **Built, open on dev** | same flag on the live server |
| 4 | Sales reporting to experts | **Built, cannot send** | signing secret (Eric) |
| 5 | Webhook registration | **Receivers built, neither registered** | public host · portal · secret |

### 1 — Unpaid record-purchase route · closed

`POST /api/v1/picks/record-purchase` recorded a sale and asked for no money,
and the page fell back to it whenever the card form had not loaded. It is now
gated and returns **410** while the gateway is enabled.

Verified: `unpaid recording allowed: no (route returns 410)`.

### 2 — Analysis in page source · closed

The paid write-up was in the HTML for anyone who viewed source. Delivery is now
server-side on entitlement (`PicksEntitlementService`), with
`GET /api/v1/picks/delivered` for the owned list. Each order also keeps a
snapshot of what was bought, so a buyer keeps their write-up after the pick
rotates out of the live catalogue — and so a grading dispute can be settled
against the text as it read at the moment of sale.

### 3 — PAW capture / void · built, one gate still shut

`picks:collect-paw` captures a winning hold and voids the rest, scheduled
**every 15 minutes**:

```
picks:collect-paw   */15 * * * *
```

- `WIN` → capture · `LOSS`, `PUSH`, `NO PLAY` → void · ungraded → wait
- gated on `is_done`, not `outcome_wl` alone — four rows in the experts dev
  database carry an outcome while still ungraded, two of them `WIN`
- handles both grading vocabularies (`WIN`/`LOSS` and `W`/`L`/`P`)
- a hold that keeps failing is **parked** after 5 attempts and reported every
  run, rather than retried 96 times a day
- a failed settle stays `authorized` and the command exits non-zero

**The gate, now open on dev:** PAW by card was refused at checkout, because
`PICKS_ALLOW_PAW_ON_CARD` unset defaults to off while the gateway is enabled —
correct while nothing captured the holds. The collector exists now, so that
flag was the one thing its shipping was meant to open. Set on the dev box
2026-12-07; verified `PAW by card allowed: YES`.

**It does not carry to production.** `.env` is per-server, so the same line has
to be set wherever the live site runs — see the go-live steps below.

```
PICKS_ALLOW_PAW_ON_CARD=true
```

The flag and the scheduled collector are a pair. If `picks:collect-paw` is
ever removed from the scheduler, turn this back off in the same change, or PAW
by card becomes free again.

### 4 — Sales reporting to experts · built, cannot send

Capper attribution already existed upstream and needed nothing built:
`sd_purchases.ecapper_id` is resolved there from the pick's own row, and
**Admin → Capper Sales** already groups on it.

What was missing was the status lifecycle. A PAW sale is filed `PENDING` and
nothing ever moved it, so that report counted every PAW order's full amount as
gross whether the play won or lost — inflating the share of any capper whose
plays lose. The collector now reports `SETTLED` or `VOID` after the gateway
confirms.

Two things stop anything arriving:

- `PICKS_PURCHASE_API_ACTIVE` is **off**, so sales are written to local JSON
  files (`storage/app/fixtures/picks/purchases/`, nine test rows from
  2026-12-02 that never left the machine)
- `PICKS_STOREFRONT_SIGNING_SECRET` is **not set**, and the experts key has no
  `signing_secret` either

The endpoint it calls, `POST api/settle_purchase`, does not exist upstream yet.

### 5 — Webhook registration · receivers built, neither registered

These are **two different webhooks**, routinely confused:

| | Receiver | State |
|---|---|---|
| Authorize.Net payment events | `/api/v1/picks/webhooks/authorizenet` | built, not registered |
| Experts `pick.graded` | `/api/v1/picks/webhooks/pick-graded` | built, not registered |

Both verify a signature over the raw body before parsing, and both are
idempotent. Each needs a **publicly reachable host** — neither can be
registered against localhost.

A bug found while writing this up and fixed: the Authorize.Net receiver
returned 4xx on two paths. Authorize.Net retries anything that is not a literal
200 ten times and then marks the webhook **inactive**, with no documented way
to reactivate it. One customer-profile notification would have taken the
endpoint down for every event afterwards, captures included.

---

## The dependency that gates the most

**One empty column upstream** — `api_keys.signing_secret` on devexperts —
blocks four things at once:

```
signing_secret  ──┬── record_purchase        (sales + capper share)
                  ├── get_pick_content       (upstream delivery)
                  ├── get_purchase_results   (reconciliation)
                  └── pick.graded webhook    (events are signed with it)
```

It is a **one-column update**, not a build. The experts repo already has a
runbook for it (`deploy/RUNBOOK-storefront-signing-secret.md`), which records
that the signed-write path was exercised against that code on 2026-12-03 and
that the only thing missing is the secret.

Owner: **Eric** (SSH + database on devexperts). Hand-over by password manager
or in person — not chat.

---

## Prompts ready to run

In `docs/`, in dependency order:

| Order | Prompt | Target |
|---|---|---|
| 1 | `prompt-devexperts-signing-secret.md` | devexperts — the column above |
| 2 | `prompt-devexperts-settle-purchase.md` | devexperts — new endpoint + net capper share |
| 3 | `prompt-devexperts-webhook-registration.md` | devexperts — `pick.graded` + drain cron |
| — | `prompt-authorizenet-webhook-registration.md` | Authorize.Net portal (sandbox first) |

Each records the traps found while writing it, including two that would have
bitten: a cron job on devexperts cannot see the php-fpm database credentials,
and their webhook sender delivers **unsigned** when its URL-to-secret lookup
misses.

---

## Refund policy — decided 2026-12-07 (Ian)

**PREPAID is non-refundable. PAW is the only loss mechanic.** A prepaid pick
that loses is final sale; a PAW pick that loses has its hold released. There is
no card refund on a losing play, which answers what was previously the biggest
open commercial question here.

This matters more than it sounds, because it removes a merchant-account risk
rather than managing one:

| | Mechanic | Cost to us |
|---|---|---|
| PREPAID loses | nothing happens — final sale | $0 |
| PAW loses | `voidTransaction` on an uncaptured hold | gateway per-transaction fee only, **no refund ratio** |
| Exceptional refund | by hand in the Authorize.Net portal | the amount plus fees, at negligible volume |

Had "replenished" meant a card refund on prepaid, the refund rate would track
the loss rate, against informal acquirer guidance of 5–7% of gross volume
before reserves, caps or termination. Any plausible loss rate for a picks
product is multiples of that, so the policy is what mattered, not the exact
figure. It does not mean a refund, so refund volume is ordinary customer
service and poses no ratio risk.

> **No measured loss rate exists in this repo.** An earlier version of this
> page put it "near 45%", derived from an assumed ~55% win rate that came from
> nowhere in this project. It was never measured and should not be quoted. The
> only graded picks reachable from a workstation are 7 fixture rows
> (4 W / 2 L / 1 P). A real figure needs the experts history on the server. A void
never reaches that ratio at all, which is why the gateway has `void` and
deliberately has **no refund method** ([`AuthorizeNetGateway`](../app/Services/Payments/AuthorizeNetGateway.php)).
A refund is detectable (`net.authorize.payment.refund.created` → `refunded`)
but not issuable from our code. Keep it that way.

**A void is not free.** It moves no money, but Authorize.Net's fee definitions
charge the per-transaction fee on charges, refunds, voids and declines alike —
10¢ on Gateway Only. `picks:collect-paw` voids every losing hold, so budget a
dime per released hold rather than zero.

### The gap this opened, now closed

Non-refundable shifts the exposure from the **refund ratio** to the **dispute
ratio**, which is policed far harder — Visa's VAMP merchant threshold is around
0.9–1.5%, against 5–7% informal guidance for refunds. A chargeback costs the
amount, a per-dispute fee, and ratio. Instantly-delivered digital goods that are
final sale, with nothing at checkout saying so, is the standard route from "I
didn't like the pick" to a dispute.

There was **no refund wording anywhere in the picks views**. There is now — two
rules, because there are two products, and a blanket "all sales final" would
have been false for PAW:

| Product | What the buyer is told |
|---|---|
| Pre-Paid | final sale — not refundable once the write-up is delivered |
| Pay After Win | a hold, not a charge — released in full if the play does not win |

Shown in both places a cart can be paid from — the purchase-page checkout block
and the floating cart — and repeated on the receipt, which is what a buyer
still has weeks later when deciding whether to dispute. Both rules render by
default and the cart script narrows to whichever applies
(`addToCart` already refuses a cart that mixes the two); if the script never
runs the buyer sees both rather than none.

The wording says **"does not win"** rather than "loses" deliberately: the
collector captures on `WIN` only, so a push or a no-play releases the hold too,
and the sentence has to match what the money actually does.

This completes the pair. The evidence half was already built: each order stores
a snapshot of exactly what was bought at the moment of sale
([`CheckoutService::snapshot`](../app/Services/Picks/CheckoutService.php)). That
snapshot plus the stated terms is what represents a dispute successfully.

---

## Open decisions — Marc

1. **PUSH and NO PLAY on a PAW hold.** Currently voided, which the experts API
   already agrees with — its `billable` is `PAW && WIN`. Worth confirming
   rather than assuming.
2. **Mixed-capper packages.** Every multi-leg package in the data has one
   capper, so attribution is right today, but nothing enforces it. If mixed
   packages are allowed, the share split needs a rule.
3. **A hold that expires before its play grades** — re-authorise, or write off?
4. **Sign-off on the sale terms wording** — the sentences are written and live
   on the branch (see above). Marc's call whether the wording stands as
   drafted.

## Go-live steps — Eric

1. **Set the signing secret** on the experts `api_keys` row — the one-column
   update above, which unblocks four things at once. Runbook:
   `deploy/RUNBOOK-storefront-signing-secret.md`. Hand the value over by
   password manager or in person, not chat.

2. **Set `PICKS_ALLOW_PAW_ON_CARD=true` in the live server's `.env`.**

   ```
   PICKS_ALLOW_PAW_ON_CARD=true
   ```

   Without it the checkout refuses Pay After Win by card outright, with
   "Pay After Win cannot be paid by card yet." Unset, it defaults to **off**
   whenever the gateway is enabled — a deliberate guard from when nothing
   captured the holds, so on a fresh server the safe default is also the wrong
   one once we are live. It is already set on the dev box; `.env` is
   per-server, so that does not carry.

   **Precondition:** `picks:collect-paw` must be running on that server's
   scheduler (`*/15 * * * *`). The flag and the collector are a pair — the
   flag lets a hold be placed, the collector is the only thing that ever
   captures or releases it. Confirm the scheduler is alive there before
   setting it:

   ```bash
   sudo -u www-data php artisan schedule:list | grep collect-paw
   ```

3. **Confirm production's picks connection is the graded database.** The deploy
   docs say it is (`sd_experts_stgdb` on `sportsdatadb-2`, read as `odds_stg`,
   the same database devexperts grades into as `experts_stg`). Not verifiable
   from a workstation — the RDS endpoint is a private VPC address. One command
   on the box settles it:

   ```bash
   sudo -u www-data php artisan picks:db-check
   ```

   Expect `database = sd_experts_stgdb`, `username = odds_stg`. Anything else
   and the collector finds no graded rows, reports `waiting`, and PAW is
   quietly free.
4. **A public host for the two webhooks**, staging or production.

5. **Who sets the production Authorize.Net keys**, and the regeneration at
   go-live — note that generating a new Signature Key invalidates the old one
   immediately, so the `.env` must change in the same breath.

---

## What is safe about the current state

- `ANET_ENABLED` points at **sandbox**. The collector stops with "Gateway not
  configured" before reaching a gateway when it is off.
- Pricing is **server-side** and refuses to price from the sample fixture, so a
  broken catalogue connection cannot charge an invented amount. It currently
  does refuse — the local experts app is not running, so the catalogue is on
  sample and checkout answers "briefly unavailable".
- The unpaid route is shut, PAW by card is shut, and upstream reporting is off.
  Each of those is a deliberate gate, not an oversight.
- No card number, expiry or CVV is stored or ever reaches our server —
  Accept.js tokenises in the browser.
