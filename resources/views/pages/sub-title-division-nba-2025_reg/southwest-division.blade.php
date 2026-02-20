<style>
    .every-division-wrapper {
        display: grid;
        grid-template-columns: 1fr 45rem 1fr;
        align-items: center;
        gap: 20px;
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
        border: 8px solid #1f4328;
        padding: 1rem 0;
    }

    .every-division-column-middle {
        background-image: url('/img/helmets/matchup_back.png');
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
</style>

@php
    $division = $headerWingsData['southwest'] ?? null;
    if ($division) {
        $vsDivisions = json_decode($division->vs_divisions, true) ?? [];
        $firstVsDiv = $vsDivisions[0] ?? null;
        $secondVsDiv = $vsDivisions[1] ?? null;
        $thirdVsDiv = $vsDivisions[2] ?? null;
    }
@endphp

@if($division)
<div class="every-division-wrapper" id="division_southwest">
    <div class="every-division-column-left">
        <div class="d-flex justify-content-evenly align-items-center">
            @if($firstVsDiv)
            <div class="d-flex-col-one">
                <h6>Vs {{ strtoupper($firstVsDiv['division']) }}</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF {{ $firstVsDiv['hf'] ?? '0-0' }}</h6>
                    <h6>RF {{ $firstVsDiv['rf'] ?? '0-0' }}</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD {{ $firstVsDiv['hd'] ?? '0-0' }}</h6>
                    <h6>RD {{ $firstVsDiv['rd'] ?? '0-0' }}</h6>
                </div>
            </div>
            @endif

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <h6>vs All Non Div</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF {{ $division->non_div_hf ?? '0-0' }}</h6>
                    <h6>RF {{ $division->non_div_rf ?? '0-0' }}</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD {{ $division->non_div_hd ?? '0-0' }}</h6>
                    <h6>RD {{ $division->non_div_rd ?? '0-0' }}</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle">
        <div class="d-flex justify-content-center align-items-center custom-gap-division">
            <div class="su-ats-ou">
                <div class="py-1">
                    <h6 class="h6-border-right-white">SU</h6><h6>{{ $division->su ?? '0-0' }}</h6>
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6><h6>{{ $division->ats ?? '0-0' }}</h6>
                </div>
                <div class="py-1">
                    <h6>OU</h6><h6>{{ $division->ou ?? '0-0' }}</h6>
                </div>
                
            </div>

            <h3>{{ $division->division_full_name ?? ($division->division_name ?? 'Southwest') . ' Division' }}</h3>

            <div class="text-center">
                <h6>
                    Rank {{ $division->division_rank ?? '' }}
                </h6>
            </div>
        </div>
    </div>

    <div class="every-division-column-right">
        <div class="d-flex justify-content-evenly align-items-center">
            @if($secondVsDiv)
            <div class="d-flex-col-one">
                <h6>Vs {{ strtoupper($secondVsDiv['division']) }}</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF {{ $secondVsDiv['hf'] ?? '0-0' }}</h6>
                    <h6>RF {{ $secondVsDiv['rf'] ?? '0-0' }}</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD {{ $secondVsDiv['hd'] ?? '0-0' }}</h6>
                    <h6>RD {{ $secondVsDiv['rd'] ?? '0-0' }}</h6>
                </div>
            </div>
            @endif

            @if($secondVsDiv && $thirdVsDiv)
            <div class="vertical-line-custom"></div>
            @endif

            @if($thirdVsDiv)
            <div class="d-flex-col-one">
                <h6>Vs {{ strtoupper($thirdVsDiv['division']) }}</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF {{ $thirdVsDiv['hf'] ?? '0-0' }}</h6>
                    <h6>RF {{ $thirdVsDiv['rf'] ?? '0-0' }}</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD {{ $thirdVsDiv['hd'] ?? '0-0' }}</h6>
                    <h6>RD {{ $thirdVsDiv['rd'] ?? '0-0' }}</h6>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@else
{{-- Fallback display when no division data is available --}}
<div class="every-division-wrapper" id="division_southwest">
    <div class="every-division-column-left">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <h6>vs All Non Div</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 0-0</h6>
                    <h6>RF 0-0</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 0-0</h6>
                    <h6>RD 0-0</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle">
        <div class="d-flex justify-content-center align-items-center custom-gap-division">
            <div class="su-ats-ou">
                <div class="py-1">
                    <h6 class="h6-border-right-white">SU</h6><h6>0-0</h6>
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6><h6>0-0</h6>
                </div>
                <div class="py-1">
                    <h6>OU</h6><h6>0-0</h6>
                </div>
            </div>

            <h3>Southwest Division</h3>

            <div class="text-center">
                <h6>Rank</h6>
            </div>
        </div>
    </div>

    <div class="every-division-column-right">
        <div class="d-flex justify-content-evenly align-items-center">
            {{-- Empty for now --}}
        </div>
    </div>
</div>
@endif
