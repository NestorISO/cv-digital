<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Archivo de arranque de Laravel: aquí se registran las rutas, los middleware
// y el manejo de errores de la aplicación.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',   // rutas web (redirige / a index.html)
        api: __DIR__.'/../routes/api.php',   // rutas de la API REST (prefijo /api)
        commands: __DIR__.'/../routes/console.php',
        health: '/up',                       // ruta para comprobar que la app está viva
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // No se agregan middleware extra; 'auth:api' viene incluido.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Los errores de las rutas /api se responden en JSON (401, 403, 404, 422...)
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })->create();
