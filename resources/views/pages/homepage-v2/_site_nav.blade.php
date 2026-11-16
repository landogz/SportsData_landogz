{{--
    The familiar dark bar, on the homepage.

    Every other page on the site (94 of them, through layouts.default ->
    layouts.header -> layouts.navigation) opens with this bar. The v2 homepage
    was the only page without it: a four-link escape strip and the rest of the
    site behind an offcanvas burger. Regulars landed on the front page, saw
    nothing they recognised, and left - "people are used to homepage with this
    header", 2026-11-16.

    This is a copy rather than an @include of layouts.navigation, which needs
    three things the v2 page does not have and should not be given: the old
    theme's public/css/style.css (it would restyle the whole page), Bootstrap 4
    collapse attributes (v2 ships Bootstrap 5.0.2, where data-toggle is dead),
    and a global handleSelection(). Grafting those on to reuse 230 lines of
    inline-styled Bootstrap 4 grid would put all 94 other pages at risk to save
    one partial.

    So: same destinations, same labels, same emoji, same white pills with the
    orange caret - scoped to .homepage-v2 and owing nothing to the old theme.
    Keep the two in step by hand; the links are listed once here and once in
    layouts/navigation.blade.php.

    Division of labour with the burger, which stays: this bar carries what
    people have muscle memory for. All Time, Blog, Romper Lobby and the account
    links live in the offcanvas menu, as they did.
--}}
<style>
    body.homepage-v2 .hv2-sitenav {
        background: #383838;
        font-family: Arial, Helvetica, sans-serif;
    }

    body.homepage-v2 .hv2-sitenav__inner {
        display: flex;
        align-items: center;
        gap: 0;
        padding: 10px 18px;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: thin;
        -webkit-overflow-scrolling: touch;
    }

    body.homepage-v2 .hv2-sitenav__logo {
        flex: none;
        margin-right: 18px;
        display: flex;
        align-items: center;
    }

    body.homepage-v2 .hv2-sitenav__logo img {
        width: 72px;
        height: 72px;
        object-fit: contain;
    }

    body.homepage-v2 .hv2-sitenav__group {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 0 16px;
        flex: none;
    }

    body.homepage-v2 .hv2-sitenav__group + .hv2-sitenav__group {
        border-left: 1px solid rgba(255, 255, 255, .3);
    }

    body.homepage-v2 .hv2-sitenav__stack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    body.homepage-v2 .hv2-sitenav__pair {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    body.homepage-v2 .hv2-sitenav__link {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        text-decoration: none;
        line-height: 1.2;
        white-space: nowrap;
        transition: opacity .3s ease;
    }

    body.homepage-v2 .hv2-sitenav__link:hover,
    body.homepage-v2 .hv2-sitenav__link:focus {
        color: #fff;
        opacity: .7;
        text-decoration: none;
    }

    body.homepage-v2 .hv2-sitenav__link:focus-visible {
        outline: 2px solid #ff4400;
        outline-offset: 3px;
    }

    /* A sport: two stacked words and the ball under them. */
    body.homepage-v2 .hv2-sitenav__sport {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        gap: 3px;
    }

    body.homepage-v2 .hv2-sitenav__sport:hover {
        text-decoration: none;
    }

    body.homepage-v2 .hv2-sitenav__ball {
        font-size: 20px;
        line-height: 1;
        margin-top: 5px;
    }

    /* The two pills. Native selects, as on every other page - no framework,
       and the arrow is drawn by ::after because a select cannot style its own. */
    body.homepage-v2 .hv2-sitenav__select {
        position: relative;
        display: flex;
        width: 11em;
        height: 2.8em;
        line-height: 2.8;
        background: #383838;
        border: 1px solid #fff;
        border-radius: 15px;
        overflow: hidden;
        flex: none;
    }

    body.homepage-v2 .hv2-sitenav__select select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        outline: 0;
        box-shadow: none;
        border: 0;
        background: #383838;
        background-image: none;
        flex: 1;
        padding: 0 .5em;
        color: #fff;
        cursor: pointer;
        font-size: 1em;
        font-weight: bold;
        font-family: "Poppins", Arial, sans-serif;
    }

    body.homepage-v2 .hv2-sitenav__select::after {
        content: '\25BC';
        position: absolute;
        top: 0;
        right: 0;
        padding: 0 1em;
        background: #2b2e2e;
        color: #ff4400;
        cursor: pointer;
        pointer-events: none;
        transition: .25s all ease;
    }

    body.homepage-v2 .hv2-sitenav__select:hover::after {
        color: #23b499;
    }

    body.homepage-v2 .hv2-sitenav__select option {
        background: #383838;
        color: #fff;
    }

    body.homepage-v2 .hv2-sitenav__select option:disabled {
        color: gray;
    }

    /* Phones keep the offcanvas menu they already had; a bar this wide is
       worse than the drawer below tablet width. */
    @media (max-width: 991px) {
        body.homepage-v2 .hv2-sitenav {
            display: none;
        }
    }
</style>

<nav class="hv2-sitenav" aria-label="Main">
    <div class="hv2-sitenav__inner">
        <a class="hv2-sitenav__logo" href="{{ url('/') }}" aria-label="SportsData Odds home">
            <img src="{{ asset('img/SportsData_NFL.png') }}" alt="SportsData Odds">
        </a>

        <div class="hv2-sitenav__group">
            <div class="hv2-sitenav__stack">
                <div class="hv2-sitenav__pair">
                    <a class="hv2-sitenav__link" href="{{ url('/') }}">Home</a>
                    <a class="hv2-sitenav__link" href="{{ url('odds') }}">Odds</a>
                </div>
                <a class="hv2-sitenav__link" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener">SDXperts</a>
            </div>
        </div>

        <div class="hv2-sitenav__group">
            <a class="hv2-sitenav__sport" href="{{ url('cfbplayoffs2026') }}">
                <span class="hv2-sitenav__link">CFB</span>
                <span class="hv2-sitenav__link">Playoffs</span>
                <span class="hv2-sitenav__ball" aria-hidden="true">🏈</span>
            </a>
        </div>

        <div class="hv2-sitenav__group">
            <a class="hv2-sitenav__sport" href="{{ url('cbbmadness2025') }}">
                <span class="hv2-sitenav__link">CBB</span>
                <span class="hv2-sitenav__link">Madness</span>
                <span class="hv2-sitenav__ball" aria-hidden="true">🏀</span>
            </a>
        </div>

        <div class="hv2-sitenav__group">
            <a class="hv2-sitenav__sport" href="{{ url('nbafastbreak2025') }}">
                <span class="hv2-sitenav__link">NBA</span>
                <span class="hv2-sitenav__link">Fastbreak</span>
                <span class="hv2-sitenav__ball" aria-hidden="true">🏀</span>
            </a>
        </div>

        <div class="hv2-sitenav__group">
            <a class="hv2-sitenav__sport" href="{{ url('nfltouchdown2026') }}">
                <span class="hv2-sitenav__link">NFL</span>
                <span class="hv2-sitenav__link">Touchdown</span>
                <span class="hv2-sitenav__ball" aria-hidden="true">🏈</span>
            </a>
        </div>

        <div class="hv2-sitenav__group">
            <div class="hv2-sitenav__select">
                <select aria-label="2 Minutes" onchange="hv2NavGo(this)">
                    <option selected disabled>2 Minutes</option>
                    <option value="{{ url('nfl2mins') }}">NFL</option>
                    <option value="{{ url('nba2mins') }}">NBA</option>
                    <option value="{{ url('mlb2026') }}">MLB</option>
                    <option value="{{ url('cfb2mins') }}">NCAAF</option>
                    <option value="{{ url('cbb2mins') }}">NCAAB</option>
                </select>
            </div>

            <div class="hv2-sitenav__select">
                <select aria-label="4 Core" onchange="hv2NavGo(this)">
                    <option selected disabled>4 Core</option>
                    <option value="{{ url('fourcore_football') }}">CBB 4 Core</option>
                    <option value="{{ url('nba4core') }}">NBA 4 Core</option>
                    <option value="{{ url('cfb4core') }}">CFB 4 Core</option>
                    <option value="{{ url('nfl4core') }}">NFL 4 Core</option>
                    <option value="{{ url('wnba4core') }}">WNBA 4 Core</option>
                </select>
            </div>
        </div>
    </div>
</nav>

<script>
    // The option carries its own URL, so this stays a two-line function
    // instead of the if/else ladder the old bar keeps in sync by hand.
    function hv2NavGo(select) {
        if (select.value) {
            window.location.href = select.value;
        }
    }
</script>
