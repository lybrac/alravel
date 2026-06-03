<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAge;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\LogRequest;
use App\Http\Middleware\CheckWorkingHours;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\EnsureAccountIsActive;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',      // pastikan file api.php ada
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware (untuk semua request)
        $middleware->append(LogRequest::class);

        // Middleware khusus untuk group web (localization)
        $middleware->web(append: [
            SetLocale::class,
        ]);

        // Alias middleware untuk dipanggil di route
        $middleware->alias([
            'check.age'       => CheckAge::class,
            'role'            => CheckRole::class,               // buatan sendiri
            'working.hours'   => CheckWorkingHours::class,
            'active'          => EnsureAccountIsActive::class,
            'log.request'     => LogRequest::class,
            // Spatie middleware
            'spatie.role'              => RoleMiddleware::class,
            'spatie.permission'        => PermissionMiddleware::class,
            'spatie.role_or_permission'=> RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();