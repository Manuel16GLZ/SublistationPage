<x-auth-layout title="Seguridad / Segundo factor">
<x-cart-drawer />
<x-catalog-header active="cuenta" />

<main class="mx-auto max-w-3xl px-4 py-6 sm:px-6">

    <a href="{{ route('account') }}" class="text-xs font-bold text-primary-700 hover:underline">&larr; Volver a Mi Cuenta</a>

    <h1 class="mt-4 font-display text-2xl font-bold tracking-tight text-ink">Seguridad de tu cuenta</h1>
    <p class="mt-1 text-sm text-ink-500">El segundo factor pide un código de 6 dígitos de Google Authenticator cada vez que inicies sesión. Es opcional: al registrar la cuenta no se pide, y solo se activa desde aquí.</p>

    @if (session('account_status'))
        <div class="mt-5 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-xs font-bold text-emerald-800" role="status">
            <span>{{ session('account_status') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
        </div>
    @endif

    {{-- Estado actual --}}
    <section class="mt-5 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-ink-400">Segundo factor (Google Authenticator)</p>
                @if ($user->hasEnabledTwoFactorAuthentication())
                    <p class="mt-1 font-display text-lg font-extrabold text-emerald-700">Activado</p>
                    <p class="text-xs text-ink-500">Al cerrar sesión y volver a entrar se te pedirá el código de 6 dígitos.</p>
                @elseif ($user->two_factor_secret)
                    <p class="mt-1 font-display text-lg font-extrabold text-tertiary">Pendiente de confirmar</p>
                    <p class="text-xs text-ink-500">Escanea el código QR de abajo y confirma con el código de tu app.</p>
                @else
                    <p class="mt-1 font-display text-lg font-extrabold text-ink">Desactivado</p>
                    <p class="text-xs text-ink-500">Tu inicio de sesión solo pide correo y contraseña.</p>
                @endif
            </div>
        </div>

        @if (! $user->hasEnabledTwoFactorAuthentication() && ! $user->two_factor_secret)
            <form method="POST" action="{{ route('account.security.enable') }}" class="mt-5">
                @csrf
                <button type="submit" class="btn-primary !px-5 !py-3">Activar segundo factor</button>
            </form>
        @endif
    </section>

    {{-- Activación: QR + confirmación --}}
    @if ($user->two_factor_secret && ! $user->hasEnabledTwoFactorAuthentication())
        <section class="mt-5 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
            <h2 class="font-display text-lg font-bold text-ink">1. Escanea este código con Google Authenticator</h2>
            <p class="mt-1 text-xs text-ink-500">En la app toca el <strong>+</strong>, elige <strong>Escanear un código QR</strong> y apunta a la imagen. Si no puedes escanearlo, escribe esta clave a mano en la app:</p>

            @if ($qrCode)
                <div class="mt-4 flex justify-center rounded-2xl border border-primary-100 bg-white p-4">
                    <img src="{{ $qrCode }}" alt="Código QR para Google Authenticator" class="h-56 w-56">
                </div>
            @endif
            <p class="mt-3 text-center font-mono text-sm font-bold tracking-widest text-ink">{{ $user->two_factor_secret }}</p>

            <h2 class="mt-6 font-display text-lg font-bold text-ink">2. Confirma con el código de 6 dígitos</h2>
            <form method="POST" action="{{ route('account.security.confirm') }}" class="mt-3 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label for="code" class="text-xs font-bold text-ink-600">Código de Google Authenticator</label>
                    <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required autofocus
                           class="mt-1 block w-44 rounded-xl border border-ink-300 px-4 py-3 text-center font-mono text-lg font-bold tracking-[0.3em] focus:border-primary-500 focus:outline-none"
                           placeholder="123456">
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>
                <button type="submit" class="btn-primary !px-5 !py-3">Confirmar y activar</button>
            </form>
        </section>
    @endif

    {{-- Códigos de recuperación (se muestran una sola vez) --}}
    @if ($recoveryCodes)
        <section class="mt-5 rounded-3xl border border-amber-200 bg-amber-50 p-6 shadow-soft">
            <h2 class="font-display text-lg font-bold text-ink">Tus códigos de recuperación</h2>
            <p class="mt-1 text-xs text-ink-600">Guárdalos en un lugar seguro (por ejemplo, en KeePass). Cada uno sirve una sola vez, solo si pierdes el acceso a Google Authenticator. <strong>Esta es la única vez que se muestran.</strong></p>
            <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                @foreach ($recoveryCodes as $recoveryCode)
                    <li class="rounded-xl border border-amber-200 bg-white px-4 py-2 text-center font-mono text-sm font-bold tracking-wider text-ink">{{ $recoveryCode }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Gestión cuando está activado --}}
    @if ($user->hasEnabledTwoFactorAuthentication())
        <section class="mt-5 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
            <h2 class="font-display text-lg font-bold text-ink">Códigos de recuperación</h2>
            <p class="mt-1 text-xs text-ink-500">Si perdiste tus códigos, genera 8 nuevos (los anteriores dejan de servir). Te pedirá tu contraseña actual.</p>
            <form method="POST" action="{{ route('account.security.codes') }}" class="mt-3 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label for="codes-password" class="text-xs font-bold text-ink-600">Contraseña actual</label>
                    <input id="codes-password" name="password" type="password" required autocomplete="current-password"
                           class="mt-1 block w-64 rounded-xl border border-ink-300 px-4 py-3 focus:border-primary-500 focus:outline-none">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <button type="submit" class="btn-outlined !px-5 !py-3">Generar códigos nuevos</button>
            </form>
        </section>

        <section class="mt-5 rounded-3xl border border-red-200 bg-red-50/60 p-6 shadow-soft">
            <h2 class="font-display text-lg font-bold text-red-800">Desactivar el segundo factor</h2>
            <p class="mt-1 text-xs text-red-700">Tu cuenta volverá a pedir solo correo y contraseña al iniciar sesión. Te pedirá tu contraseña actual.</p>
            <form method="POST" action="{{ route('account.security.disable') }}" class="mt-3 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label for="disable-password" class="text-xs font-bold text-ink-600">Contraseña actual</label>
                    <input id="disable-password" name="password" type="password" required autocomplete="current-password"
                           class="mt-1 block w-64 rounded-xl border border-ink-300 px-4 py-3 focus:border-primary-500 focus:outline-none">
                </div>
                <button type="submit" class="rounded-xl bg-red-600 px-5 py-3 text-xs font-bold text-white shadow-soft hover:bg-red-500">Desactivar segundo factor</button>
            </form>
        </section>
    @endif

</main>
</x-auth-layout>
