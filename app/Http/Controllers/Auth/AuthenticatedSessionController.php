<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Segundo factor activado: la contraseña ya es correcta, pero el
        // inicio de sesión queda pendiente del código de 6 dígitos. Se
        // guarda solo el id en sesión y se cierra la sesión parcial.
        if ($request->user()->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put('two_factor_user_id', $request->user()->id);

            Auth::logout();

            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->user()->forceFill(['last_login_at' => now()])->save();

        if ($request->user()->isAdmin()) {
            return redirect()->intended(route('admin.products.index', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
