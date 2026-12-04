# Prompt for devexperts — `POST api/settle_purchase` + net capper share

Run this in the `SportsDataExperts` repo (CodeIgniter 3, PHP 7.4, branch off
`origin/master`). Two changes: one new API endpoint, and one query in the admin
capper-sales report.

It closes a gap `deploy/STOREFRONT-API.md` already records under **Known gaps**:

> **No refund or void path yet.** `sd_purchases.status` has `VOID`, but nothing
> sets it. A cancelled order has to be voided by hand today.

**Prerequisite:** the storefront key needs a `signing_secret` or every call
here returns `403 This key is read-only`. See
`deploy/RUNBOOK-storefront-signing-secret.md` and the companion prompt
`prompt-devexperts-signing-secret.md`. Do that first; this is untestable
without it.

---

## Why this is needed

Capper share is computed in `Admin::capper_sales()` by grouping `sd_purchases`
on `ecapper_id` — a column your own DDL labels *"denormalised for capper
accounting"*, with an index (`idx_ecapper`) already on it. Attribution needs no
change: `record_purchase` resolves `ecapper_id` from the pick's own row, not
from anything the storefront sends, so it cannot be spoofed from outside.

The **status lifecycle** is what never completes:

| Written by | Transition |
|---|---|
| `record_purchase` | PREPAID → `SETTLED`, PAW → `PENDING` |
| `get_pick_content` | `PENDING` → `DELIVERED` |
| *nothing* | → `BILLABLE`, → `VOID`, PAW → `SETTLED` |

A PAW order is filed `PENDING` — correctly, since at sale time the card is only
authorised and nobody owes anything. But nothing ever moves it off, so
`capper_sales` counts **every PAW order's full `amount_cents` in gross whether
the play won or lost**. That inflates the share of any capper whose plays lose,
which is the opposite of what the page is for.

The meanings are already specified, in the `sd_purchases` DDL itself
(`deploy/sql-storefront-api.sql`):

```
-- BILLABLE : PAW pick won, storefront told to charge
-- SETTLED  : storefront confirmed the charge
-- VOID     : refunded, cancelled, or PAW pick lost - nothing owed
```

So this endpoint writes nothing new conceptually — it is the missing writer for
states the schema was designed around. sportsdata.com now settles those holds
itself (`picks:collect-paw`, daily 07:00 ET): it captures the card when the play
wins and voids the hold when it loses, pushes or is a no-play. It needs
somewhere to report the result.

---

## Hard rules

1. **Signed write.** Guard with `_require_signed_request()`, never
   `_require_api_key()`. This moves money in the ledger.
2. **Never let the caller set the amount.** The stored `amount_cents` stays
   authoritative.
3. **Never allow a `SETTLED` ↔ `VOID` flip.** Fail loudly; see the table below.
4. **No schema change.** Every column needed already exists.
5. **Do not touch `record_purchase`, `get_pick_content` or the grading code.**
6. If something does not match what this prompt describes, stop and report
   rather than improvising.

---

## Part 1 — `POST api/settle_purchase`

Add to `application/controllers/Api.php`, next to `record_purchase`. No
`routes.php` entry is needed: CI's default routing already maps
`api/settle_purchase` → `Api::settle_purchase`, the same way
`api/record_purchase` works today.

### Contract

```
POST api/settle_purchase
X-API-KEY, X-SD-TIMESTAMP, X-SD-SIGNATURE      (via _require_signed_request)

{
  "order_ref":    "O261204071501AB3C",   required
  "member_ref":   "m-77",                required
  "status":       "SETTLED" | "VOID",    required
  "outcome":      "WIN",                 optional, audit only
  "payment_ref":  "80063769234",         optional, the gateway transaction
  "amount_cents": 2500,                  optional, for the mismatch check
  "settled_at":   "2026-12-04 07:15:02"  optional, ET; default now()
}
```

Follow the house style exactly: `_require_signed_request()` first, then
`_json_body()`, `_str()`, `_fail()` / `_ok()`.

### Rules

1. **Look up by `source` + `order_ref` + `member_ref`** — the same three as
   `get_pick_content`, so one member's order can never be settled by another.
   404 if there is no match. `source` is `'sportsdata.com'`, as
   `record_purchase` sets it.

2. **Only PAW orders.** A PREPAID order is already `SETTLED` at sale time;
   settling it again means a bug in the caller, not a no-op. Return 409 saying
   so.

3. **Refuse backwards and conflicting transitions.** The important one:

   | From | To | Result |
   |---|---|---|
   | `PENDING`, `DELIVERED`, `BILLABLE` | `SETTLED` | update |
   | `PENDING`, `DELIVERED`, `BILLABLE` | `VOID` | update |
   | `SETTLED` | `SETTLED` | 200, `"duplicate": true`, no write |
   | `VOID` | `VOID` | 200, `"duplicate": true`, no write |
   | `SETTLED` | `VOID` | **409, no write** |
   | `VOID` | `SETTLED` | **409, no write** |

   A settled sale later flipping to void, or the reverse, means the two sides
   disagree about whether money was taken. That needs a person, so fail rather
   than letting the last caller win.

   Note `PENDING → SETTLED` **directly** is normal and must be allowed. The
   storefront polls grading rather than waiting for a `pick.graded` webhook, so
   `BILLABLE` is often skipped entirely.

4. **Idempotent by `order_ref`**, matching `record_purchase`. The caller
   retries after a failed run, so a repeat must be 200 with
   `"duplicate": true` and no second write — never a 500, never a double
   count. `uq_order_ref (source, order_ref)` is already UNIQUE, so the lookup
   returns at most one row.

5. **Do not trust `amount_cents`.** If sent and it differs from the stored
   value, return 409 and change nothing — the two sides disagree about the
   price, which is worth surfacing rather than silently overwriting.

6. **On `SETTLED`:** set `status`, `settled_at` (from the request, else
   `date('Y-m-d H:i:s')`), and `payment_ref` when one is sent and the column is
   empty. **On `VOID`:** set `status` and leave `settled_at` NULL — nothing was
   collected, and a NULL there is what makes "settled" mean "paid".

7. **Extend the response to show what changed.** `_format_purchase()` returns
   `order_ref, member_ref, pick_id, group_key, purchase_type, amount_cents,
   currency, status, created_at` — no `settled_at` and no `delivered_at`, so as
   it stands the caller cannot see the effect of its own call. Add `settled_at`
   and `delivered_at` to that helper. It is used by `record_purchase` too, and
   adding fields is backward compatible.

---

## Part 2 — make capper share net of voids

In `Admin::capper_sales()`, the storefront query reports `gross` plus **counts**
of settled / pending / voided. A count of voids does not tell anyone what a
capper earned. Add the amounts:

```sql
SUM(sd.amount_cents) / 100                                               AS gross,
SUM(CASE WHEN sd.status = 'VOID' THEN 0 ELSE sd.amount_cents END) / 100  AS net,
SUM(CASE WHEN sd.status = 'VOID' THEN sd.amount_cents ELSE 0 END) / 100  AS released,
```

Then show **net** as the share figure in `admin_capper_sales.php`, with gross
and released beside it, so the difference is visible rather than implied.

Keep the existing "not included above" separation from the legacy `purchases`
table. That distinction is still right — nothing has written to `purchases`
since 2019 and summing the two eras would hide it.

While `PICKS_PURCHASE_API_ACTIVE` is off on sportsdata.com no rows arrive at
all, so this panel stays empty. Worth building now so the first real sales land
in a report that is already correct.

---

## Testing

On a local copy of the app and database, not on devexperts.

```bash
SECRET='<api_keys.signing_secret>'
KEY='<api_keys.api_key>'
BASE='https://sportsdataexperts.test'
TS=$(date +%s)
BODY='{"order_ref":"<an existing PAW order_ref>","member_ref":"<its member_ref>","status":"VOID","outcome":"LOSS"}'
SIG=$(printf '%s\nPOST\n%s' "$TS" "$BODY" | openssl dgst -sha256 -hmac "$SECRET" -hex | awk '{print $2}')

curl -sk -X POST "$BASE/api/settle_purchase" \
  -H "X-API-KEY: $KEY" -H "X-SD-TIMESTAMP: $TS" -H "X-SD-SIGNATURE: $SIG" \
  -H 'Content-Type: application/json' --data-binary "$BODY"
```

The signature covers the **exact bytes** of the body, so sign the string you
send and send it unmodified — re-encoding the JSON changes the hash.

Confirm each of these, because they are the ones protecting money:

- [ ] PAW `PENDING` → `VOID` updates, `settled_at` stays NULL
- [ ] the same call again → 200 `"duplicate": true`, and **`updated_at`
      unchanged** (it is `ON UPDATE CURRENT_TIMESTAMP`, so a moved timestamp
      proves a write happened when none should have)
- [ ] that order → `SETTLED` → **409**, row unchanged
- [ ] a fresh PAW `PENDING` → `SETTLED` → updates, `settled_at` set
- [ ] a PREPAID order → 409
- [ ] another member's `member_ref` with a real `order_ref` → 404
- [ ] an unknown `order_ref` → 404
- [ ] a tampered body with an otherwise valid signature → 401 `Bad signature`
- [ ] a timestamp 10 minutes old → 401 outside window
- [ ] `amount_cents` deliberately wrong → 409, row unchanged
- [ ] `status: "DELIVERED"` or junk → 422, row unchanged
- [ ] `capper_sales` shows net below gross once one order is `VOID`

---

## Context on the caller, so the shapes line up

- It reports **after** the gateway confirms the capture or void, never before,
  so a `SETTLED` here always means money was actually taken — which is exactly
  the DDL's "storefront confirmed the charge".
- A reporting failure is logged and counted (`unreported N` in the command's
  output) but does **not** roll back the settlement; the money has already
  moved. So this endpoint will sometimes be called late, by a replay, for an
  order it has not seen since the sale. That is why idempotency and the
  transition guard matter more than ordering.
- A multi-leg package is settled as **one ticket**: every leg must win to
  capture, one losing leg voids the whole order. That matches the
  `STOREFRONT-API.md` note that the storefront decides when a ticket as a whole
  is settled, so expect exactly one call per `order_ref`, not one per leg.
- The collector reads grading from `picks.outcome_wl` gated on `is_done`,
  rather than from `get_purchase_results` — an order whose `record_purchase`
  never landed would be invisible to that endpoint and then neither captured
  nor voided. No change needed here; it only means a settlement can arrive for
  an `order_ref` with no row, which should stay a plain 404.

---

## What to report back

- the endpoint's behaviour against each checklist item above
- the final `_format_purchase()` field list, after adding `settled_at` /
  `delivered_at`
- the `capper_sales` query as you left it, and a screenshot or row dump showing
  gross / net / released for one capper
- anything you found that contradicts this prompt

---

## Out of scope — do not do these

- **The `pick.graded` webhook and `webhook_url`.** Separate open item; needs a
  public URL on the storefront side. Leave as found.
- **Setting `BILLABLE`.** It is in the enum for the webhook flow. The storefront
  polls instead, so nothing needs to write it for this to work.
- **Picks that never grade.** 81 orders sit at PENDING, oldest from April 2021,
  listed under Known gaps. They need a policy from Marc, not an endpoint.
- **A refund path.** `VOID` here means a released authorisation hold, which is
  not a refund and never touches an acquirer's refund ratio. Taking money back
  after a real capture is a different mechanism and a different conversation.

---

## One thing to confirm, not change

Every multi-leg `group_key` in the current data has exactly one distinct
`ecapper_id`, so `record_purchase` taking `$legs[0]->ecapper_id` attributes
packages correctly today. Nothing enforces that, though — if a package ever
mixes cappers, the whole sale is credited to whichever leg happens to be first.

Worth asking Marc whether a mixed-capper package is allowed at all. If it is,
the share split needs a rule from him before any code. Do not invent one.
