<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole; // Import the CheckRole middleware

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register the 'role' middleware alias here
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // You might need to add other default aliases if they were previously only in Kernel.php
        // Example:
        // 'auth' => \App\Http\Middleware\Authenticate::class,
        // 'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        // ... etc. Check your Kernel.php's $middlewareAliases if needed.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
