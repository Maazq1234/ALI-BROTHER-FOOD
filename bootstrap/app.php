<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/web_public.php'));
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
        $middleware->appendToGroup('web', \App\Http\Middleware\SetLocale::class);
        $middleware->validateCsrfTokens(except: ['webhooks/*']);
        // Only the local tunnel program (cloudflared) calls us from this machine; trust its forwarded https headers so CSS/JS load over https.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->appendToGroup('web', \App\Http\Middleware\PublicTunnelGuard::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
