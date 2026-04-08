<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'associate' => \App\Http\Middleware\AssociateMiddleware::class,
            'stem' => \App\Http\Middleware\StemMiddleware::class,
            'cmf' => \App\Http\Middleware\CmfMiddleware::class,
            'tatua_staff' => \App\Http\Middleware\TatuaStaffMiddleware::class,
            'bookstalls_staff' => \App\Http\Middleware\BookstallsStaffMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
