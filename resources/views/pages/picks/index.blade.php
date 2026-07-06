@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/picks.css') }}">
<!-- Picks begin -->
<div class="picks">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 col-xl-8">
                @if(isset($picks) && !empty($picks))
                <div class="filters-container">
                    <div class="filter-menu">
                        <div class="row filter-row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option>All Experts</option>
                                        <option>Last 24 hours</option>
                                        <option>Last 12 hours</option>
                                        <option>Last 6 hours</option>
                                        <option>Last 1 hours</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <select class="form-control">
                                        <option value="">All Sports</option>
                                        @foreach($leagues as $league)
                                        <option value="{{ $league->league_id }}">{{ Str::upper($league->league_abbreviation).' '.Str::title($league->sport_name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @forelse($picks as $key => $pick)
                <div class="row" id="{{ $key }}">
                    <div class="col-lg-12">
                        <!-- Sport Category -->
                        <div class="picks-divider">
                            <img src="{{ $pick['league_logo'] }}" height="30" alt="{{ $pick['league_abbreviation'] }} Logo">
                            {{ $pick['league_abbreviation'].' '.Str::title($pick['sport_name']) }}
                        </div>

                        <!-- Pick Cards -->
                        <div class="row">
                            <!-- Loop Every Pick -->
                             @foreach($pick['details'] as $detailed_pick)
                            <div class="col-12 col-xl-12 mb-4">
                                <div class="card pick-card position-relative h-100">
                                    <div class="card-header-container">
                                        {{-- <div class="highlight-badge">HOT STREAK!</div> --}}
                                        <div class="card-header">
                                            <i class="fas fa-star me-2"></i>
                                            {{ $detailed_pick->title }}
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="expert-pick-text">
                                            {!! trim($detailed_pick->teaser ?? '') !== '' ? $detailed_pick->teaser : $detailed_pick->body !!}
                                        </p>
                                    </div>
                                    <div class="pricing-row">
                                        {{-- <div class="price-options">
                                            <div class="price regular-price">
                                                Pay After Win: {{ $detailed_pick->price }}
                                            </div>
                                            <div class="price discounted">
                                                Pre-paid: {{ $detailed_pick->discountedPrepaidPrice }}
                                            </div>
                                        </div> --}}
                                        <div class="price-options">
                                            <div class="pricing-option" onclick="selectOption(this, 'pay-after')">
                                                <label class="radio-container">
                                                    <input type="radio" name="pricing_{{ $detailed_pick->pick_id }}" class="custom-radio" value="pay-after" checked>
                                                    <span class="radio-checkmark"></span>
                                                </label>
                                                <div class="price-info">
                                                    <div class="price-type">Pay After Win: </div>
                                                    <div class="price-amount">{{ $detailed_pick->price }}</div>
                                                </div>
                                            </div>
                                            <div class="pricing-option" onclick="selectOption(this, 'pre-paid')">
                                                <label class="radio-container">
                                                    <input type="radio" name="pricing_{{ $detailed_pick->pick_id }}" class="custom-radio" value="pre-paid">
                                                    <span class="radio-checkmark"></span>
                                                </label>
                                                <div class="price-info">
                                                    <div class="price-type">Discount Pre-paid: </div>
                                                    <div class="price-amount highlight">{{ $detailed_pick->discountedPrepaidPrice }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="buttons">
                                            <button class="btn btn-buy">
                                                <i class="fas fa-shopping-cart me-2"></i> BUY NOW
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @empty
                <div class="error">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-xl-6 col-lg-6">
                                <div class="part-img">
                                    <img src="assets/img/error.png" alt="">
                                </div>
                                <div class="part-text">
                                    <h4>Sorry, No picks found!</h4>
                                    <a href="{{ url('home') }}" class="back-to-home-btn">Back to home</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
            <div class="col-lg-4">
                <!-- Top Pickers Sidebar -->
                <div class="card mb-4 sidebar-card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-trophy me-2"></i> TOP PICKERS
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">Jim Feist</span>
                                <span class="badge bg-success rounded-pill ms-2">HOT</span>
                                <div class="text-muted small">NBA Specialist</div>
                            </div>
                            <span class="text-success fw-bold">66%</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">Big Mike</span>
                                <div class="text-muted small">MIKRODATA™ Expert</div>
                            </div>
                            <span class="text-success fw-bold">71%</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">Alex Thompson</span>
                                <div class="text-muted small">MLB Sharp</div>
                            </div>
                            <span class="text-success fw-bold">63%</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">Vegas Insider</span>
                                <div class="text-muted small">All Sports</div>
                            </div>
                            <span class="text-success fw-bold">58%</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">Sarah Wilson</span>
                                <div class="text-muted small">NFL Expert</div>
                            </div>
                            <span class="text-success fw-bold">62%</span>
                        </a>
                    </div>
                    <div class="card-footer text-center">
                        <a href="#" class="btn btn-sm btn-outline-primary">View All Experts</a>
                    </div>
                </div>

                <!-- Hot Game Picks Sidebar -->
                <div class="card sidebar-card">
                    <div class="card-header bg-danger text-white">
                        <i class="fas fa-fire me-2"></i> HOT GAME PICKS
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-primary">NBA</span>
                                <small class="text-muted">7:30 PM ET</small>
                            </div>
                            <div class="fw-bold">Celtics vs. Knicks</div>
                            <div class="small">
                                <i class="fas fa-users me-1 text-primary"></i> 124 Picks Available
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-primary">NBA</span>
                                <small class="text-muted">9:00 PM ET</small>
                            </div>
                            <div class="fw-bold">Nuggets vs. Timberwolves</div>
                            <div class="small">
                                <i class="fas fa-users me-1 text-primary"></i> 98 Picks Available
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-success">MLB</span>
                                <small class="text-muted">8:10 PM ET</small>
                            </div>
                            <div class="fw-bold">Yankees vs. Red Sox</div>
                            <div class="small">
                                <i class="fas fa-users me-1 text-primary"></i> 76 Picks Available
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-success">MLB</span>
                                <small class="text-muted">10:15 PM ET</small>
                            </div>
                            <div class="fw-bold">Dodgers vs. Giants</div>
                            <div class="small">
                                <i class="fas fa-users me-1 text-primary"></i> 65 Picks Available
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-info">NHL</span>
                                <small class="text-muted">7:00 PM ET</small>
                            </div>
                            <div class="fw-bold">Rangers vs. Hurricanes</div>
                            <div class="small">
                                <i class="fas fa-users me-1 text-primary"></i> 42 Picks Available
                            </div>
                        </a>
                    </div>
                    <div class="card-footer text-center">
                        <a href="#" class="btn btn-sm btn-outline-danger">View All Games</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Picks end -->

<script type="text/javascript">
   $(document).ready(function() {
        // Function to handle option selection
        window.selectOption = function(element, value) {
            const $element = $(element);
            const $card = $element.closest('.pick-card');
            const radioName = $element.find('input[type="radio"]').attr('name');

            // Remove selected class from all options within this card only
            $card.find('.pricing-option').removeClass('selected');

            // Add selected class to the clicked option
            $element.addClass('selected');

            // Check the corresponding radio button
            $card.find('input[name="' + radioName + '"][value="' + value + '"]').prop('checked', true);
        };

        // Click handler for pricing options (if not using the inline onclick attribute)
        $('.pricing-option').on('click', function() {
            if (!$(this).attr('onclick')) {
            const value = $(this).find('input[type="radio"]').val();
            selectOption(this, value);
            }
        });

        // Direct click handler for radio buttons
        $('.custom-radio').on('change', function() {
            const value = $(this).val();
            selectOption($(this).closest('.pricing-option'), value);
        });

        // Initialize button text for all cards based on default selections
        $('.pick-card').each(function() {
            const $card = $(this);
            const radioName = $card.find('.custom-radio').first().attr('name');
            const initialValue = $card.find('input[name="' + radioName + '"]:checked').val();
            $card.find('input[name="' + radioName + '"]:checked').closest('.pricing-option').addClass('selected');
        });
    });
  </script>
@endsection
