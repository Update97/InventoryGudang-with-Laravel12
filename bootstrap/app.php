<?php

use App\Http\Middleware\prevent;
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
        $middleware->alias([
            'checkrole' => \App\Http\Middleware\Checkrole::class,
            'checkstatus' => \App\Http\Middleware\CheckStatus::class,
            'no-cache' => \App\Http\Middleware\PreventBackHistory::class,
            'ipcheck' => \App\Http\Middleware\IpCheckMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
