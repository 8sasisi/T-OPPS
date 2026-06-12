<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Middleware\Authenticate;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'session.stability' => \App\Http\Middleware\SessionStabilityMiddleware::class,
        ]);

        // Apply session stability middleware globally
        $middleware->web(append: [
            \App\Http\Middleware\SessionStabilityMiddleware::class,
        ]);

        // Store the intended URL so redirect()->intended() works after login
        Authenticate::redirectUsing(function ($request) {
            $request->session()->put('url.intended', $request->fullUrl());
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
