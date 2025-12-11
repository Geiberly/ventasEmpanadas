<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SetSessionCookieName
{
    public function handle(Request $request, Closure $next, string $cookieName)
    {
        // Cambia el nombre de la cookie de sesión en runtime
        Config::set('session.cookie', $cookieName);

        // Aísla la cookie por ruta para que el navegador no envíe
        // ambas cookies en la misma petición. Evita mezclar guards.
        // - session_admin_v2  => solo bajo /admin
        // - session_cajera_v2 => solo bajo /cajera
        // - cualquier otro => raíz
        $path = '/';
        if ($cookieName === 'session_admin' || $cookieName === 'session_admin_v2') {
            $path = '/admin';
        } elseif ($cookieName === 'session_cajera' || $cookieName === 'session_cajera_v2') {
            $path = '/cajera';
        }
        Config::set('session.path', $path);
        return $next($request);
    }
}
