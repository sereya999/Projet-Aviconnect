<?php
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckUserActive;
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
          // Enregistrement des middlewares aliases
        $middleware->alias([
            'role' => CheckRole::class,
            'active.user' => CheckUserActive::class,
            'check.user.active' => \App\Http\Middleware\CheckUserActive::class,
            'admin' => \App\Http\Middleware\Admin::class,
            'force.json' => \App\Http\Middleware\ForceJsonResponse::class,
            'user.or.superadmin' => \App\Http\Middleware\CheckUserOrSuperAdmin::class,
            'superadmin' => \App\Http\Middleware\SuperAdmin::class,
            'verified.email' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
