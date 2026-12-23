@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/picks.css') }}">
{{-- Picks Cart --}}
<div class="picks">
    <div class="container">
        <div class="card pick-card">
            <div class="card-header-container">
                <div class="card-header">
                    <h3 class="mb-0 cart-title"><i class="fas fa-shopping-cart me-2"></i>Sports Picks Cart</h3>
                </div>
            </div>
            <div id="cart-items-container">
                <!-- Cart items will be added here -->
            </div>

            <div id="cart-empty" class="empty-cart d-none">
                <p class="mb-0">Your cart is empty.</p>
            </div>

            <div id="cart-summary" class="cart-summary">
                <div class="row">
                    <div class="col-12 col-xl-8 col-lg-8 col-md-8">
                        <p class="mb-1">Subtotal: <span id="subtotal" class="fw-bold">$0.00</span></p>
                        <p class="mb-1">Tax (7%): <span id="tax" class="fw-bold">$0.00</span></p>
                        <p>Total: <span id="total" class="fw-bold">$0.00</span></p>
                    </div>
                    <div class="col-12 col-xl-4 col-lg-4 col-md-4 checkout-btn-container">
                        <button id="checkout-card" class="btn btn-primary">
                            <i class="far fa-credit-card me-2"></i> Checkout using Card
                        </button>
                        <button id="checkout-tokens" class="btn btn-success">
                            <i class="fas fa-coins me-2"></i> Checkout using Tokens
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    // Sample cart data
    const cartItems = [
        { id: 1, title: "NFL: Eagles vs Cowboys - Eagles -3.5", price: 29.99 },
        { id: 2, title: "NBA: Lakers vs Celtics - Over 220.5", price: 19.99 },
        { id: 3, title: "MLB: Yankees vs Red Sox - Yankees ML", price: 24.99 },
        { id: 4, title: "NHL: Maple Leafs vs Canadiens - Under 5.5", price: 14.99 }
    ];

    // Function to update cart display
    function updateCart() {
        const $cartContainer = $('#cart-items-container');
        const $emptyCart = $('#cart-empty');
        const $cartSummary = $('#cart-summary');

        // Clear existing cart items
        $cartContainer.empty();

        if (cartItems.length === 0) {
            $emptyCart.removeClass('d-none');
            $cartSummary.addClass('d-none');
            return;
        }

        $emptyCart.addClass('d-none');
        $cartSummary.removeClass('d-none');

        // Add items to cart
        $.each(cartItems, function(index, item) {
            const $cartItem = $('<div>').addClass('cart-item').html(`
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="cart-item-title mb-0">${item.title}</p>
                    </div>
                    <div class="col-md-2 text-end">
                        <p class="mb-0 fw-bold">${item.price.toFixed(2)}</p>
                    </div>
                    <div class="col-md-2 text-end">
                        <button class="btn-remove" data-id="${item.id}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            `);
            $cartContainer.append($cartItem);
        });

        // Update totals
        updateTotals();
    }

    // Function to remove item from cart
    function removeItem(id) {
        const index = cartItems.findIndex(item => item.id === id);
        if (index !== -1) {
            cartItems.splice(index, 1);
            updateCart();
        }
    }

    // Function to update totals
    function updateTotals() {
        const subtotal = cartItems.reduce((sum, item) => sum + item.price, 0);
        const tax = subtotal * 0.07;
        const total = subtotal + tax;

        $('#subtotal').text(`${subtotal.toFixed(2)}`);
        $('#tax').text(`${tax.toFixed(2)}`);
        $('#total').text(`${total.toFixed(2)}`);
    }

    // Document ready
    $(document).ready(function() {
        // Initialize cart
        updateCart();

        // Setup event delegation for remove buttons
        $(document).on('click', '.btn-remove', function() {
            const id = $(this).data('id');
            removeItem(id);
        });

        // Setup checkout buttons
        $('#checkout-card').on('click', function() {
            if (cartItems.length > 0) {
                alert('Processing card checkout...');
                // Here you would integrate with payment processor
            }
        });

        $('#checkout-tokens').on('click', function() {
            if (cartItems.length > 0) {
                alert('Processing token checkout...');
                // Here you would integrate with token payment system
            }
        });
    });
</script>
@endsection
