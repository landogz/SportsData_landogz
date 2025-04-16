@extends('layouts.default')
@section('content')

  <!-- responsive -->
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/blog-responsive.css">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
    /* Modern styling */
    .blog {
        padding: 40px 0;
        background: #f8f9fa;
    }

    .container {
        max-width: 1450px;
    }

    /* Card styling */
    .single-blog {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .single-blog:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    /* Image styling */
    .blog .single-blog .part-img {
        position: relative;
        overflow: hidden;
        border-radius: 15px 15px 0 0;
    }

    .blog .single-blog .part-img img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .blog .single-blog:hover .part-img img {
        transform: scale(1.05);
    }

    /* Text content styling */
    .blog .single-blog .part-text {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .blog .single-blog .part-text a.title {
        font-weight: 700;
        color: #2d3436;
        font-size: 22px !important;
        margin-bottom: 15px;
        line-height: 1.4;
        transition: color 0.3s ease;
    }

    .blog .single-blog .part-text a.title:hover {
        color: #ff6000;
    }

    .blog .single-blog .part-text p {
        color: #636e72;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    /* Date badge styling */
    .post-date {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 96, 0, 0.9);
        padding: 10px 15px;
        border-radius: 8px;
        color: #fff;
        text-align: center;
    }

    .post-date .date {
        font-size: 20px;
        font-weight: 700;
        display: block;
        line-height: 1;
    }

    .post-date .month {
        font-size: 14px;
        text-transform: uppercase;
    }

    /* Reading section styling */
    .reading {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .reading .share-btn {
        color: #636e72;
        transition: color 0.3s ease;
    }

    .reading .share-btn:hover {
        color: #ff6000;
    }

    /* Score display styling */
    .reading .text {
        color: #2d3436;
        font-size: 14px;
    }

    .reading img {
        transition: transform 0.3s ease;
    }

    .reading img:hover {
        transform: scale(1.1);
    }

    /* Pagination styling */
    .pagination {
        margin-top: 40px;
        justify-content: center;
    }

    .page-link {
        border: none;
        color: #2d3436;
        padding: 10px 15px;
        margin: 0 5px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background: #ff6000;
        color: #fff;
    }

    .page-item.active .page-link {
        background: #ff6000;
        border-color: #ff6000;
    }

    /* Responsive adjustments */
    @media only screen and (max-width: 768px) {
        .blog .single-blog .part-text a.title {
            font-size: 18px !important;
        }

        .reading {
            flex-direction: column;
            gap: 15px;
        }

        .reading > div {
            width: 100%;
            justify-content: center;
        }
    }

    /* Container spacing */
    .row {
        margin-right: -15px;
        margin-left: -15px;
    }

    .col-xl-6 {
        padding: 15px;
    }

    /* Breadcrumb styling */
    .breadcrumb-bettix {
        background: linear-gradient(45deg, #ff6000, #ff8c00);
        padding: 30px 0;
        margin-bottom: 40px;
    }

    .breadcrumb-content h2 {
        color: #fff;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .breadcrumb-content ul {
        display: flex;
        gap: 10px;
        color: rgba(255, 255, 255, 0.8);
    }

    .breadcrumb-content ul a {
        color: #fff;
        transition: opacity 0.3s ease;
    }

    .breadcrumb-content ul a:hover {
        opacity: 0.8;
    }

    .blog .single-blog .part-img img {
        width: 100%;
        border-radius: 10px;
        height: unset;
    }
    .blog.blog-details .blog-sidebar .single-sidebar .tags a {
        color: #ff6000;
    }
    .blog .single-blog .part-text a.title {
        font-weight: 600;
        color: #1c1c1c;
        font-size: 25px !important;
    }
    .category-sidebar .col-xl-5,.category-sidebar .col-xl-7{
        padding: 0px !important;
    }
    .category-sidebar .col-xl-3,.category-sidebar .col-xl-6{
        padding: 0px !important;
    }
    .category-sidebar .row{
        
        align-items: center;
    }
    .blog.blog-details .single-blog .part-text p {
        text-align: justify;
    }
    .breadcrumb-bettix.blog-page {
         background: unset;
    }
    .breadcrumb-bettix {
         background: unset;
    }
    @media only screen and (max-width: 600px) {
      .reading{
        flex-direction: column;
      }
      }
</style>
<div class="breadcrumb-bettix blog-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2>Blog</h2>
                    <ul>
                        <li>
                            <a href="{{url('home')}}">Home</a>
                        </li>
                        <li>
                            Blog
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


        <!-- blog begin -->
        <div class="blog blog-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-9">
                        <div class="row"  style="row-gap: 33px !important;">
                            @foreach($posts as $post)
                            @php
                            $image_display = '';
                            switch ($post->status) {
                                case 'Win':  $image_display = 'img/adds/money.png'; break;
                                case 'Loss': $image_display = 'img/adds/trash.png'; break;
                                case 'Rain': $image_display = 'img/adds/rain.png'; break;
                                case 'Rain1': $image_display = 'img/adds/rain1.png'; break;
                                case 'Push': $image_display = 'img/adds/push.png'; break;
                                case 'Ghost': $image_display = 'img/adds/ghost.png'; break;
                                default: $image_display = $post->logo; break;
                            }
                            @endphp
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="single-blog">
                                        <div class="part-img">
                                            @if ($post->id !== 3)
                                                <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('img/blog/blog-10.jpg') }}" alt="Blog Banner">
                                            @else
                                                <div class="container_score1" style="padding: 31px 10px;">
                                                    <div class="title_top" style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 0px;">
                                                        <div class="row_score performance_height" style="height: 50px;">
                                                            <div class="col col-heading">
                                                                <h2 style="text-align: center; font-weight: bold;font-size: 23px;" class="minutes_date">2 Mins Reports {{ $twominrecordDate }}</h2>
                                                            </div>
                                                        </div>
                                                        <div class="row_score performance_height" style="height: 40px;">
                                                            <div class="col col-heading" style="display: none;">
                                                                <h2 style="text-align: center; font-weight: bold;">
                                                                    <a href="/alltime" style="color:white !important;">View All</a>
                                                                </h2>
                                                            </div>
                                                            <div class="select">
                                                                <select name="format" id="format" onchange="handleSelection_sport(this)">
                                                                    <option value="2mins" {{ $twominsport == '2mins' ? 'selected' : '' }}>2 Minutes Overall</option>
                                                                    <option value="NFL" {{ $twominsport == 'NFL' ? 'selected' : '' }}>NFL</option>
                                                                    <option value="NBA" {{ $twominsport == 'NBA' ? 'selected' : '' }}>NBA</option>
                                                                    <option value="MLB" {{ $twominsport == 'MLB' ? 'selected' : '' }}>MLB</option>
                                                                    <option value="NCAAF" {{ $twominsport == 'NCAAF' ? 'selected' : '' }}>NCAAF</option>
                                                                    <option value="NCAAB" {{ $twominsport == 'NCAAB' ? 'selected' : '' }}>NCAAB</option>
                                                                    <option onclick="window.location.href='/alltime'" value="alltime">All Time</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div style="display: flex; flex-direction: row; width: 100%; gap: 15px;">
                                                        <div class="row_score" style="height: 139px; width: 30%;">
                                                            <div class="col col-heading">
                                                                <h1>Wins</h1>
                                                            </div>
                                                            <div class="col col-display minutes_win" style="width: 58%; padding: 25px 0; margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">
                                                                {{ $twominwinCount }}
                                                            </div>
                                                        </div>
                                                        <div class="row_score" style="height: 139px; width: 30%;">
                                                            <div class="col col-heading">
                                                                <h1>Loss</h1>
                                                            </div>
                                                            <div class="col col-display minutes_loss" style="width: 58%; padding: 25px 0; margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">
                                                                {{ $twominlossCount }}
                                                            </div>
                                                        </div>
                                                        <div class="row_score" style="height: 139px; width: 40%;">
                                                            <div class="col col-display profit_text minutes_profit" style="width: 100%; padding: 22px 0; margin-top: 9px; font-size: 24px; border-color: gray; font-family: Times New Roman;">
                                                                Y'Day Profit<br>{{ $twominprofit }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                           
                                            <a href="{{ route('blogs.show', $post->id) }}"><i class="far fa-eye"></i></a>
                                            <div class="post-date">
                                                <span class="date">{{ \Carbon\Carbon::parse($post->published_at)->format('d') }}</span>
                                                <span class="month">{{ \Carbon\Carbon::parse($post->published_at)->format('M') }}</span>
                                            </div>
                                        </div>
                                        @php
                                            $cleanText = strip_tags($post->body ?? '');
                                            $truncated = substr($cleanText, 0, 150);
                                            $truncated = preg_replace('/\s+\S*$/', '', $truncated); // remove trailing partial word
                                        @endphp
                                        <div class="part-text">
                                            <a href="{{ route('blogs.show', $post->id) }}" class="title">{{ $post->title }}</a>
                                            <p>{!! nl2br(e($truncated . '...')) !!}</p>
                                            {{-- <a href="{{ route('blogs.show', $post->id) }}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                            <span class="text">{{ $post->reading }}</span> --}}

                                            <div class="reading" style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; width: 100%;">
                                                        <!-- Left Side: Share Button + Reading Time -->
                                                        <div style="display: flex; align-items: center; gap: 10px;">
                                                            <a href="{{ route('blogs.show', $post->id) }}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                                            <span class="text">{{ $post->reading }}</span>
                                                        </div>
                                                        @if (!empty($post->win) || !empty($post->loss))
                                                            <!-- Right Side: Image + Text Inline -->
                                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                                <img src="{{ $image_display }}" alt="Small Icon" style="width: 38px; height: auto;">
                                                                <span class="text" style="color:#0C819A;font-size: 25px; font-weight: bold;">{{ $post->win }} - {{ $post->loss }}</span>
                                                            </div>
                                                        @endif
                                             </div>


                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Pagination Section -->
                        <div class="col-12 d-flex justify-content-center mt-4">
                            {{ $posts->links('pagination::bootstrap-4') }}
                        </div>
                            {{-- <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-6.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="#" class="title">When coronavirus stops your league</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.</p>
                                        <a href="#" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-4.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="#" class="title">When coronavirus stops your league</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.</p>
                                        <a href="#" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3">
                        <div class="blog-sidebar">
                            {{-- <div class="single-sidebar">
                                <h4 class="title">Conference Tipoff</h4>
                                <ul class="category-sidebar">
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/american.jpg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">American</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/bigeast.jpg') }}" alt="" style="width: 50px;height: 30px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                    <span class="text">Big East</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/big.jpg') }}" alt="" style="width: 50px;height: 30px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">Big Ten</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/sec.jpg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">SEC</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div> --}}
                            
                            @include('pages.blogs.first_sidebar')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- blog end -->
        
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
<script>
    
function handleSelection_sport(select) {
    const selectedSport = select.value;
	if(selectedSport == 'alltime')
{
	window.location.href = '/alltime'; 
}
else{
	$.ajax({
        url: '{{ route("get_sport_data") }}', // Define your route in web.php
        method: 'GET',
        data: { sport: selectedSport },
        success: function(response) {
            if (response.status == 200) {
				console.log(response.data.sport);
				if(response.data.sport == '4core')
			{
                $('.core_win').text(response.data.win);
                $('.core_loss').text(response.data.loss);
                $('.core_profit').html("Y'Day Profit<br>" + response.data.profit);
                $('.core_date').html("4 Square FB " + response.data.date);

                $('.core_win_mobile').text(response.data.win);
                $('.core_loss_mobile').text(response.data.loss);
                $('.core_profit_mobile').html("Y'Day Profit<br>" + response.data.profit);
                $('.core_date_mobile').html("4 Square FB " + response.data.date);
			}
			else{
                // Assuming response contains the necessary data
                $('.minutes_win').text(response.data.win);
                $('.minutes_loss').text(response.data.loss);
                $('.minutes_profit').html("Y'Day Profit<br>" + response.data.profit);
                $('.minutes_date').html("2 Mins Reports " + response.data.date);
				
                $('.minutes_win_mobile').text(response.data.win);
                $('.minutes_loss_mobile').text(response.data.loss);
                $('.minutes_profit_mobile').html("Y'Day Profit<br>" + response.data.profit);
                $('.minutes_date_mobile').html("2 Mins Reports " + response.data.date);
			}
            } else {
                console.log('Error: Could not fetch data for the selected sport.');
            }
        },
        error: function() {
            console.log('Error: An error occurred while fetching data.');
        }
    });
}
   
}


	$(document).ready(function() {

// Make the AJAX request to the API
$.ajax({
    url: 'fetchData_yesterday',
    type: 'GET',
    dataType: 'json',
    success: function(response) {
        if (response.length > 0) {
            // Shuffle the array to randomize selection
            let shuffled = response.sort(() => 0.5 - Math.random());
            
            // Pick the first 3 items
            let selectedItems = shuffled.slice(0, 3);

            // Process and display only the selected items
            $.each(selectedItems, function(index, item) {
                var htmlContent = `
                   <div class="single-authority-member" style="margin-top:40px;">
                            <div class="part-pic">
                                <a href="https://www.picksite.com/picks?ECAPPER_ID=${item.ecapper_id}"><img class="${item.ecapper_id}" src="https://www.playbooksports.com${item.photo_lrg}" alt=""></a>
                            </div>
                            <div class="part-info" style="margin-left: auto;margin-right: auto;">
                                <span class="member-name">${item.ecapper_name}</span>
                                <span class="member-designation">
                                    <span class="winning-number">${item.total_record}<br>${item.total_record_10}</span>
                                </span>
                            </div>
                        </div>
                `;
                $('#capper-container').append(htmlContent);
            });
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX request failed:', error);
    }
});


});
</script>
@endsection