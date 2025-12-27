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
     * Default redirect setelah auth (tidak kita pakai untuk member)
     */
    public const HOME = '/home';

    /**
     * Register routes.
     */
    public function boot(): void
    {
        // =========================
        // RATE LIMITER API
        // =========================
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->user()?->id ?: $request->ip());
        });

        // =========================
        // ROUTE REGISTRATION
        // =========================
        $this->routes(function () {

            // =====================
            // API ROUTES
            // =====================
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // =====================
            // WEB ROUTES (FRONTPAGE)
            // =====================
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // =====================
            // MEMBER ROUTES (KHUSUS)
            // =====================
            Route::middleware('web')
                ->prefix('member')
                ->name('member.')
                ->group(base_path('routes/member.php'));
        });
    }
}
