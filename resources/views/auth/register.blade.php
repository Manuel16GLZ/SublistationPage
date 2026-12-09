@php
    $selectedType = old('account_type', $defaultType);
    $freshForm = ! old('_token');
@endphp
<x-auth-layout title="Crear cuenta">
<div class="mx-auto grid min-h-screen w-full max-w-7xl gap-5 p-4 lg:grid-cols-[0.82fr_1.18fr] lg:p-6">

    {{-- ========== IZQUIERDA: PROPUESTA DE VALOR ========== --}}
    <aside class="relative flex flex-col overflow-hidden rounded-3xl bg-gradient-to-b from-primary-600 via-primary-700 to-[#3A2C9E] p-6 text-white shadow-lift sm:p-8 lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)]">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-tertiary/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-10 h-64 w-64 rounded-full bg-secondary/20 blur-3xl"></div>

        <div class="relative flex items-center justify-between gap-3">
            <x-brand-mark subtitle="Taller & Hub de Sublimación MX" :dark="true" class="[&_span:first-child]:shadow-none" />
        </div>

        <div class="relative mt-6 h-40 overflow-hidden rounded-2xl border border-white/20 shadow-lift">
            <x-workshop-art />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/80 to-transparent"></div>
            <p class="absolute bottom-3 left-4 flex items-center gap-1.5 text-[11px] font-bold">
                <x-icon name="shield" class="h-4 w-4 text-secondary" /> Producción Artesanal • Calidad Fotográfica HD
            </p>
        </div>

        <div class="relative mt-6">
            <p class="text-[10px] font-bold uppercase tracking-widest text-primary-200">Comunidad de creadores y talleres</p>
            <h2 class="mt-2 font-display text-2xl font-bold leading-tight text-white sm:text-[1.7rem]">Impulsa tu negocio de personalización textil y promocionales.</h2>
            <p class="mt-3 text-sm leading-relaxed text-primary-100">Únete a la plataforma centralizada que conecta diseñadores independientes y talleres de impresión con la red de insumos sublimables más rápida de México.</p>
        </div>

        <ul class="relative mt-5 space-y-2.5">
            @foreach ([
                ['tag', 'Descuentos escalonados por volumen', 'Precios de mayoreo dinámicos desde 12 piezas en tazas, botellas, playeras y canvas.'],
                ['cube', 'Plantillas de impresión (PSD / AI) gratuitas', 'Accede sin costo a librerías vectoriales con márgenes de sangrado y perfil de color CMYK.'],
                ['camera', 'Seguimiento en vivo con foto pre-prensa', 'Inspección de calidad fotográfica antes de la plancha térmica para cero errores de producción.'],
                ['document', 'Facturación automática SAT con CFDI 4.0', 'Descarga instantánea de archivos XML y PDF con validación fiscal de Constancia de Situación Fiscal.'],
            ] as [$icon, $title, $desc])
                <li class="flex gap-3 rounded-xl bg-white/10 p-3 backdrop-blur-sm">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-secondary-200">
                        <x-icon :name="$icon" class="h-[18px] w-[18px]" />
                    </span>
                    <div>
                        <p class="text-[13px] font-bold text-white">{{ $title }}</p>
                        <p class="mt-0.5 text-[11px] leading-snug text-primary-100">{{ $desc }}</p>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="relative mt-auto grid grid-cols-3 gap-2 rounded-xl bg-ink/30 p-4 pt-4 text-center">
            @foreach ([['+1,850', 'Talleres Activos'], ['24/48h', 'Envíos Todo MX'], ['100%', 'Garantía SAT']] as [$n, $l])
                <div>
                    <p class="font-display text-lg font-extrabold text-white">{{ $n }}</p>
                    <p class="text-[10px] font-semibold text-primary-200">{{ $l }}</p>
                </div>
            @endforeach
        </div>
    </aside>

    {{-- ========== DERECHA: FORMULARIO ========== --}}
    <section class="flex flex-col gap-4">
        <div class="flex-1 rounded-3xl bg-white p-6 shadow-lift sm:p-9"
             x-data="{
                type: '{{ $selectedType }}',
                pw: '',
                showPw: false,
                showPw2: false,
                phone: '{{ old('phone') }}',
                get score() {
                    let s = 0;
                    if (this.pw.length >= 8) s++;
                    if (/[a-z]/.test(this.pw) && /[A-Z]/.test(this.pw)) s++;
                    if (/\d/.test(this.pw)) s++;
                    if (/[^A-Za-z0-9]/.test(this.pw)) s++;
                    return s;
                },
                get scoreLabel() { return ['', 'Débil', 'Regular', 'Buena', 'Excelente'][this.score]; },
                get barColor() { return ['bg-primary-100', 'bg-tertiary-500', 'bg-secondary', 'bg-primary-500', 'bg-primary-700'][this.score]; },
                formatPhone() {
                    const d = this.phone.replace(/\D/g, '').slice(0, 10);
                    this.phone = [d.slice(0, 2), d.slice(2, 6), d.slice(6, 10)].filter(Boolean).join(' ');
                }
             }">

            <div class="flex items-center gap-2 text-[11px] font-semibold">
                <span class="rounded-md bg-primary-50 px-2.5 py-1 text-primary-700">Registro de Cuenta</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink">Crea tu cuenta en Sublistation</h1>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5" novalidate>
                @csrf
                <input type="hidden" name="account_type" value="{{ $selectedType }}">

                <div class="grid gap-x-4 gap-y-4 sm:grid-cols-2">
                    <x-auth-field label="Nombre Completo *" name="name" icon="user">
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                               placeholder="Ej. Sofía Hernández Vega" maxlength="120"
                               pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ' .-]+"
                               title="Solo letras, acentos, espacios, guion, apóstrofo y punto"
                               class="auth-input @error('name') auth-input-error @enderror">
                    </x-auth-field>

                    <x-auth-field label="Correo Electrónico *" name="email" icon="mail">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                               placeholder="sofia@diseno.mx" maxlength="255"
                               class="auth-input @error('email') auth-input-error @enderror">
                    </x-auth-field>

                    <x-auth-field label="WhatsApp / Teléfono Móvil *" name="phone">
                        <div class="flex overflow-hidden rounded-xl bg-primary-50 ring-1 ring-inset ring-primary-100 focus-within:bg-white focus-within:ring-2 focus-within:ring-primary-500 @error('phone') !ring-2 !ring-tertiary-300 @enderror">
                            <span class="flex items-center gap-1.5 border-r border-primary-100 bg-primary-100/60 px-3 text-xs font-bold text-ink-700">
                                <svg class="h-3.5 w-5 overflow-hidden rounded-sm" viewBox="0 0 3 2" aria-hidden="true"><rect width="1" height="2" fill="#006847"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#CE1126"/></svg>
                                +52
                            </span>
                            <input id="phone" name="phone" type="tel" inputmode="numeric" x-model="phone" @input="formatPhone()" required autocomplete="tel-national"
                                   placeholder="55 1234 5678"
                                   class="block w-full border-0 bg-transparent py-3 pl-3 pr-4 text-sm text-ink placeholder:text-ink-300 focus:ring-0">
                        </div>
                    </x-auth-field>

                    <x-auth-field label="Estado de la República *" name="state" icon="pin">
                        <select id="state" name="state" required
                                class="auth-input appearance-none bg-none pr-10 @error('state') auth-input-error @enderror">
                            <option value="" disabled @selected(! old('state'))>Selecciona tu estado</option>
                            @foreach ($states as $state)
                                <option value="{{ $state }}" @selected(old('state') === $state)>{{ $state }}</option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-ink-400"><x-icon name="chevron-down" class="h-4 w-4" /></span>
                    </x-auth-field>

                    <x-auth-field label="Contraseña *" name="password" icon="lock">
                        <x-slot name="hint"><span class="text-[11px] font-semibold text-ink-400">Mínimo 8 caracteres</span></x-slot>
                        <input id="password" name="password" :type="showPw ? 'text' : 'password'" x-model="pw" required autocomplete="new-password"
                               placeholder="••••••••" minlength="8"
                               class="auth-input pr-11 @error('password') auth-input-error @enderror">
                        <button type="button" @click="showPw = !showPw" class="absolute inset-y-0 right-3.5 flex items-center text-ink-400 hover:text-primary-700"
                                :aria-label="showPw ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                            <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showPw" />
                            <x-icon name="eye-slash" class="h-[18px] w-[18px]" x-show="showPw" x-cloak />
                        </button>
                    </x-auth-field>

                    <x-auth-field label="Confirmar Contraseña *" name="password_confirmation" icon="shield">
                        <input id="password_confirmation" name="password_confirmation" :type="showPw2 ? 'text' : 'password'" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="auth-input pr-11">
                        <button type="button" @click="showPw2 = !showPw2" class="absolute inset-y-0 right-3.5 flex items-center text-ink-400 hover:text-primary-700"
                                :aria-label="showPw2 ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                            <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showPw2" />
                            <x-icon name="eye-slash" class="h-[18px] w-[18px]" x-show="showPw2" x-cloak />
                        </button>
                    </x-auth-field>

                    {{-- Indicador de fortaleza --}}
                    <div class="-mt-1" aria-live="polite">
                        <div class="grid grid-cols-4 gap-1.5">
                            @for ($i = 1; $i <= 4; $i++)
                                <span class="h-1 rounded-full transition-colors" :class="score >= {{ $i }} ? barColor : 'bg-primary-100'"></span>
                            @endfor
                        </div>
                        <p class="mt-1 h-4 text-[11px] font-semibold text-ink-500" x-text="pw ? 'Seguridad: ' + scoreLabel : ''"></p>
                    </div>
                    <p class="-mt-1 flex items-start gap-1.5 text-[11px] text-ink-500">
                        <x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-ink-400" /> Usa mayúsculas, números y símbolos
                    </p>
                </div>

                {{-- Consentimientos --}}
                <div class="space-y-3 pt-1">
                    <div>
                        <label for="terms" class="flex cursor-pointer items-start gap-2.5 text-[12px] leading-snug text-ink-600">
                            <input id="terms" name="terms" type="checkbox" value="1" class="auth-check mt-0.5" @checked(old('terms'))>
                            <span>He leído y acepto los <a href="{{ route('legal.terms') }}" target="_blank" class="font-semibold text-primary-700 hover:underline">Términos y Condiciones de Servicio</a> y el <a href="{{ route('legal.privacy') }}" target="_blank" class="font-semibold text-primary-700 hover:underline">Aviso de Privacidad Integral de Datos</a> de Sublistation México.</span>
                        </label>
                        @error('terms')<p class="mt-1.5 text-xs font-medium text-tertiary-600" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <label for="marketing_opt_in" class="flex cursor-pointer items-start gap-2.5 text-[12px] leading-snug text-ink-600">
                        <input id="marketing_opt_in" name="marketing_opt_in" type="checkbox" value="1" class="auth-check mt-0.5" @checked($freshForm ? true : old('marketing_opt_in'))>
                        <span>Quiero recibir alertas de cupones de insumos en stock, novedades de prensas térmicas y plantillas vectoriales gratis por WhatsApp o Email.</span>
                    </label>
                </div>

                <button id="register-submit" type="submit" class="btn-primary w-full !py-3.5">
                    Crear Mi Cuenta Gratuita <x-icon name="arrow-right" class="h-4 w-4" />
                </button>

                <p class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-[10px] font-bold text-ink-500">
                    <span class="inline-flex items-center gap-1"><x-icon name="check" class="h-3 w-3 text-primary-600" /> Verificación Instantánea</span>
                    <span class="text-ink-300">•</span>
                    <span class="inline-flex items-center gap-1"><x-icon name="lock" class="h-3 w-3 text-secondary-600" /> Cifrado SSL 256-bit</span>
                    <span class="text-ink-300">•</span>
                    <span class="inline-flex items-center gap-1"><x-icon name="tag" class="h-3 w-3 text-tertiary" /> Sin Costos Ocultos</span>
                </p>
            </form>
        </div>

        <p class="rounded-2xl bg-primary-50 px-5 py-4 text-center text-sm text-ink-500 shadow-soft">
            ¿Ya tienes cuenta activa?
            <a id="register-login" href="{{ route('login') }}" class="font-bold text-primary-700 hover:underline">Inicia sesión aquí</a>
        </p>
    </section>
</div>
</x-auth-layout>
