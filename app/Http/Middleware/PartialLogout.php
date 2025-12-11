<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartialLogout
{
    /**
     * Cierra sesión del guard indicado sin tumbar toda la sesión
     * si hay otro guard autenticado. Regenera el token CSRF siempre.
     */
    public static function perform(Request $request, string $guardToLogout, array $otherGuards = []): void
    {
        // Logout solo del guard indicado
        Auth::guard($guardToLogout)->logout();

        // ¿Sigue alguien más logueado?
        $someoneElseLogged = false;
        foreach ($otherGuards as $g) {
            if (Auth::guard($g)->check()) {
                $someoneElseLogged = true;
                break;
            }
        }

        if ($someoneElseLogged) {
            // Mantén la sesión y NO rotes el token CSRF
            // para no invalidar formularios abiertos en la otra pestaña.
        } else {
            // Si nadie más está logueado, invalida como siempre
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}
