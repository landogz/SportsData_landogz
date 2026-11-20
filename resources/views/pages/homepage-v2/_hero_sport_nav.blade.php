{{-- Old homepage sport strip — CFB / CBB / NBA / NFL only --}}
@php
    $heroSportNav = [
        [
            'league' => 'CFB',
            'label' => 'PLAYOFFS',
            'href' => url('cfbplayoffs2026'),
            'icon' => 'football',
        ],
        [
            'league' => 'CBB',
            'label' => 'MADNESS',
            'href' => url('cbbmadness2025'),
            'icon' => 'basketball',
        ],
        [
            'league' => 'NBA',
            'label' => 'FASTBREAK',
            'href' => url('nbafastbreak2025'),
            'icon' => 'balllogo',
        ],
        [
            'league' => 'NFL',
            'label' => 'TOUCHDOWN',
            'href' => url('nfltouchdown2026'),
            'icon' => 'football-img',
        ],
    ];
@endphp
<nav class="hv2-hero-sport-nav" aria-label="Season boards">
    <ul class="hv2-hero-sport-nav__list">
        @foreach ($heroSportNav as $item)
            <li class="hv2-hero-sport-nav__item">
                <a class="hv2-hero-sport-nav__link" href="{{ $item['href'] }}">
                    <span class="hv2-hero-sport-nav__league">{{ $item['league'] }}</span>
                    <span class="hv2-hero-sport-nav__label">{{ $item['label'] }}</span>
                    <span class="hv2-hero-sport-nav__icon" aria-hidden="true">
                        @if ($item['icon'] === 'football')
                            <span class="hv2-hero-sport-nav__emoji">🏈</span>
                        @elseif ($item['icon'] === 'basketball')
                            <span class="hv2-hero-sport-nav__emoji">🏀</span>
                        @elseif ($item['icon'] === 'balllogo')
                            <img src="{{ asset('img/balllogo.png') }}" alt="" width="25" height="25" loading="lazy">
                        @else
                            <img src="{{ asset('img/football.png') }}" alt="" width="29" height="29" loading="lazy">
                        @endif
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
