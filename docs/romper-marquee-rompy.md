# Rompy — /romper-marquee

Share for **Tim** (picks and ads), **Ian** (VIP assignment), and **Eric**. The live page is https://sportsdata.com/romper-marquee.

Static copy only. This page does not charge.

Marc’s note: we do not have to bridge an API to move this. Treat the next step as a **code update** — change the page when the offer changes. The VIP screen at [devexperts VIP assignment](https://devexperts.sportsdataodds.com/admin/vip/assignment) can still be the place the product lives. It does not have to be a live feed into this box.

## Seats

- **House** — SportsData. Sells the package and keeps what is not disbursed.
- **Contributor** — the capper. Commission comes out of VIP income.
- **User** — the buyer. Pays retail (PAW) or the prepaid discount.

## Display page

`/romper-marquee` is the display. The sale box sits under Yesterday Tickets.

Static 5-pack. Swap the numbers in code when the pack changes:

| Capper | PAW |
|--------|-----|
| JP | $20 |
| RV | $20 |
| CD | $35 |
| MF | $30 |
| DD | $35 |
| **Retail** | **$140** |
| **Prepaid (30% off)** | **$98** |

VIP line on the box: **Join the VIP. Marquee included.** No monthly dollar until Marc names it. The button does not charge.

The old `$99 Daily / $299 Weekly / $599 Monthly` ladder and the 1–2–3–4 steps are off this box.

## Buy

Ian owns the product, the price, the days active, and who is assigned on the VIP screen. Eric is in the mix on that side with him.

Buyer path on sportsdata.com: `/romper-marquee` pack box → `/picks` (display) → `/picks/cart` → `/picks/purchase` (Card or Token → `POST /api/v1/picks/record-purchase`). Catalogue is `GET api/get_picks` on Devexperts; while that key is off, the page reads `storage/app/fixtures/picks/get_picks.sample.json` (`PICKS_API_ACTIVE=false`).

### Grade challenge wedge (Marc)

When a buyer challenges a grade, triangulate three bookends — do not argue from memory:

| Piece | Role |
|-------|------|
| **Time of buy** | Locks Play · Rating (grade at buy). Stamped when the pick hits the cart; stored on purchase + help. |
| **Last hour** | Market grind before lock / kick. Sparks live here. |
| **Closing line** | Where the world settled. |

Display stays lean: **Play** · **Rating** · **Grade at time of buy**. Do **not** invent last hour or close on the card until the odds feed supplies them. Help / purchase payloads already reserve `last_hour` and `closing_line` (null until feed).

VIP assignment stays on [devexperts VIP assignment](https://devexperts.sportsdataodds.com/admin/vip/assignment). Card numbers never land in this app.

Month-end split stays with Ian. Pool is VIP income. Pay contributors by:

- how many times Marc chose them on the Marquee
- how many times they won
- a minimum cut of that income (Marc called this a **GBI** — a floor so a capper in the pack still gets something)

Weights are not set. House keeps the remainder.

## 3-day free trial

Not built on this pass.

- Checkbox for a free 3-day trial.
- Date stamp after the first use. It cannot be used again.
- Bot signups need a sweep and a purge. That control is the missing piece.

## Email

The email generates the buzz. Not built on this pass.

## Next day

Recap, display images, and recap boxes. Not built on this pass.

## YouTube wheel

Marc’s `sd_sports_wheel_interactive.html` is the Orshot / YouTube graphic, not this sale box.

- Sports: NFL, CFB, NBA, CBB, MLB, WNBA
- Each slice shows a static W-L
- Click a slice or SPIN
- Orange `#E8650A`, transparent background, sized like an embed

It stays a video piece. It is not mounted on `/romper-marquee`.
