{{-- Hero escape strip — menu first, then Member | SDXperts | Odds | LOGIN / Hi Name --}}
@php
    $isAuth = auth()->check();
    $user = auth()->user();
    $hiName = '';
    if ($isAuth && $user) {
        $rawName = trim((string) ($user->name ?? ''));
        $first = $rawName !== '' ? preg_split('/\s+/', $rawName)[0] : '';
        $hiName = $first !== '' ? $first : 'Member';
        if (\Illuminate\Support\Str::length($hiName) > 18) {
            $hiName = \Illuminate\Support\Str::limit($hiName, 18, '…');
        }
    }

    // SDXperts + Odds from home_settings slots 3–4 (Login/Register slots unused — auth chip handles that)
    $escapeDefaults = [
        3 => ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
        4 => ['label' => 'Odds', 'url' => '/odds'],
    ];
    $escapeLinks = $heroEscapeLinks ?? [];
    $midLinks = [];
    foreach ($escapeDefaults as $i => $fallback) {
        $row = $escapeLinks[$i] ?? [];
        $enabled = array_key_exists('enabled', $row) ? (bool) $row['enabled'] : true;
        if (! $enabled) {
            continue;
        }
        $label = trim((string) ($row['label'] ?? '')) ?: $fallback['label'];
        $url = trim((string) ($row['url'] ?? '')) ?: $fallback['url'];
        $href = \Illuminate\Support\Str::startsWith($url, ['http://', 'https://', '//'])
            ? $url
            : url(ltrim($url, '/'));
        $midLinks[] = [
            'label' => $label,
            'href' => $href,
            'external' => \Illuminate\Support\Str::startsWith($url, ['http://', 'https://', '//']),
        ];
    }
@endphp
<nav class="hv2-hero-escape" aria-label="Quick exits">
    <div class="hv2-hero-escape__menu">
        <button
            class="hv2-hero-escape__burger nav-btn menu-btn"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasExample"
            aria-controls="offcanvasExample"
            aria-label="Open menu"
        >
            <img src="{{ asset('peredion/assets/img/icon/nav-btn.png') }}" alt="" width="28" height="28">
        </button>
        <span class="hv2-hero-escape__arrow" aria-hidden="true">
            <span class="hv2-hero-escape__arrow-glyph">←</span>
            <span class="hv2-hero-escape__arrow-label">menu</span>
        </span>
    </div>

    <div class="hv2-hero-escape__links">
        <a class="hv2-hero-escape__link" href="{{ url('member') }}">Member</a>

        @foreach($midLinks as $link)
            <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
            <a
                class="hv2-hero-escape__link"
                href="{{ $link['href'] }}"
                @if(!empty($link['external'])) target="_blank" rel="noopener" @endif
            >{{ $link['label'] }}</a>
        @endforeach

        <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
        @if($isAuth)
            <a class="hv2-hero-escape__link hv2-hero-escape__auth is-in" href="{{ url('member') }}" title="{{ $user->name ?? 'Member' }}">
                Hi {{ $hiName }}
            </a>
        @else
            <a class="hv2-hero-escape__link hv2-hero-escape__auth is-out" href="{{ url('login') }}">LOGIN</a>
        @endif
    </div>
</nav>
