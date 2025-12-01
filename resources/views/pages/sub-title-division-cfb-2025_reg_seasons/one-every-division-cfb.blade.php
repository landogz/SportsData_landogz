<style>
    .every-division-wrapper {
        display: grid;
        grid-template-columns: 400px 1fr 400px  !important;
        align-items: center;
        gap: 10px !important;
    }

    .every-division-wrapper h6 {
        font-weight: 600;
    }

    .d-flex-col-one-inside {
        display: flex;
        justify-content: space-between;
    }
    .su-ats-ou {
        display: flex;
        justify-content: space-between;
        text-align: center;
        gap: 20px;
    }

    .every-division-column-left, .every-division-column-right {
         border: 17px solid #1f4328 !important; 
         align-content: center;
        padding: 1rem 0;
    }
    .every-division-wrapper h6 {
    color:black;

}
.equal_left_side h6{
    font-size:1rem;
}

    .every-division-column-middle {
        background-image: url('/img/division.png');
        background-size: cover;        
    background-repeat: no-repeat;
        padding: 2rem 0;
    }

    .every-division-column-middle h6, .every-division-column-middle h3{
        color: white !important;
        padding-inline: 10px;
    }

    .h6-border-right-white {
        border-right: 1px solid #fff;
        padding-inline: 10px;
    }

    .custom-gap-division {
        gap: 20px;
    }

    .justify-content-evenly {
        justify-content: space-evenly;
    }

    .vertical-line-custom {
        height: 40px;
        border-right: 1px solid #868686;
        align-self: flex-end !important;
    }

    @media only screen and (max-width: 767px) {
   
        .every-division-wrapper {
            grid-template-columns: 1fr !important;
        }
        .equal_left_side h6{
    font-size:10px;
}
.every-division-column-middle{
    
    padding: 28px 0px !important;
}
    }

 .d-flex-col-one h6 {
    text-align: center;
}
.d-flex-col-one-inside h6 {
    margin: 0px 10px;
}
.equal_left_side{
    color: white;justify-content: center;align-items: center;font-weight: 600;margin-top:8px;margin-left:42px;
}
.col-6{
    padding:0px 0px !important;
}

@php
    $category = $cfbHeaderWingsData['one'] ?? null;
@endphp

</style>

@if($category)
<div class="every-division-wrapper" id="division_1">
    <div class="every-division-column-left" style="height: 100%;">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <div class="d-flex-col-one-inside">
                    <h6>Favs</h6>
                    @auth
                    <h6>{{ $category->favs }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>H Favs</h6>
                    @auth
                    <h6>{{ $category->h_favs }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <div class="d-flex-col-one-inside">
                    <h6>DD HF</h6>
                    @auth
                    <h6>{{ $category->dd_hf }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>H Dogs</h6>
                    @auth
                    <h6>{{ $category->h_dogs }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle" style="height: 100%;">
        <div class="d-flex justify-content-center align-items-center custom-gap-division" style="margin-top: 10px;">
                       <div class="first-col">
               <div class="su-ats-ou">
                  <div class="py-1">
                     <h6 class="h6-border-right-white">SU</h6>
                     @auth
                    <h6>{{ $category->su }}</h6>
                     @else
                     <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                     @endauth
                  </div>
                  <div class="py-1">
                     <h6 class="h6-border-right-white">ATS</h6>
                     @auth
                    <h6>{{ $category->ats }}</h6>
                     @else
                     <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                     @endauth
                  </div>
                  <div class="py-1">
                     <h6>OU</h6>
                     @auth
                    <h6>{{ $category->ou }}</h6>
                     @else
                     <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                     @endauth
                  </div>
               </div>
            </div>
           <div class="second-col">
              <div class="su-ats-ou" style="justify-content: center;">
                 <div class="py-1">
                    <h3>First Four</h3>
                 </div>
              </div>
           </div>
        </div>
     </div>

    <div class="every-division-column-left" style="height: 100%;">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <div class="d-flex-col-one-inside">
                    <h6>Dogs</h6>
                    @auth
                    <h6>{{ $category->dogs }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>R Dog</h6>
                    @auth
                    <h6>{{ $category->r_dog }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <div class="d-flex-col-one-inside">
                    <h6>DD RF</h6>
                    @auth
                    <h6>{{ $category->dd_rf }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>R Favs</h6>
                    @auth
                    <h6>{{ $category->r_favs }}</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
        </div>
    </div>

</div>
@endif

