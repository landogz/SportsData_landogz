# Payments go-live checklist

Status as of **2026-12-16**. Nothing in this document has been switched on.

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

---

## 4. The switch itself

Only after everything above.

- [ ] `APP_ENV=production`, `APP_DEBUG=false` (debug pages expose config and stack traces)
- [ ] Regenerate production Authorize.Net keys: login id, transaction key, signature key, public client key
- [ ] `ANET_ENV=live`, `ANET_ENABLED=true`
- [ ] Regenerate PayPal live credentials; `PAYPAL_MODE=live`, `PAYPAL_CLIENT_ID`, `PAYPAL_SECRET`, `PAYPAL_WEBHOOK_ID`
- [ ] `php artisan config:cache` after the environment changes
- [ ] One real card for the smallest pack, then refund it
- [ ] One real PayPal purchase, then refund it
- [ ] Confirm `token_ledger_entries` reconciles for both buyers

### Rollback

`ANET_ENABLED=false` stops charges without a deploy: `picks:collect-paw` stops
before the gateway, and the unpaid-record route reopens on the same condition —
so if it is flipped back, check item 1 again.
