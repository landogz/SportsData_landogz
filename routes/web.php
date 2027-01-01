<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Https\Controller\nfltouchdownController;
use App\Http\Controllers\ProxyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MLBAdminController;
use App\Http\Controllers\AllTimeController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\MatchupController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CbftouchdownManageController;
use App\Http\Controllers\NfltouchdownManageController;
use App\Http\Controllers\CbbmadnessManageController;
use App\Http\Controllers\PreviousScoreController;
use App\Http\Controllers\ExpertsController;
use App\Http\Controllers\TeamsController;
use App\Http\Controllers\EmailListController;
use App\Http\Controllers\EmailSenderController;
use App\Http\Controllers\AuthLoginRegisterController;
use App\Http\Controllers\TestAdminController;
use App\Http\Controllers\CorrlinksAccountsController;
use App\Http\Controllers\InmateFacilitiesController;
use App\Http\Controllers\InmateAccountsController;
use App\Http\Controllers\InmateExchangeController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\LiveChatAdminController;
use App\Http\Controllers\MailboxController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\RomperLobbyController;
use App\Http\Controllers\RomperMarqueeController;
use App\Http\Controllers\Bobo\BoboController;
use App\Http\Controllers\Wnba4CoreController;
use App\Http\Controllers\Wnba4CoreAdminController;
use App\Http\Controllers\Api\WnbaRawGameController;
use App\Http\Controllers\Docs\DocsPageController;


/*
|--------------------------------------------------------------------------
| Public docs masters (Coach / Tim share links)
|--------------------------------------------------------------------------
| Serves whitelist HTML from public/docs or docs/ so live URLs work even when
| static deploy misses public/docs.
*/
Route::get('/docs/{slug}', [DocsPageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9._-]+')
    ->name('docs.show');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/blog', [BlogPostController::class, 'index'])->name('pages.blogs.index');
Route::get('/blog/25', function() {
    return app(BlogPostController::class)->show(25);
})->name('blogs.show.25')->middleware('auth');
Route::get('/blog/{id}', [BlogPostController::class, 'show'])->name('blogs.show');

Route::middleware('auth')->group(function () {
    Route::get('/blogs/list', [BlogPostController::class, 'adminIndex'])->name('blogs.admin.index');
    Route::get('/blogs/create', [BlogPostController::class, 'create'])->name('blogs.create');
    Route::post('/blogs/store', [BlogPostController::class, 'store'])->name('blogs.store');

    Route::get('/blogs/edit/{id}', [BlogPostController::class, 'edit'])->name('blogs.edit');
    Route::post('/blogs/update/{id}', [BlogPostController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/delete/{id}', [BlogPostController::class, 'destroy'])->name('blogs.delete');
	Route::post('/blogs/{id}/comment', [CommentController::class, 'store'])->name('comment.store');


	// Route::get('/blogs/media', [BlogPostController::class, 'mediaindex'])->name('blogs.admin.media');
	Route::post('/blogs/media/upload', [BlogPostController::class, 'upload'])->name('blogs.admin.upload');
	Route::post('/blogs/media/delete', [BlogPostController::class, 'delete'])->name('blogs.admin.delete');
	Route::get('/blogs/media/list', [BlogPostController::class, 'list'])->name('blogs.admin..list');

});



Route::get('/', [App\Http\Controllers\HomepageV2\HomepageV2PageController::class, 'index'])->name('home');
Route::redirect('/homepage_v2', '/', 301)->name('homepage_v2');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home.legacy');
Route::get('/homev2', [App\Http\Controllers\HomeController::class, 'indexV2'])->name('homev2');
// Route::get('/blog','HomeController@blog')->name('blog');
Route::get('/blogdetails','HomeController@blogdetails')->name('blogdetails');
Route::get('/blogdetails1','HomeController@blogdetails1')->name('blogdetails1');
Route::get('/blogdetails2','HomeController@blogdetails2')->name('blogdetails2');
Route::get('/blogdetails3','HomeController@blogdetails3')->name('blogdetails3');
Route::get('/blogdetails5','HomeController@blogdetails5')->name('blogdetails5');
Route::get('/blogdetails6','HomeController@blogdetails6')->name('blogdetails6');
Route::get('/blogdetails7','HomeController@blogdetails7')->name('blogdetails7');
Route::get('/blogdetails8','HomeController@blogdetails8')->name('blogdetails8');
Route::get('/blogdetails9','HomeController@blogdetails9')->name('blogdetails9');
Route::get('/blogdetails10','HomeController@blogdetails10')->name('blogdetails10');

Route::get('/qualifications','HomeController@quality')->name('quality');

Route::get('/odds', 'OddsController@index')->name('odds.index');
Route::get('/finalscore', 'OddsController@index_finals');
Route::match(['get', 'post'], '/odds/get-odds', 'OddsController@getOddsData');
// Polled by the odds board to spot new prices without re-running getOddsData.
Route::get('/odds/version', 'OddsController@oddsVersion')->name('odds.version');

Route::get('/results', 'ResultsController@index');

Route::get('/finals', 'Finals_resultsController@index');

Route::get('/allodds', 'FinalsController@index');

Route::get('/experts', 'ExpertsController@index');
Route::get('/testSU', 'ExpertsController@testSU');
Route::get('/testSUNFL', 'ExpertsController@testSUNFL');
Route::get('/standings', 'standingsController@index');

Route::get('/matchup', function () {
    return view('pages.matchupNFL');
})->name('matchup.nfl');

Route::get('/matchuptom', function () {
    return view('pages.matchuptom');
})->name('matchup.nbatom');

Route::get('/nbamatchup', function () {
    return view('pages.matchup');
})->name('matchup.nba');
Route::get('/nflmatchuptom', function () {
    return view('pages.matchupNFLTom');
})->name('matchup.nfltom');


Route::get('/cube', function () {
    return view('pages.cube');
})->name('cube');

Route::get('/cube/lines-proxy', [ProxyController::class, 'linesProxy'])->name('cube.lines-proxy');
Route::get('/cube/expert-picks-proxy', [ProxyController::class, 'expertPicksProxy'])->name('cube.expert-picks-proxy');

Route::get('/lobby', function () {
    return view('pages.lobby');
});
Route::get('/lobbyNfl', function () {
    return view('pages.lobbynfl');
});

Route::get('/insidescorepricing', function () {
    return view('pages.insidescorepricing', [
        'paypalReady' => filled(config('services.paypal.client_id')),
    ]);
})->name('insidescore.pricing');

Route::get('/insidescore/checkout', [\App\Http\Controllers\Insidescore\Checkout\CheckoutPageController::class, 'show'])
    ->name('insidescore.checkout')
    ->middleware('auth');
Route::get('/insidescore/renewal-unsubscribe', [\App\Http\Controllers\Insidescore\Checkout\RenewalUnsubscribePageController::class, 'show'])
    ->name('insidescore.renewal-unsubscribe');
Route::post('/insidescore/renewal-unsubscribe', [\App\Http\Controllers\Insidescore\Checkout\RenewalUnsubscribePageController::class, 'store'])
    ->name('insidescore.renewal-unsubscribe.store');
Route::get('/insidescore/checkout-orders', [\App\Http\Controllers\Insidescore\Checkout\CheckoutOrdersPageController::class, 'index'])
    ->name('insidescore.checkout-orders')
    ->middleware('auth');



Route::post('/getLogo', [MatchupController::class, 'getLogo']);
Route::post('/getLines', [MatchupController::class, 'getLines']);
Route::get('/nfltouchdown2023', 'nfltouchdownController@indexTwo');
Route::get('/nfltouchdown2024', 'nfltouchdownController@index2024');
Route::get('/nfltouchdown2025', 'nfltouchdownController@index2025_reg');
Route::get('/nfltouchdown2026', [NfltouchdownManageController::class, 'index2026']);
// Polled by the board to spot new data without rebuilding the whole page.
Route::get('/nfltouchdown2026/version', [NfltouchdownManageController::class, 'nfl2026Version'])->name('nfl2026.version');
Route::get('/nfltouchdown', 'nfltouchdownController@index2025');

// Redirect old URL to new URL
Route::get('/nbatouchdown2025', function() {
    return redirect('/nbafastbreak2025', 301);
});

Route::get('/nbafastbreak2025', 'nbatouchdownController@index2025_reg');
Route::get('/cbbmadness2025', 'cbbmadnessController@index2025_reg');

Route::get('/nba2mins', 'NBAmins@index');
Route::get('/nba2minsou', 'NBAmins@nba2minsou');

Route::get('/nba2minsy', 'NBAmins@index1');
Route::get('/nba2minsouy', 'NBAmins@nba2minsou1');

Route::get('/nba4core', 'NBAmins@nba4core');
Route::get('/nba4corey', 'NBAmins@nba4corey');

Route::get('/brand', [BrandController::class, 'index'])->name('brand');
Route::get('/romper-lobby', [RomperLobbyController::class, 'index'])->name('romper-lobby');
Route::get('/romper-marquee', [RomperMarqueeController::class, 'index'])->name('romper-marquee');
Route::get('/email-romper-marquee', [RomperMarqueeController::class, 'email'])
    ->name('email-romper-marquee')
    ->middleware('auth');
Route::get('/email-romper-marquee/preview', [RomperMarqueeController::class, 'emailPreview'])
    ->name('email-romper-marquee.preview')
    ->middleware('auth');
Route::post('/email-romper-marquee', [RomperMarqueeController::class, 'sendEmail'])
    ->name('email-romper-marquee.send')
    ->middleware('auth');
Route::get('/email/unsubscribe', [\App\Http\Controllers\EmailListUnsubscribe\EmailListUnsubscribePageController::class, 'show'])
    ->name('email-list.unsubscribe');
Route::post('/email/unsubscribe', [\App\Http\Controllers\EmailListUnsubscribe\EmailListUnsubscribePageController::class, 'oneClick'])
    ->middleware('throttle:20,1')
    ->name('email-list.unsubscribe.one-click');
Route::post('/api/v1/email-list/unsubscribe', [\App\Http\Controllers\Api\EmailListUnsubscribe\EmailListUnsubscribeController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('api.v1.email-list.unsubscribe');
Route::get('/yday', [\App\Http\Controllers\YdayRecap\YdayRecapPageController::class, 'index'])
    ->name('yday-recap');
Route::get('/api/v1/yday-recap', [\App\Http\Controllers\Api\YdayRecap\YdayRecapController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('api.v1.yday-recap.show');

Route::get('/2mins-complex', [\App\Http\Controllers\TwominutesComplex\TwominutesComplexPageController::class, 'index'])
    ->name('twominutes-complex');
Route::get('/api/v1/twominutes-complex/board', [\App\Http\Controllers\Api\TwominutesComplex\TwominutesComplexController::class, 'board'])
    ->name('api.v1.twominutes-complex.board');
Route::get('/api/v1/twominutes-complex/file', [\App\Http\Controllers\Api\TwominutesComplex\TwominutesComplexController::class, 'file'])
    ->name('api.v1.twominutes-complex.file');

Route::get('/2mins-matrix', [\App\Http\Controllers\TwominutesMatrix\TwominutesMatrixPageController::class, 'index'])
    ->name('twominutes-matrix');
Route::get('/api/v1/twominutes-matrix/board', [\App\Http\Controllers\Api\TwominutesMatrix\TwominutesMatrixController::class, 'board'])
    ->name('api.v1.twominutes-matrix.board');
Route::get('/api/v1/twominutes-matrix/file', [\App\Http\Controllers\Api\TwominutesMatrix\TwominutesMatrixController::class, 'file'])
    ->name('api.v1.twominutes-matrix.file');

Route::prefix('api/v1/romper-marquee')->name('api.v1.romper-marquee.')->group(function () {
    Route::get('risk-return', [\App\Http\Controllers\Api\RomperMarquee\RiskReturnController::class, 'show'])->name('risk-return');
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('buzz', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeBuzzController::class, 'show'])->name('buzz.show');
        Route::put('buzz', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeBuzzController::class, 'update'])->name('buzz.update');
        Route::post('buzz', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeBuzzController::class, 'update'])->name('buzz.store');
        Route::get('featured-line', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeFeaturedLineController::class, 'show'])->name('featured-line.show');
        Route::put('featured-line', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeFeaturedLineController::class, 'update'])->name('featured-line.update');
        Route::get('email/recipients', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeEmailSendController::class, 'recipients'])->name('email.recipients');
        Route::post('email/send', [\App\Http\Controllers\Api\RomperMarquee\RomperMarqueeEmailSendController::class, 'send'])->name('email.send');
    });
});

Route::get('/api/v1/cfb-playoffs-2026/conferences', [\App\Http\Controllers\Api\CfbPlayoffs2026\CfbConferenceController::class, 'index'])
    ->name('api.v1.cfb-playoffs-2026.conferences');

Route::middleware('auth')->group(function () {
    Route::get('/cfb-top-24', [\App\Http\Controllers\CfbPlayoffs2026\CfbTop24PageController::class, 'index'])
        ->name('cfbTop24');
    Route::get('/api/v1/cfb-playoffs-2026/top24', [\App\Http\Controllers\Api\CfbPlayoffs2026\CfbTop24Controller::class, 'show'])
        ->name('api.v1.cfb-playoffs-2026.top24.show');
    Route::put('/api/v1/cfb-playoffs-2026/top24', [\App\Http\Controllers\Api\CfbPlayoffs2026\CfbTop24Controller::class, 'update'])
        ->name('api.v1.cfb-playoffs-2026.top24.update');
    Route::put('/api/v1/cfb-playoffs-2026/top24/active-year', [\App\Http\Controllers\Api\CfbPlayoffs2026\CfbTop24Controller::class, 'setActiveYear'])
        ->name('api.v1.cfb-playoffs-2026.top24.active-year');
});

Route::get('/wnba4core', [Wnba4CoreController::class, 'index'])->name('wnba4core');
Route::get('/wnba4', [Wnba4CoreAdminController::class, 'index'])->name('wnba4')->middleware('auth');

Route::prefix('api/v1/wnba4core')->middleware('auth')->name('api.v1.wnba4core.')->group(function () {
    Route::get('ytd', [\App\Http\Controllers\Api\Wnba4CoreScoreboardController::class, 'show'])->name('ytd.show');
    Route::put('ytd', [\App\Http\Controllers\Api\Wnba4CoreScoreboardController::class, 'update'])->name('ytd.update');
    Route::post('sync-from-odds', [WnbaRawGameController::class, 'syncFromOdds'])->name('sync-from-odds');
    Route::get('games', [WnbaRawGameController::class, 'index'])->name('games.index');
    Route::post('games', [WnbaRawGameController::class, 'store'])->name('games.store');
    Route::get('games/{id}', [WnbaRawGameController::class, 'show'])->name('games.show');
    Route::put('games/{id}', [WnbaRawGameController::class, 'update'])->name('games.update');
    Route::delete('games/{id}', [WnbaRawGameController::class, 'destroy'])->name('games.destroy');
});

// Four Core season rollover — closes the live season and opens the next.
Route::prefix('api/v1/four-core')->middleware('auth')->name('api.v1.four-core.')->group(function () {
    Route::get('rollover', [\App\Http\Controllers\Api\FourCore\FourCoreRolloverController::class, 'show'])->name('rollover.show');
    Route::post('rollover', [\App\Http\Controllers\Api\FourCore\FourCoreRolloverController::class, 'store'])->name('rollover.store');
    Route::get('wnba-record', [\App\Http\Controllers\Api\FourCore\WnbaRecordController::class, 'show'])->name('wnba-record.show');
});

Route::get('/mlb2mins', 'MLBmins@index');
Route::get('/picks', [App\Http\Controllers\Picks\PicksPageController::class, 'index'])->name('picks.index');
Route::get('/picks/cart', [App\Http\Controllers\Picks\PicksPageController::class, 'cart'])->name('picks.cart');
Route::get('/picks/purchase', [App\Http\Controllers\Picks\PicksPageController::class, 'purchase'])->name('picks.purchase');
Route::post('/api/v1/picks/grading', [App\Http\Controllers\Api\Picks\PicksGradingController::class, 'datatable'])->name('api.v1.picks.grading');
Route::post('/api/v1/picks/record-purchase', [App\Http\Controllers\Api\Picks\StorefrontPurchaseController::class, 'record'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('api.v1.picks.record-purchase');
// "Your Picks", from picks_orders rather than the buyer's browser, so it is the
// same on every device they sign in from. Reads nothing from the request: a
// caller only ever sees what they themselves paid for.
Route::get('/api/v1/picks/delivered', [App\Http\Controllers\Api\Picks\DeliveredController::class, 'index'])
    ->middleware(['auth', 'throttle:60,1'])
    ->name('api.v1.picks.delivered');
// Takes the card. Throttled harder than the rest: a card endpoint is a tempting
// place to test stolen numbers, and a real buyer checks out once.
// 10 a minute. Tight enough that this is no use for card testing, loose
// enough that a buyer who mistypes a card, fixes it, and adjusts their token
// mix is not locked out mid-purchase. The quote beside it allows 60 - reading
// what the wallet would cover spends nothing.
Route::post('/api/v1/picks/checkout', [App\Http\Controllers\Api\Picks\CheckoutController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('api.v1.picks.checkout');
// What the wallet would cover. Read-only and spends nothing, so it is not
// throttled as hard as the charge — the cart asks again whenever it changes.
Route::post('/api/v1/picks/token-quote', [App\Http\Controllers\Api\Picks\CheckoutController::class, 'tokenQuote'])
    ->middleware(['auth', 'throttle:60,1'])
    ->name('api.v1.picks.token-quote');
// Authorize.Net posts here. No 'auth' — there is no session on a server-to-server
// call — and no CSRF (see VerifyCsrfToken::$except). Authenticated instead by the
// Signature Key, checked before the body is parsed. Throttled generously: the
// gateway retries, and a 429 would look like an outage and be retried harder.
Route::post('/api/v1/picks/webhooks/authorizenet', [App\Http\Controllers\Api\Picks\AuthorizeNetWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('api.v1.picks.webhooks.authorizenet');

// The Experts app posts pick.graded here when a play finishes. Same reasoning
// as above: no session, no CSRF (see VerifyCsrfToken::$except), authenticated
// by the shared storefront signing secret over the raw body. This URL is the
// value that goes in api_keys.webhook_url there, and it must match byte for
// byte — their sender keys the secret lookup on this exact string, and sends
// the event UNSIGNED if the lookup misses.
Route::post('/api/v1/picks/webhooks/pick-graded', [App\Http\Controllers\Api\Picks\PickGradedWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('api.v1.picks.webhooks.pick-graded');
Route::post('/api/v1/picks/ask-help', [App\Http\Controllers\Api\Picks\StorefrontPurchaseController::class, 'help'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('api.v1.picks.ask-help');
Route::get('/mlb2026', 'MLBmins@indexTest')->name('mlb2mins-test.index');
Route::get('/mlb2026-matrix', [\App\Http\Controllers\Mlb2026Matrix\Mlb2026MatrixOverviewController::class, 'index'])->name('mlb2026-matrix.overview');
Route::get('/mlb2minsy', 'MLBmins@index1');

// MLB 2026 — scraper-driven dashboard (legacy)
Route::get('/mlb2026_old', [App\Http\Controllers\Mlb2026Controller::class, 'index'])->name('mlb2026.index');
Route::get('/mlb2026/teams', [App\Http\Controllers\Mlb2026Controller::class, 'teamsAudit'])->name('mlb2026.teams');
Route::get('/mlb2026/qualifications', [App\Http\Controllers\Mlb2026Controller::class, 'qualifications'])->name('mlb2026.qualifications');
Route::middleware('auth')->group(function () {
    Route::get('/mlb2026/admin', [App\Http\Controllers\Mlb2026Controller::class, 'admin'])->name('mlb2026.admin');
    Route::get('/mlb2026/admin/export', [App\Http\Controllers\Mlb2026Controller::class, 'export'])->name('mlb2026.export');
    Route::post('/mlb2026/scrape', [App\Http\Controllers\Mlb2026Controller::class, 'scrape'])->name('mlb2026.scrape');
    Route::post('/mlb2026/requalify', [App\Http\Controllers\Mlb2026Controller::class, 'requalify'])->name('mlb2026.requalify');
    Route::post('/mlb2026/recertify-clear', [App\Http\Controllers\Mlb2026Controller::class, 'clearRecertify'])->name('mlb2026.recertify_clear');

    Route::prefix('api/v1/mlb2026-admin')->name('api.v1.mlb2026-admin.')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'index'])->name('index');
        Route::get('panel', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'panel'])->name('panel');
        Route::put('panel', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'savePanel'])->name('panel.save');
        Route::put('panel/metric', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'updatePanelMetric'])->name('panel.metric');
        Route::post('grid', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'store'])->name('grid.store');
        Route::put('grid/{id}', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'update'])->name('grid.update');
        Route::delete('grid/{id}', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'destroy'])->name('grid.destroy');
        Route::post('issues', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'storeIssue'])->name('issues.store');
        Route::delete('issues/{id}', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'destroyIssue'])->name('issues.destroy');
        Route::post('import-qualifiers', [App\Http\Controllers\Api\Mlb2026AdminGridController::class, 'importQualifiers'])->name('import');
    });
});

/*
| 2 Mins admin — one panel for the NFL, NBA, CFB and CBB boards, replacing the
| six legacy forms. Borrows the MLB 2026 admin's mechanics, not its data.
*/
Route::middleware('auth')->group(function () {
    Route::get('/twomins-admin', [App\Http\Controllers\TwoMinsAdmin\TwoMinsAdminPageController::class, 'index'])
        ->name('twomins-admin.index');

    Route::get('/twominutes_overall', [App\Http\Controllers\TwoMinutesOverall\TwoMinutesOverallPageController::class, 'index'])
        ->name('twominutes_overall');

    /*
    | Starshiip · Job Jar — Coach tickets, Daily MJR, Claude love chat.
    */
    Route::get('/starshiip-job-jar', [App\Http\Controllers\JobJar\JobJarPageController::class, 'index'])
        ->name('job-jar.index');

    Route::prefix('api/v1/job-jar')->name('api.v1.job-jar.')->group(function () {
        $jj = App\Http\Controllers\Api\JobJar\JobJarController::class;

        Route::get('/', [$jj, 'board'])->name('board');
        Route::post('projects', [$jj, 'storeProject'])->name('projects.store');
        Route::put('projects/{id}', [$jj, 'updateProject'])->name('projects.update');
        Route::post('plans', [$jj, 'storePlan'])->name('plans.store');
        Route::put('plans/{id}', [$jj, 'updatePlan'])->name('plans.update');
        Route::delete('plans/{id}', [$jj, 'destroyPlan'])->name('plans.destroy');
        Route::post('tickets/define', [$jj, 'defineTicket'])->name('tickets.define');
        Route::post('tickets/{id}/accept', [$jj, 'acceptTicket'])->name('tickets.accept');
        Route::get('thread', [$jj, 'thread'])->name('thread');
        Route::post('messages', [$jj, 'sendMessage'])->name('messages.store');
        Route::post('plans/{id}/launch-agent', [$jj, 'launchAgent'])->name('plans.launch-agent');
        Route::post('plans/{id}/refresh-agent', [$jj, 'refreshAgent'])->name('plans.refresh-agent');
        Route::post('plans/{id}/money', [$jj, 'tagMoney'])->name('plans.money');
    });

    Route::prefix('api/v1/twomins-admin')->name('api.v1.twomins-admin.')->group(function () {
        $board = App\Http\Controllers\Api\TwoMinsAdmin\TwoMinsAdminBoardController::class;

        Route::get('/', [$board, 'index'])->name('index');
        Route::post('rows', [$board, 'store'])->name('rows.store');
        Route::put('rows/{id}', [$board, 'update'])->name('rows.update');
        Route::put('rows/{id}/section', [$board, 'move'])->name('rows.move');
        Route::put('rows/{id}/display', [$board, 'display'])->name('rows.display');
        Route::delete('rows/{id}', [$board, 'destroy'])->name('rows.destroy');
        Route::post('issues', [$board, 'storeIssue'])->name('issues.store');
        Route::delete('issues/{id}', [$board, 'destroyIssue'])->name('issues.destroy');
        Route::put('header', [$board, 'header'])->name('header.update');
        Route::post('rollover', [$board, 'rollover'])->name('rollover');

        $panel = App\Http\Controllers\Api\TwoMinsAdmin\TwoMinsPanelController::class;

        Route::get('panel', [$panel, 'show'])->name('panel.show');
        Route::put('panel', [$panel, 'update'])->name('panel.update');

        Route::get('analyze', [App\Http\Controllers\Api\TwoMinsAdmin\TwoMinsAnalyzeController::class, 'show'])
            ->name('analyze');
    });

    Route::prefix('api/v1/twominutes-overall')->name('api.v1.twominutes-overall.')->group(function () {
        $ledger = App\Http\Controllers\Api\TwoMinutesOverall\TwoMinutesOverallController::class;

        Route::get('/', [$ledger, 'index'])->name('index');
        Route::get('/default-sport', [$ledger, 'defaultSport'])->name('default-sport.show');
        Route::put('/default-sport', [$ledger, 'saveDefaultSport'])->name('default-sport.update');
        Route::post('/', [$ledger, 'store'])->name('store');
        Route::get('/{id}', [$ledger, 'show'])->name('show')->whereNumber('id');
        Route::put('/{id}', [$ledger, 'update'])->name('update')->whereNumber('id');
        Route::delete('/{id}', [$ledger, 'destroy'])->name('destroy')->whereNumber('id');
    });
});


Route::get('/nfl2mins', 'NFLmins@index');
Route::get('/nfl2minsou', 'NFLmins@nfl2minsou');
Route::get('/nfl2minsy', 'NFLmins@index1');
Route::get('/nfl2minsouy', 'NFLmins@nfl2minsou1');

// Old / Reference clones — same nflmins data as /nflsettings + /nflsousettings.
Route::get('/nfl2mins-old', 'NFLmins@indexOld');
Route::get('/nfl2minsou-old', 'NFLmins@nfl2minsouOld');
Route::get('/nfl2minsy-old', 'NFLmins@index1Old');
Route::get('/nfl2minsouy-old', 'NFLmins@nfl2minsou1Old');

Route::get('/nfl4core', 'NFLmins@nfl4core');
Route::get('/nfl4corey', 'NFLmins@nfl4corey');

Route::get('/cfb4core', 'CFBmins@cfb4core');
Route::get('/cfb4corey', 'CFBmins@cfb4corey');


Route::get('/cfb2mins', 'CFBmins@index');
Route::get('/cfb2minsou', 'CFBmins@cfb2minsou');
Route::get('/cfb2minsy', 'CFBmins@index1');
Route::get('/cfb2minsouy', 'CFBmins@cfb2minsou1');

// Old / Reference clones — same cfbmins data as /cfbsettings + /cfbsousettings.
Route::get('/cfb2mins-old', 'CFBmins@indexOld');
Route::get('/cfb2minsou-old', 'CFBmins@cfb2minsouOld');
Route::get('/cfb2minsy-old', 'CFBmins@index1Old');
Route::get('/cfb2minsouy-old', 'CFBmins@cfb2minsou1Old');


Route::get('/cbb2mins', 'CFBmins@index_CBB');
Route::get('/cbb2minsou', 'CFBmins@cbb2minsou');


Route::get('/cbb2minsy', 'CFBmins@index1_CBB');
Route::get('/cbb2minsouy', 'CFBmins@cbb2minsou1');



 Route::get('/alltime', 'AllTimeController@display');


// Member Pages (User privilege dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/member', [MembersController::class, 'member'])->name('member');
    Route::get('/memberprofile', [MembersController::class, 'memberProfile'])->name('memberprofile');
    Route::get('/subscriptions', [MembersController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/orders', [MembersController::class, 'orders'])->name('orders');
    Route::get('/memberships', [MembersController::class, 'memberships'])->name('memberships');
    Route::get('/promo', [MembersController::class, 'promo'])->name('promo');
    Route::get('/token', [MembersController::class, 'token'])->name('token');
    Route::post('/profile/update', [MembersController::class, 'update'])->name('profile.update');
});

Route::prefix('api/v1/member-center')->middleware('auth')->name('api.v1.member-center.')->group(function () {
    Route::get('/entitlements', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'entitlements'])->name('entitlements');
    // Payment endpoints are rate limited: these take money and credit
    // spendable balance, so they are worth far more to hammer than a read.
    //
    // Two tenders, deliberately not one route. The card path is ours and
    // charges inline through Authorize.Net. The PayPal path is the member
    // -order flow - create, then capture - because PayPal approval happens
    // off-site and the webhook needs a durable order row to finish against
    // if our capture call never lands. Both credit through the token ledger.
    Route::post('/subscribe/tokens', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'subscribe'])->middleware('throttle:20,1')->name('subscribe');
    Route::post('/subscribe/orders', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'createSubscriptionOrder'])->middleware('throttle:10,1')->name('subscribe.orders.store');
    Route::post('/tokens', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'buyTokens'])
        ->middleware('throttle:12,1')
        ->name('tokens');
    Route::post('/tokens/orders', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'createTokenOrder'])->middleware('throttle:10,1')->name('tokens.orders.store');
    Route::post('/orders/{uuid}/capture', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'captureOrder'])->middleware('throttle:10,1')->name('orders.capture');
    Route::post('/promo', [\App\Http\Controllers\Api\MemberCenter\MemberCenterController::class, 'redeemPromo'])->name('promo');
    Route::get('/email-settings', [\App\Http\Controllers\Api\MemberEmailSettings\MemberEmailSettingsController::class, 'show'])->name('email-settings.show');
    Route::put('/email-settings', [\App\Http\Controllers\Api\MemberEmailSettings\MemberEmailSettingsController::class, 'update'])->name('email-settings.update');
});





Route::get('/dashboard', [\App\Http\Controllers\AdminHome\AdminHomePageController::class, 'index'])
    ->name('dashboard')
    ->middleware(['auth', 'admin']);
/*
| Old / Reference 2 Mins admin forms. /twomins-admin is the current board.
| These stay always-on for Marc's teaching / manual filter workflow:
| NFL, CFB, NBA, and CBB — ATS and OU.
*/
Route::controller('AuthLoginRegisterController')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/cfbsettings', 'cfbsettings')->name('cfbsettings');
    Route::get('/cfbsousettings', 'cfbsousettings')->name('cfbsousettings');
    Route::get('/nflsettings', 'nflsettings')->name('nflsettings');
    Route::get('/nflsousettings', 'nflsousettings')->name('nflsousettings');
    Route::get('/sousettings', 'sousettings')->name('sousettings');
    Route::get('/cbbsettings', 'cbbsettings')->name('cbbsettings');
    Route::get('/cbbsousettings', 'cbbsousettings')->name('cbbsousettings');
});

Route::get('/nba2mins-admin', [\App\Http\Controllers\Nba2mins\Nba2minsPageController::class, 'index'])
    ->name('nba2mins.index')
    ->middleware(['auth', 'admin']);

Route::prefix('api/v1/register')->name('api.v1.register.')->group(function () {
    Route::post('email/send', [\App\Http\Controllers\Api\RegisterEmailVerification\RegisterEmailVerificationController::class, 'send'])
        ->middleware('throttle:3,1')
        ->name('email.send');
    Route::post('email/resend', [\App\Http\Controllers\Api\RegisterEmailVerification\RegisterEmailVerificationController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('email.resend');
    Route::post('email/verify', [\App\Http\Controllers\Api\RegisterEmailVerification\RegisterEmailVerificationController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('email.verify');
    Route::post('/', [\App\Http\Controllers\Api\RegisterEmailVerification\RegisterEmailVerificationController::class, 'register'])
        ->middleware('throttle:10,10')
        ->name('store');
});

	Route::controller('AuthLoginRegisterController')->group(function() {
	Route::get('/register', 'register')->name('register');
    // throttle: cap bot signups from one IP (10 tries / 10 min).
    Route::post('/store_user', 'store_user')->name('store_user')->middleware('throttle:10,10');
    Route::get('/login', 'login')->name('login');
    // throttle: stop password brute force / credential stuffing (10 tries / min per IP).
    Route::post('/authenticate', 'authenticate')->name('authenticate')->middleware('throttle:10,1');
    // 2 Mins board forms retired above; /mlbsettings is a separate MLB admin.
    Route::get('/mlbsettings', 'mlbsettings')->name('mlbsettings');
    Route::get('/spotlight_alltime', 'spotlight_alltime')->name('spotlight_alltime');
    Route::get('/fourcore_football', 'fourcore_football')->name('fourcore_football');
    Route::get('/fourcore_nba', 'fourcore_nba')->name('fourcore_nba');
    Route::get('/fourcore_wnba', 'fourcore_wnba')->name('fourcore_wnba');
    Route::get('/fourcore_cbb', 'fourcore_cbb')->name('fourcore_cbb');
    Route::get('/sdxperts', 'sdxperts')->name('sdxperts');
    Route::get('/alltime_nba', 'alltime_nba')->name('alltime_nba');
    Route::get('/alltime_mlb', 'alltime_mlb')->name('alltime_mlb');
    Route::get('/change-password', 'showChangePasswordForm')->name('change-password');
    Route::post('/change-password', 'updatePassword')->name('change-password.update')->middleware('throttle:10,10');
    Route::post('/logout', 'logout')->name('logout');

	Route::get('/nba4', [AdminController::class, 'nba4'])->name('nba4')->middleware('auth');
	Route::post('/nba4/nba4update', 'AdminController@nba4update')->name('nba4.nba4update')->middleware('auth');
	Route::post('/nba4/reverse-play-on', 'AdminController@nba4ReversePlayOn')->name('nba4.reversePlayOn')->middleware('auth');
	Route::post('/nba4/nba4clear', 'AdminController@nba4clear')->name('nba4.nba4clear')->middleware('auth');
	Route::post('/nba4/setyesterday_nba4', 'AdminController@setyesterday_nba4')->name('nba4.setyesterday_nba4')->middleware('auth');
	Route::get('/fetchSettings_nba4', [AdminController::class, 'fetchSettings_nba4'])->name('fetchSettings_nba4')->middleware('auth');
	Route::get('/editSettings_nba4', [AdminController::class, 'editSettings_nba4'])->name('editSettings_nba4')->middleware('auth');
	Route::post('/updateSettings_nba4', [AdminController::class, 'updateSettings_nba4'])->name('updateSettings_nba4')->middleware('auth');
	Route::get('/nba4/{id}/get-boxes', [AdminController::class, 'getNba4Boxes'])->name('nba4.getBoxes')->middleware('auth');
	Route::post('/nba4/{id}/save-boxes', [AdminController::class, 'saveNba4Boxes'])->name('nba4.saveBoxes')->middleware('auth');
	Route::get('/nba4/get-all-boxes', [AdminController::class, 'getAllNba4Boxes'])->name('nba4.getAllBoxes')->middleware('auth');
	Route::post('/nba4/save-all-boxes', [AdminController::class, 'saveAllNba4Boxes'])->name('nba4.saveAllBoxes')->middleware('auth');
	Route::get('/nba4/get-teams', [AdminController::class, 'getNba4Teams'])->name('nba4.getTeams')->middleware('auth');

	Route::get('/cbb4', [AdminController::class, 'cbb4'])->name('cbb4')->middleware('auth');
	Route::post('/cbb4/cbb4update', 'AdminController@cbb4update')->name('cbb4.cbb4update')->middleware('auth');
	Route::post('/cbb4/cbb4clear', 'AdminController@cbb4clear')->name('cbb4.cbb4clear')->middleware('auth');
	Route::post('/cbb4/setyesterday_cbb4', 'AdminController@setyesterday_cbb4')->name('cbb4.setyesterday_cbb4')->middleware('auth');
	Route::get('/fetchSettings_cbb4', [AdminController::class, 'fetchSettings_cbb4'])->name('fetchSettings_cbb4')->middleware('auth');
	Route::get('/editSettings_cbb4', [AdminController::class, 'editSettings_cbb4'])->name('editSettings_cbb4')->middleware('auth');
	Route::post('/updateSettings_cbb4', [AdminController::class, 'updateSettings_cbb4'])->name('updateSettings_cbb4')->middleware('auth');
	Route::get('/cbb4/get-teams', [AdminController::class, 'getCbb4Teams'])->name('cbb4.getTeams')->middleware('auth');
	Route::get('/cbb4/{id}/get-boxes', [AdminController::class, 'getCbb4Boxes'])->name('cbb4.getBoxes')->middleware('auth');
	Route::post('/cbb4/{id}/save-boxes', [AdminController::class, 'saveCbb4Boxes'])->name('cbb4.saveBoxes')->middleware('auth');
	Route::get('/cbb4/get-all-boxes', [AdminController::class, 'getAllCbb4Boxes'])->name('cbb4.getAllBoxes')->middleware('auth');
	Route::post('/cbb4/save-all-boxes', [AdminController::class, 'saveAllCbb4Boxes'])->name('cbb4.saveAllBoxes')->middleware('auth');

	Route::get('/nfl4', [AdminController::class, 'nfl4'])->name('nfl4')->middleware('auth');
	Route::get('/nfl4test', [AdminController::class, 'nfl4test'])->name('nfl4test')->middleware('auth');
	Route::post('/nfl4/nfl4update', 'AdminController@nfl4update')->name('nfl4.nfl4update')->middleware('auth');
	Route::post('/nfl4/nfl4clear', 'AdminController@nfl4clear')->name('nfl4.nfl4clear')->middleware('auth');
	Route::post('/nfl4/reverse-play-on', 'AdminController@nfl4ReversePlayOn')->name('nfl4.reversePlayOn')->middleware('auth');
	Route::post('/nfl4/setyesterday_nfl4', 'AdminController@setyesterday_nfl4')->name('nfl4.setyesterday_nfl4')->middleware('auth');
	Route::get('/fetchSettings_nfl4', [AdminController::class, 'fetchSettings_nfl4'])->name('fetchSettings_nfl4')->middleware('auth');
	Route::get('/editSettings_nfl4', [AdminController::class, 'editSettings_nfl4'])->name('editSettings_nfl4')->middleware('auth');
	Route::post('/updateSettings_nfl4', [AdminController::class, 'updateSettings_nfl4'])->name('updateSettings_nfl4')->middleware('auth');
	Route::get('/nfl4/{id}/edit-tendencies', [AdminController::class, 'editNfl4Tendencies'])->name('nfl4.editTendencies')->middleware('auth');
	Route::post('/nfl4/{id}/save-tendencies', [AdminController::class, 'saveNfl4Tendencies'])->name('nfl4.saveTendencies')->middleware('auth');
	Route::get('/nfl4/{id}/get-boxes', [AdminController::class, 'getNfl4Boxes'])->name('nfl4.getBoxes')->middleware('auth');
	Route::get('/nfl4/{id}/get-boxes-test', [AdminController::class, 'getNfl4Boxestest'])->name('nfl4.getBoxestest')->middleware('auth');
	Route::post('/nfl4/{id}/save-boxes', [AdminController::class, 'saveNfl4Boxes'])->name('nfl4.saveBoxes')->middleware('auth');
	Route::post('/nfl4/{id}/save-boxes-test', [AdminController::class, 'saveNfl4Boxestest'])->name('nfl4.saveBoxestest')->middleware('auth');
	Route::get('/nfl4/get-all-boxes', [AdminController::class, 'getAllNfl4Boxes'])->name('nfl4.getAllBoxes')->middleware('auth');
	Route::post('/nfl4/save-all-boxes', [AdminController::class, 'saveAllNfl4Boxes'])->name('nfl4.saveAllBoxes')->middleware('auth');
	Route::get('/nfl4/get-teams', [AdminController::class, 'getNfl4Teams'])->name('nfl4.getTeams')->middleware('auth');
	Route::get('/nfl4/get-backpage-data', [AdminController::class, 'getNfl4BackpageData'])->name('nfl4.getBackpageData')->middleware('auth');
	Route::post('/nfl4/save-backpage-data', [AdminController::class, 'saveNfl4BackpageData'])->name('nfl4.saveBackpageData')->middleware('auth');
	Route::post('/nfl4/backpage-year', [AdminController::class, 'ensureNfl4BackpageYear'])->name('nfl4.ensureBackpageYear')->middleware('auth');
	Route::get('/nfl4/ot-tallies', [AdminController::class, 'getNfl4OtTallies'])->name('nfl4.getOtTallies')->middleware('auth');
	Route::post('/nfl4/ot-tallies', [AdminController::class, 'saveNfl4OtTallies'])->name('nfl4.saveOtTallies')->middleware('auth');
	Route::post('/nfl4/ot-tallies-year', [AdminController::class, 'ensureNfl4OtTalliesYear'])->name('nfl4.ensureOtTalliesYear')->middleware('auth');


	//NBA TEST

	Route::get('/nba/{id}/get-Schedulled', 'TestAdminController@getNbaSchedule')->name('nba.getNbaSchedule')->middleware('auth');
	Route::get('/testnbafetch', 'ExpertsController@nbafetchtest');
	Route::get('/testnbafetch2', 'ExpertsController@nbafetchtestupcoming');

	// Header Wings routes
	Route::get('/header-wings', [AdminController::class, 'headerWings'])->name('headerWings')->middleware('auth');
	Route::post('/header-wings/update', [AdminController::class, 'headerWingsUpdate'])->name('headerWings.update')->middleware('auth');
	Route::get('/header-wings/get', [AdminController::class, 'headerWingsGet'])->name('headerWings.get')->middleware('auth');
	Route::get('/header-wings/get-data', [AdminController::class, 'headerWingsGetData'])->name('headerWings.getData')->middleware('auth');
	Route::get('/header-wings/check', [AdminController::class, 'headerWingsCheck'])->name('headerWings.check')->middleware('auth');
	Route::post('/header-wings/create', [AdminController::class, 'headerWingsCreate'])->name('headerWings.create')->middleware('auth');
	Route::get('/header-wings/get-combinations', [AdminController::class, 'getExistingHeaderWingsCombinations'])->name('headerWings.getExistingCombinations')->middleware('auth');

	// CFB Header Wings Routes
	Route::get('/cfb-header-wings', [AdminController::class, 'cfbHeaderWings'])->name('cfbHeaderWings')->middleware('auth');
	Route::post('/cfb-header-wings/update', [AdminController::class, 'cfbHeaderWingsUpdate'])->name('cfbHeaderWings.update')->middleware('auth');
	Route::get('/cfb-header-wings/get-data', [AdminController::class, 'cfbHeaderWingsGetData'])->name('cfbHeaderWings.getData')->middleware('auth');
	Route::get('/cfb-header-wings/check', [AdminController::class, 'cfbHeaderWingsCheck'])->name('cfbHeaderWings.check')->middleware('auth');
	Route::post('/cfb-header-wings/create', [AdminController::class, 'cfbHeaderWingsCreate'])->name('cfbHeaderWings.create')->middleware('auth');
	Route::get('/cfb-header-wings/get-combinations', [AdminController::class, 'getExistingCfbHeaderWingsCombinations'])->name('cfbHeaderWings.getExistingCombinations')->middleware('auth');


	Route::post('/store', [AdminController::class, 'store'])->name('store')->middleware('auth');

	Route::get('/fetchall', [AdminController::class, 'fetchAll'])->name('fetchAll')->middleware('auth');
	Route::get('/fetchAll_bad', [AdminController::class, 'fetchAll_bad'])->name('fetchAll_bad')->middleware('auth');
	Route::get('/fetchAll_ugly', [AdminController::class, 'fetchAll_ugly'])->name('fetchAll_ugly')->middleware('auth');
	Route::get('/fetchAll_misc', [AdminController::class, 'fetchAll_misc'])->name('fetchAll_misc')->middleware('auth');
	Route::get('/fetchAll_misc_ou', [AdminController::class, 'fetchAll_misc_ou'])->name('fetchAll_misc_ou')->middleware('auth');


	Route::get('/fetchAll_yday', [AdminController::class, 'fetchAll_yday'])->name('fetchAll_yday')->middleware('auth');
	Route::get('/fetchAll_bad_yday', [AdminController::class, 'fetchAll_bad_yday'])->name('fetchAll_bad_yday')->middleware('auth');
	Route::get('/fetchAll_ugly_yday', [AdminController::class, 'fetchAll_ugly_yday'])->name('fetchAll_ugly_yday')->middleware('auth');
	Route::get('/fetchAll_misc_yday', [AdminController::class, 'fetchAll_misc_yday'])->name('fetchAll_misc_yday')->middleware('auth');
	Route::get('/fetchAll_misc_yday_ou', [AdminController::class, 'fetchAll_misc_yday_ou'])->name('fetchAll_misc_yday_ou')->middleware('auth');

	// NFL SETTINGS

	Route::get('/fetchall_nfl', [AdminController::class, 'fetchAll_nfl'])->name('fetchAll_nfl');
	Route::get('/fetchAll_bad_nfl', [AdminController::class, 'fetchAll_bad_nfl'])->name('fetchAll_bad_nfl');
	Route::get('/fetchAll_ugly_nfl', [AdminController::class, 'fetchAll_ugly_nfl'])->name('fetchAll_ugly_nfl');
	Route::get('/fetchAll_misc_nfl', [AdminController::class, 'fetchAll_misc_nfl'])->name('fetchAll_misc_nfl');

	Route::get('/fetchAll_yday_nfl', [AdminController::class, 'fetchAll_yday_nfl'])->name('fetchAll_yday_nfl');
	Route::get('/fetchAll_bad_yday_nfl', [AdminController::class, 'fetchAll_bad_yday_nfl'])->name('fetchAll_bad_yday_nfl');
	Route::get('/fetchAll_ugly_yday_nfl', [AdminController::class, 'fetchAll_ugly_yday_nfl'])->name('fetchAll_ugly_yday_nfl');
	Route::get('/fetchAll_misc_yday_nfl', [AdminController::class, 'fetchAll_misc_yday_nfl'])->name('fetchAll_misc_yday_nfl');

	Route::get('/fetchAll_misc_nfl_ou', [AdminController::class, 'fetchAll_misc_nfl_ou'])->name('fetchAll_misc_nfl_ou');
	Route::get('/fetchAll_misc_nfl_ou_yday', [AdminController::class, 'fetchAll_misc_nfl_ou_yday'])->name('fetchAll_misc_nfl_ou_yday');


	Route::get('/fetchsettings_nfl', [AdminController::class, 'fetchSettings_nfl'])->name('fetchSettings_nfl');
	Route::get('/fetchSettings_yday_nfl', [AdminController::class, 'fetchSettings_yday_nfl'])->name('fetchSettings_yday_nfl');

	Route::post('/store_nfl', [AdminController::class, 'store_nfl'])->name('store_nfl');
	Route::delete('/delete_nfl', [AdminController::class, 'delete_nfl'])->name('delete_nfl');
	Route::get('/edit_nfl', [AdminController::class, 'edit_nfl'])->name('edit_nfl');
	Route::post('/update_nfl', [AdminController::class, 'update_nfl'])->name('update_nfl');


	Route::get('/editSettings_nfl', [AdminController::class, 'editSettings_nfl'])->name('editSettings_nfl');
	Route::post('/updateSettings_nfl', [AdminController::class, 'updateSettings_nfl'])->name('updateSettings_nfl');
	Route::delete('/setYesterday_nfl', [AdminController::class, 'setYesterday_nfl'])->name('setYesterday_nfl');
	Route::delete('/setghost_nfl', [AdminController::class, 'setghost_nfl'])->name('setghost_nfl');


	Route::get('/fetchAll_overs_nfl', [AdminController::class, 'fetchAll_overs_nfl'])->name('fetchAll_overs_nfl');
	Route::get('/fetchAll_unders_nfl', [AdminController::class, 'fetchAll_unders_nfl'])->name('fetchAll_unders_nfl');

	Route::get('/fetchAll_overs_yday_nfl', [AdminController::class, 'fetchAll_overs_yday_nfl'])->name('fetchAll_overs_yday_nfl');
	Route::get('/fetchAll_unders_yday_nfl', [AdminController::class, 'fetchAll_unders_yday_nfl'])->name('fetchAll_unders_yday_nfl');

	Route::get('/fetchsettings_sou_nfl', [AdminController::class, 'fetchsettings_sou_nfl'])->name('fetchsettings_sou_nfl');
	Route::get('/fetchSettings_sou_yday_nfl', [AdminController::class, 'fetchSettings_sou_yday_nfl'])->name('fetchSettings_sou_yday_nfl');
	Route::delete('/setghost_nfl_ou', [AdminController::class, 'setghost_nfl_ou'])->name('setghost_nfl_ou');


// CFB SETTINGS
	Route::get('/fetchall_cfb', [AdminController::class, 'fetchAll_cfb'])->name('fetchAll_cfb');
	Route::get('/fetchAll_bad_cfb', [AdminController::class, 'fetchAll_bad_cfb'])->name('fetchAll_bad_cfb');
	Route::get('/fetchAll_ugly_cfb', [AdminController::class, 'fetchAll_ugly_cfb'])->name('fetchAll_ugly_cfb');
	Route::get('/fetchAll_tvgood_cfb', [AdminController::class, 'fetchAll_tvgood_cfb'])->name('fetchAll_tvgood_cfb');
	Route::get('/fetchAll_tvbad_cfb', [AdminController::class, 'fetchAll_tvbad_cfb'])->name('fetchAll_tvbad_cfb');
	Route::get('/fetchAll_misc_cfb', [AdminController::class, 'fetchAll_misc_cfb'])->name('fetchAll_misc_cfb');


	Route::get('/fetchAll_cbb', [AdminController::class, 'fetchAll_cbb'])->name('fetchAll_cbb');
	Route::get('/fetchAll_bad_cbb', [AdminController::class, 'fetchAll_bad_cbb'])->name('fetchAll_bad_cbb');
	Route::get('/fetchAll_ugly_cbb', [AdminController::class, 'fetchAll_ugly_cbb'])->name('fetchAll_ugly_cbb');
	Route::get('/fetchAll_tvgood_cbb', [AdminController::class, 'fetchAll_tvgood_cbb'])->name('fetchAll_tvgood_cbb');
	Route::get('/fetchAll_tvbad_cbb', [AdminController::class, 'fetchAll_tvbad_cbb'])->name('fetchAll_tvbad_cbb');
	Route::get('/fetchAll_misc_cbb', [AdminController::class, 'fetchAll_misc_cbb'])->name('fetchAll_misc_cbb');

	Route::get('/fetchAll_yday_cfb', [AdminController::class, 'fetchAll_yday_cfb'])->name('fetchAll_yday_cfb');
	Route::get('/fetchAll_bad_yday_cfb', [AdminController::class, 'fetchAll_bad_yday_cfb'])->name('fetchAll_bad_yday_cfb');
	Route::get('/fetchAll_ugly_yday_cfb', [AdminController::class, 'fetchAll_ugly_yday_cfb'])->name('fetchAll_ugly_yday_cfb');
	Route::get('/fetchAll_tvgood_yday_cfb', [AdminController::class, 'fetchAll_tvgood_yday_cfb'])->name('fetchAll_tvgood_yday_cfb');
	Route::get('/fetchAll_tvbad_yday_cfb', [AdminController::class, 'fetchAll_tvbad_yday_cfb'])->name('fetchAll_tvbad_yday_cfb');
	Route::get('/fetchAll_misc_yday_cfb', [AdminController::class, 'fetchAll_misc_yday_cfb'])->name('fetchAll_misc_yday_cfb');
	Route::get('/fetchAll_misc_cfb_ou', [AdminController::class, 'fetchAll_misc_cfb_ou'])->name('fetchAll_misc_cfb_ou');
	Route::get('/fetchAll_misc_cfb_ou_yday', [AdminController::class, 'fetchAll_misc_cfb_ou_yday'])->name('fetchAll_misc_cfb_ou_yday');


	Route::get('/fetchAll_yday_cbb', [AdminController::class, 'fetchAll_yday_cbb'])->name('fetchAll_yday_cbb');
	Route::get('/fetchAll_bad_yday_cbb', [AdminController::class, 'fetchAll_bad_yday_cbb'])->name('fetchAll_bad_yday_cbb');
	Route::get('/fetchAll_ugly_yday_cbb', [AdminController::class, 'fetchAll_ugly_yday_cbb'])->name('fetchAll_ugly_yday_cbb');
	Route::get('/fetchAll_tvgood_yday_cbb', [AdminController::class, 'fetchAll_tvgood_yday_cbb'])->name('fetchAll_tvgood_yday_cbb');
	Route::get('/fetchAll_tvbad_yday_cbb', [AdminController::class, 'fetchAll_tvbad_yday_cbb'])->name('fetchAll_tvbad_yday_cbb');
	Route::get('/fetchAll_misc_yday_cbb', [AdminController::class, 'fetchAll_misc_yday_cbb'])->name('fetchAll_misc_yday_cbb');
	Route::get('/fetchAll_misc_cbb_ou', [AdminController::class, 'fetchAll_misc_cbb_ou'])->name('fetchAll_misc_cbb_ou');
	Route::get('/fetchAll_misc_cbb_ou_yday', [AdminController::class, 'fetchAll_misc_cbb_ou_yday'])->name('fetchAll_misc_cbb_ou_yday');


	Route::get('/fetchSettings_cfb', [AdminController::class, 'fetchSettings_cfb'])->name('fetchSettings_cfb');
	Route::get('/fetchSettings_yday_cfb', [AdminController::class, 'fetchSettings_yday_cfb'])->name('fetchSettings_yday_cfb');


	Route::get('/fetchSettings_cbb', [AdminController::class, 'fetchSettings_cbb'])->name('fetchSettings_cbb');
	Route::get('/fetchSettings_yday_cbb', [AdminController::class, 'fetchSettings_yday_cbb'])->name('fetchSettings_yday_cbb');

	Route::post('/store_cfb', [AdminController::class, 'store_cfb'])->name('store_cfb');
	Route::delete('/delete_cfb', [AdminController::class, 'delete_cfb'])->name('delete_cfb');
	Route::get('/edit_cfb', [AdminController::class, 'edit_cfb'])->name('edit_cfb');
	Route::post('/update_cfb', [AdminController::class, 'update_cfb'])->name('update_cfb');


	Route::post('/store_cbb', [AdminController::class, 'store_cbb'])->name('store_cbb');
	Route::delete('/delete_cbb', [AdminController::class, 'delete_cbb'])->name('delete_cbb');
	Route::get('/edit_cbb', [AdminController::class, 'edit_cbb'])->name('edit_cbb');
	Route::post('/update_cbb', [AdminController::class, 'update_cbb'])->name('update_cbb');


	Route::get('/editSettings_cfb', [AdminController::class, 'editSettings_cfb'])->name('editSettings_cfb');
	Route::post('/updateSettings_cfb', [AdminController::class, 'updateSettings_cfb'])->name('updateSettings_cfb');
	Route::delete('/setYesterday_cfb', [AdminController::class, 'setYesterday_cfb'])->name('setYesterday_cfb');
	Route::delete('/setghost_cfb', [AdminController::class, 'setghost_cfb'])->name('setghost_cfb');
	Route::delete('/setghost_cfb_ou', [AdminController::class, 'setghost_cfb_ou'])->name('setghost_cfb_ou');


	Route::get('/editSettings_cbb', [AdminController::class, 'editSettings_cbb'])->name('editSettings_cbb');
	Route::post('/updateSettings_cbb', [AdminController::class, 'updateSettings_cbb'])->name('updateSettings_cbb');
	Route::delete('/setYesterday_cbb', [AdminController::class, 'setYesterday_cbb'])->name('setYesterday_cbb');
	Route::delete('/setghost_cbb', [AdminController::class, 'setghost_cbb'])->name('setghost_cbb');
	Route::delete('/setghost_cbb_ou', [AdminController::class, 'setghost_cbb_ou'])->name('setghost_cbb_ou');


	Route::get('/fetchAll_overs_cfb', [AdminController::class, 'fetchAll_overs_cfb'])->name('fetchAll_overs_cfb');
	Route::get('/fetchAll_unders_cfb', [AdminController::class, 'fetchAll_unders_cfb'])->name('fetchAll_unders_cfb');

	Route::get('/fetchAll_overs_yday_cfb', [AdminController::class, 'fetchAll_overs_yday_cfb'])->name('fetchAll_overs_yday_cfb');
	Route::get('/fetchAll_unders_yday_cfb', [AdminController::class, 'fetchAll_unders_yday_cfb'])->name('fetchAll_unders_yday_cfb');

	Route::get('/fetchsettings_sou_cfb', [AdminController::class, 'fetchsettings_sou_cfb'])->name('fetchsettings_sou_cfb');
	Route::get('/fetchSettings_sou_yday_cfb', [AdminController::class, 'fetchSettings_sou_yday_cfb'])->name('fetchSettings_sou_yday_cfb');


	Route::get('/fetchAll_overs_cbb', [AdminController::class, 'fetchAll_overs_cbb'])->name('fetchAll_overs_cbb');
	Route::get('/fetchAll_unders_cbb', [AdminController::class, 'fetchAll_unders_cbb'])->name('fetchAll_unders_cbb');

	Route::get('/fetchAll_overs_yday_cbb', [AdminController::class, 'fetchAll_overs_yday_cbb'])->name('fetchAll_overs_yday_cbb');
	Route::get('/fetchAll_unders_yday_cbb', [AdminController::class, 'fetchAll_unders_yday_cbb'])->name('fetchAll_unders_yday_cbb');

	Route::get('/fetchsettings_sou_cbb', [AdminController::class, 'fetchsettings_sou_cbb'])->name('fetchsettings_sou_cbb');
	Route::get('/fetchSettings_sou_yday_cbb', [AdminController::class, 'fetchSettings_sou_yday_cbb'])->name('fetchSettings_sou_yday_cbb');



	Route::get('/fetchAll_overs', [AdminController::class, 'fetchAll_overs'])->name('fetchAll_overs');
	Route::get('/fetchAll_unders', [AdminController::class, 'fetchAll_unders'])->name('fetchAll_unders');

	Route::get('/fetchAll_overs_yday', [AdminController::class, 'fetchAll_overs_yday'])->name('fetchAll_overs_yday');
	Route::get('/fetchAll_unders_yday', [AdminController::class, 'fetchAll_unders_yday'])->name('fetchAll_unders_yday');
	//TEST SCORES
	Route::get('/testscore', [AdminController::class, 'getSportsScores'])->name('getSportsScores');
	// MLB	ADMIN
	Route::get('/fetchall_mlb', [MLBAdminController::class, 'fetchall_mlb'])->name('fetchall_mlb');
	Route::get('/fetchall_mlb_bad', [MLBAdminController::class, 'fetchall_mlb_bad'])->name('fetchall_mlb_bad');
	Route::get('/fetchall_mlb_ugly', [MLBAdminController::class, 'fetchall_mlb_ugly'])->name('fetchall_mlb_ugly');
	Route::get('/fetchall_mlb_misc', [MLBAdminController::class, 'fetchall_mlb_misc'])->name('fetchall_mlb_misc');
	Route::get('/fetchall_mlby', [MLBAdminController::class, 'fetchall_mlby'])->name('fetchall_mlby');
	Route::get('/fetchall_mlby_bad', [MLBAdminController::class, 'fetchall_mlby_bad'])->name('fetchall_mlby_bad');
	Route::get('/fetchall_mlby_ugly', [MLBAdminController::class, 'fetchall_mlby_ugly'])->name('fetchall_mlby_ugly');
	Route::get('/fetchall_mlby_misc', [MLBAdminController::class, 'fetchall_mlby_misc'])->name('fetchall_mlby_misc');
	Route::get('/fetchSettings_mlb', [MLBAdminController::class, 'fetchSettings_mlb'])->name('fetchSettings_mlb');
	Route::get('/fetchsettings_mlb_yday', [MLBAdminController::class, 'fetchsettings_mlb_yday'])->name('fetchsettings_mlb_yday');
	Route::get('/editSettings_mlb_today', [MLBAdminController::class, 'editSettings_mlb_today'])->name('editSettings_mlb_today');
	Route::post('/updateSettings_today', [MLBAdminController::class, 'updateSettings_today'])->name('updateSettings_today');
	Route::post('/updateSettings_yesterday', [MLBAdminController::class, 'updateSettings_yesterday'])->name('updateSettings_yesterday');
	Route::delete('/setYesterday_mlb', [MLBAdminController::class, 'setYesterday_mlb'])->name('setYesterday_mlb');
	Route::delete('/setghost_mlb', [MLBAdminController::class, 'setghost_mlb'])->name('setghost_mlb');

	Route::post('/store_mlb', [MLBAdminController::class, 'store_mlb'])->name('store_mlb');
	Route::get('/edit_mlb', [MLBAdminController::class, 'edit_mlb'])->name('edit_mlb');
	Route::delete('/delete_mlb', [MLBAdminController::class, 'delete_mlb'])->name('delete_mlb');
	Route::post('/update_mlb', [MLBAdminController::class, 'update_mlb'])->name('update_mlb');


	Route::delete('/setYesterday', [AdminController::class, 'setYesterday'])->name('setYesterday');
	Route::delete('/setghost', [AdminController::class, 'setghost'])->name('setghost');

	Route::delete('/delete', [AdminController::class, 'delete'])->name('delete');
	Route::get('/edit', [AdminController::class, 'edit'])->name('edit');
	Route::post('/update', [AdminController::class, 'update'])->name('update');


	Route::get('/fetchsettings', [AdminController::class, 'fetchSettings'])->name('fetchSettings');
	Route::get('/fetchSettings_yday', [AdminController::class, 'fetchSettings_yday'])->name('fetchSettings_yday');
	Route::get('/fetchsettings_sou', [AdminController::class, 'fetchsettings_sou'])->name('fetchsettings_sou');
	Route::get('/fetchSettings_sou_yday', [AdminController::class, 'fetchSettings_sou_yday'])->name('fetchSettings_sou_yday');
	Route::get('/editSettings', [AdminController::class, 'editSettings'])->name('editSettings');
	Route::post('/updateSettings', [AdminController::class, 'updateSettings'])->name('updateSettings');


		// all time

	Route::get('/nba_spotlight', [AllTimeController::class, 'nba_spotlight'])->name('nba_spotlight');
	Route::post('/store_nba_spotlight', [AllTimeController::class, 'store_nba_spotlight'])->name('store_nba_spotlight');
	Route::get('/editspotlight_nba', [AllTimeController::class, 'editspotlight_nba'])->name('editspotlight_nba');
	Route::post('/updateSettings_nba', [AllTimeController::class, 'updateSettings_nba'])->name('updateSettings_nba');
	Route::get('/nba_tendencies', [AllTimeController::class, 'nba_tendencies'])->name('nba_tendencies');

	Route::get('/mlb_spotlight', [AllTimeController::class, 'mlb_spotlight'])->name('mlb_spotlight');
	Route::post('/store_mlb_spotlight', [AllTimeController::class, 'store_mlb_spotlight'])->name('store_mlb_spotlight');
	Route::get('/editspotlight_mlb', [AllTimeController::class, 'editspotlight_mlb'])->name('editspotlight_mlb');
	Route::post('/updateSettings_mlb', [AllTimeController::class, 'updateSettings_mlb'])->name('updateSettings_mlb');
	Route::get('/mlb_tendencies', [AllTimeController::class, 'mlb_tendencies'])->name('mlb_tendencies');

	// spotlight

	Route::get('/spotlight', [AllTimeController::class, 'spotlight'])->name('spotlight');
	Route::post('/store_spotlight', [AllTimeController::class, 'store_spotlight'])->name('store_spotlight');
	Route::get('/editspotlight', [AllTimeController::class, 'editspotlight'])->name('editspotlight');
	Route::delete('/deletespotlight', [AllTimeController::class, 'deletespotlight'])->name('deletespotlight');
	Route::post('/updateSettings_spot', [AllTimeController::class, 'updateSettings_spot'])->name('updateSettings_spot');

	// 2minutes
	Route::get('/twominutes', [AllTimeController::class, 'twominutes'])->name('twominutes');
	Route::post('/store_twominutes', [AllTimeController::class, 'store_twominutes'])->name('store_twominutes');
	Route::get('/edittwominutes', [AllTimeController::class, 'edittwominutes'])->name('edittwominutes');
	Route::post('/updateSettings_twominutes', [AllTimeController::class, 'updateSettings_twominutes'])->name('updateSettings_twominutes');


	Route::post('/store_defaultminutes', [AllTimeController::class, 'store_defaultminutes'])->name('store_defaultminutes');
	Route::post('/store_defaultminutes_core', [AllTimeController::class, 'store_defaultminutes_core'])->name('store_defaultminutes_core');
	Route::get('/get_default_sport', [AllTimeController::class, 'get_default_sport'])->name('get_default_sport');
	Route::get('/get_default_sport_core', [AllTimeController::class, 'get_default_sport_core'])->name('get_default_sport_core');
	Route::get('/get_sport_data', [AllTimeController::class, 'get_sport_data'])->name('get_sport_data');


	// 4core

	Route::get('/fourcore', [AllTimeController::class, 'fourcore'])->name('fourcore');
	Route::get('/fourcore_nba_table', [AllTimeController::class, 'fourcore_nba'])->name('fourcore_nba_table');
	Route::get('/fourcore_wnba_table', [AllTimeController::class, 'fourcore_wnba'])->name('fourcore_wnba_table');
	Route::get('/fourcore_cbb_table', [AllTimeController::class, 'fourcore_cbb'])->name('fourcore_cbb_table');
	Route::post('/store_fourcore', [AllTimeController::class, 'store_fourcore'])->name('store_fourcore');
	Route::get('/editfourcore', [AllTimeController::class, 'editfourcore'])->name('editfourcore');
	Route::post('/updateSettings_fourcore', [AllTimeController::class, 'updateSettings_fourcore'])->name('updateSettings_fourcore');
	Route::delete('/deletefourcore', [AllTimeController::class, 'deletefourcore'])->name('deletefourcore');

	// sdxperts

	Route::get('/sdxperts_list', [AllTimeController::class, 'sdxperts_list'])->name('sdxperts_list');
	Route::post('/store_sdxperts', [AllTimeController::class, 'store_sdxperts'])->name('store_sdxperts');
	Route::get('/editsdxperts', [AllTimeController::class, 'editsdxperts'])->name('editsdxperts');
	Route::delete('/deletesdxperts', [AllTimeController::class, 'deletesdxperts'])->name('deletesdxperts');
	Route::post('/updateSettings_sdxperts', [AllTimeController::class, 'updateSettings_sdxperts'])->name('updateSettings_sdxperts');


});
	//cbf touchdown manage.
Route::get('/cbfgames/add', [CbftouchdownManageController::class, 'create'])->name('cbf.create')->middleware('auth');
Route::post('/cbfStore', [CbftouchdownManageController::class, 'store'])->name('cbfgames.store')->middleware('auth');
Route::get('/cbfgames', [CbftouchdownManageController::class, 'index'])->name('cbfgames.index')->middleware('auth');
Route::get('/cbfcurrentgames', [CbftouchdownManageController::class, 'index2'])->name('cbfcurrentgames.index2')->middleware('auth');
Route::post('/update-rvng', [CbftouchdownManageController::class, 'updateRvng'])->name('update.rvng'); //added by IAN
Route::get('/cbfgames/datatable', [CbftouchdownManageController::class, 'datatable'])->name('cbfgames.datatable')->middleware('auth');
Route::get('/cbfgames/{id}/edit', [CbftouchdownManageController::class, 'edit'])->name('cbfgames.edit')->middleware('auth');
Route::post('/cbfupcoming-event/{event_id}/update-pair', [CbftouchdownManageController::class, 'update'])->name('cbfgames.update')->middleware('auth');
Route::delete('/cbfgames/{event_id}/delete', [CbftouchdownManageController::class, 'destroy'])->name('cbfgames.destroy')->middleware('auth');

Route::get('/cfb-ats-results', [CbftouchdownManageController::class, 'atsResultsIndex'])->name('cfbAtsResults')->middleware('auth');
Route::get('/cfb-ats-results-conference', [CbftouchdownManageController::class, 'atsConfResultsIndex'])->name('cfbAtsResults.confIndex')->middleware('auth');
Route::get('/cfb-ats-results-playoff', [CbftouchdownManageController::class, 'atsPlayoffResultsIndex'])->name('cfbAtsResults.playoffIndex')->middleware('auth');
Route::post('/cfb-ats-results/update', [CbftouchdownManageController::class, 'atsResultsUpdate'])->name('cfbAtsResults.update')->middleware('auth');
// Same all-foes screen decided straight up and on the total, mirroring the
// three conference routes below.
Route::get('/cfb-su-results', [CbftouchdownManageController::class, 'suResultsIndex'])->name('cfbSuResults')->middleware('auth');
Route::post('/cfb-su-results/update', [CbftouchdownManageController::class, 'suResultsUpdate'])->name('cfbSuResults.update')->middleware('auth');
Route::get('/cfb-ou-results', [CbftouchdownManageController::class, 'ouResultsIndex'])->name('cfbOuResults')->middleware('auth');
Route::post('/cfb-ou-results/update', [CbftouchdownManageController::class, 'ouResultsUpdate'])->name('cfbOuResults.update')->middleware('auth');
Route::post('/cfb-ats-results/reset-to-auto', [CbftouchdownManageController::class, 'atsResultsResetToAuto'])->name('cfbAtsResults.resetToAuto')->middleware('auth');
Route::post('/cfb-ats-results/conf-update', [CbftouchdownManageController::class, 'atsConfResultsUpdate'])->name('cfbAtsResults.confUpdate')->middleware('auth');
Route::get('/cfb-su-results-conference', [CbftouchdownManageController::class, 'suConfResultsIndex'])->name('cfbSuResults.confIndex')->middleware('auth');
Route::post('/cfb-su-results/conf-update', [CbftouchdownManageController::class, 'suConfResultsUpdate'])->name('cfbSuResults.confUpdate')->middleware('auth');
Route::get('/cfb-ou-results-conference', [CbftouchdownManageController::class, 'ouConfResultsIndex'])->name('cfbOuResults.confIndex')->middleware('auth');
Route::post('/cfb-ou-results/conf-update', [CbftouchdownManageController::class, 'ouConfResultsUpdate'])->name('cfbOuResults.confUpdate')->middleware('auth');
Route::post('/cfb-ats-results/playoff-update', [CbftouchdownManageController::class, 'atsPlayoffResultsUpdate'])->name('cfbAtsResults.playoffUpdate')->middleware('auth');
// The playoff-teams screen decided straight up and on the total.
Route::get('/cfb-su-results-playoff', [CbftouchdownManageController::class, 'suPlayoffResultsIndex'])->name('cfbSuResults.playoffIndex')->middleware('auth');
Route::post('/cfb-su-results/playoff-update', [CbftouchdownManageController::class, 'suPlayoffResultsUpdate'])->name('cfbSuResults.playoffUpdate')->middleware('auth');
Route::get('/cfb-ou-results-playoff', [CbftouchdownManageController::class, 'ouPlayoffResultsIndex'])->name('cfbOuResults.playoffIndex')->middleware('auth');
Route::post('/cfb-ou-results/playoff-update', [CbftouchdownManageController::class, 'ouPlayoffResultsUpdate'])->name('cfbOuResults.playoffUpdate')->middleware('auth');
Route::get('/cfb-header-stats', [CbftouchdownManageController::class, 'headerStatsIndex'])->name('cfbHeaderStats')->middleware('auth');
Route::post('/cfb-header-stats/update', [CbftouchdownManageController::class, 'headerStatsUpdate'])->name('cfbHeaderStats.update')->middleware('auth');
Route::get('/cfb-q3-header', [CbftouchdownManageController::class, 'q3HeaderIndex'])->name('cfbQ3Header')->middleware('auth');
Route::post('/cfb-q3-header/update', [CbftouchdownManageController::class, 'q3HeaderUpdate'])->name('cfbQ3Header.update')->middleware('auth');
Route::get('/cfb-tendencies', [CbftouchdownManageController::class, 'tendenciesIndex'])->name('cfbTendencies')->middleware('auth');
Route::post('/cfb-tendencies/update', [CbftouchdownManageController::class, 'tendenciesUpdate'])->name('cfbTendencies.update')->middleware('auth');
Route::get('/nfl-ats-results', [NfltouchdownManageController::class, 'nflAtsResultsIndex'])->name('nflAtsResults')->middleware('auth');
Route::post('/nfl-ats-results/update', [NfltouchdownManageController::class, 'nflAtsResultsUpdate'])->name('nflAtsResults.update')->middleware('auth');
Route::post('/nfl-ats-results/reset-to-auto', [NfltouchdownManageController::class, 'nflAtsResultsResetToAuto'])->name('nflAtsResults.resetToAuto')->middleware('auth');
Route::get('/nfl-su-results', [NfltouchdownManageController::class, 'nflSuResultsIndex'])->name('nflSuResults')->middleware('auth');
Route::post('/nfl-su-results/update', [NfltouchdownManageController::class, 'nflSuResultsUpdate'])->name('nflSuResults.update')->middleware('auth');
Route::get('/nfl-ou-results', [NfltouchdownManageController::class, 'nflOuResultsIndex'])->name('nflOuResults')->middleware('auth');
Route::post('/nfl-ou-results/update', [NfltouchdownManageController::class, 'nflOuResultsUpdate'])->name('nflOuResults.update')->middleware('auth');
Route::get('/nfl-ats-results-division', [NfltouchdownManageController::class, 'nflAtsDivResultsIndex'])->name('nflAtsResults.divIndex')->middleware('auth');
Route::get('/nfl-su-results-division', [NfltouchdownManageController::class, 'nflSuDivResultsIndex'])->name('nflSuResults.divIndex')->middleware('auth');
Route::post('/nfl-su-results/div-update', [NfltouchdownManageController::class, 'nflSuDivResultsUpdate'])->name('nflSuResults.divUpdate')->middleware('auth');
Route::get('/nfl-ou-results-division', [NfltouchdownManageController::class, 'nflOuDivResultsIndex'])->name('nflOuResults.divIndex')->middleware('auth');
Route::post('/nfl-ou-results/div-update', [NfltouchdownManageController::class, 'nflOuDivResultsUpdate'])->name('nflOuResults.divUpdate')->middleware('auth');
Route::post('/nfl-ats-results/div-update', [NfltouchdownManageController::class, 'nflAtsDivResultsUpdate'])->name('nflAtsResults.divUpdate')->middleware('auth');
Route::get('/nfl-header-stats', [NfltouchdownManageController::class, 'nflHeaderStatsIndex'])->name('nflHeaderStats')->middleware('auth');
Route::post('/nfl-header-stats/update', [NfltouchdownManageController::class, 'nflHeaderStatsUpdate'])->name('nflHeaderStats.update')->middleware('auth');
// Box 2 — Quarterly Stats
Route::get('/nfl-quarterly-stats', [NfltouchdownManageController::class, 'nflQuarterlyStatsIndex'])->name('nflQuarterlyStats')->middleware('auth');
Route::post('/nfl-quarterly-stats/update', [NfltouchdownManageController::class, 'nflQuarterlyStatsUpdate'])->name('nflQuarterlyStats.update')->middleware('auth');
// Box 4 — Tendencies
Route::get('/nfl-tendencies', [NfltouchdownManageController::class, 'nflTendenciesIndex'])->name('nflTendencies')->middleware('auth');
Route::post('/nfl-tendencies/update', [NfltouchdownManageController::class, 'nflTendenciesUpdate'])->name('nflTendencies.update')->middleware('auth');

Route::get('/cbbgames', [CbbmadnessManageController::class, 'index'])->name('cbbgames.index')->middleware('auth');
Route::get('/cbbgames/datatable', [CbbmadnessManageController::class, 'datatable'])->name('cbbgames.datatable')->middleware('auth');
Route::get('/cbbgames/add', [CbbmadnessManageController::class, 'create'])->name('cbb.create')->middleware('auth');
Route::post('/cbbStore', [CbbmadnessManageController::class, 'store'])->name('cbbgames.store')->middleware('auth');
Route::get('/cbbcurrentgames', [CbbmadnessManageController::class, 'index2'])->name('cbbcurrentgames.index2')->middleware('auth');
Route::get('/cbbgames/{id}/edit', [CbbmadnessManageController::class, 'edit'])->name('cbbgames.edit')->middleware('auth');
Route::post('/cbbupcoming-event/{event_id}/update-pair', [CbbmadnessManageController::class, 'update'])->name('cbbgames.update')->middleware('auth');
Route::delete('/cbbgames/{event_id}/delete', [CbbmadnessManageController::class, 'destroy'])->name('cbbgames.destroy')->middleware('auth');
// Route::post('/games/{id}/update', [CbftouchdownManageController::class, 'update'])->name('games.update');


Route::get('/fetchCbfTouchdownGames', [CbftouchdownManageController::class, 'cbfFetch'])->name('CbfFetch');

//nfl touchdown manage. ss

Route::get('/nflgames/add', [NfltouchdownManageController::class, 'create'])->name('nfl.create')->middleware('auth');
Route::post('/nflStore', [NfltouchdownManageController::class, 'store'])->name('nflgames.store')->middleware('auth');
Route::get('/nflgames', [NfltouchdownManageController::class, 'index'])->name('nflgames.index')->middleware('auth'); // list games
Route::get('/nflcurrentgames', [NfltouchdownManageController::class, 'index2'])->name('nflcurrentgames.index2')->middleware('auth');
// Route::post('/update-rvng', [NFLController::class, 'updateRvng'])->name('update.rvng');
Route::post('/update-rvng', [NfltouchdownManageController::class, 'updateRvng'])->name('update.rvng')->middleware('auth');
Route::post('/nflgames/update-rvng', [NfltouchdownManageController::class, 'updateRvng'])->name('nflgames.updateRvng')->middleware('auth'); // list games
Route::get('/nflgames/datatable', [NfltouchdownManageController::class, 'datatable'])->name('nflgames.datatable')->middleware('auth');
Route::get('/nflgames/{id}/edit', [NfltouchdownManageController::class, 'edit'])->name('nflgames.edit')->middleware('auth');
Route::post('/nflupcoming-event/{event_id}/update-pair', [NfltouchdownManageController::class, 'update'])->name('nflgames.update')->middleware('auth');
Route::delete('/nflgames/{event_id}/delete', [NfltouchdownManageController::class, 'destroy'])->name('nflgames.destroy')->middleware('auth');


Route::get('/fetchNflTouchdownGames', [NfltouchdownManageController::class, 'index2025_reg_dynamic'])->name('index2025_reg_dynamic');
//manual scores add and update
Route::get('/previous-scores', [PreviousScoreController::class, 'index']);
Route::get('/previous-scores/{id}/edit', [PreviousScoreController::class, 'edit']);
Route::post('/previous-scores/{id}', [PreviousScoreController::class, 'update']);

Route::get('/cfbplayoffs', 'cfbtouchdownController@index');
Route::get('/cfbplayoffs2023', 'cfbtouchdownController@index2023');
Route::get('/cfbplayoffs2024', 'cfbtouchdownController@index2024');
Route::get('/cfbplayoffs2025', 'cfbtouchdownController@index2025');
Route::get('/cfbplayoffs2026', 'cfbtouchdownController@index2026');
// Polled by the board to spot new data without rebuilding the whole page.
Route::get('/cfbplayoffs2026/version', 'cfbtouchdownController@cfb2026Version')->name('cfb2026.version');
// Marc's national Score Buzz board — current-season slate by conference (CFB)
// or by division (NFL). Same controller; sport comes from the route default.
Route::get('/score-buzz', [\App\Http\Controllers\ScoreBuzzBoardController::class, 'index'])->name('scorebuzz.board');
Route::get('/nfl-score-buzz', [\App\Http\Controllers\ScoreBuzzBoardController::class, 'index'])->defaults('sport', 'nfl')->name('scorebuzz.board.nfl');
Route::get('/nba-score-buzz', [\App\Http\Controllers\ScoreBuzzBoardController::class, 'index'])->defaults('sport', 'nba')->name('scorebuzz.board.nba');

// One-time: run the pending migration + schedule fill-in + revenge flag
// computation for NFL/CFB 2026 on a server with no CLI access.
// Requires ?token=... matching AUTOMATION_TOKEN in .env. Remove this route
// once you've confirmed the output looks right.
Route::get('/run-2026-schedule-automation', function () {
    $expected = env('AUTOMATION_TOKEN');
    if (!$expected || request('token') !== $expected) {
        abort(403);
    }

    $out = [];

    // Scoped to this one migration only — there are unrelated broken
    // migrations already sitting pending in this repo, and a blanket
    // `migrate --force` would try (and fail) to run those too.
    Artisan::call('migrate', [
        '--path' => 'database/migrations/2026_08_04_120000_add_is_provisional_to_upcoming_events.php',
        '--force' => true,
    ]);
    $out['migrate'] = Artisan::output();

    foreach ([1 => 'NFL', 2 => 'CFB'] as $league => $name) {
        Artisan::call('schedule:fill-from-prior-season', [
            '--league' => $league,
            '--season' => '2026',
            '--prior-season' => '2025',
        ]);
        $out["fill_{$name}"] = Artisan::output();
    }

    // Must run before compute:revenge-flags — repairs upcoming_events rows
    // where both teams in the same event were stored with the same su
    // (both W or both L), which otherwise produces symmetric-but-wrong
    // revenge flags (e.g. both teams showing N1 for the same rematch).
    foreach ([1 => 'NFL', 2 => 'CFB'] as $league => $name) {
        Artisan::call('fix:su-contradictions', [
            '--league' => $league,
        ]);
        $out["fix_su_{$name}"] = Artisan::output();
    }

    foreach ([1 => 'NFL', 2 => 'CFB'] as $league => $name) {
        Artisan::call('compute:revenge-flags', [
            '--league' => $league,
            '--season' => '2026',
        ]);
        $out["revenge_{$name}"] = Artisan::output();
    }

    $text = '';
    foreach ($out as $label => $output) {
        $text .= strtoupper($label) . ":\n" . $output . "\n";
    }

    return response($text, 200)->header('Content-Type', 'text/plain');
});

// Diagnostic: check DonBest API for MLB rots (remove after debugging)
Route::get('/debug-mlb-rots', function () {
    $rr = new \App\Libraries\RequestResponse();
    $token = $rr->get_access_token();
    if (!$token) return response('AUTH FAILED', 500);

    $url = $token->host . config('odds_api.current_lines_all_books') . '/mlb';
    $response = $rr->get_request($url, [
        'headers' => ['Accept' => 'application/json', 'Authorization' => $token->token_type . ' ' . $token->access_token]
    ]);
    if (!$response) return response('API REQUEST FAILED', 500);

    $data = json_decode($response->getBody());
    $rots = [];
    foreach ($data->data->sports ?? [] as $sport) {
        foreach ($sport->leagues ?? [] as $league) {
            foreach ($league->groups ?? [] as $group) {
                foreach ($group->events ?? [] as $event) {
                    foreach ($event->event_participant ?? [] as $part) {
                        foreach ($part as $t) {
                            $v = $t->event_value;
                            $rots[$v->rot] = [
                                'team' => $v->team_name,
                                'date' => $v->event_datetime_input,
                                'event_id' => $v->event_id ?? $event->event_id ?? null,
                                'pitcher' => $v->pitcher_full_name ?? 'UNDECIDED',
                                'side' => $v->side ?? '',
                            ];
                        }
                    }
                }
            }
        }
    }
    ksort($rots);

    // Compare with what's in DB
    $dbRots = \App\Models\Odds::where('league_id', 5)->pluck('team_name', 'rot')->toArray();

    $output = "=== DonBest API MLB Rots (" . count($rots) . " total) ===\n\n";
    foreach ($rots as $rot => $info) {
        $inDb = isset($dbRots[$rot]) ? "✅ DB: {$dbRots[$rot]}" : "❌ MISSING FROM DB";
        $output .= sprintf("%-4s %-25s %-22s %-20s %s\n", $rot, $info['team'], $info['date'], $info['pitcher'], $inDb);
    }

    $output .= "\n=== In DB but NOT in API ===\n";
    foreach ($dbRots as $rot => $team) {
        if (!isset($rots[$rot])) {
            $output .= "{$rot} {$team} (stale — in DB but API no longer has it)\n";
        }
    }

    return response($output, 200)->header('Content-Type', 'text/plain');
})->middleware('auth');

Route::get('/cfb-matchups', [MatchupController::class, 'cfbMatchupIndex'])->name('cfb.matchups');
Route::get('/cfb-matchup/{slugs}', [MatchupController::class, 'cfbMatchup'])->name('cfb.matchup');

Route::get('/fetch-data', [ProxyController::class, 'fetchData']);
Route::get('/fetch-matchuphelper', [ProxyController::class, 'fetchMatchHelper']);
Route::get('/getlogo/{id}', [ProxyController::class, 'get_logo']);
Route::get('/fetch-data-api', [ProxyController::class, 'fetchData_api']);
Route::get('/fetch-today-games', [ProxyController::class, 'fetchTodayGames']);
Route::get('/fetch-next-game', [ProxyController::class, 'fetchNextGame']);
Route::get('/fetch-next-nfl-game', [ProxyController::class, 'fetchNextNflGame']);

Route::get('/fetchData_yesterday', [ProxyController::class, 'fetchData_yesterday']);
Route::get('/fetchData_7', [ProxyController::class, 'fetchData_7']);
Route::get('/fetchData_30', [ProxyController::class, 'fetchData_30']);
Route::get('/fetchData_all', [ProxyController::class, 'fetchData_all']);

// Route::get('/nfltouchdown-2', 'nfltouchdownController@indexTwo');

// Add auth check route
Route::post('/check-auth', function () {
    return response()->json([
        'isLoggedIn' => auth()->check()
    ]);
});

// Add CSRF token refresh route
Route::get('/refresh-csrf', function () {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
});

Route::get('/get-box-statistics', [AllTimeController::class, 'getBoxStatistics']);

// Home Settings Routes
Route::get('/home-settings', [AdminController::class, 'homeSettings'])->name('home.settings')->middleware('auth');
Route::post('/home-settings/update', [AdminController::class, 'updateHomeSettings'])->name('home.settings.update')->middleware('auth');
Route::get('/bobos', [BoboController::class, 'index'])->name('bobos.index')->middleware('auth');
Route::get('/users', [\App\Http\Controllers\Users\UsersPageController::class, 'index'])
    ->name('users.index')
    ->middleware(['auth', 'admin']);
Route::prefix('api/v1/users')->middleware(['auth', 'admin'])->name('api.v1.users.')->group(function () {
    Route::get('/meta', [\App\Http\Controllers\Api\Users\UsersController::class, 'meta'])->name('meta');
    Route::post('/datatable', [\App\Http\Controllers\Api\Users\UsersController::class, 'datatable'])->name('datatable');
    Route::post('/bulk', [\App\Http\Controllers\Api\Users\UsersController::class, 'bulk'])->name('bulk');
    Route::get('/{id}', [\App\Http\Controllers\Api\Users\UsersController::class, 'show'])->name('show')->whereNumber('id');
    Route::post('/', [\App\Http\Controllers\Api\Users\UsersController::class, 'store'])->name('store');
    Route::put('/{id}', [\App\Http\Controllers\Api\Users\UsersController::class, 'update'])->name('update')->whereNumber('id');
    Route::put('/{id}/subscription', [\App\Http\Controllers\Api\Users\UsersController::class, 'updateSubscription'])->name('subscription.update')->whereNumber('id');
    Route::delete('/{id}', [\App\Http\Controllers\Api\Users\UsersController::class, 'destroy'])->name('destroy')->whereNumber('id');
});

Route::prefix('api/v1/member-promo-codes')->middleware(['auth', 'admin'])->name('api.v1.member-promo-codes.')->group(function () {
    Route::post('/datatable', [\App\Http\Controllers\Api\MemberPromo\MemberPromoController::class, 'datatable'])->name('datatable');
    Route::get('/{uuid}', [\App\Http\Controllers\Api\MemberPromo\MemberPromoController::class, 'show'])->name('show');
    Route::post('/', [\App\Http\Controllers\Api\MemberPromo\MemberPromoController::class, 'store'])->name('store');
    Route::put('/{uuid}', [\App\Http\Controllers\Api\MemberPromo\MemberPromoController::class, 'update'])->name('update');
    Route::delete('/{uuid}', [\App\Http\Controllers\Api\MemberPromo\MemberPromoController::class, 'destroy'])->name('destroy');
});
Route::get('/member-promo-codes', [\App\Http\Controllers\MemberPromo\MemberPromoPageController::class, 'index'])
    ->name('member-promo-codes.index')
    ->middleware(['auth', 'admin']);

// Picks sales ledger. Admin only — it lists every member's purchases and what
// they paid, and its one action re-sends a sale to the Experts app.
Route::get('/picks-sales', [\App\Http\Controllers\Picks\PicksSalesPageController::class, 'index'])
    ->name('picks-sales.index')
    ->middleware(['auth', 'admin']);
Route::post('/api/v1/picks-sales/{orderRef}/report', [\App\Http\Controllers\Api\Picks\PicksSalesController::class, 'report'])
    ->name('api.v1.picks-sales.report')
    ->middleware(['auth', 'admin', 'throttle:30,1']);

Route::get('/cbb-schedule-builder', [\App\Http\Controllers\CbbScheduleBuilder\CbbScheduleBuilderPageController::class, 'index'])
    ->name('cbb-schedule-builder.index')
    ->middleware(['auth', 'admin']);
Route::prefix('api/v1/cbb-schedule-builder')->middleware(['auth', 'admin'])->name('api.v1.cbb-schedule-builder.')->group(function () {
    Route::get('/meta', [\App\Http\Controllers\Api\CbbScheduleBuilder\CbbScheduleBuilderController::class, 'meta'])->name('meta');
    Route::post('/preview', [\App\Http\Controllers\Api\CbbScheduleBuilder\CbbScheduleBuilderController::class, 'preview'])->name('preview');
    Route::post('/export', [\App\Http\Controllers\Api\CbbScheduleBuilder\CbbScheduleBuilderController::class, 'export'])->name('export');
});
Route::get('/twominutes-4d', [\App\Http\Controllers\Twominutes4d\Twominutes4dPageController::class, 'index'])
    ->name('twominutes-4d.index')
    ->middleware('auth');
Route::prefix('api/v1/twominutes-4d')->middleware('auth')->name('api.v1.twominutes-4d.')->group(function () {
    Route::post('/datatable', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'datatable'])->name('datatable');
    Route::post('/import', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'import'])->name('import');
    Route::get('/meta', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'meta'])->name('meta');
    Route::get('/teams', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'teams'])->name('teams');
    Route::get('/top24', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'top24'])->name('top24');
    Route::get('/banana-splits', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'bananaSplits'])->name('banana-splits');
    Route::post('/grade', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'grade'])->name('grade');
    Route::post('/records', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'store'])->name('store');
    Route::put('/records/{uuid}', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'update'])->name('update');
    Route::delete('/records/{uuid}', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'destroy'])->name('destroy');
    Route::put('/{uuid}/role', [\App\Http\Controllers\Api\Twominutes4d\Twominutes4dController::class, 'updateRole'])->name('role.update');
});
Route::get('/romper-lobby-marquee-photos', [\App\Http\Controllers\RomperLobby\RomperMarqueeHeroSettingsController::class, 'index'])
    ->name('romper-lobby.marquee-heroes')
    ->middleware('auth');
Route::prefix('api/v1/bobos')->middleware('auth')->name('api.v1.bobos.')->group(function () {
    Route::post('/generate', [BoboController::class, 'generate'])->name('generate');
    Route::post('/download', [BoboController::class, 'download'])->name('download');
    // NFL board for inmate automation — same text as /bobos with NFL selected.
    Route::match(['get', 'post'], '/nfl', [\App\Http\Controllers\Api\Bobo\BoboNflController::class, 'index'])
        ->middleware('admin')
        ->name('nfl');
});


// CFB 4-Core Routes
Route::get('/cfb4/get-teams', [AdminController::class, 'getCfb4Teams'])->name('cfb4.getTeams')->middleware('auth');
Route::get('/cfb4', [AdminController::class, 'cfb4'])->name('cfb4')->middleware('auth');
Route::post('/cfb4/cfb4update', 'AdminController@cfb4update')->name('cfb4.cfb4update')->middleware('auth');
Route::post('/cfb4/reverse-play-on', 'AdminController@cfb4ReversePlayOn')->name('cfb4.reversePlayOn')->middleware('auth');
Route::post('/cfb4/cfb4clear', 'AdminController@cfb4clear')->name('cfb4.cfb4clear')->middleware('auth');
Route::get('/cfb4/{id}/edit-tendencies', [AdminController::class, 'editTendencies'])->name('cfb4.editTendencies')->middleware('auth');
Route::post('/cfb4/{id}/save-tendencies', [AdminController::class, 'saveTendencies'])->name('cfb4.saveTendencies')->middleware('auth');
Route::post('/cfb4/setyesterday_cfb4', 'AdminController@setyesterday_cfb4')->name('cfb4.setyesterday_cfb4')->middleware('auth');
Route::get('/fetchSettings_cfb4', [AdminController::class, 'fetchSettings_cfb4'])->name('fetchSettings_cfb4')->middleware('auth');
Route::get('/editSettings_cfb4', [AdminController::class, 'editSettings_cfb4'])->name('editSettings_cfb4')->middleware('auth');
Route::post('/updateSettings_cfb4', [AdminController::class, 'updateSettings_cfb4'])->name('updateSettings_cfb4')->middleware('auth');
Route::get('/cfb4/{id}/get-boxes', [AdminController::class, 'getBoxes'])->name('cfb4.getBoxes')->middleware('auth');
Route::post('/cfb4/{id}/save-boxes', [AdminController::class, 'saveBoxes'])->name('cfb4.saveBoxes')->middleware('auth');


// Injuries Routes
Route::get('/injuries', [App\Http\Controllers\InjuriesController::class, 'index'])->name('injuries.index')->middleware('auth');
Route::post('/injuries', [App\Http\Controllers\InjuriesController::class, 'store'])->name('injuries.store')->middleware('auth');
Route::get('/injuries/{id}', [App\Http\Controllers\InjuriesController::class, 'show'])->name('injuries.show')->middleware('auth');
Route::put('/injuries/{id}', [App\Http\Controllers\InjuriesController::class, 'update'])->name('injuries.update')->middleware('auth');
Route::delete('/injuries/{id}', [App\Http\Controllers\InjuriesController::class, 'destroy'])->name('injuries.destroy')->middleware('auth');


// Margins Routes
Route::get('/margins', [App\Http\Controllers\MarginsController::class, 'index'])->name('margins.index')->middleware('auth');
Route::post('/margins', [App\Http\Controllers\MarginsController::class, 'store'])->name('margins.store')->middleware('auth');
Route::get('/margins/{id}', [App\Http\Controllers\MarginsController::class, 'show'])->name('margins.show')->middleware('auth');
Route::put('/margins/{id}', [App\Http\Controllers\MarginsController::class, 'update'])->name('margins.update')->middleware('auth');
Route::delete('/margins/{id}', [App\Http\Controllers\MarginsController::class, 'destroy'])->name('margins.destroy')->middleware('auth');
Route::post('/margins/{id}/active', [App\Http\Controllers\MarginsController::class, 'setActive'])->name('margins.setActive')->middleware('auth');

// Email List CRUD (admin)
Route::get('/email-list', [EmailListController::class, 'index'])->name('email-list.index')->middleware('auth');
Route::get('/email-list/create', [EmailListController::class, 'create'])->name('email-list.create')->middleware('auth');
Route::post('/email-list', [EmailListController::class, 'store'])->name('email-list.store')->middleware('auth');
Route::get('/email-list/{emailList}/edit', [EmailListController::class, 'edit'])->name('email-list.edit')->middleware('auth');
Route::put('/email-list/{emailList}', [EmailListController::class, 'update'])->name('email-list.update')->middleware('auth');
Route::delete('/email-list/{id}', [EmailListController::class, 'destroy'])->name('email-list.destroy')->middleware('auth');
Route::post('/api/v1/email-list/bulk', [\App\Http\Controllers\Api\EmailList\EmailListController::class, 'bulk'])
    ->name('api.v1.email-list.bulk')
    ->middleware(['auth', 'admin']);
Route::get('/api/v1/email-list/purge-preview', [\App\Http\Controllers\Api\EmailListPurge\EmailListPurgeController::class, 'preview'])
    ->name('api.v1.email-list.purge-preview')
    ->middleware(['auth', 'admin']);
Route::post('/api/v1/email-list/purge', [\App\Http\Controllers\Api\EmailListPurge\EmailListPurgeController::class, 'purge'])
    ->name('api.v1.email-list.purge')
    ->middleware(['auth', 'admin']);

// Teams CRUD (admin) — add/edit teams and upload logos
Route::get('/teams', [TeamsController::class, 'index'])->name('teams.index')->middleware('auth');
Route::get('/teams/create', [TeamsController::class, 'create'])->name('teams.create')->middleware('auth');
Route::post('/teams', [TeamsController::class, 'store'])->name('teams.store')->middleware('auth');
Route::get('/teams/{id}/edit', [TeamsController::class, 'edit'])->name('teams.edit')->middleware('auth');
Route::put('/teams/{id}', [TeamsController::class, 'update'])->name('teams.update')->middleware('auth');
Route::delete('/teams/{id}', [TeamsController::class, 'destroy'])->name('teams.destroy')->middleware('auth');

// Email Sender (admin)
Route::get('/email-sender', [EmailSenderController::class, 'index'])->name('email-sender.index')->middleware('auth');
Route::post('/email-sender/send', [EmailSenderController::class, 'send'])->name('email-sender.send')->middleware('auth');

// Custom email template live preview (admin)
Route::get('/email-custom', function () {
    $contacts = \App\Models\EmailList::select('id', 'email', 'name')
        ->orderBy('id', 'asc')
        ->get();
    $resultsCenter = app(\App\Services\Email\ResultsCenterDataService::class)->get();
    $romperBuzz = app(\App\Services\RomperLobby\RomperBuzzContentService::class)->get();
    $romperMarquee = app(\App\Services\RomperLobby\RomperMarqueeContentService::class)->get();

    return view('auth.admin.email-sender.custom', compact('contacts', 'resultsCenter', 'romperBuzz', 'romperMarquee'));
})->name('email-custom')->middleware('auth');

Route::prefix('api/v1/romper-lobby')->middleware(['auth', 'admin'])->name('api.v1.romper-lobby.')->group(function () {
    Route::get('buzz', [\App\Http\Controllers\Api\RomperLobby\RomperBuzzController::class, 'show'])->name('buzz.show');
    Route::put('buzz', [\App\Http\Controllers\Api\RomperLobby\RomperBuzzController::class, 'update'])->name('buzz.update');
    Route::post('buzz', [\App\Http\Controllers\Api\RomperLobby\RomperBuzzController::class, 'update'])->name('buzz.store');
    Route::get('marquee', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeController::class, 'show'])->name('marquee.show');
    Route::put('marquee', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeController::class, 'update'])->name('marquee.update');
    Route::post('marquee', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeController::class, 'update'])->name('marquee.store');
    Route::get('marquee/hero-candidates', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeHeroController::class, 'candidates'])->name('marquee.hero-candidates');
    Route::get('marquee/heroes', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeHeroController::class, 'show'])->name('marquee.heroes.show');
    Route::put('marquee/heroes', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeHeroController::class, 'update'])->name('marquee.heroes.update');
    Route::post('marquee/heroes', [\App\Http\Controllers\Api\RomperLobby\RomperMarqueeHeroController::class, 'update'])->name('marquee.heroes.store');

    Route::get('marquee-indications', [\App\Http\Controllers\Api\RomperLobby\MarqueeIndicationsController::class, 'index'])->name('marquee-indications.index');
    Route::post('marquee-indications', [\App\Http\Controllers\Api\RomperLobby\MarqueeIndicationsController::class, 'store'])->name('marquee-indications.store');
    Route::put('marquee-indications/{uuid}', [\App\Http\Controllers\Api\RomperLobby\MarqueeIndicationsController::class, 'update'])->name('marquee-indications.update');
    Route::delete('marquee-indications/{uuid}', [\App\Http\Controllers\Api\RomperLobby\MarqueeIndicationsController::class, 'destroy'])->name('marquee-indications.destroy');
});

Route::prefix('api/v1/insidescore')->middleware('auth')->name('api.v1.insidescore.')->group(function () {
    // Member checkout (also allowlisted in RedirectMemberFromAdmin).
    Route::get('checkout/options', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutController::class, 'options'])
        ->name('checkout.options');
    Route::get('checkout/quote', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutController::class, 'quote'])
        ->name('checkout.quote');
    Route::post('checkout/orders', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('checkout.orders.store');
    Route::post('checkout/orders/{uuid}/capture', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutController::class, 'capture'])
        ->middleware('throttle:10,1')
        ->name('checkout.orders.capture');

    // Staff/admin only — list/link orders, Corrlinks, inmate exchange.
    Route::middleware('admin')->group(function () {
        Route::get('corrlinks-accounts', [\App\Http\Controllers\Api\Insidescore\CorrlinksAccountsController::class, 'index'])
            ->name('corrlinks-accounts.index');
        // Inmate Exchange All — same slate as /insidescore/inmate-exchange All; for generation history (date + file).
        Route::match(['get', 'post'], 'inmate-exchange/all', [\App\Http\Controllers\Api\Insidescore\InmateExchangeAllController::class, 'store'])
            ->name('inmate-exchange.all');
        Route::get('inmate-exchange/all/history', [\App\Http\Controllers\Api\Insidescore\InmateExchangeAllController::class, 'history'])
            ->name('inmate-exchange.all.history');
        // NFL + CFB Weekly Updates (no Bowl) — same as Inmate Exchange Weekly buttons; for inmate automation.
        Route::match(['get', 'post'], 'inmate-exchange/weekly', [\App\Http\Controllers\Api\Insidescore\InmateExchangeWeeklyController::class, 'index'])
            ->name('inmate-exchange.weekly');

        Route::get('checkout-orders', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutOrdersAdminController::class, 'index'])
            ->name('checkout-orders.index');
        Route::post('checkout-orders/{uuid}/link', [\App\Http\Controllers\Api\Insidescore\Checkout\CheckoutOrdersAdminController::class, 'link'])
            ->middleware('throttle:10,1')
            ->name('checkout-orders.link');
    });
});

Route::post('/api/v1/insidescore/paypal/webhook', [\App\Http\Controllers\Api\Insidescore\Checkout\PayPalWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('api.v1.insidescore.paypal.webhook');

// Insidescore (admin)
Route::get('/insidescore/corrlinks-accounts', [CorrlinksAccountsController::class, 'index'])->name('corrlinks-accounts.index')->middleware('auth');
Route::get('/insidescore/corrlinks-accounts/create', [CorrlinksAccountsController::class, 'create'])->name('corrlinks-accounts.create')->middleware('auth');
Route::post('/insidescore/corrlinks-accounts', [CorrlinksAccountsController::class, 'store'])->name('corrlinks-accounts.store')->middleware('auth');
Route::get('/insidescore/corrlinks-accounts/{corrlinksAccount}/edit', [CorrlinksAccountsController::class, 'edit'])->name('corrlinks-accounts.edit')->middleware('auth');
Route::put('/insidescore/corrlinks-accounts/{corrlinksAccount}', [CorrlinksAccountsController::class, 'update'])->name('corrlinks-accounts.update')->middleware('auth');
Route::delete('/insidescore/corrlinks-accounts/{corrlinksAccount}', [CorrlinksAccountsController::class, 'destroy'])->name('corrlinks-accounts.destroy')->middleware('auth');

Route::get('/insidescore/inmate-facilities', [InmateFacilitiesController::class, 'index'])->name('inmate-facilities.index')->middleware('auth');
Route::get('/insidescore/inmate-facilities/create', [InmateFacilitiesController::class, 'create'])->name('inmate-facilities.create')->middleware('auth');
Route::post('/insidescore/inmate-facilities', [InmateFacilitiesController::class, 'store'])->name('inmate-facilities.store')->middleware('auth');
Route::get('/insidescore/inmate-facilities/{inmateFacility}/edit', [InmateFacilitiesController::class, 'edit'])->name('inmate-facilities.edit')->middleware('auth');
Route::put('/insidescore/inmate-facilities/{inmateFacility}', [InmateFacilitiesController::class, 'update'])->name('inmate-facilities.update')->middleware('auth');
Route::delete('/insidescore/inmate-facilities/{inmateFacility}', [InmateFacilitiesController::class, 'destroy'])->name('inmate-facilities.destroy')->middleware('auth');

Route::get('/insidescore/inmate-accounts', [InmateAccountsController::class, 'index'])->name('inmate-accounts.index')->middleware('auth');
Route::get('/insidescore/inmate-accounts/create', [InmateAccountsController::class, 'create'])->name('inmate-accounts.create')->middleware('auth');
Route::post('/insidescore/inmate-accounts', [InmateAccountsController::class, 'store'])->name('inmate-accounts.store')->middleware('auth');
Route::get('/insidescore/inmate-accounts/export', [InmateAccountsController::class, 'export'])->name('inmate-accounts.export')->middleware('auth');
Route::post('/insidescore/inmate-accounts/renew-bulk', [InmateAccountsController::class, 'renewBulk'])->name('inmate-accounts.renew-bulk')->middleware('auth');
Route::post('/insidescore/inmate-accounts/{inmateAccount}/renew', [InmateAccountsController::class, 'renew'])->name('inmate-accounts.renew')->middleware('auth');
Route::get('/insidescore/inmate-accounts/{inmateAccount}/payment-history', [InmateAccountsController::class, 'paymentHistory'])->name('inmate-accounts.payment-history')->middleware('auth');
Route::get('/insidescore/inmate-accounts/{inmateAccount}/edit', [InmateAccountsController::class, 'edit'])->name('inmate-accounts.edit')->middleware('auth');
Route::put('/insidescore/inmate-accounts/{inmateAccount}', [InmateAccountsController::class, 'update'])->name('inmate-accounts.update')->middleware('auth');
Route::delete('/insidescore/inmate-accounts/{inmateAccount}', [InmateAccountsController::class, 'destroy'])->name('inmate-accounts.destroy')->middleware('auth');

Route::get('/insidescore/inmate-exchange', [InmateExchangeController::class, 'index'])->name('inmate-exchange.index')->middleware('auth');
Route::post('/insidescore/inmate-exchange/preview', [InmateExchangeController::class, 'preview'])->name('inmate-exchange.preview')->middleware('auth');
Route::post('/insidescore/inmate-exchange/generate', [InmateExchangeController::class, 'generate'])->name('inmate-exchange.generate')->middleware('auth');

// Live Chat (public frontend + API; embeddable in iframes on other sites)
Route::middleware('embed')->group(function () {
    Route::get('/live-chat', [LiveChatController::class, 'show'])->name('live-chat.show');
    Route::post('/live-chat', [LiveChatController::class, 'store'])->name('live-chat.store');
    Route::get('/live-chat/messages', [LiveChatController::class, 'messages'])->name('live-chat.messages');
});

// Live Chat admin
Route::get('/live-chat/admin', [LiveChatAdminController::class, 'index'])->name('live-chat.admin.index')->middleware('auth');
Route::get('/live-chat/admin/moderation-queue', [LiveChatAdminController::class, 'moderationQueue'])->name('live-chat.admin.moderation-queue')->middleware('auth');
Route::post('/live-chat/admin/config', [LiveChatAdminController::class, 'updateConfig'])->name('live-chat.admin.config')->middleware('auth');
Route::delete('/live-chat/admin/messages/{message}', [LiveChatAdminController::class, 'deleteMessage'])->name('live-chat.admin.delete')->middleware('auth');
Route::post('/live-chat/admin/messages/{message}/pin', [LiveChatAdminController::class, 'togglePin'])->name('live-chat.admin.pin')->middleware('auth');
Route::post('/live-chat/admin/messages/{message}/approve', [LiveChatAdminController::class, 'toggleApproved'])->name('live-chat.admin.toggle-approved')->middleware('auth');
Route::post('/live-chat/admin/clear', [LiveChatAdminController::class, 'clearChat'])->name('live-chat.admin.clear')->middleware('auth');
Route::post('/live-chat/admin/messages/bulk-delete', [LiveChatAdminController::class, 'bulkDeleteMessages'])->name('live-chat.admin.bulk-delete')->middleware('auth');

// Mailbox (admin)
Route::get('/mailbox', [MailboxController::class, 'index'])->name('mailbox.index')->middleware('auth');
Route::get('/mailbox/new', [MailboxController::class, 'create'])->name('mailbox.create')->middleware('auth');
Route::post('/mailbox', [MailboxController::class, 'store'])->name('mailbox.store')->middleware('auth');
Route::get('/mailbox/drafts', [MailboxController::class, 'drafts'])->name('mailbox.drafts')->middleware('auth');
Route::get('/mailbox/sent', [MailboxController::class, 'sent'])->name('mailbox.sent')->middleware('auth');

// Preview Black Book email template (for viewing in browser)
Route::get('/email-template/blackbook-preview', function () {
    $emailBody = '<p>This is a sample Black Book Club email body. Replace this content by sending from the Email Sender page.</p>';
    $latestPosts = \App\Models\BlogPost::orderBy('created_at', 'desc')->take(2)->get();

    $normalizeMiddle = function ($html) {
        if (!is_string($html) || $html === '') {
            return $html;
        }
        return preg_replace('/&nbsp;?/i', '&#160;', $html);
    };

    $nba4core = null;
    $cfb4core = null;
    $nfl4core = null;

    $nbaRow = \Illuminate\Support\Facades\DB::table('nba4s')
        ->where('team_id', 0)
        ->where('game', 'today')
        ->orderByDesc('id')
        ->first();
    if ($nbaRow) {
        $nba4core = [
            'date'   => $nbaRow->home ?? '',
            'middle' => $normalizeMiddle($nbaRow->line ?? ''),
            'wins'   => $nbaRow->away ?? '0',
            'loss'   => $nbaRow->day ?? '0',
        ];
    }

    $cfbRow = \Illuminate\Support\Facades\DB::table('cfb4s')
        ->where('team_id', 0)
        ->where('game', 'today')
        ->orderByDesc('id')
        ->first();
    if ($cfbRow) {
        $cfb4core = [
            'date'   => $cfbRow->home ?? '',
            'middle' => $normalizeMiddle($cfbRow->line ?? ''),
            'wins'   => $cfbRow->away ?? '0',
            'loss'   => $cfbRow->day ?? '0',
        ];
    }

    $nflRow = \Illuminate\Support\Facades\DB::table('nfl4s')
        ->where('team_id', 0)
        ->where('game', 'today')
        ->orderByDesc('id')
        ->first();
    if ($nflRow) {
        $nfl4core = [
            'date'   => $nflRow->home ?? '',
            'middle' => $normalizeMiddle($nflRow->line ?? ''),
            'wins'   => $nflRow->away ?? '0',
            'loss'   => $nflRow->day ?? '0',
        ];
    }

    return view('emails.bulk-email-blackbook', compact('emailBody', 'latestPosts', 'nba4core', 'cfb4core', 'nfl4core'));
})->middleware('auth')->name('email-template.blackbook-preview');
