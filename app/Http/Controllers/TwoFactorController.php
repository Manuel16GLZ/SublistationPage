<?php

namespace App\Http\Controllers;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * Pantalla de seguridad: estado del segundo factor, código QR para
     * activarlo, confirmación, códigos de recuperación y desactivación.
     * El segundo factor es opcional y se activa solo desde aquí; al
     * registrar la cuenta no se pide.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $qrCode = null;

        if ($user->two_factor_secret && ! $user->hasEnabledTwoFactorAuthentication()) {
            $qrCode = $this->qrCodeDataUri($user);
        }

        return view('profile.two-factor', [
            'user' => $user,
            'qrCode' => $qrCode,
            'recoveryCodes' => session('two_factor_recovery_codes'),
        ]);
    }

    /**
     * Genera el secreto y lo guarda sin confirmar, para mostrar el QR.
     * Mientras no se confirme, el inicio de sesión sigue igual.
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = $request->user();
        $google2fa = app(Google2FA::class);

        $user->forceFill([
            'two_factor_secret' => $google2fa->generateSecretKey(),
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return redirect()->route('account.security')
            ->with('account_status', 'Escanea el código QR con Google Authenticator y confirma con el código de 6 dígitos.');
    }

    /**
     * Confirma la activación con el código de 6 dígitos de la app y
     * genera los 8 códigos de recuperación (se muestran una sola vez).
     */
    public function confirm(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'digits:6']]);

        $user = $request->user();

        if (! $user->two_factor_secret) {
            return back()->withErrors(['code' => 'Primero activa el segundo factor para generar el código QR.']);
        }

        $google2fa = app(Google2FA::class);

        if (! $google2fa->verifyKey($user->two_factor_secret, $request->input('code'), 1)) {
            return back()->withErrors(['code' => 'El código no es válido. Revisa la hora de tu teléfono e inténtalo de nuevo.']);
        }

        $codes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => $codes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        return redirect()->route('account.security')
            ->with('account_status', 'Segundo factor activado. A partir de ahora se te pedirá el código al iniciar sesión.')
            ->with('two_factor_recovery_codes', $codes);
    }

    /**
     * Desactiva el segundo factor. Exige la contraseña actual.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'current_password']]);

        $request->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return redirect()->route('account.security')
            ->with('account_status', 'Segundo factor desactivado.');
    }

    /**
     * Genera 8 códigos de recuperación nuevos (los anteriores dejan de
     * servir). Exige la contraseña actual. Se muestran una sola vez.
     */
    public function regenerateCodes(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string', 'current_password']]);

        $codes = $this->generateRecoveryCodes();

        $request->user()->forceFill(['two_factor_recovery_codes' => $codes])->save();

        return redirect()->route('account.security')
            ->with('account_status', 'Códigos de recuperación nuevos. Los anteriores ya no sirven; guarda estos en un lugar seguro.')
            ->with('two_factor_recovery_codes', $codes);
    }

    private function generateRecoveryCodes(): array
    {
        return collect(range(1, 8))
            ->map(fn () => Str::upper(Str::random(5)).'-'.Str::upper(Str::random(5)))
            ->all();
    }

    private function qrCodeDataUri($user): string
    {
        $google2fa = app(Google2FA::class);
        $url = $google2fa->getQRCodeUrl('Sublistation', $user->email, $user->two_factor_secret);
        $writer = new Writer(new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd()));

        return 'data:image/svg+xml;base64,'.base64_encode($writer->writeString($url));
    }
}
