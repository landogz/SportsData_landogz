@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">

<style>
    body {
        font-family: 'Times New Roman', sans-serif;
    }
    
    h1, h2, h3, h4, h5, h6, span {
        font-family: 'Times New Roman', sans-serif;
    }
    
    span a {
        font-family: 'Times New Roman', sans-serif;
    }
    
    .nba-container02 {
        background-image: url(/img/helmets/mlb2.png) !important;
        background-position: center;
        background-size: contain;
        background-repeat: no-repeat;
        padding: 3.5rem 0;
    }
    
    a:hover {
        color: #f28500;
    }
    
    .nba-container08 {
        width: 8.75% !important;
    }
    
    .nba-container20 {
        width: 8.75% !important;
        border-color: #975737;
    }
    
    .nba-container24 {
        border-color: #975737;
    }
    
    .nba-container07 {
        background-color: #975737;
    }

    @media (max-width: 991px) {
        .nba-container13, .nba-container24 {
            width: 25%;
        }
    }
    
    @media (max-width: 479px) {
        .nba-container03 {
            width: 30% !important;
        }
        
        .nba-container04 {
            width: 40% !important;
        }
        
        .nba-container05 {
            width: 30% !important;
        }
        
        .nba-container20 {
            width: 8.75% !important;
        }
    }
</style>

@php
    $goodCount = 0; // Initialize counter variable
    $badCount = 0; // Initialize counter variable
    $uglyCount = 0; // Initialize counter variable
    $miscCount = 0; // Initialize counter variable
    $date_database = '';
    
    // Calculate the count of items where the category is 'The Good'
    foreach ($combinedData as $data) {
        if ($data->team_id == '506' && $data->game == 'today') {
            $date_database = $data->Series_Text;
        }
        
        if ($data->Category == 'The Good') {
            $goodCount++;
        }
        
        if ($data->Category == 'The Bad') {
            $badCount++;
        }
        
        if ($data->Category == 'The Ugly') {
            $uglyCount++;
        }
        
        if ($data->Category == 'Misc') {
            $miscCount++;
        }
    }
@endphp

<div>
    <div class="nba-container">
        <div class="nba-container01" style="padding:0px !important;">
            @foreach ($combinedData as $data)
                @if ($data->team_id == '506' && $data->game == 'today')
                    <div class="nba-container02">
                        <div class="nba-container03">
                            <span class="nba-text">
                                <span>&nbsp;</span>
                                <br>
                                <span><a href="{{ url('mlb2minsy') }}">Y'Day</a></span>
                                <br>
                                <span>&nbsp;</span>
                            </span>
                        </div>
                        
                        <div class="nba-container04">
                            <!-- ATS/OU navigation could go here -->
                        </div>
                        
                        <div class="nba-container05">
                            <span class="nba-text009">
                                <span>&nbsp;</span>
                                <br>
                                <span>{{ $date_database }}</span>
                                <br>
                                <span>&nbsp;</span>
                            </span>
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- The Good Section -->
            @if ($goodCount > 0)
                <div class="nba-container06">
                    <div class="nba-container07">
                        <div class="nba-container08">
                            <h1 class="nba-text025"></h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">Line</h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">
                                <span>Day Week</span>
                            </h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">
                                <span>Site Day</span>
                            </h1>
                        </div>
                        
                        <div class="nba-container13">
                            <h1 class="nba-text025">
                                <span>The Good</span>
                            </h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">Series MRT</h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">Series Site</h1>
                        </div>
                        
                        <div class="nba-container08">
                            <h1 class="nba-text025">
                                <span>Line</span>
                            </h1>
                        </div>
                        
                        <div class="nba-container08 dupimage">
                            <h1 class="nba-text018"></h1>
                        </div>
                    </div>
                </div>
            @endif

            @foreach ($combinedData as $data)
                @if ($goodCount > 0 && $data->team_id != '506' && $data->Category == 'The Good')
                    @php
                        $image_display = '';
                        
                        // Check if this is the 2nd record per category and should show the login button
                        $showLoginButton = !Auth::check() && !empty($data->replace_image_with_login) && $data->replace_image_with_login;
                        
                        if ($showLoginButton) {
                            $image_display = null; // Ensure image is not displayed
                        } else {
                            switch ($data->status) {
                                case 'Win':  $image_display = 'img/adds/money.png'; break;
                                case 'Loss': $image_display = 'img/adds/trash.png'; break;
                                case 'Rain': $image_display = 'img/adds/rain.png'; break;
                                case 'Rain1': $image_display = 'img/adds/rain1.png'; break;
                                case 'Push': $image_display = 'img/adds/push.png'; break;
                                case 'Ghost': $image_display = 'img/adds/ghost.png'; break;
                                default: $image_display = $data->logo; break;
                            }
                        }
                    @endphp
                    
                    <div class="nba-container18">
                        <div class="nba-container19">
                            @if ($showLoginButton)
                                <!-- Show login button instead of image -->
                                <a href="{{ route('register', ['redirect' => urlencode(request()->path())]) }}"
                                   class="btn btn-warning fw-bold text-uppercase shadow"
                                   style="background: #ff6000 !important; color: #fff; width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                    Register
                                </a>
                            @else
                                <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
                                <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                            @endif
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->MLine }}</h1>
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->Week_Text }}</h1>
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->Even }}</h1>
                        </div>
                        
                        <div class="nba-container24">
                            <h1 class="nba-text052">{!! $data->Middle_text !!}</h1>
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->Np }}</h1>
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->Series_Text }}</h1>
                        </div>
                        
                        <div class="nba-container20">
                            <h1 class="nba-text044">{{ $data->MLine }}</h1>
                        </div>
                        
                        <div class="nba-container19 dupimage">
                            @if ($showLoginButton)
                                <!-- Show login button instead of image -->
                                <a href="{{ route('login', ['redirect' => urlencode(request()->path())]) }}"
                                   class="btn btn-primary fw-bold text-uppercase shadow"
                                   style="width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                    Sign In
                                </a>
                            @else
                                <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
                                @if (!in_array($data->status, ['Win', 'Loss', 'Rain', 'Rain1', 'Push', 'Ghost']))
                                    <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- The Bad Section -->
        @if ($badCount > 0)
            <div class="nba-container06">
                <div class="nba-container07">
                    <div class="nba-container08">
                        <h1 class="nba-text025"></h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Line</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Day Week</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Site Day</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container13">
                        <h1 class="nba-text025">
                            <span>The Bad</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series MRT</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series Site</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Line</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08 dupimage">
                        <h1 class="nba-text018"></h1>
                    </div>
                </div>
            </div>
        @endif

        @foreach ($combinedData as $data)
            @if ($badCount > 0 && $data->Category == 'The Bad')
                @php
                    $image_display = '';
                    
                    // Check if this is the 2nd record per category and should show the login button
                    $showLoginButton = !Auth::check() && !empty($data->replace_image_with_login) && $data->replace_image_with_login;
                    
                    if ($showLoginButton) {
                        $image_display = null; // Ensure image is not displayed
                    } else {
                        switch ($data->status) {
                            case 'Win':  $image_display = 'img/adds/money.png'; break;
                            case 'Loss': $image_display = 'img/adds/trash.png'; break;
                            case 'Rain': $image_display = 'img/adds/rain.png'; break;
                            case 'Rain1': $image_display = 'img/adds/rain1.png'; break;
                            case 'Push': $image_display = 'img/adds/push.png'; break;
                            case 'Ghost': $image_display = 'img/adds/ghost.png'; break;
                            default: $image_display = $data->logo; break;
                        }
                    }
                @endphp
                
                <div class="nba-container18">
                    <div class="nba-container19">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('register', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-warning fw-bold text-uppercase shadow"
                               style="background: #ff6000 !important; color: #fff; width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Register
                            </a>
                        @else
                            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
                            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                        @endif
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Week_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Even }}</h1>
                    </div>
                    
                    <div class="nba-container24">
                        <h1 class="nba-text052">{!! $data->Middle_text !!}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Np }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Series_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container19 dupimage">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('login', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-primary fw-bold text-uppercase shadow"
                               style="width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Sign In
                            </a>
                        @else
                            <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
                            @if (!in_array($data->status, ['Win', 'Loss', 'Rain', 'Rain1', 'Push', 'Ghost']))
                                <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endforeach

        <!-- The Ugly Section -->
        @if ($uglyCount > 0)
            <div class="nba-container06">
                <div class="nba-container07">
                    <div class="nba-container08">
                        <h1 class="nba-text025"></h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Line</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Day Week</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Site Day</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container13">
                        <h1 class="nba-text025">
                            <span>The Ugly</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series MRT</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series Site</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Line</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08 dupimage">
                        <h1 class="nba-text025"></h1>
                    </div>
                </div>
            </div>
        @endif

        @foreach ($combinedData as $data)
            @if ($uglyCount > 0 && $data->Category == 'The Ugly')
                @php
                    $image_display = '';
                    
                    // Check if this is the 2nd record per category and should show the login button
                    $showLoginButton = !Auth::check() && !empty($data->replace_image_with_login) && $data->replace_image_with_login;
                    
                    if ($showLoginButton) {
                        $image_display = null; // Ensure image is not displayed
                    } else {
                        switch ($data->status) {
                            case 'Win':  $image_display = 'img/adds/money.png'; break;
                            case 'Loss': $image_display = 'img/adds/trash.png'; break;
                            case 'Rain': $image_display = 'img/adds/rain.png'; break;
                            case 'Rain1': $image_display = 'img/adds/rain1.png'; break;
                            case 'Push': $image_display = 'img/adds/push.png'; break;
                            case 'Ghost': $image_display = 'img/adds/ghost.png'; break;
                            default: $image_display = $data->logo; break;
                        }
                    }
                @endphp
                
                <div class="nba-container18">
                    <div class="nba-container19">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('register', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-warning fw-bold text-uppercase shadow"
                               style="background: #ff6000 !important; color: #fff; width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Register
                            </a>
                        @else
                            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
                            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                        @endif
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Week_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Even }}</h1>
                    </div>
                    
                    <div class="nba-container24">
                        <h1 class="nba-text052">{!! $data->Middle_text !!}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Np }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Series_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container19 dupimage">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('login', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-primary fw-bold text-uppercase shadow"
                               style="width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Sign In
                            </a>
                        @else
                            <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
                            @if (!in_array($data->status, ['Win', 'Loss', 'Rain', 'Rain1', 'Push', 'Ghost']))
                                <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endforeach

        <!-- Misc Section -->
        @if ($miscCount > 0)
            <div class="nba-container06">
                <div class="nba-container07">
                    <div class="nba-container08">
                        <h1 class="nba-text025"></h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Line</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Day Week</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Site Day</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container13">
                        <h1 class="nba-text025">
                            <span>Misc</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series MRT</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">Series Site</h1>
                    </div>
                    
                    <div class="nba-container08">
                        <h1 class="nba-text025">
                            <span>Line</span>
                        </h1>
                    </div>
                    
                    <div class="nba-container08 dupimage">
                        <h1 class="nba-text025"></h1>
                    </div>
                </div>
            </div>
        @endif

        @foreach ($combinedData as $data)
            @if ($miscCount > 0 && $data->Category == 'Misc')
                @php
                    $image_display = '';
                    
                    // Check if this is the 2nd record per category and should show the login button
                    $showLoginButton = !Auth::check() && !empty($data->replace_image_with_login) && $data->replace_image_with_login;
                    
                    if ($showLoginButton) {
                        $image_display = null; // Ensure image is not displayed
                    } else {
                        switch ($data->status) {
                            case 'Win':  $image_display = 'img/adds/money.png'; break;
                            case 'Loss': $image_display = 'img/adds/trash.png'; break;
                            case 'Rain': $image_display = 'img/adds/rain.png'; break;
                            case 'Rain1': $image_display = 'img/adds/rain1.png'; break;
                            case 'Push': $image_display = 'img/adds/push.png'; break;
                            case 'Ghost': $image_display = 'img/adds/ghost.png'; break;
                            default: $image_display = $data->logo; break;
                        }
                    }
                @endphp
                
                <div class="nba-container18">
                    <div class="nba-container19">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('register', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-warning fw-bold text-uppercase shadow"
                               style="background: #ff6000 !important; color: #fff; width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Register
                            </a>
                        @else
                            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
                            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                        @endif
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Week_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Even }}</h1>
                    </div>
                    
                    <div class="nba-container24">
                        <h1 class="nba-text052">{!! $data->Middle_text !!}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Np }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->Series_Text }}</h1>
                    </div>
                    
                    <div class="nba-container20">
                        <h1 class="nba-text044">{{ $data->MLine }}</h1>
                    </div>
                    
                    <div class="nba-container19 dupimage">
                        @if ($showLoginButton)
                            <!-- Show login button instead of image -->
                            <a href="{{ route('login', ['redirect' => urlencode(request()->path())]) }}"
                               class="btn btn-primary fw-bold text-uppercase shadow"
                               style="width: 85%; max-width: 300px; padding: 10px; text-align: center;">
                                Sign In
                            </a>
                        @else
                            <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
                            @if (!in_array($data->status, ['Win', 'Loss', 'Rain', 'Rain1', 'Push', 'Ghost']))
                                <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endforeach

        <!-- Navigation Links -->
        <div class="nba-container18" style="margin-top: 0px; margin-bottom: 0px;">
            <p><a href="{{ url('mlb2minsy') }}">Yesterday</a></p>
            <p style="padding: 0px 20px;">|</p>
            <p><a href="{{ url('mlb2mins') }}">Today</a></p>
        </div>

        <div class="" style="text-align: center; width: 100%;">
            <p style="padding: 10px 20px;">
                <a href="{{ url('qualifications') }}">2 Mins Game Rules</a>
            </p>
        </div>
        
        <div class="" style="text-align: center; width: 100%;">
            <p style="padding: 10px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
        </div>
    </div>
</div>

@endsection