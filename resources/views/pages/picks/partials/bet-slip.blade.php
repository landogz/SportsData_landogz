{{-- Floating Peredion-style bet slip (Today's Picks only) --}}
<aside class="picks-bet-slip picks-bet-slip--floating is-collapsed"
       aria-label="Cart"
       @if(!empty($slipHidden)) hidden @endif>
    <button type="button"
            class="bet-slip-header"
            id="picks-slip-toggle"
            aria-expanded="false"
            aria-controls="picks-slip-body">
        <span class="bet-slip-header-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-linecap="round"/>
            </svg>
        </span>
        <span class="bet-slip-header-text">Cart</span>
        <span class="slip-quantity-badge js-slip-badge" role="status" aria-atomic="true" aria-label="0 plays in cart">0</span>
        <span class="bet-slip-chevron" aria-hidden="true"></span>
    </button>

    <div class="bet-slip-body" id="picks-slip-body">
        {{-- Single/Combo/System tabs removed: sportsbook chrome, Combo/System never enabled --}}

        <div class="part-slip-header">
            <div class="all-bs-card">
                <div class="empty-card js-slip-empty">
                    <img src="{{ asset('peredion/assets/img/playing-bet/bet-slip/empty-icon.png') }}" alt="" width="70" height="70" loading="lazy">
                    <h4 class="empty-title">Your cart is empty</h4>
                    <p>Add a Play from Today’s Picks.</p>
                </div>
                <div class="successfull-card js-slip-success" hidden>
                    <svg class="slip-success-svg" viewBox="0 0 130.2 130.2" aria-hidden="true">
                        <circle class="path circle" fill="none" stroke="#1f9d63" stroke-width="6" cx="65.1" cy="65.1" r="62.1"></circle>
                        <polyline class="path check" fill="none" stroke="#1f9d63" stroke-width="6" stroke-linecap="round" points="100.2,40.2 51.5,88.8 29.8,67.5"></polyline>
                    </svg>
                    <h4 class="empty-title">Checkout recorded</h4>
                    <p>Check Purchase for your order.</p>
                </div>
                <div class="js-slip-list single-bs-list" id="picks-slip-items"></div>
            </div>
        </div>

        <div class="bet-slip-calculation">
            <div class="total-calc">
                <div class="single-calc">
                    <span class="text">Total stake</span>
                    <span class="number js-slip-total">$0.00</span>
                </div>
                <div class="single-calc">
                    <span class="text">Plays</span>
                    <span class="number js-slip-count">0</span>
                </div>
            </div>
            <div class="calc-finish">
                <button type="button" class="prd-btn-1 js-slip-checkout-card" id="slip-checkout-card" aria-label="Checkout using Card">
                    <i class="far fa-credit-card" aria-hidden="true"></i>
                    Checkout using Card
                    <span aria-hidden="true">→</span>
                </button>
                <button type="button" class="prd-btn-tokens js-slip-checkout-tokens" id="slip-checkout-tokens" aria-label="Checkout using Tokens">
                    <i class="fas fa-coins" aria-hidden="true"></i>
                    Checkout using Tokens
                </button>
                <button type="button" class="calc-dlt js-slip-clear" aria-label="Clear cart">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            {{-- Same terms as the purchase page; see purchase-section for why both render. --}}
            <div class="sale-terms sale-terms-compact js-sale-terms" role="note" aria-label="Sale terms">
                <p class="sale-terms-line is-prepaid"><strong>Pre-Paid is final sale</strong> &mdash; not refundable once the write-up is delivered.</p>
                <p class="sale-terms-line is-paw"><strong>Pay After Win is a hold</strong> &mdash; released in full if the play does not win.</p>
            </div>
            <a href="{{ route('picks.purchase') }}" class="slip-review-link" data-picks-view="purchase">Review purchase</a>
            <p class="cart-note">Card uses hosted checkout — no card number is stored here. Tokens debit member balance.</p>
        </div>
    </div>
</aside>
