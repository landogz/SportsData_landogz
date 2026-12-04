# Prompt for devexperts — `POST api/settle_purchase` + net capper share

Run this in the `SportsDataExperts` repo (CodeIgniter 3, PHP 7.4, branch off
`origin/master`). It closes a gap your own `deploy/STOREFRONT-API.md` already
records under **Known gaps**:

> **No refund or void path yet.** `sd_purchases.status` has `VOID`, but nothing
> sets it. A cancelled order has to be voided by hand today.

---

## Why this is needed

Capper share is computed in `Admin::capper_sales()` by grouping `sd_purchases`
on `ecapper_id`. That part already works and needs no change to its
attribution — `record_purchase` resolves `ecapper_id` server-side from the
pick's own row, so it cannot be spoofed by the storefront.

The problem is the **status lifecycle**, which never completes for Pay After
Win:

| Written by | Transition |
|---|---|
| `record_purchase` | PREPAID → `SETTLED`, PAW → `PENDING` |
| `get_pick_content` | `PENDING` → `DELIVERED` |
| *nothing* | → `BILLABLE`, → `VOID`, PAW → `SETTLED` |

A PAW order is filed `PENDING` — correctly, because at sale time the card is
only authorised and nobody owes anything yet. But nothing ever moves it off
`PENDING`, so `capper_sales` counts **every PAW order's full `amount_cents` in
gross whether the play won or lost**. That overstates the share of any capper
whose plays lose, which is the opposite of what the page is for.

sportsdata.com now settles those holds itself (`picks:collect-paw`, daily
07:00 ET): it captures the card when the play wins and voids the hold when it
loses, pushes or is a no-play. It needs somewhere to report the result.

---

## Part 1 — `POST api/settle_purchase`

Add to `application/controllers/Api.php`, next to `record_purchase`. No
`routes.php` entry is needed — CI's default routing already maps
`api/settle_purchase` to `Api::settle_purchase`, the same way
`api/record_purchase` works today.

### Contract

```
POST api/settle_purchase
X-API-KEY, X-SD-TIMESTAMP, X-SD-SIGNATURE     (via _require_signed_request)

{
  "order_ref":    "O261204071501AB3C",   required
  "member_ref":   "m-77",                required
  "status":       "SETTLED" | "VOID",    required
  "outcome":      "WIN",                 optional, audit only
  "payment_ref":  "80063769234",         optional, the gateway transaction
  "amount_cents": 2500,                  optional, for the mismatch check below
  "settled_at":   "2026-12-04 07:15:02"  optional, ET; default now()
}
```

Follow the existing house style exactly: `_require_signed_request()` first,
then `_json_body()`, `_str()`, `_fail()` / `_ok()`, and `_format_purchase()`
for the response body.

### Rules

1. **Guard with `_require_signed_request()`**, not `_require_api_key()`. This
   moves money in the ledger and must be a signed write, like
   `record_purchase`.

2. **Look the order up by `source` + `order_ref` + `member_ref`**, the same
   three as `get_pick_content`, so an order for one member can never be
   settled by another. 404 if there is no match.

3. **Only PAW orders.** A PREPAID order is already `SETTLED` at sale time;
   settling it again is a bug on the caller's side, not a no-op. Return 409
   with a message saying so.

4. **Refuse backwards and conflicting transitions.** This is the important
   one. Allow only:

   | From | To | Result |
   |---|---|---|
   | `PENDING`, `DELIVERED`, `BILLABLE` | `SETTLED` | update |
   | `PENDING`, `DELIVERED`, `BILLABLE` | `VOID` | update |
   | `SETTLED` | `SETTLED` | 200, `"duplicate": true`, no write |
   | `VOID` | `VOID` | 200, `"duplicate": true`, no write |
   | `SETTLED` | `VOID` | **409, no write** |
   | `VOID` | `SETTLED` | **409, no write** |

   A settled sale that later flips to void (or the reverse) means the two
   sides disagree about whether money was taken. That needs a person, so fail
   loudly rather than letting the last caller win.

5. **Idempotent by `order_ref`**, matching `record_purchase`. The caller
   retries after a failed run, so a repeat must be a 200 with
   `"duplicate": true` and no second write — never a 500 and never a double
   count.

6. **Do not trust `amount_cents` as the amount.** The ledger's own
   `amount_cents` stays authoritative. If the field is sent and differs from
   the stored value, return 409 and change nothing — it means the two sides
   disagree about the price, which is worth surfacing rather than silently
   overwriting.

7. **On `SETTLED`:** set `status`, `settled_at` (from the request, else
   `date('Y-m-d H:i:s')`), and `payment_ref` when one is sent and the column
   is empty. **On `VOID`:** set `status`, leave `settled_at` NULL — nothing
   was collected, and a null there is what makes "settled" mean "paid".

8. Return the updated row through `_format_purchase()`, so the caller sees
   what the ledger now holds.

---

## Part 2 — make capper share net of voids

In `Admin::capper_sales()`, the storefront query reports `gross` plus counts
of settled / pending / voided. A count of voids does not tell anyone what a
capper actually earned. Add the amounts:

```sql
SUM(sd.amount_cents) / 100                                        AS gross,
SUM(CASE WHEN sd.status = 'VOID' THEN 0 ELSE sd.amount_cents END) / 100  AS net,
SUM(CASE WHEN sd.status = 'VOID' THEN sd.amount_cents ELSE 0 END) / 100  AS released,
```

Then show **net** as the share figure in `admin_capper_sales.php`, with gross
and released beside it. Keep the existing "not included above" separation from
the legacy `purchases` table — that distinction is still right.

While `PICKS_PURCHASE_API_ACTIVE` is off on sportsdata.com no rows arrive at
all, so this panel stays empty; it is worth building now so the first real
sales land in a report that is already correct.

---

## Testing

Local copy of the app and database, not devexperts. The storefront key needs a
`signing_secret` for any of this to pass the guard — see
`deploy/RUNBOOK-storefront-signing-secret.md`, which is a separate prerequisite
and is still open.

```bash
SECRET='<the api_keys.signing_secret>'
KEY='<the api_keys.api_key>'
BASE='https://sportsdataexperts.test'
TS=$(date +%s)
BODY='{"order_ref":"<an existing PAW order_ref>","member_ref":"<its member_ref>","status":"VOID","outcome":"LOSS"}'
SIG=$(printf '%s\nPOST\n%s' "$TS" "$BODY" | openssl dgst -sha256 -hmac "$SECRET" -hex | awk '{print $2}')

curl -sk -X POST "$BASE/api/settle_purchase" \
  -H "X-API-KEY: $KEY" -H "X-SD-TIMESTAMP: $TS" -H "X-SD-SIGNATURE: $SIG" \
  -H 'Content-Type: application/json' --data-binary "$BODY"
```

Confirm each of these, because they are the ones that protect money:

- [ ] a PAW `PENDING` order → `VOID` updates, `settled_at` stays NULL
- [ ] the same call again → 200 `"duplicate": true`, `updated_at` unchanged
- [ ] that same order → `SETTLED` → **409**, row unchanged
- [ ] a PREPAID order → 409
- [ ] another member's `member_ref` for a real `order_ref` → 404
- [ ] a tampered body with a valid old signature → 401 `Bad signature`
- [ ] a `timestamp` 10 minutes old → 401 outside window
- [ ] `amount_cents` deliberately wrong → 409, row unchanged
- [ ] `capper_sales` shows net below gross once one order is `VOID`

---

## Context on the caller, so the shapes line up

- The collector reports **after** the gateway confirms the capture or void,
  never before, so a `SETTLED` here always means money was actually taken.
- A reporting failure is logged and counted (`unreported N` in the command's
  output) but does **not** roll back the settlement — the money has already
  moved correctly. So this endpoint will sometimes be called late, by a replay,
  for an order it has not seen since the sale. That is why idempotency and the
  transition guard matter more than ordering.
- A multi-leg package is settled as **one ticket**: every leg must win to
  capture, and one losing leg voids the whole order. That matches the
  `STOREFRONT-API.md` note that the storefront decides when a ticket as a whole
  is settled, so expect exactly one `settle_purchase` call per `order_ref`,
  not one per leg.
- The collector reads grading straight from `picks.outcome_wl`, gated on
  `is_done`, rather than from `get_purchase_results` — an order whose
  `record_purchase` never landed would be invisible to that endpoint and would
  then be neither captured nor voided. No change needed on your side; it only
  means settlement can arrive for an `order_ref` whose row is missing, which
  should stay a plain 404.

---

## One thing to confirm, not change

Every multi-leg `group_key` in the current data has exactly one distinct
`ecapper_id`, so `record_purchase` taking `$legs[0]->ecapper_id` attributes
packages correctly today. Nothing enforces that, though. If a package ever
mixes cappers, the whole sale is credited to whichever leg happens to be first.

Worth asking Marc whether a mixed-capper package is allowed at all. If it is,
the share split needs a rule from him before any code — don't invent one.
