<?php

/*
| Which SportsDataExperts install this app talks to, per environment.
|
| Declared once here and used twice below — as the published map and as the
| fallback — so the two can never drift apart.
*/
/*
| The old single switch, and a helper that lets either half of the storefront
| override it. An unset or empty override inherits PICKS_API_ACTIVE, so an
| existing .env keeps behaving exactly as it did.
*/
$picksApiActive = filter_var(env('PICKS_API_ACTIVE', false), FILTER_VALIDATE_BOOLEAN);

$picksFlag = static function (string $key) use ($picksApiActive): bool {
    $value = env($key);

    return ($value === null || $value === '')
        ? $picksApiActive
        : filter_var($value, FILTER_VALIDATE_BOOLEAN);
};

$sdxpertsBases = [
    'local' => 'https://sportsdataexperts.test',
    'staging' => 'https://devexperts.sportsdataodds.com',
    // Still the preview host. Change this line, not the server's .env, once a
    // production experts host is provisioned.
    'production' => 'https://devexperts.sportsdataodds.com',
];

return [

    /*
    |--------------------------------------------------------------------------
    | Picks page database connection
    |--------------------------------------------------------------------------
    |
    | Separate from the main Laravel DB. Set SPORTS_DB_* in .env.
    | Quote passwords that contain special characters, e.g. SPORTS_DB_PASSWORD="..."
    |
    | Production example (Eric 2026-06-22):
    |   SPORTS_DB_HOST=sportsdatadb-1....rds.amazonaws.com
    |   SPORTS_DB_DATABASE=sportsdatadb
    |   SPORTS_DB_USERNAME=sddb_picks
    |
    | Legacy picksite direct (if app server is on same network):
    |   SPORTS_DB_HOST=10.0.0.120
    |   SPORTS_DB_PORT=9306
    |   SPORTS_DB_DATABASE=sports
    |
    */

    'connection' => env('PICKS_DB_CONNECTION', 'sports_db'),

    /*
    | Database containing picks + ecappers. Defaults to SPORTS_DB_DATABASE.
    | Use when login database differs from picks data (e.g. connect to sportsdatadb,
    | but tables live in sports): SPORTS_DB_PICKS_DATABASE=sports
    */
    'data_database' => env('SPORTS_DB_PICKS_DATABASE'),

    'required_tables' => ['picks', 'ecappers'],

    /*
    | Try Sports Data API token refresh + scores on grading table load.
    | Fails silently when API host is unreachable (normal on local dev).
    */
    'auto_grade_on_load' => env('PICKS_AUTO_GRADE_ON_LOAD', true),

    /*
    | Run full grading_automation() when scores are returned (not yet ported).
    | Keep false until automation is ported from sportsdata-experts.
    */
    'run_grading_automation' => env('PICKS_RUN_GRADING_AUTOMATION', false),

    'api_timeout' => (int) env('PICKS_API_TIMEOUT', 8),

    /*
    | Base URL of the sportsdata-experts app, which serves the get_featured and
    | get_matchuphelper endpoints consumed by ProxyController and
    | MatchupController.
    |
    | These were hardcoded in those controllers and pointed at the retired
    | server: http://18.235.249.51/sportsdata-experts and http://test.sdxperts.com.
    | Note the path prefix is gone — the current server serves at the domain root.
    |
    | Currently the preview host; change when production is provisioned.
    | Set SDXPERTS_API_BASE in .env. No trailing slash.
    |
    | Resolution order:
    |   1. SDXPERTS_API_BASE, when set — always wins, any environment.
    |   2. Otherwise the host for this APP_ENV from the map below.
    |
    | So a developer running locally talks to their own Herd copy of
    | SportsDataExperts without configuring anything, and a deployed server
    | talks to the hosted one. Nobody has to remember to switch a URL, and
    | nobody accidentally points a dev box at the hosted feed.
    */
    'sdxperts_api_bases' => $sdxpertsBases,

    'sdxperts_api_base' => rtrim(
        env('SDXPERTS_API_BASE')
            ?: ($sdxpertsBases[env('APP_ENV', 'production')] ?? $sdxpertsBases['production']),
        '/'
    ),

    /*
    | Optional full-URL override for the get_featured endpoint used by
    | ProxyController::fetchData. Leave unset to build it from sdxperts_api_base.
    */
    'featured_api_url' => env('FEATURED_API_URL'),

    /*
    | Storefront API switches.
    |
    | PICKS_API_ACTIVE used to control BOTH halves of the storefront, which tied
    | together two things that need different answers:
    |
    |   reading  GET  api/get_picks       — the prices we charge
    |   writing  POST api/record_purchase — reporting a completed sale
    |
    | Off meant the catalogue fell back to the sample fixture, and PriceAuthority
    | then refuses to price at all (invented numbers must never reach a card).
    | On meant purchases were reported upstream for picks nobody has paid for,
    | which the comment on recordPurchase() warns against until a gateway exists.
    |
    | Neither answer was right, so the two now switch separately. Both fall back
    | to PICKS_API_ACTIVE when unset, so nothing changes for a deployment that
    | only sets the old variable.
    |
    | Today's local setup: read live, record locally.
    |   PICKS_CATALOGUE_API_ACTIVE=true
    |   PICKS_PURCHASE_API_ACTIVE=false
    */
    'storefront_api_active' => $picksApiActive,
    'catalogue_api_active' => $picksFlag('PICKS_CATALOGUE_API_ACTIVE'),
    'purchase_api_active' => $picksFlag('PICKS_PURCHASE_API_ACTIVE'),
    /*
    |--------------------------------------------------------------------------
    | Token checkout
    |--------------------------------------------------------------------------
    |
    | Whether picks may be paid for with tokens at all.
    |
    | Raised by Eric, 2026-12-19: token checkout works even when the card
    | gateway is off, because it never calls the gateway. So turning on
    | PICKS_CATALOGUE_API_ACTIVE - which only means "read live prices" - would
    | have started real token sales before card payments were approved.
    |
    | Deliberately NOT built with $picksFlag(): that helper falls back to
    | PICKS_API_ACTIVE when unset, and inheriting is the exact coupling this
    | switch exists to break. Unset means OFF, on every environment, including
    | one where every other picks flag is on.
    |
    | Enforced in CheckoutService, not only in the controller or the page, so
    | that a request made directly cannot spend tokens while it is off.
    |
    |   PICKS_TOKEN_CHECKOUT_ACTIVE=true
    */
    'token_checkout_active' => filter_var(
        env('PICKS_TOKEN_CHECKOUT_ACTIVE', false),
        FILTER_VALIDATE_BOOLEAN
    ),

    'storefront_api_key' => env('PICKS_STOREFRONT_API_KEY', ''),
    'storefront_signing_secret' => env('PICKS_STOREFRONT_SIGNING_SECRET', ''),
    // Relative to resource_path() — tracked in git (not storage/app).
    'storefront_sample_path' => 'fixtures/picks/get_picks.sample.json',

    /*
    |--------------------------------------------------------------------------
    | Sample picks on an empty board
    |--------------------------------------------------------------------------
    |
    | The live API answering with no picks is a normal, quiet day — not a
    | fault — so the board shows an empty state rather than the sample. That
    | leaves nothing to click through on a dev box between slates, which is
    | what this is for: when the live read succeeds and returns nothing, serve
    | the bundled fixture instead so the cart and checkout can be exercised.
    |
    | OFF by default, and it must stay off in production. These are invented
    | plays with real Buy buttons: a member could pay real money, or spend
    | real tokens, on a pick that does not exist. Wherever it is on, the board
    | says so in a banner on every page that shows them.
    |
    | A live read that FAILS still falls back to the sample regardless of this
    | switch — that path is about the site staying up, and it predates this.
    */
    'sample_when_empty' => env('PICKS_SAMPLE_WHEN_EMPTY', false),

    /*
    | Allow PriceAuthority to set prices from the bundled sample fixture.
    |
    | The repository falls back to that fixture on EVERY failure — API off, bad
    | key, 404, timeout — and reports no error, so a broken connection looks
    | exactly like a working one. Pricing from it would charge a real card an
    | invented amount, so pricing refuses unless the catalogue came back live.
    |
    | True only for local work with no API to point at. Never where a card can
    | be charged.
    */
    'allow_sample_pricing' => filter_var(env('PICKS_ALLOW_SAMPLE_PRICING', false), FILTER_VALIDATE_BOOLEAN),

    /*
    | Allow POST /api/v1/picks/record-purchase to record a sale with no payment.
    |
    | That route predates card payments. It records a purchase and asks for no
    | money, and it is not only reachable by hand — the page falls back to it
    | when the card form has not loaded, and for the "token" option. Once cards
    | are live it is a way to be given picks for nothing.
    |
    | Unset it is decided automatically: OFF whenever the card gateway is
    | enabled, ON otherwise so a site with no payments keeps working. Set it to
    | true or false to override.
    |
    | Null, not '', means "unset". Laravel's env() turns the string "false"
    | into boolean false, and casting that to string gives '' — so an empty
    | string cannot tell "not set" apart from "explicitly off".
    */
    'allow_unpaid_record' => env('PICKS_ALLOW_UNPAID_RECORD'),

    /*
    | Allow Pay After Win to be paid by card.
    |
    | PAW places an authorisation hold that must later be captured on a win or
    | voided on a loss. Nothing does that yet: grading happens in the Experts
    | app, not here, so collecting needs a scheduled command that polls
    | authorised holds against the feed. Until that exists the holds simply
    | expire and PAW by card is free.
    |
    | Unset it is decided automatically: OFF while the gateway is enabled and
    | no collector exists. Set it true once the collector ships.
    |
    | This does not remove Pay After Win — it stops the CARD path for it. PAW
    | stays available wherever it does not place a hold.
    */
    'allow_paw_on_card' => env('PICKS_ALLOW_PAW_ON_CARD'),

    /*
    | Local headshot filenames under public/img/headshots/ when the API
    | omits expert_photo. Keys: ecapper_id and lowercase expert_name.
    */
    'headshots' => [
        '12' => 'jamesp.png',
        'jp' => 'jamesp.png',
        '18' => 'rvinci_sm.png',
        'rv' => 'rvinci_sm.png',
        '21' => 'cd.jpg',
        'cd' => 'cd.jpg',
    ],

    /*
    | Days to keep released PENDING picks on Today's Picks after create date
    | (grading lists by created_date; event may already have started).
    */
    'active_pending_days' => (int) env('PICKS_ACTIVE_PENDING_DAYS', 3),

];
