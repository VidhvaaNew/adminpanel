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
    protected $namespace = 'App\Http\Controllers';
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

            Route::prefix('aspirant')
                ->namespace($this->namespace)
                ->group(base_path('routes/aspirant.php'));

            Route::prefix('school')
                ->namespace($this->namespace)
                ->group(base_path('routes/school.php'));

            Route::prefix('crm')
                ->namespace($this->namespace)
                ->group(base_path('routes/crm.php'));

            Route::prefix('cron')
                ->namespace($this->namespace)
                ->group(base_path('routes/cron.php'));

            Route::prefix('qbank')
                ->namespace($this->namespace)
                ->group(base_path('routes/qbank.php'));

            Route::prefix('tcall')
                ->namespace($this->namespace)
                ->group(base_path('routes/tcall.php'));

            Route::prefix('school-v2')
                ->namespace($this->namespace)
                ->group(base_path('routes/schoolv2.php'));

            Route::prefix('bible')
                ->namespace($this->namespace)
                ->group(base_path('routes/bible.php'));

            Route::prefix('school-result')
                ->namespace($this->namespace)
                ->group(base_path('routes/schoolResult.php'));

            Route::prefix('direct')
                ->namespace($this->namespace)
                ->group(base_path('routes/direct.php'));

            Route::prefix('ipl')
                ->namespace($this->namespace)
                ->group(base_path('routes/ipl.php'));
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
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
