<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Support\MexicanStates;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza el teléfono a 10 dígitos (sin +52, espacios ni guiones).
     */
    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D+/', '', (string) $this->input('phone'));

        if (strlen($phone) === 12 && str_starts_with($phone, '52')) {
            $phone = substr($phone, 2);
        }

        $this->merge(['phone' => $phone]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'account_type' => ['nullable', Rule::in([User::TYPE_PERSONAL, User::TYPE_NEGOCIO])],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'phone' => ['required', 'digits:10'],
            'state' => ['required', Rule::in(MexicanStates::all())],
            'password' => ['required', 'confirmed', Password::min(6)],
            'terms' => ['accepted'],
            'marketing_opt_in' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Escribe un correo electrónico válido.',
            'email.unique' => 'Ya existe una cuenta con este correo.',
            'phone.digits' => 'Escribe los 10 dígitos de tu teléfono.',
            'state.in' => 'Selecciona un estado de la lista.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.mixed' => 'Incluye al menos una mayúscula y una minúscula.',
            'password.numbers' => 'Incluye al menos un número.',
            'terms.accepted' => 'Debes aceptar los Términos y el Aviso de Privacidad para continuar.',
        ];
    }
}
