<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        Escribe el código de 6 dígitos que te llegó por SMS y tu contraseña nueva.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.sms.verify.store') }}">
        @csrf

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Teléfono (10 dígitos)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone', $phone)" required autofocus inputmode="numeric" maxlength="10" placeholder="8710000000" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Code -->
        <div class="mt-4">
            <x-input-label for="code" :value="__('Código de 6 dígitos')" />
            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code')" required inputmode="numeric" maxlength="6" placeholder="123456" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contraseña nueva')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirmar contraseña')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Cambiar contraseña') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-4 text-sm text-center">
        <a href="{{ route('password.sms.request') }}" class="text-primary-700 hover:underline">No me llegó el código, pedir otro</a>
    </div>
</x-guest-layout>
