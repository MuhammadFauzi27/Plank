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
        // User yang sudah login & membuka /login atau /register diarahkan ke Boards
        $middleware->redirectUsersTo(fn () => route('boards.index'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
