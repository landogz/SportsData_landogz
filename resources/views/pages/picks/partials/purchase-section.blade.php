@php
  use App\Services\Picks\PicksPageService;
  $buyer = $buyer ?? ['name' => 'Guest', 'member_ref' => 'guest', 'email' => ''];
  $reportRows = $reportRows ?? [];
  $vipOffer = $vipOffer ?? [];
  $marqueeUrl = $marqueeUrl ?? url('/romper-marquee');
  $deliveryCatalogue = $deliveryCatalogue ?? [];
@endphp
<section class="purchase-section delivery-section" aria-label="Your Picks">
    <header class="delivery-hero">
        <div class="section-head">
            <h2>Your Picks</h2>
            <div class="section-line"></div>
        </div>
        <p class="panel-lead">Full analysis after buy. The <strong>line at purchase</strong> (top right) is what we grade — buy time · last hour · close.</p>
    </header>

    <script type="application/json" id="picks-delivery-catalogue">@json($deliveryCatalogue)</script>

    <div class="delivery-layout">
        <div class="delivery-main-top">
            <div id="delivery-picks" class="delivery-picks" aria-live="polite"></div>

            <div id="delivery-empty" class="empty-state empty-state-action">
                <p class="empty-title">No Plays delivered yet</p>
                <p class="empty-copy">Add from Today’s Picks, checkout from the cart, then your write-ups land here.</p>
                <button type="button" class="btn-filter" data-picks-view="active">Browse Today’s Picks</button>
            </div>
        </div>

        <aside class="delivery-rail" aria-label="VIP Marquee">
            <div class="delivery-rail-sticky">
                <div class="rail-section rail-section-vip">
                    @include('partials.vip-5pack-box', [
                        'offer' => $vipOffer,
                        'joinUrl' => $marqueeUrl,
                        'variant' => 'picks',
                    ])
                </div>
            </div>
        </aside>

        <div class="delivery-main-bottom">
            <div id="purchase-checkout-block" class="purchase-card purchase-card-spaced delivery-checkout-block">
                <div class="checkout-head">
                    <div class="checkout-head-copy">
                        <h3>Checkout</h3>
                        <p class="cart-note">Pay here or from the floating cart on Today’s Picks.</p>
                    </div>
                    <div class="checkout-due" aria-live="polite">
                        <span class="checkout-due-label">Due · <span class="js-slip-count">0</span> plays</span>
                        <span class="checkout-due-amount js-slip-total">$0.00</span>
                    </div>
                </div>

                <div class="checkout-buyer" aria-label="Buyer">
                    <span class="checkout-buyer-avatar" aria-hidden="true">{{ strtoupper(substr((string) ($buyer['name'] ?? 'G'), 0, 1)) }}</span>
                    <div class="checkout-buyer-meta">
                        <span class="checkout-buyer-name">{{ $buyer['name'] ?? 'Guest' }}</span>
                        <span class="checkout-buyer-ref">{{ $buyer['member_ref'] ?? 'guest' }}@if(!empty($buyer['email'])) · {{ $buyer['email'] }}@endif</span>
                    </div>
                </div>

                {{--
                    These are the WHOLE BOARD's totals - every pick added up,
                    priced each way - not this cart. Sitting unlabelled inside
                    the checkout panel they read as the buyer's own subtotals,
                    which is a bad place to be wrong about money.
                --}}
                <div class="checkout-pack-row" role="group" aria-label="Price for the whole board">
                    <p class="checkout-pack-caption">Whole board &mdash; all {{ (int) (($soloCount ?? 0) + ($multiCount ?? 0)) }} plays</p>
                    <div class="checkout-pack-tile is-prepaid">
                        <span class="checkout-pack-label">All Pre-Paid</span>
                        <span class="checkout-pack-amount">${{ number_format((float) ($packTotalPrepaid ?? 0), 2) }}</span>
                    </div>
                    <div class="checkout-pack-tile is-paw">
                        <span class="checkout-pack-label">All PAW</span>
                        <span class="checkout-pack-amount">${{ number_format((float) ($packTotalPaw ?? 0), 2) }}</span>
                    </div>
                </div>

                <div id="purchase-cart-lines" class="cart-items checkout-cart-lines"></div>
                <div id="purchase-cart-empty" class="checkout-empty" hidden>
                    <p class="checkout-empty-title">Cart empty</p>
                    <p class="cart-note">Add Plays from Today’s Picks, then pay here.</p>
                </div>

                @if(config('authorizenet.enabled') && config('authorizenet.public_client_key'))
                {{--
                    None of these inputs has a `name`. That is deliberate: a
                    field with no name cannot be submitted to our server even if
                    someone later wraps this in a <form>. Accept.js reads them
                    by id and hands back a token; the digits never leave the
                    browser except to Authorize.Net.
                --}}
                <div class="checkout-card-form" id="checkout-card-form" aria-label="Card details">
                    <div class="checkout-card-form-head">
                        <span class="checkout-card-form-title">Card details</span>
                        @if(config('authorizenet.env') === 'sandbox')
                        <span class="checkout-card-form-badge">Test mode &middot; no real charge</span>
                        @endif
                    </div>
                    <div class="checkout-card-grid">
                        <div class="checkout-field checkout-field-wide">
                            <label for="sd-card-number">Card number</label>
                            <input type="text" id="sd-card-number" inputmode="numeric" autocomplete="cc-number"
                                   placeholder="1234 5678 9012 3456" maxlength="23" aria-describedby="sd-card-error">
                        </div>
                        <div class="checkout-field">
                            <label for="sd-card-exp">Expiry</label>
                            <input type="text" id="sd-card-exp" inputmode="numeric" autocomplete="cc-exp"
                                   placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="checkout-field">
                            <label for="sd-card-cvc">CVC</label>
                            <input type="text" id="sd-card-cvc" inputmode="numeric" autocomplete="cc-csc"
                                   placeholder="123" maxlength="4">
                        </div>
                        <div class="checkout-field">
                            <label for="sd-card-zip">ZIP</label>
                            <input type="text" id="sd-card-zip" inputmode="numeric" autocomplete="postal-code"
                                   placeholder="90210" maxlength="10">
                        </div>
                    </div>
                    <p class="checkout-card-error" id="sd-card-error" role="alert" hidden></p>
                    <p class="checkout-card-note">
                        Card details go straight to our payment provider. They never touch our servers.
                    </p>
                </div>
                @endif

                {{--
                    Final-sale terms, stated at the pay button rather than
                    buried in a linked policy page. Both lines render by
                    default and the cart script narrows to whichever applies —
                    a cart is all Pre-Paid or all Pay After Win, never a mix.
                    If the script does not run, the buyer still sees both
                    rules, which is the point: this is the disclosure an
                    acquirer asks for first when a charge is disputed.
                --}}
                <div class="sale-terms js-sale-terms" role="note" aria-label="Sale terms">
                    <p class="sale-terms-line is-prepaid">
                        <strong>Pre-Paid plays are final sale.</strong> The write-up is
                        delivered as soon as you pay, so a Pre-Paid purchase is not
                        refundable &mdash; win or lose.
                    </p>
                    <p class="sale-terms-line is-paw">
                        <strong>Pay After Win places a hold, not a charge.</strong> If the
                        play does not win, the hold is released in full and you are never
                        charged. If it wins, the hold is captured and that charge is final.
                    </p>
                </div>

                {{--
                    The wallet.

                    Hidden until the script confirms there is a signed-in
                    member with a balance, so a guest or an empty wallet is
                    not shown a panel of zeros next to a buy button.

                    The split is filled from the server's quote, never worked
                    out here: the spend order is green, then yellow, then
                    blue, and a second implementation of it in the browser
                    would disagree with the real one the first time either
                    changed. Until the quote lands, no numbers are claimed.
                --}}
                <div id="token-wallet" class="token-wallet" hidden>
                    <div class="token-wallet-head">
                        <h4 class="token-wallet-title">
                            <i class="fas fa-coins" aria-hidden="true"></i> Your tokens
                        </h4>
                        <span class="token-wallet-total"><strong id="tok-total">0</strong> available</span>
                    </div>

                    <ul class="token-balances" aria-label="Token balances">
                        <li class="token-chip token-chip--green">
                            @include('partials.tokens.icon', ['colour' => 'green', 'size' => 20])
                            Green <strong id="tok-green">0</strong>
                        </li>
                        <li class="token-chip token-chip--yellow">
                            @include('partials.tokens.icon', ['colour' => 'yellow', 'size' => 20])
                            Yellow <strong id="tok-yellow">0</strong>
                        </li>
                        <li class="token-chip token-chip--blue">
                            @include('partials.tokens.icon', ['colour' => 'blue', 'size' => 20])
                            Blue <strong id="tok-blue">0</strong>
                        </li>
                    </ul>

                    <p class="token-note">
                        One token is one dollar. Green is spent first, then Yellow, then Blue.
                    </p>

                    {{--
                        Choosing the mix. Collapsed by default: the order above
                        is the rule, and this is for the member who wants to
                        hold a colour back rather than something they must set.
                    --}}
                    <details id="token-mix" class="token-mix">
                        <summary class="token-mix-summary">Choose which tokens to spend</summary>

                        <div class="token-mix-body">
                            @foreach([['green','Green'],['yellow','Yellow'],['blue','Blue']] as [$slug, $label])
                                <div class="token-mix-row" data-colour="{{ $slug }}">
                                    <label class="token-mix-label" for="mix-{{ $slug }}">
                                        @include('partials.tokens.icon', ['colour' => $slug, 'size' => 19])
                                        {{ $label }}
                                    </label>
                                    <input type="range" class="token-mix-range" id="mix-{{ $slug }}"
                                           min="0" max="0" step="1" value="0"
                                           data-mix="{{ $slug }}"
                                           aria-label="{{ $label }} tokens to spend">
                                    {{--
                                        The same number, typeable. A slider is
                                        quick but cannot hit 137 of 220 without
                                        a fight, so either control sets the
                                        value and each follows the other.
                                    --}}
                                    <input type="number" class="token-mix-num" id="mix-{{ $slug }}-num"
                                           min="0" max="0" step="1" value="0"
                                           inputmode="numeric"
                                           data-mix-num="{{ $slug }}"
                                           aria-label="{{ $label }} tokens to spend, as a number">
                                </div>
                            @endforeach

                            <div class="token-mix-foot">
                                <button type="button" class="token-mix-reset" id="token-mix-reset">
                                    Use the normal order
                                </button>
                                <span class="token-mix-hint" id="token-mix-hint"></span>
                            </div>
                        </div>
                    </details>

                    <div id="token-split" class="token-split" hidden aria-live="polite">
                        <p class="token-split-line">
                            <span>Tokens cover</span>
                            <strong id="tok-covered">$0.00</strong>
                        </p>
                        <p class="token-split-line is-card" id="tok-card-line" hidden>
                            <span>Card pays the rest</span>
                            <strong id="tok-card">$0.00</strong>
                        </p>
                        <p class="token-split-note" id="tok-card-note" hidden>
                            Your tokens do not cover the whole cart. Add a card above to pay the balance.
                        </p>
                        <p class="token-split-note is-covered" id="tok-covered-note" hidden>
                            Your tokens cover this cart in full &mdash; no card needed.
                        </p>
                    </div>
                </div>

                <div class="cart-actions checkout-actions">
                    <button type="button" id="purchase-checkout-card" class="btn-buy btn-prepaid" aria-label="Checkout using Card">
                        <span class="buy-row">
                            <i class="far fa-credit-card buy-icon" aria-hidden="true"></i>
                            <span class="buy-copy">
                                <span class="buy-label">Checkout using Card</span>
                                <span class="buy-price js-slip-total">$0.00</span>
                            </span>
                        </span>
                    </button>
                    <button type="button" id="purchase-checkout-tokens" class="btn-buy btn-paw" aria-label="Checkout using Tokens">
                        <span class="buy-row">
                            <i class="fas fa-coins buy-icon" aria-hidden="true"></i>
                            <span class="buy-copy">
                                <span class="buy-label">Checkout using Tokens</span>
                                <span class="buy-price js-slip-total">$0.00</span>
                            </span>
                        </span>
                    </button>
                    <button type="button" class="btn-filter" data-picks-view="active">
                        <i class="fas fa-store buy-icon" aria-hidden="true"></i>
                        Continue shopping
                    </button>
                </div>
            </div>

            <div class="purchase-card purchase-card-spaced delivery-more-block upsell-section">
                <h3 id="rail-more-title">More Plays · same sport</h3>
                <p class="cart-note">Other cappers / games matching your delivered sports.</p>
                <div id="delivery-same-sport" class="delivery-same-sport cards-grid" role="list" aria-labelledby="rail-more-title"></div>
                <p id="delivery-same-sport-empty" class="report-empty" hidden>No same-sport Plays left on the board.</p>
            </div>

            <div class="purchase-card purchase-card-spaced delivery-also-block upsell-section">
                <h3 id="rail-also-title">Also added</h3>
                <p class="cart-note">Buyers of this capper also added these — ranked by L10 W-L.</p>
                <div id="delivery-also-added" class="delivery-also-added cards-grid" role="list" aria-labelledby="rail-also-title"></div>
                <p id="delivery-also-added-empty" class="report-empty" hidden>No companion Plays yet.</p>
            </div>

            <details class="purchase-card report-block purchase-card-spaced delivery-report-block">
                <summary class="report-head report-summary">
                    <h3 id="capper-report-title">Reports · Capper commission</h3>
                    <p class="report-lead">Month-end inputs. House keeps the remainder. Tap to expand.</p>
                </summary>
                @if(count($reportRows) === 0)
                <p class="report-empty">No capper rows yet.</p>
                @else
                <div class="report-cards is-visible" aria-label="Capper commission cards">
                    @foreach($reportRows as $row)
                    @php
                        $capper = (string) ($row['capper'] ?? '');
                        $initials = PicksPageService::expertInitials($capper, $row['ecapper_id'] ?? null);
                        $photo = (string) ($row['expert_photo'] ?? '');
                        $times = (int) ($row['times_chosen'] ?? 0);
                        $wins = (int) ($row['wins'] ?? 0);
                        $gbi = $row['gbi_floor'] ?? null;
                    @endphp
                    <article class="report-card">
                        <div class="report-capper">
                            @if($photo !== '')
                            <img src="{{ $photo }}" alt="" class="report-avatar" width="36" height="36" loading="lazy" decoding="async" onerror="this.hidden=true;this.nextElementSibling&&(this.nextElementSibling.hidden=false);">
                            <span class="report-avatar-fallback" hidden aria-hidden="true">{{ $initials }}</span>
                            @else
                            <span class="report-avatar-fallback" aria-hidden="true">{{ $initials }}</span>
                            @endif
                            <span class="report-capper-name">{{ $capper }}</span>
                        </div>
                        <dl class="report-card-stats">
                            <div><dt>Times</dt><dd class="report-stat">{{ $times }}</dd></div>
                            <div><dt>Wins</dt><dd class="report-stat {{ $wins > 0 ? 'is-win' : 'is-zero' }}">{{ $wins }}</dd></div>
                            <div>
                                <dt>GBI</dt>
                                <dd>
                                    @if($gbi !== null && $gbi !== '')
                                    <span class="report-gbi">{{ $gbi }}</span>
                                    @else
                                    <span class="report-gbi-chip">Floor TBD</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </article>
                    @endforeach
                </div>
                @endif
            </details>
        </div>
    </div>
</section>
