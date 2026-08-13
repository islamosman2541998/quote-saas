<?php

use App\Http\Middleware\EnsureCompanyActive;
use App\Http\Middleware\EnsureCompanyUser;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\EnsureUserActive;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SetPermissionsTeam;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', [
            SetLocale::class,
        ]);

        $middleware->alias([
            'super_admin' => EnsureSuperAdmin::class,
            'company_user' => EnsureCompanyUser::class,
            'company_active' => EnsureCompanyActive::class,
            'user_active' => EnsureUserActive::class,
            'permissions_team' => SetPermissionsTeam::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
