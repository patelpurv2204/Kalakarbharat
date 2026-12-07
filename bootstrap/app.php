<?php

use App\Http\Middleware\EnsureAdminCan;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'admin.can' => EnsureAdminCan::class,
        ]);

        // Theme preference is a plain, non-sensitive cookie written by JS so
        // Blade can render the right theme on the very first request.
        $middleware->encryptCookies(except: ['kb-theme']);

        // Razorpay calls this endpoint directly; it authenticates with its own
        // HMAC signature instead of a CSRF token.
        $middleware->validateCsrfTokens(except: ['razorpay/webhook']);

        // A suspended account loses access immediately, even with a live session.
        $middleware->web(append: [
            EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
