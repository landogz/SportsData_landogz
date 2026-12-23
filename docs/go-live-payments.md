# Payments go-live checklist

Status as of **2026-12-19**. Nothing in this document has been switched on.

The hold comes from the WhatsApp message of **2026-12-02**: five items before
card payments go live, and production keys regenerated at go-live.

---

## 1. Where the switch actually happens

`ANET_ENV` and `PAYPAL_MODE` are read per environment. Changing them in the
local `.env` does **not** put the site live — it points the dev box at the
live processors, so testing on `sportsdata-odds.test` would move real money.

Production values belong in the **server environment only**: never in
`config/authorizenet.php`, never in a `.env` committed to the repo, never in
a ticket, a chat message or a screenshot.

The local box should stay on sandbox permanently.

---

## 2. Blockers from 2026-12-02

| # | Item | Status |
|---|---|---|
| 1 | Unpaid record-purchase route | **Closes itself** |
| 2 | Analysis in page source | **Done** |
| 3 | PAW capture / void | **Built, needs live proof** |
| 4 | Sales reporting to experts | **Open** |
| 5 | Webhook registration | **Open — external step** |

### 1. Unpaid record-purchase route — closes itself

`StorefrontPurchaseController::unpaidRecordingAllowed()` returns false as soon
as `authorizenet.enabled` is true, unless `PICKS_ALLOW_UNPAID_RECORD` is set
explicitly. It is not set locally and must **stay unset in production** — a
value of `true` there reopens a route that hands out picks for free.

- [ ] Confirm `PICKS_ALLOW_UNPAID_RECORD` is absent from the production environment

### 2. Analysis in page source — done

`PicksPageService` builds `deliveryCatalogue` with the analysis included only
for picks the member owns, decided server-side from `picks_orders`, never from
anything the page sends.

- [ ] Spot-check on production as a signed-in member who owns nothing: view source, confirm no write-ups

### 3. PAW capture / void — built, needs live proof

`picks:collect-paw` runs every fifteen minutes (`Kernel.php:267`). WIN captures,
LOSS/PUSH/NO PLAY voids. It stops at "Gateway not configured" while
`ANET_ENABLED` is false, so it has never run against a live hold.

- [ ] One real PAW hold through win → capture
- [ ] One real PAW hold through loss → void
- [ ] Confirm the void released rather than refunded (a void moves no money; a refund still costs the per-transaction fee)

### 4. Sales reporting to experts — open

`PICKS_PURCHASE_API_ACTIVE=false` today, so purchases are recorded locally and
never reported to the experts' API. Cappers would not see their sales.

- [ ] Set `PICKS_PURCHASE_API_ACTIVE=true` in production
- [ ] Verify a test sale appears on the experts' side before opening to members

> **Read item 9 before flipping this.** The moment reporting is on, every sale
> is reported at its full price with no record of how it was funded, so the
> experts' capper report counts Yellow and Blue as revenue.

### 5. Webhook registration — open, external

The endpoints exist. What is missing is registering their URLs in the
providers' dashboards:

| Endpoint | Register at |
|---|---|
| `/api/v1/picks/webhooks/authorizenet` | Authorize.Net merchant portal |
| `/api/v1/picks/webhooks/pick-graded` | experts' feed |
| `/api/v1/insidescore/paypal/webhook` | PayPal developer dashboard |

- [ ] Register each URL against the **production** account
- [ ] Set `PAYPAL_WEBHOOK_ID` (unset today — `verifyWebhook()` cannot verify without it)
- [ ] Send one test event per endpoint and confirm a 2xx

---

## 3. Added since 2026-12-02

### 6. Free token grant — closed 2026-12-16

`MemberCenterService::buyTokens()` credited a pack and wrote the order as paid
without charging anything. Any signed-in member could mint spendable balance,
and Green counts as real money toward capper payouts. It now throws;
`TokenPurchaseService` charges first and credits only after capture.

- [ ] Confirm no production member holds tokens acquired through the old route

### 7. PayPal token purchases have no webhook

Only InsideScore has a PayPal webhook. If PayPal captures but our capture call
dies in flight, the member is charged and no tokens are credited, and nothing
reconciles it afterwards. The double-credit guard is keyed on the ledger, so a
manual retry is safe — but somebody has to notice first.

- [ ] Decide: add a PayPal webhook for token packs, or accept manual reconciliation and document who watches for it

### 8. Dev-only switches that must be OFF

Both were turned on locally on 2026-12-16 and are **dangerous with a live
gateway**. `PICKS_ALLOW_SAMPLE_PRICING` prices picks from a bundled fixture —
real cards charged invented amounts for picks nobody made.

- [ ] `PICKS_ALLOW_SAMPLE_PRICING` — absent or false in production
- [ ] `PICKS_SAMPLE_WHEN_EMPTY` — absent or false in production

### 9. Token colour does not survive the wire to the Experts app

Found 2026-12-17. **Blocks item 4.**

Marc's rule: a pick bought with **cash or Green** earns the capper a cut; one
bought with **Yellow or Blue** does not, because no money came in for it.

This app already enforces it. `picks_orders` carries the split per line
(`cash_cents`, `tokens_green`, `tokens_yellow`, `tokens_blue`), and
`PicksOrder::capperBasisCents()` is `cash_cents + tokens_green * 100`.

The Experts app has no idea. `record_purchase` builds its row from a fixed
whitelist — `order_ref`, `member_ref`, `pick_id`, `group_key`,
`purchase_type`, `amount_cents`, `currency`, `payment_ref` — and nothing else.
Searching `Api.php` and `sql-storefront-api.sql` for `channel`, `token`,
`green`, `yellow`, `blue` or `tender` returns **zero hits in either file**.

We do send `channel` (`card` / `token`) from `StorefrontCatalogueService:268`.
It is never read upstream. It could not carry the rule anyway — it is one flat
value and cannot tell Green from Blue.

So `sd_purchases.amount_cents` is the **full price**, and the capper report
(`Admin.php` → `capper_sales`) sums exactly that:

```sql
SUM(sd.amount_cents) / 100  AS gross
GROUP BY sd.ecapper_id
```

A $30 pick paid entirely in Blue reports **$30 of capper gross upstream** while
this side correctly says the basis is **$0**. Two systems, two numbers, nothing
to reconcile them with — the colour never crossed the wire.

Nothing has been sent yet (`PICKS_PURCHASE_API_ACTIVE=false`), so no report is
wrong today. Turning item 4 on is what makes it wrong.

The fix is a change to the **Experts repo**, not this one. This side already
holds every number it would need to send:

- [ ] Add `cash_cents`, `tokens_green`, `tokens_playbucks` to `sd_purchases` (nullable — old rows have no split)
- [ ] Read all three in `record_purchase`, defaulting to `amount_cents` in cash when absent, so existing callers are unchanged
- [ ] Change `capper_sales` gross to `cash_cents + tokens_green`, falling back to `amount_cents` where the split is null
- [x] Send `capper_basis_cents` (cash + green, in cents) from `StorefrontCatalogueService::recordPurchase()`; omitted when the split is unknown. It replaces the three separate fields above
- [ ] Carry the rule into the Experts repo's own notes — here it lives only in `docs/picks/tokens-rules.md` ("What a capper earns on"), which nobody working on that side reads

**This collides with an existing prompt.** `prompt-devexperts-settle-purchase.md`
carries the hard rule *"No schema change. Every column needed already exists."*
That was true when it was written and is no longer true: the capper share cannot
be computed correctly without the three new columns above. Whoever runs that
prompt needs to know the rule has been superseded, or they will correctly refuse
to add them.

### 10. `settle_purchase` is specced but not built

Confirmed 2026-12-17. **Already known** — recorded here because it sits in the
same reporting path and nothing on this checklist pointed at it.

`StorefrontCatalogueService::settlePurchase()` posts to a `settle_purchase`
endpoint that does not exist yet. On the Experts branch checked out locally —
`feature/picks-matchup-and-delegation`, in sync with its remote — `Api.php`
defines `get_picks`, `record_purchase`, `get_pick_content` and
`get_purchase_results`, and nothing else. That call would 404.

This is not a discovery. `docs/prompt-devexperts-settle-purchase.md` specifies
the endpoint in full, and `picks-payments-blocker-status.md` lists it as
prompt 2 of 4. It has simply never been run, because it is untestable until
the signing secret exists (prompt 1).

Without it, a PAW order is filed `PENDING` upstream and never moves, so
`capper_sales` counts **every PAW order's full amount in gross whether the play
won or lost** — inflating the share of any capper whose plays lose.

- [ ] Run prompt 1 (signing secret) — `settle_purchase` is untestable before it
- [ ] Run `prompt-devexperts-settle-purchase.md` against the Experts repo
- [ ] Exercise one PAW settlement end to end once item 4 is on — a silent 404 here leaves every PAW order counted at full gross forever

---

### 11. Eric's MR review — 2026-12-18

Eric reviewed the Picks MR and cleared it to merge and deploy **with payments
off**: blockers 1–4 properly fixed, defaults safe. He found two things that had
to be fixed before card payments are turned on. Both were real, both are fixed
in `33e38424`, and both are covered by tests that fail against the old code.

**A. A declined card unlocked paid picks.** `AuthorizeNetWebhook::handle()`
took the status from `eventType` alone and never read `payload.responseCode`.
Authorize.Net sends `authcapture.created` for a transaction its fraud filter
declined — `responseCode` 2, with a real transaction id — so the order became
`captured` and the buyer owned the pick. `mayMoveTo()` also allowed
`failed → captured`, so an order already written off could be flipped to paid.

Now a `responseCode` present and not 1 is never acted on, whatever the event
says; an absent one may still release a void or refund but never a capture or
an authorisation; and `failed` is terminal for webhooks.

**B. A charge that timed out was thrown away.** On `unreachable` or
`bad_response` the card may well have been charged. Those rows were marked
`failed` with no transaction id, which put them beyond every recovery path at
once — `picks:reconcile-orders` only scans `pending`, and the webhook matches
on transaction id. They now stay `pending`, which lands them in reconcile's
"reached the gateway and was never recorded" list.

Two consequences, both deliberate: the tokens are **not** handed back on an
unresolved charge (the order is still live, and returning them on a charge that
did go through leaves the member with their tokens *and* a debited card), and
the member is told `payment_unconfirmed`, not that the payment failed.

**Also fixed from the same review:**

- Nothing stopped buying the same pick twice — in one cart, or one already
  owned. Both are now refused (`duplicate_in_cart`, `already_owned`). The
  ownership check counts `captured`, `authorized` and `pending` only, so a
  refunded, voided or failed order still allows a repurchase.
- `picks:collect-paw` logged a failure every 15 minutes while the gateway was
  off, with no holds in the system. It now exits cleanly when there is nothing
  to settle, and still fails loudly when holds are waiting.

**Still open from that review — needs a decision, not a guess:**

- `idempotency_key` exists on `picks_orders` as a unique column and is still
  never written. The duplicate guard above covers the harm Eric named, but it
  does not protect against the same cart being submitted twice in the same
  instant (a double-click, a retry). Doing that properly needs a key the
  **page** supplies and reuses across retries; deriving one server-side from
  member + pick would permanently block legitimate repurchases after a refund.
  Left undone on purpose.

### 12. The ownership guard cannot see legacy purchases

Found while checking whether the Experts app needed matching changes for
item 11. It did not — but this turned up.

The `already_owned` guard added in `75e099ea` reads local `picks_orders` only.
The legacy `POST /api/v1/picks/record-purchase` writes **no local row at all**
— it calls `recordPurchases()` straight through to the Experts app. So a pick
acquired that way is invisible to the guard, and could in principle be bought
again by card.

**Largely self-limiting.** `unpaidRecordingAllowed()` falls back to
`! config('authorizenet.enabled')`, so the legacy route closes itself the
moment cards go live. That leaves one residual window: picks bought through
the legacy path *before* go-live that are still on sale *after* it. Narrow,
because picks are tied to games — but not zero for packages sharing a
`group_key`, which outlive a single fixture.

**The Experts app cannot answer this today.** `get_purchase_results` is
settlement-only (`WHERE p.is_done = 'Y'`, filtered by grading date), so it
cannot say whether a member owns an *ungraded* pick currently on sale.
Closing the gap properly would need a new "what does this member own"
endpoint upstream.

Not recommending that. The window is small, it shuts permanently at go-live,
and a new endpoint on the money path carries more risk than the case it
covers. Recorded so the decision is visible rather than forgotten — if
packages are found spanning the go-live date, revisit it.

**What the Experts app did NOT need.** Checked and confirmed, so nobody
repeats the work:

- `record_purchase` is already idempotent on `(source, order_ref)` — it checks
  before inserting and returns `duplicate: true`, re-checking on insert race.
  Item 11's fix B means a sale can now be reported days late and possibly
  twice; neither double-counts capper revenue.
- `pending` is deliberately absent from `SalesLedgerService::BILLABLE`, so an
  unresolved order is not reportable until a person moves it to `captured`.
  The existing retry endpoint then covers it. No new endpoint needed.
- The `responseCode` check, the duplicate guard and the `collect-paw` reorder
  never cross the wire.

**Eric's heads-up, not a bug:** after deploy, `/picks` shows analysis only for
picks bought by card. While payments are off, anyone buying through the old
record-only path sees "Analysis posting soon."

His message was cut off mid-sentence at "the `settle_purchase` MR on the
experts side, Marc's…" — the rest of that list has not been read.

### 13. Eric's second review — 2026-12-19

He confirmed the fixes from item 11, answered the open questions, and raised
five more. All are done. Commits `1cd813c2`, `e2a8aadb`, `4e5bb125`,
`fa456752`.

**His answers to the open questions:**

- Tokens on an unresolved charge: keep them spent — but closing the order has
  to give them back, which it did not. That became item 2 below.
- "Could not confirm" wording: agreed.
- The old `/record-purchase` ownership gap (§12): agreed, not worth a new
  endpoint.
- `idempotency_key`: the page mints one per checkout attempt, reuses it on a
  retry, mints a new one after a definite decline, and a repeat returns the
  original result. Built to that spec.
- The truncated tail of his first message was: *"…the signing secret (I'll set
  both ends), the `settle_purchase` MR on the experts side, Marc's sign-off,
  and new Authorize.Net keys at go-live."*

**1. Opening ledger entries — done.** Balances predating
`token_ledger_entries` had nothing in the ledger accounting for them, so
`reconcile()` reported a mismatch for every such member, permanently and
identically to a real bug. `tokens:opening-balances` writes one `opening`
entry per member per colour for whatever the ledger does not explain. Reports
by default, writes with `--write`. **Not yet run anywhere** — it reports 3
holders locally, 2 needing an entry.

**2. Stuck orders with tokens — done.** `--abandon` marked rows failed
without returning the tokens. New `OrderCloseoutService` is the single path
for writing an order off, reads what is owed out of the ledger, and is
idempotent by netting spends against reversals. The at-risk report now shows
the card amount and the tokens rather than the list price — a part-token cart
was reporting a figure that never appears in the portal.

**3. Held for review — done, and it was a regression I introduced.** Making
`failed` terminal closed the declined-card exploit but also trapped
`responseCode` 4: checkout wrote those as failed, so a reviewer's later
approval could never apply. They now stay pending with the transaction id
kept, and the webhook handles `fraud.approved`, `fraud.declined` and
`fraud.held`.

> **Open question for Eric.** `fraud.approved` is allowed to apply with no
> `responseCode`, on the reasoning that for a `*.created` event the name says
> only that a transaction was attempted — which is why the code must be read —
> whereas for a review decision the name *is* the decision. A code that
> contradicts the name still blocks it. **Whether these payloads carry
> `responseCode` at all is not confirmed against a real delivery.** If they
> do, this can be tightened to require 1.

**4. Token packs by card — done.** The charge ran before anything was saved,
so a failure in between left a charged card with no row. The order is now
written pending before the gateway is touched and settled afterwards. A
decline closes it; an unresolved or held outcome leaves it pending.

**5. Token checkout off switch — done.** `PICKS_TOKEN_CHECKOUT_ACTIVE`, off by
default, enforced in `CheckoutService` rather than at the edge. Deliberately
not built with the `$picksFlag()` helper, which falls back to
`PICKS_API_ACTIVE` — inheriting is the coupling the switch exists to break.

**One mistake worth recording.** The first implementation of the opening
entries used `TokenLedgerService::credit()`, which moves the balance as well
as writing the entry — a member holding 58 ended up with 116. The test
asserting the balance never changes caught it. The fix is `recordOpening()`,
the one ledger write that deliberately does not move a balance: the tokens are
already in the column, only the entry explaining them is missing.

## 4. The switch itself

Only after everything above.

- [ ] `APP_ENV=production`, `APP_DEBUG=false` (debug pages expose config and stack traces)
- [ ] Regenerate production Authorize.Net keys: login id, transaction key, signature key, public client key
- [ ] `ANET_ENV=live`, `ANET_ENABLED=true`
- [ ] Regenerate PayPal live credentials; `PAYPAL_MODE=live`, `PAYPAL_CLIENT_ID`, `PAYPAL_SECRET`, `PAYPAL_WEBHOOK_ID`
- [ ] **Do not run `config:cache`.** A `.env` edit takes effect on the next
      request. Parts of this app call `env()` outside `config/`, and caching
      config makes those return nothing — it has already 500'd `/picks` and
      killed the WeatherAPI key. If a change does not take, `config:clear`.
      See `docs/server-rebuild-ubuntu-2026.md` ("Config is not cached").
- [ ] One real card for the smallest pack, then refund it
- [ ] One real PayPal purchase, then refund it
- [ ] Confirm `token_ledger_entries` reconciles for both buyers

### Rollback

`ANET_ENABLED=false` stops charges without a deploy: `picks:collect-paw` stops
before the gateway, and the unpaid-record route reopens on the same condition —
so if it is flipped back, check item 1 again.
