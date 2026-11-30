<?php

use App\Http\Middleware\ApiLocalizationMiddleware;
use App\Http\Middleware\BookValidate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api/public.php',
        health: '/up',
        then: function () {
            Route::middleware('auth:sanctum')
                ->prefix('/api/auth/user')
                ->group(base_path('routes/api/private.php'));
        },

    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'bookMiddleware' => BookValidate::class,
            'localizationMiddleware'=>ApiLocalizationMiddleware::class]);
        $middleware->append(ApiLocalizationMiddleware::class);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
