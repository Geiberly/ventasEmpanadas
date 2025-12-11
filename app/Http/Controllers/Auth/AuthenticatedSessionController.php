<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->input('email'))->first();

        $guard = 'web';
        if ($user && method_exists($user, 'hasRole')) {
            if ($user->hasRole('administrador')) {
                $guard = 'admin';
            } elseif ($user->hasRole('cajera')) {
                $guard = 'cajera';
            }
        }

        if (! Auth::guard($guard)->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => __('Las credenciales no son válidas.'),
            ]);
        }

        // Configura cookie de sesión y path según guard
        if ($guard === 'admin') {
            config(['session.cookie' => 'session_admin_v2', 'session.path' => '/admin']);
        } elseif ($guard === 'cajera') {
            config(['session.cookie' => 'session_cajera_v2', 'session.path' => '/cajera']);
        }

        $request->session()->regenerate();

        $target = $guard === 'admin' ? 'admin.dashboard' : ($guard === 'cajera' ? 'cajera.dashboard' : 'dashboard');
        return redirect()->intended(route($target, absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        foreach (['web', 'admin', 'cajera'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

