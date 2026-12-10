<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorChallengeController extends Controller
{
    /**
     * Muestra el formulario del código de 6 dígitos después de un inicio
     * de sesión con contraseña correcta, cuando la cuenta tiene el segundo
     * factor activado. Sin un inicio de sesión pendiente, vuelve a /login.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('two_factor_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verifica el código de Google Authenticator o un código de
     * recuperación (de un solo uso) y completa el inicio de sesión.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:20']]);

        $userId = $request->session()->get('two_factor_user_id');
        $user = $userId ? User::find($userId) : null;

        if (! $user || ! $user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('login');
        }

        $code = strtoupper(str_replace(' ', '', (string) $request->input('code')));
        $recoveryCodes = $user->two_factor_recovery_codes ? $user->two_factor_recovery_codes->all() : [];
        $matched = null;

        foreach ($recoveryCodes as $stored) {
            if (hash_equals(strtoupper(str_replace(' ', '', (string) $stored)), $code)) {
                $matched = $stored;
                break;
            }
        }

        if ($matched !== null) {
            // Código de recuperación: se consume (un solo uso).
            $user->forceFill([
                'two_factor_recovery_codes' => array_values(array_diff($recoveryCodes, [$matched])),
            ])->save();
        } else {
            $google2fa = app(Google2FA::class);

            if (! $google2fa->verifyKey($user->two_factor_secret, $code, 1)) {
                return back()->withErrors(['code' => 'El código no es válido. Inténtalo de nuevo.']);
            }
        }

        $request->session()->forget('two_factor_user_id');

        Auth::login($user);

        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.products.index', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
