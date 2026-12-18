# Payments go-live checklist

Status as of **2026-12-17**. Nothing in this document has been switched on.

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
- [ ] Send the three fields from `StorefrontCatalogueService::recordPurchase()`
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
