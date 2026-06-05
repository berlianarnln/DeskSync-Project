<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    /**
     * Configure Global and Route Middlewares for the Application.
     */
    ->withMiddleware(function (Middleware $middleware): void {
        
        /**
         * Register application middleware aliases (custom route guards).
         * These aliases can be strictly applied to route definitions to enforce authorization rules.
         */
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class, // Custom gatekeeper to enforce role-based access control
        ]);
        
    })

    /**
     * Configure Global Exception Handling for the Application.
     */
    ->withExceptions(function (Exceptions $exceptions): void {
        /**
         * Force the application to strictly return JSON responses for all API route exceptions,
         * ensuring consistent API behavior even if the 'Accept: application/json' header is missing.
         */
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
