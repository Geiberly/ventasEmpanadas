<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UseSessionCookie
{
    public function handle(Request $request, Closure $next, string $cookieName = 'laravel_session')
    {
        // Debe ejecutarse ANTES de StartSession
        config(['session.cookie' => $cookieName]);

        // (Opcional) aislar por ruta:
        // config(['session.path' => $cookieName === 'session_admin' ? '/admin' : '/cajera']);

        return $next($request);
    }
}
