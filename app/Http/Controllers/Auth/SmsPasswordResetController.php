<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Twilio\Exceptions\RestException;
use Twilio\Rest\Client;

/**
 * Recuperacion de contrasena por SMS con Twilio Verify (prueba gratis).
 *
 * Por que Verify y no SMS directo: en la cuenta de prueba de Twilio el
 * SMS directo NO acepta texto propio. El campo body solo acepta una
 * plantilla como "sms_2fa" y un texto propio da el error 572006
 * (Invalid template name). Esa plantilla no lleva el codigo que genera
 * Sublistation, asi que el usuario nunca recibiria su codigo.
 *
 * Con Verify es Twilio quien genera el codigo de 6 digitos, lo manda
 * por SMS y lo verifica: vence en 10 minutos y solo permite 5 intentos.
 * Sublistation no guarda ningun codigo, asi que NO hace falta la tabla
 * sms_password_resets ni la migracion.
 *
 * En la prueba NO se crea un servicio Verify propio (eso pide Upgrade).
 * Se usa el SID del servicio de prueba que Twilio muestra en
 * Identity > Verify > Overview > Try out Verify, en el bloque de codigo
 * de esa pagina. Empieza con VA... y va en Railway como TWILIO_VERIFY_SID.
 */
class SmsPasswordResetController extends Controller
{
    /**
     * Muestra el formulario para pedir el codigo por SMS.
     */
    public function create()
    {
        return view('auth.sms-forgot-password');
    }

    /**
     * Pide a Twilio Verify que mande el codigo al telefono del usuario.
     * Si el telefono no existe, muestra el mismo mensaje para no revelar
     * si ese telefono esta registrado o no.
     */
    public function store(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'digits:10'],
        ]);

        $phone = $request->input('phone');
        $user = User::where('phone', $phone)->first();

        if ($user) {
            try {
                $twilio = new Client(
                    config('services.twilio.sid'),
                    config('services.twilio.token')
                );

                $twilio->verify->v2
                    ->services(config('services.twilio.verify_sid'))
                    ->verifications->create('+52' . $phone, 'sms');

                $request->session()->put('sms_reset_phone', $phone);
            } catch (RestException $e) {
                Log::warning('Twilio Verify no pudo mandar el codigo', [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage(),
                ]);

                return back()->withInput($request->only('phone'))
                    ->withErrors(['phone' => 'No se pudo mandar el codigo por SMS. Revisa en Twilio que el numero este verificado (Phone Numbers > Verified Caller IDs) y vuelve a intentarlo.']);
            }
        }

        return redirect()->route('password.sms.verify')
            ->with('status', 'Si ese telefono esta registrado, te llegara un codigo de 6 digitos por SMS.');
    }

    /**
     * Muestra el formulario para poner el codigo y la contrasena nueva.
     */
    public function showVerify(Request $request)
    {
        return view('auth.sms-reset-password', [
            'phone' => $request->session()->get('sms_reset_phone'),
        ]);
    }

    /**
     * Verifica el codigo con Twilio Verify y, si es correcto,
     * cambia la contrasena del usuario de ese telefono.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'digits:10'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $phone = $request->input('phone');

        try {
            $twilio = new Client(
                config('services.twilio.sid'),
                config('services.twilio.token')
            );

            $check = $twilio->verify->v2
                ->services(config('services.twilio.verify_sid'))
                ->verificationChecks->create([
                    'to' => '+52' . $phone,
                    'code' => $request->input('code'),
                ]);
        } catch (RestException $e) {
            // 60200 = codigo incorrecto o vencido, 60202 = demasiados intentos.
            Log::warning('Twilio Verify rechazo el codigo', [
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput($request->only('phone'))
                ->withErrors(['code' => 'El codigo es incorrecto o ya vencio. Pide uno nuevo.']);
        }

        if ($check->status !== 'approved') {
            return back()->withInput($request->only('phone'))
                ->withErrors(['code' => 'El codigo es incorrecto.']);
        }

        $user = User::where('phone', $phone)->first();

        if (! $user) {
            return back()->withErrors(['phone' => 'No encontramos una cuenta con ese telefono.']);
        }

        $user->forceFill([
            'password' => Hash::make($request->input('password')),
        ])->save();

        $request->session()->forget('sms_reset_phone');

        return redirect()->route('login')
            ->with('status', 'Tu contrasena se cambio correctamente. Ya puedes entrar.');
    }
}
