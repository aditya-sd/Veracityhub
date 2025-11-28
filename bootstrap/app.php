<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api_v2.php', // 👈 point to your API file
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        apiPrefix: 'v2' // 👈 set your API prefix (removes the default /api)
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register your route middleware aliases here
        $middleware->alias([
            'api_token' => \App\Http\Middleware\ApiTokenAuth::class, // 👈 your custom middleware
        ]);

        // If you want 'api_token' automatically on every API route:
        // $middleware->appendToGroup('api', \App\Http\Middleware\ApiTokenAuth::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
