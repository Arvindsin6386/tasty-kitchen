<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Tells Laravel to trust Render's proxy headers (X-Forwarded-*),
        // so it correctly detects HTTPS, client IP, and host — fixing
        // session/CSRF issues (419 errors) when running behind a proxy.
        $middleware->trustProxies(at: '*');

        // Registers our custom "admin" middleware alias so it
        // can be used in routes as: Route::middleware('admin')
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();