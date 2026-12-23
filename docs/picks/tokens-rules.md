# Tokens — rules, as reconciled from Marc's five files

Source documents are kept verbatim in `docs/picks/tokens-source/`. Where they
disagree, this file records which reading the code follows and why. Marc's
files are the authority on **language**; this one is the authority on **what
the code does** until he rules otherwise.

Newer of each pair: `Tokens_rules1a.txt` supersedes `Tokens_rules.txt`
(it adds the pre-paid default rule, rule 1a(d), and examples 6–8), and
`tokens_MatrixUpdated.txt` supersedes `tokens_Matrix.txt`.

## Two colour vocabularies that share every word

This is the single most dangerous thing in the spec.

| Word | In **grading** (an order) | In the **wallet** (a balance) |
|---|---|---|
| Green | Win | Real token, redeemable |
| Blue | Loss, prepaid | Reusable token, from replenishment |
| Orange | Loss, no capture | Staff remedy credit |
| Red | Push | Refills / promos |

A `green` on an order row and a `green` in a balance are unrelated. The code
keeps them in separate classes — `App\Support\Tokens\TokenColour` for the
wallet, the order statuses on `PicksOrder` for grading — with no shared base
and no shared constant, so one can never be passed where the other is meant.

This repo has already lost time to exactly this shape of bug: the picks
grader understood `WIN`/`W` from one source and silently defaulted on the
other. Do not merge the two vocabularies into one enum.

## The wallet

| Colour | Column on `users` | Redeemable | Spendable on |
|---|---|---|---|
| **Green** | `tokens_purchased` | yes | anything |
| **Yellow** | `tokens_bonus` | no | anything |
| **Blue** | `tokens_makeup` | no | picks always; store only category 3 and PKG |

Purple (store points) and orange (staff remedy) appear in the updated matrix
but are **not** spendable tokens and are not implemented.

**One token is one dollar.** Marc writes a green balance as "$28 Green" and
then adds green to cash to reach "real dollars". The rate is definitional,
not configurable.

**Spend order: green → yellow → blue** (`Tokens#3`, "order of use"). Note this
spends the member's *most* valuable tokens first, which is worse for them than
the reverse. That is the spec; it is not an oversight to tidy up.

The one thing the planner does that the order alone does not describe: lines
blue may **not** buy are paid first. Otherwise green gets spent on a
blue-eligible line while a blue-ineligible line waits, stranding blue the
member could have used and sending them to the card needlessly. On a
picks-only cart every line takes blue, so this reduces to plain
green → yellow → blue, which is what the worked examples show.

## Capture and replenishment

| | Win | Loss / push / no play |
|---|---|---|
| **PAW**, card | capture | void |
| **Prepaid**, card | capture | capture, then replenish the member in **blue** |
| **Any token sale** | capture | replenish in tokens |

Replenishment colour follows how the line was funded:

- cash, card or **green** used on a **PAW** line → replenished **green**
- **yellow** or **blue** used on any line, and anything on a **prepaid** line → replenished **blue**

Any sale containing at least one token is **captured**, never authorised —
including the card used to top up a short token balance.

## Capper distribution — the derived rule

Marc states the inputs and the answers but not the formula. This one
reproduces examples 1, 2, 3 and 7 exactly, every figure including the odd
keep-the-change remainders:

```
nominal      = sum of all winning lines + all losing PREPAID lines
real_money   = card cents + (green tokens x 100)
distributable = min(nominal, real_money)        <-- the cap
per_capper   = floor(distributable / eligible_capper_count)
keep_change  = distributable - (per_capper x eligible_capper_count)
```

Eligible cappers are those with a winning line **or** a losing prepaid line.
A capper whose only line was a losing PAW is not paid — nothing was captured
from it.

The `min()` cap is what example 7 exists to show. A $270 sale funded almost
entirely by blue pays its six cappers out of **$11**, not out of $130,
producing Marc's otherwise baffling "$1 among 6 cappers, $5 to keep the
change". When the cap bites, green replenishment is zero and everything
returns as blue.

Verified against the source examples:

| Example | Marc | Formula |
|---|---|---|
| 1 | $42 each, $1 change, G25 B0 | match |
| 2 | $20 each, $0 change, G50 B35 | match |
| 3 | $21 each, $4 change, G140 B25 | match |
| 7 | $1 each, $5 change, G0 B165 | match |
| 8 | $7 each, $1 change, G45 B15 | **conflict — see below** |

## Open conflicts and errors

**1. Example 8 contradicts example 3 on losing-PAW cappers.** In example 3,
Mark Franco and Joe the Kidd are excluded for having only losing PAWs. In
example 8, Victor King is paid $7 for a losing $45 PAW. Applying example 8's
reading to example 3 gives 8 cappers at $16, not Marc's $21 across 6.

> **Decision (Ian, 2026-12-14):** follow example 3 — exclude losing PAW.
> It matches four of the five examples and both rule files. To be revisited
> if Marc rules otherwise; phase 2 should put it behind a config flag rather
> than inline the choice.

**2. Example 3's header names the wrong cappers.** It lists Mark F and Joe TK
among the six paid; the itemised lines below correctly name Victor K and
Ross B. The itemised list is right. Treated as a typo.

**3. The "= $110 real dollars" summary lines total the gross sale**, not the
real dollars named two lines above ($96). Treated as a labelling slip; the
itemised figures are consistent.

**4. Example 6 is an open question, not a rule.** Member is short $1 and the
sale fails. Marc asks whether to offer a partial checkout or decline, and
notes *"we need to identify to the member WHY his sale failed"*. Until he
answers, `planTokensOnly()` reports the shortfall and declines to invent an
answer.

**5. The subscription checkout spends in the opposite order.** Arrived with
the merge of `main` on 2026-12-17 (`4fca2091`).
`MemberCenterService::subscribeWithTokens()` spends **blue → yellow → green**,
and lets blue pay for a subscription, where the wallet table above calls blue
picks-only.

There is a reading on which that is right and this document is the thing
that is stale. On a **pick**, spending green pays the capper — green is the
real-money half of `capperBasisCents()`. On a **subscription** there is no
capper to pay, so burning blue first leaves the member's green intact for
the one place it compensates somebody. Spending green first on a
subscription burns real money on the only thing that pays nobody.

> **Not decided.** The behaviour was preserved exactly as it arrived and
> routed through the ledger, so whichever order wins the balance stays
> explainable. Put to Marc 2026-12-17; two questions — which order on a
> subscription, and whether blue may pay for one at all.

## What a capper earns on

**Cash and green only.** Yellow and blue are playbucks: no money came in for
them, so there is nothing to pass on. Recorded per order line, because it
cannot be recovered from `amount_cents` after the fact.

| Column on `picks_orders` | |
|---|---|
| `ecapper_id` | who sold it — the upstream handle, never the display name |
| `cash_cents` | the part that arrived as money |
| `tokens_green` / `tokens_yellow` / `tokens_blue` | whole tokens, by colour |

`PicksOrder::capperBasisCents()` is `cash_cents + tokens_green × 100`. That is
the **basis**, not the payout — whether the capper is actually paid still
depends on how the pick graded.

`fundingReconciles()` checks the split still adds up to what was charged.
`OrderFundingService::mismatched()` finds rows where it stopped doing so,
which is worth knowing before anyone is paid from them.

`ecapper_id` is denormalised onto the order deliberately. The catalogue is a
live feed and a pick leaves it once the game ends, so an order settling days
later cannot join back to find who to pay.

**The id, never the name.** `CheckoutService::capperId()` returns null rather
than falling back to `expert_name`, unlike the display-oriented fallback in
`PicksPageService::expertsFromCatalogue()`. A name standing in for an id is
how the Romper table reached 38 spellings for ~15 people; an unattributed
sale is visible and fixable, a split identity is neither. Unattributed money
is reported under an empty key rather than dropped.

## The float — tokens bought and not yet spent

Raised by Marc on 2026-12-17, by way of gift-card **breakage**: the share of
stored value that is sold and never redeemed. His recollection was an
industry average near 12%, possibly falling.

Because **one token is one dollar**, an unspent token is money taken for a
product not delivered. It is a liability, not revenue, and the distinction
matters before any of this takes real money.

### Only green is a liability

| Colour | Breakage costs us | Why |
|---|---|---|
| **Green** | **yes** | cash came in for it |
| Yellow | no | a bonus; never was money |
| Blue | no | a makeup; never was money |

So the exposure is `SUM(users.tokens_purchased)` and nothing else. **Nothing
in the application reports that number today.** It is one query, but no page,
command or admin screen runs it.

### Stranding: the mechanic, and why it mostly does not apply here

Marc's point is that a holder rarely buys to the exact balance, and rather
than reach for cash to clear the remainder, they leave it. Measured against a
real board — prepaid picks at 12 / 14 / 15 / 21 / 28, each buyable once —
with tokens as the **only** tender:

| Pack | Tokens | Best spend | Stranded | Rate |
|---|---|---|---|---|
| `tok_25` | 25 | 21 | **4** | **16%** |
| `tok_60` | 60 | 57 | 3 | 5% |
| `tok_140` | 140 | 90 | 50 | 36% |

The $25 pack does strand 16%, above Marc's average. The 140 row is an
artefact of a five-pick board costing only 90 — that rolls to the next
slate and is not breakage.

**But a gift card strands value because the card is the only tender.** This
checkout takes tokens and card on the same line, so 4 leftover tokens still
buy a $12 pick with $8 on the card. The member never meets the "reach for
more cash" decision as a separate act — the card is already in the checkout,
for a play they want. The remainder stays spendable to the last token.

That is the anti-breakage property, and it is a consequence of the mixed
tender rather than anything aimed at this. Worth knowing before anyone
"simplifies" the checkout into tokens-or-card.

One exception, self-inflicted: the per-colour caps on the picks checkout let
a member deliberately hold green back and strand it. Small, and their choice,
but it exists because we built it.

### Three things nobody has decided

**1. Tokens never expire.** Verified 2026-12-17 — no expiry, no dormancy, no
mention of breakage anywhere in `app/Services/Tokens`, `app/Support/Tokens`
or this document. That is the member-friendly answer and the legally safest
one, but it was never a decision; it is an absence. It leaves the green float
open-ended.

**2. Breakage is not income on sale.** Under ASC 606 it is recognised in
proportion to actual redemptions, not booked when the pack is sold. An
accountant's call.

**3. Escheatment.** Some US states require unredeemed stored value to be
remitted as unclaimed property — reportedly New York and Georgia in full,
with many states exempting gift cards entirely. **That breakdown is from
secondary sources and is not verified**; it is recorded here so somebody asks
the question, not so somebody acts on it. It belongs with whoever handles the
company's filings, and it belongs there *before* tokens take real money.

## State of the build

**Built** (`app/Services/Tokens/`, `app/Support/Tokens/`):

- `TokenColour` — the wallet vocabulary, deliberately separate from grading
- `TokenSpendPlanner` → `TokenSpendPlan` — works out the split, writes nothing
- `TokenLedgerService` — applies a plan under a row lock, records every move
- `token_ledger_entries` — append-only history, with `reconcile()` to prove
  the balance columns still match it
- `OrderFundingService` — records the split onto orders, sums the basis per
  capper, finds rows that no longer add up
- Checkout stamps `ecapper_id` and the funding split on every sale
- **Token checkout**, on `channel: token`

96 tests, including all five worked examples asserted against Marc's own
figures.

### How a token checkout runs

1. Price every line on the server, as before.
2. Plan the spend against the member's wallet. Nothing is spent yet, so an
   abandoned or rejected cart costs them nothing.
3. Write pending rows, each carrying its own funding split.
4. **Spend the tokens**, before the card is asked for anything.
5. Charge the card for `cardCents` — what the wallet did not cover. If that
   is zero, no gateway call is made at all.
6. If the card declines, hand the tokens straight back.

Tokens go first because they are the half of the payment we control: a
decline then costs nothing to unwind. Card first would mean a real charge
standing against a sale that cannot complete, and a refund to argue about.
The return is written to the ledger as a `reversal` rather than erased — a
ledger that quietly loses both halves cannot answer "where did my tokens go".

Consequences worth knowing:

- **A PAW paid with any token is captured, not held**, so it leaves nothing
  for `picks:collect-paw` to come back for. The `pawOnCardAllowed()` guard is
  skipped for token sales for exactly that reason — it exists for uncollected
  holds, and this is not one. The order keeps `purchase_type = PAW`.
- **A token-only sale has no `transaction_id`**, because no transaction was
  made. `gateway_response_code` is `TOKENS`. Inventing a reference would put
  a row in the ledger that the Authorize.Net portal cannot find.
- **An empty wallet on the token channel fails** rather than quietly charging
  the whole cart to the card, which would be a payment the member did not
  choose.
- **A balance that moved between planning and paying fails without spending**
  anything, and without charging the card.

### The front end

`/picks` sends `channel: token` when the buyer presses **Checkout Tokens**.

- `POST /api/v1/picks/token-quote` answers what the wallet would cover.
  Read-only, spends nothing, and uses the same `PriceAuthority` as checkout
  so a quote and the charge that follows cannot name different figures — a
  test asserts they agree for the same cart.
- The split is never worked out in the browser. The spend order lives in one
  place; a second copy in JavaScript would disagree the first time either
  changed.
- `window.SD_TOKENS` is rendered **outside** the Accept.js block, because a
  cart the wallet covers needs no card, no client key and no gateway. Paying
  with tokens keeps working on a site where the gateway is switched off.
- Quotes are debounced: `render()` runs on every cart touch, so adding four
  picks asks once, not four times.
- The **Checkout Tokens** button's visibility is deliberately untouched.
  Hiding it from a member with an empty wallet would hide the only sign that
  tokens exist, and hiding it from a signed-out visitor would break the login
  redirect it already does.

The reserved whitespace right of the cards on `/picks` is untouched. The
wallet lives in the purchase panel, not in that column.


### Buying tokens

`POST /api/v1/member-center/tokens` charges before it credits.

The member's card is tokenised by Accept.js in the browser; only the
single-use token is posted. The **price is read from `member_center.token_packs`
server-side** - a posted amount would let the member name their own.

Order of operations, and it matters: charge, then credit, in one transaction
with the order row. The gateway is asked for an auth-capture (`PREPAID`),
and nothing is credited unless it says captured.

- Green gets `tokens`, Yellow gets `bonus` - a pack's bonus is Yellow, not Green.
- Both go through `TokenLedgerService::credit()` with reason `acquire` and
  share the order ref, so a balance can be traced back to the charge that
  paid for it, and `reconcile()` agrees afterwards.
- With the gateway switched off the sale is **refused**. It never falls back
  to granting the pack.

**What this replaced.** `MemberCenterService::buyTokens()` credited the pack
outright and wrote the order `status => 'paid'` with
`gateway => 'member_center_placeholder'`, having charged nothing. Any
signed-in member could call it, repeatedly. Once tokens became spendable at
picks checkout that was a way to mint real money - Green counts toward a
capper's basis, so free tokens would have driven real payouts. The method now
throws; the route goes through `TokenPurchaseService`.

### Choosing the mix

The wallet on `/picks` has a slider *and* a number box per colour under
**Choose which tokens to spend** - two views of one number, either one sets
it and the other follows. A slider is quick; a box is how you hit 137 of 220
without a fight. Both clamp to the balance, and an empty box mid-edit is left
alone until blur so clearing it to retype does not snap to zero under the
cursor.

Each caps how much of that colour the planner may reach for;
untouched, nothing is capped and the plan is the plain green, yellow, blue
order. A cap only ever holds tokens back - it is clamped to the real balance,
so a large number spends nothing extra, and it cannot lift the Blue
restriction.

Sent as `use_tokens: {green, yellow, blue}` on both `token-quote` and
`checkout`, so the quote and the charge plan the same way. A colour the member
did not pin is left out rather than sent as zero: absent means *no
preference*, zero means *spend none of it*.

**This is not only a preference - it moves money.** Cappers are compensated
from cash and Green alone, and a cart paid with Yellow and Blue only is
treated as pre-paid (`Tokens_rules1a`, the bracketed rule). So a member who
holds Green back reduces what the cappers on that sale earn. The panel says
so when Green is set to zero, but whether members should be able to choose at
all is Marc's call, not a UI decision.

### Paying with PayPal

Token packs can be bought with PayPal as well as a card. Picks checkout is
**card or tokens only** - PayPal honours an authorization for about three
days, so it cannot hold a Pay After Win bet that may sit over a weekend.
PayPal still reaches the whole catalogue indirectly: it buys tokens, and
tokens buy any pick, PAW included.

Two endpoints, both rate limited:

| Route | Does |
|---|---|
| `POST /api/v1/member-center/tokens/paypal/create` | opens a PayPal order at **our** price. Credits nothing |
| `POST /api/v1/member-center/tokens/paypal/capture` | captures, verifies, credits |

The browser hands us a PayPal order id, so it can hand us an old one, a
cheaper one, or the same one twice. Before a single token is written:

1. PayPal must report the capture `COMPLETED`;
2. the captured amount must equal the pack's configured price **to the cent,
   in USD** - approving the $25 pack must not credit the $50 one;
3. no ledger entry may already exist for that PayPal order.

The member row is locked for the duration, so two captures arriving together
cannot both pass check 3. The guard is keyed on the **ledger**, not the order
row, because the ledger is what the balance is built from. `ref` is
`PP-<paypal order id>`.

`PayPalClient` lives in `App\Services\Payments` alongside `AuthorizeNetGateway`.
It was in `App\Services\Insidescore\Checkout`, which would have made the
token wallet import from InsideScore - the same accidental coupling that made
`/token` crash when an InsideScore table was missing.

Only `PAYPAL_CLIENT_ID` reaches the browser; it identifies the merchant in the
SDK URL and is public by design. The secret and webhook id never leave the
server.

### Sample picks on an empty board

`PICKS_SAMPLE_WHEN_EMPTY` (config `picks.sample_when_empty`, **default off**).

When the live read *succeeds and returns nothing*, the board serves the
bundled fixture instead, so a dev box between slates still has something to
put in a cart. One live pick is enough to hide them again - the sample is for
an empty board, never padding for a thin one.

`/picks` shows a dashed warning whenever `catalogueSource === 'sample'`.
These are invented plays with real Buy buttons: without the banner a member
could spend real money, or real tokens, on a play nobody made. **Must stay
off in production.**

A live read that *fails* still falls back to the sample regardless of this
switch. That is a different concern - keeping the site up - and predates it.

**Not built, deliberately:** capture/replenish on grading, the distribution
itself, the keep-the-change ledger, and admin screens.

## Known gaps

Orders placed before 2026-12-14 have **no `ecapper_id`** — it was never
recorded, and the order keeps only the display name in `meta.expert`. They
report as unattributed. Any still present in the feed could be backfilled by
joining `sports_db.picks` on `pick_id`; the rest cannot be recovered.

Their `cash_cents` **was** backfilled from `amount_cents` by the migration,
which is exact: tokens did not exist to spend, so every one of them was a
card sale.

Tokens ride the same checkout rail as cards, which is still on hold behind
the five go-live blockers. None of this shortens that list.
