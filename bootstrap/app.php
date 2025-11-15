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

        // --- این بخش اضافه شده است ---
        // Middleware مدیریت زبان را به گروه 'web' اضافه می‌کنیم
        // تا در تمام درخواست‌های وب اجرا شود.
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
        // --- پایان بخش اضافه شده ---

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();