<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // General API limit
        RateLimiter::for('api', function (Request $request) {

            return Limit::perMinute(60)
                ->by(
                    $request->user()?->id
                    ?? $request->ip()
                )->response(function ($request, $headers) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Too many attempts. Please try again after some time.',
                        'data' => null
                    ], 429, $headers);

                });
        });

        // Login API Rate Limiter
        RateLimiter::for('login', function ($request) {

            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function ($request, $headers) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Too many login attempts. Please try again after some time.',
                        'data' => null
                    ], 429, $headers);

                });

        });

        // File upload API limit
        RateLimiter::for('uploads', function (Request $request) {

            return Limit::perMinute(10)
                ->by($request->user()?->id ?? $request->ip())
                ->response(function ($request, $headers) {

                    return response()->json([
                        'success' => false,
                        'message' => 'Too many attempts. Please try again after some time.',
                        'data' => null
                    ], 429, $headers);

                });

        });
    }
}
