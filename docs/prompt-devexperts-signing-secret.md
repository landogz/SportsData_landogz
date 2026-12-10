# Prompt for devexperts — give the storefront key its signing secret

Run this on the `devexperts` host (SSH + the `SportsDataExperts` checkout). It
is a one-column database update plus a verification; **no code change and no
schema change**.

Start by reading `deploy/RUNBOOK-storefront-signing-secret.md` in that repo. It
is the authority on this task and its three traps are all verified. This prompt
exists to (a) correct two steps that were written without access to the host and
do not work there, and (b) say what is unblocked, which is more than the runbook
claims.

---

## Goal

`api_keys.signing_secret` is empty for the sportsdata.com key, so
`_require_signed_request()` returns `403 This key is read-only` before it ever
checks a signature (`Api.php:1074`). Setting that one column unblocks **three**
endpoints, not just the one the runbook names:

| Endpoint | What it does | Currently |
|---|---|---|
| `POST api/record_purchase` | files a sale, with `ecapper_id` for capper share | 403 |
| `GET api/get_pick_content` | releases the write-up to someone who bought it | 403 |
| `GET api/get_purchase_results` | graded results per order, for reconciliation | 403 |

So this is not only sales reporting — the whole paid-delivery path upstream is
behind this column. (sportsdata.com delivers from its own purchase snapshot
today, which is why buyers still get their picks.)

A fourth, `POST api/settle_purchase`, does not exist yet and is specified
separately in `docs/prompt-devexperts-settle-purchase.md` on the sportsdata-odds
side. It will use the same key and secret, so do this first.

---

## Hard rules

1. **Never print the secret** — not to the terminal, not into your summary, not
   into a commit message, not into a ticket. Write it to a file with `umask 077`
   and leave it there for a human to collect.
2. **Never commit it.** No `.env`, no SQL file, no repo path at all.
3. **Exactly one row** gets a secret. If more than one row could be the
   storefront key, stop and ask rather than guessing.
4. **Do not widen `allowed_ips`** to make a test pass. A rejection by the
   allowlist is a *success* signal here — see the result table.
5. **Do not create a test purchase.** Use the empty-body `422` test, which
   returns before any database write.
6. If a step's path, database name or credential does not match what you find,
   **stop and report** instead of improvising around it.

---

## Correction 1 — the database is RDS, not a local MariaDB

The runbook's step 3 uses:

```bash
mysql --defaults-file=/etc/mysql/debian.cnf sd_experts_stgdb < ~/sd-update.sql
```

That assumes a local MariaDB with a Debian maintenance account. devexperts has
neither. Its database is **RDS `sportsdatadb-2`**, database
`sd_experts_stgdb`, user `experts_stg`, and the instance has
`require_secure_transport=ON` — plaintext is rejected with error 3159.

The app reads its credentials from the **php-fpm pool environment**, not from a
file in the repo (`application/config/database.php`, and
`deploy/php-fpm-pool.conf.example` for the shape). Get the real values from the
pool config on the host:

```bash
sudo grep -E '^env\[DB_(HOST|USER|NAME|SSL_CA)\]' \
  /etc/php/7.4/fpm/pool.d/sportsdata-experts.conf
```

(That is the installed pool file per `deploy/INSTALL.md` and
`deploy/DATABASE-MIGRATION.md`; glob `pool.d/*.conf` if it is not there.)

Read `DB_PASS` the same way only at the moment you need it, and do not echo it.
Then connect with TLS explicitly:

```bash
mysql --host="$DB_HOST" --user="$DB_USER" --password \
      --ssl-ca="$DB_SSL_CA" --ssl-mode=VERIFY_IDENTITY \
      "$DB_NAME"
```

One caveat the config file already records and worth respecting: **the `mysql`
CLI defaults to `--ssl-mode=PREFERRED` and negotiates TLS silently, so a
working CLI connection proves nothing about whether the app's own connection is
encrypted.** Pass `--ssl-mode=VERIFY_IDENTITY` so your test means something.

## Correction 2 — `printf` is safe only because it is a builtin

The runbook's trap 3 rightly says to keep the secret out of argv, then step 3
passes it as an argument to `printf`. That is safe **only** because `printf` is
a shell builtin, so no separate process is forked and nothing appears in
`/proc`. Confirm it before relying on it:

```bash
type printf      # must say: printf is a shell builtin
```

If it reports `/usr/bin/printf`, do not use that form — the secret would be
visible in the process list to any user on the box for as long as it runs.
Build the SQL without argv instead:

```bash
umask 077
{ printf "UPDATE api_keys SET signing_secret = '"
  tr -d '\n' < ~/sd-secret.txt
  printf "' WHERE id = %d;\n" "$ID"
} > ~/sd-update.sql
```

Either way, `shred -u ~/sd-update.sql` immediately after the update.

---

## There is now a script that does all of this

`deploy/scripts/set_storefront_signing_secret.php` in the **SportsDataExperts**
repo. It does what the steps below describe, with the hard rules enforced
rather than remembered: the secret is never printed, never passed in argv,
never put in SQL text that could reach `~/.mysql_history`, and exactly one row
is ever touched.

```bash
php deploy/scripts/set_storefront_signing_secret.php
```

Dry run by default — it reports the state of every `api_keys` row (as
booleans, never secret values) and changes nothing. Then:

```bash
php deploy/scripts/set_storefront_signing_secret.php --apply
```

It refuses rather than guesses: no `api_keys` table, no rows, more than one row
that could be the storefront key, or a key that already has a secret all stop
with an explanation. Rotation needs an explicit `--force`, because replacing a
live secret breaks every signed call the instant it lands.

It prints a **fingerprint** — the first 12 hex of `sha256(secret)`. That is
safe to say out loud, and running the same hash over
`PICKS_STOREFRONT_SIGNING_SECRET` on this side confirms both ends hold the same
value without either ever stating it.

Run it the way `sdx-grading.sh` gets its credentials. A plain shell or cron does
not inherit `env[]` from the php-fpm pool, and the script will say so if the
host it connects to comes back `localhost`.

The manual steps below remain correct and are worth reading first — the script
automates them, it does not replace understanding what it is doing.

## Steps

**1. Identify the key.** Run the runbook's step-1 query, which reports whether
each row *has* a secret without selecting any secret value. Note the `id`, and
note `allowed_ips` — you need it to read the test result correctly.

**2. Generate**, to a file, never to the screen:

```bash
umask 077 && openssl rand -hex 32 > ~/sd-secret.txt
```

64 hex characters. The column is `VARCHAR(128)`, so it fits with room to spare.

**3. Set it on that one row**, using the argv-safe form above.

**4. Confirm the blast radius.** Re-run the step-1 query and compare
`has_secret` across *all* rows. Exactly one should have changed. If two rows
now have a secret, say so immediately — that is a second account you have just
given write access to.

**5. Verify** with the runbook's step-4 PHP snippet, which signs an empty body
`{}`. Read the result against this table. Every row was reproduced against this
code, so these are observed responses:

| Response | Meaning |
|---|---|
| `422 order_ref is required` | **Success.** Signature verified, nothing written. |
| `403 Address not allowed for this key` | **Success**, then blocked by `allowed_ips`. |
| `403 This key is read-only` | The update did not take. |
| `401 Bad signature` | The stored secret differs from the one you signed with. |
| `401 Timestamp outside the accepted window` | Host clock is off by more than 300s. |

A second, independent confirmation: a verified signature stamps `last_used_at`
and `last_ip` on that key row (`Api.php:1105-1108`). If that timestamp moved,
the signature passed — even when the allowlist then rejected the request.

**6. Hand over.** The same value must be set on the sportsdata.com app as
`PICKS_STOREFRONT_SIGNING_SECRET`, by whoever administers that server.
**Password manager or in person — not chat, not email, not a repo.** Then:

```bash
shred -u ~/sd-secret.txt
```

---

## What to report back

- the `id` and `account_name` of the row you changed
- `allowed_ips` as you found it, and whether you left it alone
- the HTTP status and body of the verification, and whether `last_used_at` moved
- confirmation that exactly one row has a secret
- confirmation that `~/sd-secret.txt` and `~/sd-update.sql` are shredded
- that the secret is waiting, and **where**, for the handover

Do **not** include the secret itself, or any part of it, in that report.

---

## After the handover, on the sportsdata.com side

For reference only — not your task, and not to be done before the secret is in
place on both sides:

```
PICKS_STOREFRONT_SIGNING_SECRET=<the same value>
PICKS_PURCHASE_API_ACTIVE=true
```

There are nine locally-recorded purchases in
`storage/app/fixtures/picks/purchases/` from testing on 2026-12-02 that never
reached devexperts. They are test rows, not real sales, and the decision to
replay or discard them is Ian's — do not replay anything from here.

---

## Out of scope — do not do these as part of this

- **`webhook_url`** on the same row. It is how `pick.graded` events reach
  sportsdata.com, and it is a separate open item needing a public URL there.
  Leave it as you found it.
- **`csrf_protection`** is still `FALSE` application-wide. Deliberate, tracked
  in `deploy/HARDENING-BACKLOG.md`.
- **Rotating the API key.** Only the secret is missing; the key works.

One observation, not a task. `application/config/database.php` still carries a
hardcoded fallback on the `DB_PASS` line, which reads oddly directly beneath a
comment saying nothing sensitive is committed. The surrounding docs do cover it
— `php-fpm-pool.conf.example` states the old RDS password is in git history and
is burned, and that production uses the rotated one — so this is almost
certainly that dead value rather than a live credential. Leave it alone here.
It is worth a line in `deploy/HARDENING-BACKLOG.md` so that a fallback which
silently works if `DB_PASS` is ever unset does not outlive the memory of why it
is harmless.
