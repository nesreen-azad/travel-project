<?php

use App\Http\Middleware\ApiLocalizationMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        then: function () {
            Route::middleware(['api', 'auth:sanctum'])
                ->prefix('/api/')
                ->group(base_path('routes/api/private.php'));
            Route::middleware('api')
                ->prefix('/api/')
                ->group(base_path('routes/api/public.php'));
        },

    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'localizationMiddleware' => ApiLocalizationMiddleware::class]);
        $middleware->append(ApiLocalizationMiddleware::class);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
