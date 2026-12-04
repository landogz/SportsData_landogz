# Registering the Authorize.Net webhook

Blocker 5 of the go-live review. Unlike the other prompts in this folder this
one is **not run against devexperts** — it is work in the Authorize.Net
merchant portal (or against their REST API), plus one environment variable on
the sportsdata.com server.

**Not to be confused with** `prompt-devexperts-webhook-registration.md`. That
one is grading results coming *in* from the Experts app. This one is payment
events coming *in* from Authorize.Net. Different system, different host,
different secret, different URL.

---

## What already exists on our side

| | State |
|---|---|
| Receiver | `POST /api/v1/picks/webhooks/authorizenet` |
| Controller | `app/Http/Controllers/Api/Picks/AuthorizeNetWebhookController.php` |
| Verification | HMAC-SHA512 over the raw body, `X-ANET-Signature` |
| CSRF | exempt (`VerifyCsrfToken::$except`) — it is server-to-server |
| Throttle | `throttle:120,1` |
| Config | `config/authorizenet.php` → `signature_key` |

Nothing needs building. What is missing is the registration itself and a
publicly reachable host.

---

## Read this first: the endpoint can be permanently disabled

Authorize.Net treats anything other than a literal **HTTP 200** as a failed
delivery, and retries on a fixed schedule:

| Phase | Attempts | Interval |
|---|---|---|
| 1 | 3 | 3 minutes |
| 2 | 3 | 8 hours |
| 3 | 4 | 48 hours |

When those ten run out it marks the webhook **inactive** and stops sending.
Their documentation describes no way to reactivate it — that would be a
merchant-interface or support question at the worst possible moment.

Two things follow, and both are already handled:

1. **Register only once the receiver is live and reachable.** A URL that 404s
   because the deploy has not happened yet will be retried ten times over about
   eight days and then switched off.
2. **The receiver now answers 200 to every signed request** — duplicates,
   event types it does not handle, notifications with no transaction id, even
   malformed JSON. Before this change, a notification with no `payload.id`
   (a customer or subscription event) returned 422, which would have spent all
   ten attempts and deactivated the endpoint **for every event afterwards,
   captures and refunds included**. A retry cannot help an already-authenticated
   request; the same bytes would just arrive again. Anomalies go to the log, not
   into the status code.

A bad signature is the deliberate exception and still returns 401. If that is
happening because the Signature Key is wrong, deactivation is the right
outcome — much better than accepting unverified instructions about money.

---

## Prerequisites

1. **A public HTTPS URL.** Authorize.Net posts from their servers; `localhost`
   and `.test` hosts cannot receive anything. For production that is
   `https://www.sportsdataodds.com/api/v1/picks/webhooks/authorizenet` —
   confirm the exact host with Eric, since the certificate and the Elastic IP
   moved during the November server rebuild.
2. **A Signature Key configured in the Merchant Interface.** Authorize.Net
   will not send notifications at all until one exists. It lives under
   **Account → Settings → Security Settings → General Security Settings → API
   Credentials and Keys**.
3. **The same key set on the server** as `ANET_SIGNATURE_KEY`, read by
   `config/authorizenet.php`. If it is empty our verifier rejects everything,
   fail-closed by design.

### The ordering trap

Generating a new Signature Key **invalidates the previous one immediately**.
If it is regenerated in the portal before the server's `.env` is updated, every
notification in between fails signature verification, returns 401, and burns
retry attempts.

So: generate, set `ANET_SIGNATURE_KEY`, reload php-fpm, *then* register or
re-enable the webhook. Do not leave a gap.

---

## Do sandbox first — production is still on hold

The go-live hold is in force and production keys are to be regenerated at
go-live, so this should be done **twice**, and the two are completely separate:

| | Portal | Signature Key | Webhook URL |
|---|---|---|---|
| Sandbox | `sandbox.authorize.net` | sandbox's own | a public test host |
| Production | `account.authorize.net` | regenerated at go-live | the live host |

A sandbox webhook never fires for a production transaction or the reverse.
Registering sandbox now proves the whole path — signature, parsing, status
transitions — with no money at risk.

Sandbox needs a public URL too. Either a temporary tunnel to a dev machine, or
a staging deploy. Do not point a sandbox webhook at the production host.

---

## Events to subscribe to

Exactly these five, which are the ones the receiver maps
(`AuthorizeNetWebhook::HANDLED`):

| Event | Sets the order to |
|---|---|
| `net.authorize.payment.authorization.created` | `authorized` |
| `net.authorize.payment.authcapture.created` | `captured` |
| `net.authorize.payment.priorAuthCapture.created` | `captured` |
| `net.authorize.payment.void.created` | `voided` |
| `net.authorize.payment.refund.created` | `refunded` |

Subscribing to more is harmless — unknown types are acknowledged with 200 and
logged as `anet.webhook_ignored`, so they can be reviewed and added later. Do
not subscribe to fraud or customer-profile events expecting them to do
anything yet.

Out-of-order delivery is already handled: `mayMoveTo()` refuses to move a
refunded or voided order back to anything, and refuses `captured → authorized`,
so a late-arriving earlier event cannot undo a later one.

---

## Option A — the merchant portal

**Account → Settings → Business Settings → Webhooks → Add Endpoint.**

1. Endpoint URL: the full HTTPS URL above.
2. Tick the five payment events.
3. Status: Active.
4. Save, then use the portal's **Send Test** / ping button.

One caveat worth knowing: several developer-community reports describe the test
button behaving differently from a real transaction notification — in
particular around the signature. **Treat a passing test as necessary but not
sufficient**, and confirm with one real sandbox transaction before calling it
done.

## Option B — the Webhooks REST API

Scriptable, which makes it repeatable across sandbox and production. It
authenticates with HTTP Basic using the **API Login ID and Transaction Key**,
base64 of `apiLoginId:transactionKey`.

Because that puts the Transaction Key into a command, run it from a shell where
history is off, or from a file that is shredded afterwards — the same care the
signing-secret runbook takes. Consult the current API reference for the exact
request body; the fields have changed between versions and it is not worth
guessing them here.

The REST API is also how to read delivery history: each notification carries a
`deliveryStatus` of `Delivered` or `Failed`, which is the fastest way to find
out whether an endpoint has been silently deactivated.

---

## One open question the first real delivery will settle

Authorize.Net's documentation says the Signature Key is used to compute an
HMAC-SHA512 over the body, but is not explicit about whether the key is used as
its ASCII characters or hex-decoded to bytes first. Community posts disagree,
and they also disagree on the header's exact prefix and hex casing.

Our verifier does not take a position: it strips a `sha512=` prefix if present,
compares case-insensitively with `hash_equals`, and tries **both** the ASCII
key and its hex-decoded form. So the first verified delivery will work either
way. Once one real notification has verified, it is worth noting in
`config/authorizenet.php` which form it was, and dropping the other — carrying
two accepted forms forever is a loose end, not a feature.

---

## Verification checklist

- [ ] receiver deployed and reachable over HTTPS from outside (`curl` it from
      somewhere that is not the server; an unsigned POST should answer **401**,
      which proves it is listening and verifying)
- [ ] `ANET_SIGNATURE_KEY` set, php-fpm reloaded, and it matches the portal
- [ ] webhook registered with exactly the five events, status Active
- [ ] portal test ping returns 200
- [ ] one real sandbox authorisation arrives, verifies, and moves the order to
      `authorized` — check for `anet.webhook_applied` in the log
- [ ] a sandbox capture and a sandbox void each arrive and apply
- [ ] replaying the same notification twice is acknowledged as `duplicate` and
      changes nothing
- [ ] no `anet.webhook_bad_signature` entries after the key is in place
- [ ] delivery history shows `Delivered`, not `Failed`

---

## Never

- Put the **Signature Key** or the **Transaction Key** anywhere the browser can
  see them. Only the Public Client Key and the API Login ID are rendered to the
  page, and `resources/views/pages/picks/index.blade.php` is written to keep it
  that way.
- Register the production webhook before the go-live hold is lifted and the
  production keys regenerated.
- Send either key over chat. Marc's live credentials already went through
  WhatsApp once; anything that travelled that way should be treated as needing
  rotation.

---

## Sources

- [Authorize.Net API reference — Webhooks](https://developer.authorize.net/api/reference/features/webhooks.html)
- [Creating Webhooks (merchant guide)](https://developer.authorize.net/docs/anet/en-us/merchant/user/all/anet/anet-olh-merchant/account-section-intro/account-acct-api-settings-intro/webhooks-intro/webhooks-create.html)
- [Go-live checklist](https://developer.authorize.net/hello_world/go-live.html)
- [Knowledge base — webhook retries](https://support.authorize.net/knowledgebase/Knowledgearticle/?code=000001542)
- Community reports on the test button and signature format:
  [HMAC-SHA512 comparison](https://community.developer.authorize.net/t5/Integration-and-Testing/HMAC-SHA512-comparing-Problem-in-Nodejs/td-p/68873/page/2) ·
  [test button vs real transactions](https://community.developer.authorize.net/t5/Integration-and-Testing/Node-js-Webhook-auth-works-fine-with-Test-Webhook-button-but/td-p/73814)
