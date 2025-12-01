@php
    $division = $headerWingsData['three'] ?? null;
    if ($division) {
        $vsDivisions = json_decode($division->vs_divisions, true) ?? [];
        $firstVsDiv = $vsDivisions[0] ?? null;
        $secondVsDiv = $vsDivisions[1] ?? null;
        $thirdVsDiv = $vsDivisions[2] ?? null;
    }
@endphp

@if($division)
<div class="every-division-wrapper" id="division_3">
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
                    <h6>HF {{ $division->non_div_hf }}</h6>
                    <h6>RF {{ $division->non_div_rf }}</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD {{ $division->non_div_hd }}</h6>
                    <h6>RD {{ $division->non_div_rd }}</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle">
        <div class="d-flex justify-content-center align-items-center custom-gap-division">
            <div class="su-ats-ou">
                <div class="py-1">
                    <h6 class="h6-border-right-white">SU</h6><h6>{{ $division->su }}</h6>
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6><h6>{{ $division->ats }}</h6>
                </div>
                <div class="py-1">
                    <h6>OU</h6><h6>{{ $division->ou }}</h6>
                </div>
                
            </div>

            <h3>{{ $division->division_full_name ?? $division->division_name . ' Division' }}</h3>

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
@endif
