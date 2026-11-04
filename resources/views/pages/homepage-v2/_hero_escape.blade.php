{{-- Hero escape strip — labels/URLs/enabled from home_settings; auth swaps login/register --}}
@php
    $isAuth = auth()->check();
    $escapeDefaults = [
        1 => ['label' => 'Login', 'url' => '/login'],
        2 => ['label' => 'Register', 'url' => '/register'],
        3 => ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
        4 => ['label' => 'Odds', 'url' => '/odds'],
    ];
    $escapeLinks = $heroEscapeLinks ?? [];
    $resolved = [];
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
        $path = strtolower(parse_url($href, PHP_URL_PATH) ?: '');
        $isAuthGate = in_array($path, ['/login', '/register'], true)
            || preg_match('#/(login|register)/?$#', $path);
        $resolved[] = [
            'label' => $label,
            'href' => $href,
            'external' => \Illuminate\Support\Str::startsWith($url, ['http://', 'https://', '//']),
            'is_auth_gate' => (bool) $isAuthGate,
        ];
    }
@endphp
<nav class="hv2-hero-escape" aria-label="Quick exits">
    <div class="hv2-hero-escape__links">
        @php $printed = 0; @endphp
        @if($isAuth)
            <a class="hv2-hero-escape__link" href="{{ url('member') }}">Member</a>
            @php $printed++; @endphp
            <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
            <a class="hv2-hero-escape__link" href="{{ url('logout') }}"
               onclick="event.preventDefault(); document.getElementById('hv2-escape-logout-form').submit();">
                Sign out
            </a>
            <form id="hv2-escape-logout-form" action="{{ url('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            @php $printed++; @endphp
        @endif

        @foreach($resolved as $link)
            @if($isAuth && !empty($link['is_auth_gate']))
                @continue
            @endif
            @if($printed > 0)
                <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
            @endif
            <a
                class="hv2-hero-escape__link"
                href="{{ $link['href'] }}"
                @if(!empty($link['external'])) target="_blank" rel="noopener" @endif
            >{{ $link['label'] }}</a>
            @php $printed++; @endphp
        @endforeach
    </div>
    <div class="hv2-hero-escape__menu">
        <span class="hv2-hero-escape__arrow" aria-hidden="true">
            <span class="hv2-hero-escape__arrow-label">menu</span>
            <span class="hv2-hero-escape__arrow-glyph">→</span>
        </span>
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
    </div>
</nav>
