<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Support\MexicanStates;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Muestra el formulario de registro.
     * Acepta ?tipo=negocio para preseleccionar el perfil de negocio.
     */
    public function create(Request $request): View
    {
        return view('auth.register', [
            'states' => MexicanStates::all(),
            'defaultType' => $request->query('tipo') === 'negocio'
                ? User::TYPE_NEGOCIO
                : User::TYPE_PERSONAL,
        ]);
    }

    /**
     * Crea la cuenta (siempre con rol "cliente").
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'state' => $data['state'],
            'account_type' => $data['account_type'] ?? User::TYPE_PERSONAL,
            'role' => User::ROLE_CLIENTE,
            'password' => $data['password'],
            'terms_accepted_at' => now(),
            'marketing_opt_in' => $request->boolean('marketing_opt_in'),
            'last_login_at' => now(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
