# Prompt for devexperts — register the `pick.graded` webhook

Run this on the `devexperts` host and in the `SportsDataExperts` repo. It makes
grading results push to sportsdata.com instead of waiting to be polled.

**This is not the Authorize.Net webhook.** That one is registered in the
Authorize.Net merchant portal and points at
`/api/v1/picks/webhooks/authorizenet`; its receiver is already built and it has
nothing to do with this host. The two get confused because the five-item
go-live review calls both "webhook registration."

---

## Verified current state

Checked against the experts database on 2026-12-04:

| | State |
|---|---|
| `api_keys.webhook_url` (row id 1) | **not set** |
| `sd_webhook_queue` | exists, **0 rows** |
| drain cron `send_graded_webhooks` | **not installed** anywhere |
| `api_keys.signing_secret` | **empty** — see the signing-secret prompt |

Clean slate, and three separate things are missing, not one.

---

## Do not register the URL first

Setting `webhook_url` is the last step, not the first. The moment it is set,
`grading_automation()` starts queueing events for it. If nothing is listening:

- each event is attempted **8 times** with exponential backoff (~4 hours)
- then it is abandoned with `last_error` filled in
- it is never retried, and `uq_dedupe` means re-grading cannot re-queue it

So premature registration silently throws away the first hours of events and
leaves a queue of dead rows. Order matters:

1. a receiver exists on sportsdata.com and returns 2xx
2. the drain cron is installed and proven to run
3. `webhook_url` is set

Step 1 is **done** as of 2026-12-04. The receiver is
`POST /api/v1/picks/webhooks/pick-graded` on sportsdata.com. It verifies the
signature over the raw body before parsing, refuses an empty signature
(see trap 2), and is idempotent — a retry of the same event is acknowledged as
a duplicate and changes nothing. It still needs to be **deployed and publicly
reachable** before step 3; confirm that with whoever administers that server.

Its response codes are chosen around your sender's behaviour: `2xx` for
anything a retry could not improve (duplicates, unknown orders, other event
types), `503` when something failed on our side and a retry is genuinely
wanted, and `401` for anything unverified.

---

## What this buys, so it can be prioritised honestly

**Read this before scheduling the work. The case for it has shrunk, and it no
longer earns a place ahead of the signing secret or `settle_purchase`.**

sportsdata.com already settles Pay After Win holds without this, by polling
grading (`picks:collect-paw`). The webhook is **not required for correctness**,
and never was. What it changes is only latency:

| | Worst case after a pick grades | Typical |
|---|---|---|
| Polling, `*/15` (current) | ~15 min | ~7 min |
| This webhook (`*/10` grading + `*/5` drain) | ~5 min | ~3 min |

An earlier version of this prompt put the saving at **24 hours**, because the
collector then ran once daily at 07:00 ET. It was moved to every 15 minutes in
`27961e60`, which removed almost all of the benefit this prompt was written to
justify. The honest figure is roughly **ten minutes**.

The original argument was that card authorisations expire, so a shorter gap
between "the play graded" and "the card is captured" means fewer holds lost.
That argument held at 24 hours. It does not hold at ten minutes: an
authorisation lives for days, so ten minutes changes nothing about expiry and
nothing a buyer would notice.

What is left is a real but modest gain — the system stops doing useless work
every 15 minutes when nothing has graded. Worth doing eventually, not worth
doing before go-live, and **not worth doing before the two prompts above it**.
If time is short, skip this one and say so.

---

## Trap 1 — a cron job does not see the php-fpm environment

The single most likely way this fails silently. `deploy/INSTALL.md` already
documents it for the grading job, and it applies identically here:
`application/config/database.php` reads credentials with `getenv()`, and
`env[]` directives in the php-fpm pool reach **FPM workers only**. A cron job
is a separate CLI process that never sees them, so `database.php` falls through
to its local-development fallbacks and connects to nothing — or, worse, to
something unintended.

Use a wrapper that sources the same credentials file the grading job uses,
exactly as `sdx-grading.sh` does:

```sh
#!/bin/sh
# /usr/local/bin/sdx-webhooks.sh — chmod 750, root:ubuntu
set -a                                  # load-bearing: without it getenv() still returns false
. /etc/sportsdata-experts/db.env
set +a
echo "=== $(date -Is) webhook drain ==="
exec /usr/bin/php7.4 /var/www/sportsdata-experts/index.php admin send_graded_webhooks
```

```cron
*/5 * * * * /usr/local/bin/sdx-webhooks.sh >> /var/log/sportsdata-experts/webhooks.log 2>&1
```

Every 5 minutes, so a transient failure retries inside the backoff window
rather than between grading runs. Install as `ubuntu`, not root, matching the
grading cron.

**Keep the heartbeat `echo`.** `send_graded_webhooks()` prints counts, but an
empty log still has to be distinguishable from a cron that never fired — that
exact ambiguity hid a grading failure for two weeks. Cron mail goes nowhere on
these hosts.

Add the log to the existing rotation (`/var/log/sportsdata-experts/*.log` is
already covered by `/etc/logrotate.d/sportsdata-experts`, so a new `.log` file
in that directory needs nothing).

---

## Trap 2 — the signature is looked up by URL, and silently omitted

Worth fixing while you are in here. `send_graded_webhooks()` finds the secret
like this:

```php
$secret = $this->mdl_admin->get_data(
    'signing_secret', 'api_keys',
    array('webhook_url' => $row->target_url, 'is_active' => 1)
)->row();

$signature = ($secret && !empty($secret->signing_secret))
    ? hash_hmac(...)
    : '';
```

The secret is keyed on the **target URL**, not on the account that queued the
event. So if the lookup misses for any reason — `webhook_url` differing from
`target_url` by a trailing slash or scheme, the key being deactivated after the
event was queued, or the secret not yet set — the event is still delivered,
with an **empty signature**.

An unsigned `pick.graded` arriving at a receiver that accepts it is an
unauthenticated instruction to settle money. Two things follow:

- **On the receiving side:** an empty or absent `X-SD-SIGNATURE` must be
  rejected outright, never treated as "unsigned but trusted because it reached
  our URL." That is a requirement on sportsdata.com's receiver.
- **Here:** prefer skipping delivery and recording an error over sending
  unsigned. Changing `: ''` to leave the row undelivered with
  `last_error = 'no signing secret for target_url'` is a small, safe fix and
  turns a silent security hole into a visible queue entry. Flag it rather than
  going further than that.

Also note there is **no `X-API-KEY`** on outbound events — the receiver
identifies the sender by signature alone, which is why the above matters.

---

## What devexperts actually sends

Verified in `send_graded_webhooks()`:

```
POST <webhook_url>
Content-Type: application/json
X-SD-TIMESTAMP: <unix seconds>
X-SD-SIGNATURE: hash_hmac('sha256', ts + "\n" + "POST" + "\n" + <raw payload>, signing_secret)
X-SD-EVENT: pick.graded
```

```json
{
  "event":      "pick.graded",
  "order_ref":  "SD-1001",
  "member_ref": "m-77",
  "pick_id":    1700,
  "outcome_wl": "WIN",
  "score":      "27-24",
  "graded_at":  "2026-11-24 21:47:11",
  "billable":   true
}
```

Same signing scheme as the inbound API, so one shared secret covers both
directions. Timeouts are 15s total / 5s connect, and success is any 2xx — so
the receiver must answer fast and do its real work afterwards, not inline.

`billable` is true exactly when a PAW order's pick won. It is the field to act
on, not `outcome_wl` alone, because a PREPAID order is already paid.

Retries resend the **same payload**, and a multi-leg ticket raises **one event
per leg**, so the receiver must be idempotent and must decide ticket-level
settlement itself. `uq_dedupe` only stops the same grade being queued twice; it
does not stop the same event being delivered twice.

---

## Steps

1. **Confirm the prerequisites.** `signing_secret` set (signing-secret prompt),
   and the receiver deployed and reachable. A quick proof it is listening and
   verifying, from anywhere outside that server:

   ```bash
   curl -s -o /dev/null -w '%{http_code}\n' -X POST \
     https://<storefront-host>/api/v1/picks/webhooks/pick-graded \
     -H 'Content-Type: application/json' -d '{}'
   ```

   **401 is the expected answer** — unsigned, correctly refused. A 404 means it
   is not deployed; a 200 would mean it is not verifying and must not be
   registered. If either, stop and report — do not set `webhook_url`.

2. **Install the wrapper, the cron and the log** as above. Prove it runs with
   an empty queue first:

   ```bash
   sudo -u ubuntu /usr/local/bin/sdx-webhooks.sh; echo "exit=$?"
   ```

   Expect the heartbeat line and a zero exit with nothing to send. A database
   error here means trap 1 — check `set -a` and the path to `db.env`.

3. **Consider the trap-2 fix** (skip-and-record rather than send unsigned).
   Small and self-contained; report it rather than expanding scope.

4. **Register the URL** on exactly the storefront's row:

   ```sql
   UPDATE api_keys SET webhook_url = 'https://<storefront-host>/api/v1/picks/webhooks/pick-graded'
   WHERE id = <the storefront row id>;
   ```

   Confirm the final URL with whoever administers sportsdata.com. It must match
   byte for byte what the receiver is served at — scheme, host, no trailing
   slash — because trap 2 keys the secret lookup on this exact string.

5. **Watch the first drain.** `sd_webhook_queue` should show rows appearing
   after the next grading run and `delivered_at` filling in. Check
   `last_status` and `last_error` on anything that did not deliver.

---

## Testing

Before registering, prove delivery end to end without touching real grading, by
queueing one row by hand against a URL you control:

```sql
INSERT INTO sd_webhook_queue (event, target_url, payload, dedupe_key, next_attempt_at, created_at)
VALUES ('pick.graded', 'https://<a test endpoint>', '{"event":"pick.graded","test":true}',
        'manual-test-1', NOW(), NOW());
```

Then run the wrapper and confirm: the request arrived, `X-SD-SIGNATURE` is
**non-empty** and verifies against the secret, `delivered_at` is set, and
`attempts` is 1. Delete the test row afterwards.

- [ ] wrapper runs from cron as `ubuntu` and connects to the database
- [ ] heartbeat line appears in `webhooks.log`
- [ ] a queued event delivers, with a non-empty verifying signature
- [ ] a receiver returning 500 leaves the row undelivered with `attempts` 1 and
      `next_attempt_at` in the future, and does **not** mark it delivered
- [ ] `webhook_url` is set on exactly one row
- [ ] no unsigned event is ever sent

---

## What to report back

- the wrapper path, cron line and log path as installed
- the output of the first manual run
- whether you applied the trap-2 fix, and the diff if so
- the row id you set `webhook_url` on, and the exact URL string
- the first real `sd_webhook_queue` rows: `event`, `attempts`, `last_status`,
  `delivered_at`
- anything contradicting this prompt

---

## Out of scope

- **`settle_purchase`** — separate prompt, separate endpoint. This webhook
  carries grading *in*; that one reports settlement *out*.
- **Picks that never grade.** 81 orders sit at PENDING, oldest April 2021. They
  raise no event because they never grade. A policy question for Marc.
- **Removing `get_purchase_results`.** It stays the reconciliation path for
  anything the queue abandons after 8 attempts.
- **The Authorize.Net webhook.** Different system, different host, different
  secret. Registered in that portal, not here.
