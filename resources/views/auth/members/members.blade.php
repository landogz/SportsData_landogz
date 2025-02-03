@extends('auth.layouts')

@section('content')

<style>
     .pricing-section {
            padding: 60px 0;
            text-align: center;
        }
        .pricing-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
        }
        .pricing-card .icon {
            font-size: 60px;
            color: #007bff;
            margin-bottom: 15px;
        }
        .pricing-card h3 {
            font-size: 24px;
            margin: 15px 0;
            font-weight: bold;
        }
        .pricing-card p {
            font-size: 14px;
            color: #6c757d;
        }
        .pricing-card .price {
            font-size: 28px;
            font-weight: bold;
            margin: 15px 0;
            color: #007bff;
        }
        .btn-plan {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-plan:hover {
            background: #0056b3;
        }
    .info-card:hover {
        transform: translateY(-10px);
    }
</style>
  <link href="https://cdn.datatables.net/2.0.4/css/dataTables.dataTables.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.dataTables.css" rel="stylesheet">
<div class="pagetitle">
      <h1>Dashboard</h1>
    </div>

  <section class="section dashboard">
    <div class="row justify-content-center">
        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row justify-content-center">
                <!-- Sales Card -->
                <div class="col-xxl-2 col-md-4 mb-4">
                    <div class="card info-card sales-card ">
                        <div class="card-body">
                            <h5 class="card-title">Purchased Tokens</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    {{-- <i class="bi bi-cart"></i> --}}
                                    <img src="{{ asset('img/adds/token-green.png') }}"  alt="Profile" class="rounded-circle" width="70" height="70">
                                </div>
                                <div class="ps-3">
                                    <h6>$140</h6>
                                    {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Sales Card -->

                <!-- Revenue Card -->
                <div class="col-xxl-2 col-md-4 mb-4">
                    <div class="card info-card revenue-card">
                        <div class="card-body">
                            <h5 class="card-title">Bonus Tokens</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    {{-- <i class="bi bi-currency-dollar"></i> --}}
                                    <img src="{{ asset('img/adds/token.png') }}"  alt="Profile" class="rounded-circle" width="70" height="70">
                                </div>
                                <div class="ps-3">
                                    <h6>$140</h6>
                                    {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Revenue Card -->

                <!-- Customers Card -->
                <div class="col-xxl-2 col-md-4 mb-4">
                    <div class="card info-card customers-card">
                        <div class="card-body">
                            <h5 class="card-title">Makeup Tokens</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    {{-- <i class="bi bi-people"></i> --}}                                    
                                    <img src="{{ asset('img/adds/token-blue.jpg') }}"  alt="Profile" class="rounded-circle" width="70" height="70">
                                </div>
                                <div class="ps-3">
                                    <h6>$140</h6>
                                    {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Customers Card -->

                <!-- Add more cards (4th and 5th columns) -->
                <div class="col-xxl-2 col-md-4 mb-4">
                    <div class="card info-card  customers-card">
                        <div class="card-body">
                            <h5 class="card-title">N/A</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>$140</h6>
                                    {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Card 4 -->

                <div class="col-xxl-2 col-md-4 mb-4">
                    <div class="card info-card  customers-card">
                        <div class="card-body">
                            <h5 class="card-title">N/A</h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>$140</h6>
                                    {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Card 5 -->
            </div>
        </div><!-- End Left side columns -->
    </div>
   
    
    <div class="container">
        <div class="row">
            
            <!-- Basic Plan -->
            <div class="col-md-4">
                <div class="pricing-card">
                    <i class="bi bi-person icon"></i>
                    <h3>FREE</h3>
                    <p>Perfect for beginners who are getting started.</p>
                    <p class="price">$19.99 / month</p>
                    <button class="btn-plan">Get Started</button>
                </div>
            </div>

            <!-- Pro Plan -->
            <div class="col-md-4">
                <div class="pricing-card">
                    <i class="bi bi-trophy icon"></i>
                    <h3>6 Months</h3>
                    <p>Perfect for beginners who are getting started.</p>
                    <p class="price">$49.99 / month</p>
                    <button class="btn-plan">Get Started</button>
                </div>
            </div>

            <!-- Enterprise Plan -->
            <div class="col-md-4">
                <div class="pricing-card">
                    <i class="bi bi-graph-up-arrow icon"></i>
                    <h3>12 Months</h3>
                    <p>Perfect for beginners who are getting started.</p>
                    <p class="price">$99.99 / month</p>
                    <button class="btn-plan">Get Started</button>
                </div>
            </div>

        </div>
    </div>


    
</section>


  
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
@endsection