<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AutoSelectSessionCookie
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('POST') && $request->routeIs('login')) {
            $email = (string) $request->input('email');
            if ($email !== '') {
                $user = User::where('email', $email)->first();
                if ($user && method_exists($user, 'hasRole')) {
                    if ($user->hasRole('administrador')) {
                        config(['session.cookie' => 'session_admin_v2']);
                        config(['session.path' => '/admin']);
                    } elseif ($user->hasRole('cajera')) {
                        config(['session.cookie' => 'session_cajera_v2']);
                        config(['session.path' => '/cajera']);
                    }
                }
            }
        }
        return $next($request);
    }
}
