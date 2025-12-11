<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\UseSessionCookie; // <-- existente
use App\Http\Middleware\AutoSelectSessionCookie; // <-- existente
use App\Http\Middleware\SetSessionCookieName; // <-- nuevo

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Aliases existentes + agrega el alias para el cookie
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // Alias para elegir nombre de cookie por ruta
            'session.cookie' => SetSessionCookieName::class,
            'session.cookie.auto' => AutoSelectSessionCookie::class,
            
            
        ]);

        // Nota: seleccionamos cookie/Path por guard en el controlador de login
        // para evitar conflicto CSRF del POST /login.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
