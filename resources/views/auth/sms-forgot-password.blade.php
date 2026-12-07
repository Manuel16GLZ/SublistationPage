<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        ¿Olvidaste tu contraseña? Escribe el teléfono de tu cuenta y te mandaremos un código de 6 dígitos por SMS para poner una contraseña nueva.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.sms.send') }}">
        @csrf

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Teléfono (10 dígitos)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" required autofocus inputmode="numeric" maxlength="10" placeholder="8710000000" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Enviar código por SMS') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-4 text-sm text-center">
        <a href="{{ route('password.request') }}" class="text-primary-700 hover:underline">Recuperarla por correo en su lugar</a>
    </div>
</x-guest-layout>
