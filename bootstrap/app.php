<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SetCurrentCurrency;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->prefix('landlord')
                ->name('landlord.')
                ->group(base_path('routes/landlord.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: env('TRUSTED_PROXIES'));
        $middleware->append(SetCurrentCurrency::class);
        $middleware->web(append: [
            \App\Http\Middleware\SetLandlordLocale::class,
        ]);
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('landlord') || $request->is('landlord/*')) {
                return route('landlord.login');
            }

            return route('landlord.login');
        });

        $middleware->redirectUsersTo(function ($request) {
            if ($request->is('landlord') || $request->is('landlord/*')) {
                return route('landlord.dashboard');
            }

            return route('landlord.dashboard');
        });

        $middleware->validateCsrfTokens(except: [
            'payment/webhook',
            'landlord/payment/webhook',
        ]);

        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule): void {
        $schedule->job(\App\Jobs\SyncMoviesJob::class)->everySixHours();
        $schedule->job(\App\Jobs\ReleaseReservedSeatsJob::class)->everyMinute();
    })
    ->create();
