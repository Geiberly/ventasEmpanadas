<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\PartialLogout;
use Illuminate\Http\Request;

class CajeraSessionController extends Controller
{
    public function destroy(Request $request)
    {
        PartialLogout::perform($request, 'cajera', ['admin']);
        return redirect()->route('login')->with('status', 'Sesión de cajera cerrada.');
    }
}

