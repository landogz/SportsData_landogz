<style>
    /* .every-division-wrapper {
        display: grid;
        grid-template-columns: 1fr 45rem 1fr;
        align-items: center;
        gap: 20px;
    } */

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
        /* border: 8px solid #1f4328; */
        padding: 1rem 0;
    }

    .every-division-column-middle {
        background-image: url('/img/division.png');
        background-size: cover;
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
    }

    .d-flex-col-one h6 {
    text-align: center;
}
.d-flex-col-one-inside h6 {
    margin: 0px 10px;
}
.every-division-column-left, .every-division-column-right {
         border: 8px solid #1f4328; 
         align-content: center;
        padding: 1rem 0;
    }
    .every-division-wrapper h6 {
    color:black;

}
.equal_left_side h6{
    font-size:1rem;
}
</style>

<div class="every-division-wrapper"  id="division_2">

<div class="every-division-column-left" style="height: 100%;">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <div class="d-flex-col-one-inside">
                    <h6>Favs</h6>
                    @auth
                    <h6>11-9</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>H Favs</h6>
                    @auth
                    <h6>11-9</h6>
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
                    <h6>5-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>H Dogs</h6>
                    @auth
                    <h6>1-1</h6>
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
                    <h6>23-13</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6>
                    @auth
                    <h6>17-17</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="py-1">
                    <h6>OU</h6>
                    @auth
                    <h6>19-19</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
              </div>
           </div>
           <div class="second-col">
              <div class="su-ats-ou" style="justify-content: center;">
                 <div class="py-1">
                    <h3> Knockin On The Door</h3>     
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
                    <h6>2-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>R Dog</h6>
                    @auth
                    <h6>2-0</h6>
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
                    <h6>1-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>R Favs</h6>
                    @auth
                    <h6>4-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
        </div>
    </div>

</div>
