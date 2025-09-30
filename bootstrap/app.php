<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
    api: __DIR__.'/../routes/api.php',
    web: __DIR__.'/../routes/web.php',
    commands: __DIR__.'/../routes/console.php',
    health: __DIR__.'/../routes/health.php',
    then: function () {
       Route::middleware('api')
            ->prefix('user')->group(base_path('routes/user.php'));        
          

       Route::middleware('api')
            ->prefix('provider')->group(base_path('routes/serviceprovider.php'));        
          

        Route::middleware('api')
            ->prefix('admin')->group(base_path('routes/admin.php'));        
          
    })
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
