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
        // Web middleware toevoegen of aanpassen
        $middleware->web(append: [
            // \App\Http\Middleware\VerifyCsrfToken::class,
        ]);

        // Custom middleware aliassen registreren
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'check.lobby' => \App\Http\Middleware\CheckLobby::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
