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
    ->withMiddleware(function (Middleware $middleware): void {
        // Apple vraća POST s appleid.apple.com (form_post) i šalje obavijesti server-server
        $middleware->validateCsrfTokens(except: ['auth/apple/callback', 'auth/apple/obavijesti']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
