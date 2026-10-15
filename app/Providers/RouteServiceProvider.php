<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            $userOrIp = optional($request->user())->id ?: $request->ip();

            // MLB 2026 board: long-poll hits /mlb/poll in a tight loop while viewing today;
            // keep a separate generous bucket so snapshot + poll do not exhaust the default API limit.
            if ($request->is('api/mlb/*')) {
                return Limit::perMinute(600)->by('mlb-board:'.$userOrIp);
            }

            // Weather: a board draws a card per team and each asks for its own
            // forecast, so one view of /cfbplayoffs2026 is ~130 requests and
            // the 60/minute default cut it off a third of the way down. That
            // is the "Weather unavailable" on the cards — a 429 from us, not
            // anything upstream. Responses are cached and cost ~50ms, so they
            // can have the same generous bucket the MLB board gets.
            if ($request->is('api/weather/*')) {
                return Limit::perMinute(600)->by('weather:'.$userOrIp);
            }

            return Limit::perMinute(60)->by($userOrIp);
        });
    }
}
