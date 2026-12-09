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
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\p{L}\p{M} .\'\-]+$/u'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'regex:/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/', Rule::unique(User::class)],
            'phone' => ['required', 'digits:10'],
            'state' => ['required', Rule::in(MexicanStates::all())],
            'password' => ['required', 'confirmed', Password::min(8)],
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
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'name.regex' => 'El nombre solo puede tener letras, acentos, espacios, guion, apóstrofo y punto. No uses números ni símbolos como < > / \\ ; : " = + * % $ # @ ! ?',
            'email.regex' => 'Escribe un correo válido, solo con letras, números, punto, guion bajo, guion, % y + antes de la @.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'terms.accepted' => 'Debes aceptar los Términos y el Aviso de Privacidad para continuar.',
        ];
    }
}
