<x-auth-layout title="Verificación en dos pasos">
<div class="flex min-h-screen flex-col items-center justify-center p-4 lg:p-8">

    <div class="w-full max-w-md overflow-hidden rounded-[2rem] bg-white p-8 shadow-lift sm:p-10">

        <div>
            <x-brand-mark subtitle="Taller & POS" :dot="true" />
        </div>

        <h1 class="mt-8 font-display text-3xl font-bold tracking-tight text-ink">Verificación en dos pasos</h1>
        <p class="mt-2 text-sm text-ink-500">Tu contraseña es correcta. Ahora escribe el código de 6 dígitos que muestra Google Authenticator en tu teléfono. Si perdiste el acceso a la app, usa uno de tus códigos de recuperación.</p>

        <form method="POST" action="{{ route('two-factor.challenge.store') }}" class="mt-6">
            @csrf

            <div>
                <label for="code" class="text-xs font-bold text-ink-600">Código de verificación</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="20" required autofocus
                       class="mt-1 block w-full rounded-xl border border-ink-300 px-4 py-3 text-center font-mono text-lg font-bold tracking-[0.3em] focus:border-primary-500 focus:outline-none"
                       placeholder="123456">
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <button type="submit" class="btn-primary mt-6 w-full !py-3.5">Verificar y entrar</button>
        </form>

        <div class="mt-4 text-center text-sm">
            <a href="{{ route('login') }}" class="font-bold text-primary-700 hover:underline">Volver a iniciar sesión</a>
        </div>

    </div>

</div>
</x-auth-layout>
