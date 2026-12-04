<x-auth-layout title="Iniciar sesión">
<div class="flex min-h-screen flex-col items-center justify-center p-4 lg:p-8">

    <div class="grid w-full max-w-6xl overflow-hidden rounded-[2rem] bg-white shadow-lift lg:grid-cols-[1.05fr_1fr]">

        {{-- ========== IZQUIERDA: FORMULARIO ========== --}}
        <section class="flex flex-col justify-center px-6 py-10 sm:px-12 sm:py-12"
                 x-data="{ show: false, notice: false }">

            <div>
                <x-brand-mark subtitle="Taller & POS" :dot="true" />
            </div>

            <h1 class="mt-8 font-display text-3xl font-bold tracking-tight text-ink">Bienvenido de vuelta</h1>

            <x-auth-session-status class="mt-4 text-sm font-medium text-primary-700" :status="session('status')" />

            {{-- Selector Iniciar Sesión / Registrarse --}}
            <div class="mt-6 grid grid-cols-2 gap-1 rounded-xl bg-primary-50 p-1" role="tablist" aria-label="Modo de acceso">
                <a href="{{ route('login') }}" id="tab-login" role="tab" aria-selected="true"
                   class="flex items-center justify-center rounded-lg bg-white px-3 py-2.5 text-xs font-bold text-primary-700 shadow-soft transition">
                    Iniciar Sesion
                </a>
                <a href="{{ route('register') }}" id="tab-register" role="tab" aria-selected="false"
                   class="flex items-center justify-center rounded-lg px-3 py-2.5 text-xs font-bold text-ink-600 transition hover:text-ink">
                    Registrarse
                </a>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <x-auth-field label="Correo Electrónico" name="email" icon="at">
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nombre@gmail.com"
                           class="auth-input @error('email') auth-input-error @enderror">
                </x-auth-field>

                <x-auth-field label="Contraseña" name="password" icon="lock">
                    <x-slot name="hint">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-primary-700 hover:underline">¿Olvidaste tu contraseña?</a>
                        @endif
                    </x-slot>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                           placeholder="••••••••••••"
                           class="auth-input pr-11 @error('password') auth-input-error @enderror">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-3.5 flex items-center text-ink-400 hover:text-primary-700"
                            :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                        <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!show" />
                        <x-icon name="eye-slash" class="h-[18px] w-[18px]" x-show="show" x-cloak />
                    </button>
                </x-auth-field>

                <div class="flex items-center text-xs">
                    <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-ink-600">
                        <input id="remember_me" name="remember" type="checkbox" class="auth-check" @checked(old('remember'))>
                        Recordar sesión en esta terminal
                    </label>
                </div>

                <button id="login-submit" type="submit" class="btn-primary w-full !py-3.5">
                    Iniciar Sesión <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            </form>

            <div class="mt-6 flex items-center gap-3 text-[10px] font-bold uppercase tracking-widest text-ink-400">
                <span class="h-px flex-1 bg-primary-100"></span> O ingresa con <span class="h-px flex-1 bg-primary-100"></span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <button type="button" id="login-google" @click="notice = true" class="btn-secondary !py-2.5 !text-xs">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23 12.27c0-.8-.07-1.56-.2-2.3H12v4.36h6.17a5.28 5.28 0 0 1-2.29 3.47v2.88h3.7c2.17-2 3.42-4.94 3.42-8.41Z"/><path fill="#34A853" d="M12 24c3.1 0 5.7-1.03 7.6-2.79l-3.7-2.88c-1.03.69-2.35 1.1-3.9 1.1-3 0-5.54-2.02-6.45-4.74H1.75v2.97A11.5 11.5 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.55 14.69a6.9 6.9 0 0 1 0-4.38V7.34H1.75a11.5 11.5 0 0 0 0 10.32l3.8-2.97Z"/><path fill="#EA4335" d="M12 4.77c1.69 0 3.2.58 4.4 1.72l3.28-3.28C17.7 1.35 15.1.25 12 .25A11.5 11.5 0 0 0 1.75 7.34l3.8 2.97C6.46 6.79 9 4.77 12 4.77Z"/></svg>
                    Google
                </button>
                <button type="button" id="login-apple" @click="notice = true" class="btn-secondary !py-2.5 !text-xs">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.37 1.43c0 1.14-.42 2.2-1.25 3.06-.9.94-1.98 1.48-3.15 1.39-.03-1.1.44-2.2 1.2-3 .87-.9 2.05-1.42 3.2-1.45ZM20.5 17.1c-.55 1.27-.82 1.84-1.52 2.96-.98 1.57-2.37 3.53-4.09 3.54-1.53.02-1.92-1-3.99-.99-2.07.01-2.5 1.01-4.03.99-1.72-.02-3.03-1.78-4.01-3.35C-.1 15.84-.4 10.7 1.3 8.1c1.2-1.84 3.1-2.92 4.88-2.92 1.81 0 2.95 1 4.45 1 1.45 0 2.33-1 4.43-1 1.59 0 3.27.87 4.47 2.36-3.93 2.16-3.29 7.78.97 9.56Z"/></svg>
                    Apple ID
                </button>
            </div>
            <p x-show="notice" x-cloak x-transition class="mt-3 rounded-lg bg-secondary-50 px-3 py-2 text-xs font-medium text-secondary-800">
                El acceso con Google y Apple estará disponible muy pronto. Por ahora ingresa con tu correo.
            </p>
        </section>

        {{-- ========== DERECHA: PANEL DE TALLER ========== --}}
        <aside class="flex flex-col justify-between gap-6 bg-primary-50/80 p-6 sm:p-8">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-[11px] font-bold text-primary-700 shadow-soft">
                    <span class="h-2 w-2 rounded-full bg-primary-600"></span> Torreón, Coahuila
                </span>
            </div>

            <div class="relative h-60 overflow-hidden rounded-2xl shadow-lift lg:h-64">
                <x-workshop-art />
            </div>

            <div class="rounded-2xl bg-white p-5 shadow-soft">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-100 text-secondary-700">
                        <x-icon name="chat" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-ink">¿Dudas?</p>
                        <p class="text-xs text-ink-500">Soporte directo vía WhatsApp México</p>
                    </div>
                </div>
                <a id="login-help" href="{{ route('home') }}#contacto" class="btn-secondary mt-4 w-full !py-2.5 !text-xs">
                    <x-icon name="chat" class="h-4 w-4" /> Contacto de ayuda
                </a>
            </div>
        </aside>
    </div>

</div>
</x-auth-layout>
