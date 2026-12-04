<x-auth-layout title="Editar Perfil">
<x-cart-drawer />
<x-catalog-header active="cuenta" />

<main class="mx-auto max-w-5xl px-4 py-6 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-primary-700">Configuración de Cuenta</p>
            <h1 class="mt-1 font-display text-2xl font-extrabold text-ink sm:text-3xl">Editar Perfil de Usuario</h1>
            <p class="mt-1 text-xs text-ink-500">Consulta y actualiza tu foto, información personal, datos fiscales CFDI 4.0 y contraseña.</p>
        </div>
        <a id="back-to-account" href="{{ route('account') }}" class="btn-outlined !rounded-xl !py-2.5 !text-xs">← Volver a Mi Perfil</a>
    </div>

    @if (session('account_status'))
        <div class="mb-5 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-xs font-bold text-emerald-800" role="status">
            <span>{{ session('account_status') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
        </div>
    @endif

    <div class="space-y-6">

        {{-- ================= APARTADO 1: FOTO Y RESUMEN DE CUENTA ================= --}}
        <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
            <div class="border-b border-primary-100 pb-3">
                <h2 class="font-display text-base font-bold text-ink">1. Foto de Perfil y Resumen de Cuenta</h2>
            </div>

            <div class="mt-5 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                <form method="POST" action="{{ route('account.avatar') }}" enctype="multipart/form-data" class="flex items-center gap-4">
                    @csrf
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-gradient-to-br from-primary-700 to-tertiary text-white shadow-soft">
                        @if ($user->avatar_path)
                            <img src="{{ asset($user->avatar_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="flex h-full w-full items-center justify-center font-display text-2xl font-extrabold uppercase">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                        @endif
                    </div>
                    <div>
                        <label for="edit-avatar-input" class="cursor-pointer rounded-xl bg-primary-50 px-4 py-2 text-xs font-bold text-primary-700 transition hover:bg-primary-700 hover:text-white">
                            Cambiar Foto (.png / .jpg)
                        </label>
                        <input id="edit-avatar-input" type="file" name="avatar" accept=".png,.jpg,.jpeg,image/png,image/jpeg" class="sr-only" onchange="this.form.submit()">
                        <p class="mt-2 text-[11px] text-ink-400">Formato PNG o JPG · Máximo 2 MB.</p>
                        @error('avatar')<p class="mt-1 text-xs font-bold text-tertiary-600">{{ $message }}</p>@enderror
                    </div>
                </form>

                <dl class="grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                    <div class="rounded-2xl border border-primary-100 bg-primary-50/40 px-3.5 py-2.5">
                        <dt class="text-[10px] font-bold uppercase text-ink-400">Rol</dt>
                        <dd class="mt-0.5 font-bold uppercase text-primary-700">{{ $user->role }}</dd>
                    </div>
                    <div class="rounded-2xl border border-primary-100 bg-primary-50/40 px-3.5 py-2.5">
                        <dt class="text-[10px] font-bold uppercase text-ink-400">Monedero</dt>
                        <dd class="mt-0.5 font-bold text-ink">${{ number_format($user->wallet_balance, 2) }}</dd>
                    </div>
                    <div class="rounded-2xl border border-primary-100 bg-primary-50/40 px-3.5 py-2.5">
                        <dt class="text-[10px] font-bold uppercase text-ink-400">Descuento</dt>
                        <dd class="mt-0.5 font-bold text-tertiary">{{ $user->discount_rate }}% OFF</dd>
                    </div>
                    <div class="rounded-2xl border border-primary-100 bg-primary-50/40 px-3.5 py-2.5">
                        <dt class="text-[10px] font-bold uppercase text-ink-400">Miembro desde</dt>
                        <dd class="mt-0.5 font-bold text-ink">{{ $user->created_at?->format('d M Y') }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- ================= APARTADOS 2 Y 3: DATOS PERSONALES + FISCALES ================= --}}
        <form method="POST" action="{{ route('account.update') }}" class="space-y-6">
            @csrf
            @method('PATCH')

            {{-- Apartado 2: Información Personal y Contacto --}}
            <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
                <div class="border-b border-primary-100 pb-3">
                    <h2 class="font-display text-base font-bold text-ink">2. Información Personal y Contacto</h2>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-name" class="mb-1 block text-xs font-semibold text-ink-700">Nombre Completo *</label>
                        <input id="edit-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="auth-input !pl-4">
                        @error('name')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="edit-email" class="mb-1 block text-xs font-semibold text-ink-700">Correo Electrónico *</label>
                        <input id="edit-email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="auth-input !pl-4">
                        @error('email')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="edit-phone" class="mb-1 block text-xs font-semibold text-ink-700">WhatsApp / Teléfono Móvil *</label>
                        <input id="edit-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="auth-input !pl-4">
                        @error('phone')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="edit-state" class="mb-1 block text-xs font-semibold text-ink-700">Estado de la República *</label>
                        <select id="edit-state" name="state" required class="auth-input !pl-4">
                            @foreach ($states as $st)
                                <option value="{{ $st }}" @selected(old('state', $user->state) === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('state')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="edit-type" class="mb-1 block text-xs font-semibold text-ink-700">Tipo de Cuenta *</label>
                        <select id="edit-type" name="account_type" required class="auth-input !pl-4">
                            <option value="personal" @selected(old('account_type', $user->account_type) === 'personal')>Personal / Independiente</option>
                            <option value="negocio" @selected(old('account_type', $user->account_type) === 'negocio')>Negocio / Tienda / Taller</option>
                        </select>
                    </div>

                    <div class="flex items-end pb-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-ink-700">
                            <input type="checkbox" name="marketing_opt_in" value="1" class="auth-check" @checked(old('marketing_opt_in', $user->marketing_opt_in))>
                            Recibir alertas de cupones y plantillas gratis
                        </label>
                    </div>
                </div>
            </section>

            {{-- Apartado 3: Datos Fiscales y Domicilio --}}
            <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
                <div class="border-b border-primary-100 pb-3">
                    <h2 class="font-display text-base font-bold text-ink">3. Datos Fiscales (CFDI 4.0) y Domicilio de Entrega</h2>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit-company" class="mb-1 block text-xs font-semibold text-ink-700">Nombre Comercial / Estudio</label>
                        <input id="edit-company" type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="auth-input !pl-4">
                    </div>

                    <div>
                        <label for="edit-rfc" class="mb-1 block text-xs font-semibold text-ink-700">RFC</label>
                        <input id="edit-rfc" type="text" name="rfc" value="{{ old('rfc', $user->rfc) }}" class="auth-input !pl-4 uppercase">
                    </div>

                    <div>
                        <label for="edit-razon" class="mb-1 block text-xs font-semibold text-ink-700">Razón Social</label>
                        <input id="edit-razon" type="text" name="razon_social" value="{{ old('razon_social', $user->razon_social) }}" class="auth-input !pl-4 uppercase">
                    </div>

                    <div>
                        <label for="edit-regimen" class="mb-1 block text-xs font-semibold text-ink-700">Régimen Fiscal</label>
                        <input id="edit-regimen" type="text" name="regimen_fiscal" value="{{ old('regimen_fiscal', $user->regimen_fiscal) }}" class="auth-input !pl-4">
                    </div>

                    <div>
                        <label for="edit-cfdi" class="mb-1 block text-xs font-semibold text-ink-700">Uso de CFDI</label>
                        <input id="edit-cfdi" type="text" name="uso_cfdi" value="{{ old('uso_cfdi', $user->uso_cfdi) }}" class="auth-input !pl-4">
                    </div>

                    <div>
                        <label for="edit-address" class="mb-1 block text-xs font-semibold text-ink-700">Dirección de Entrega / Taller</label>
                        <input id="edit-address" type="text" name="address" value="{{ old('address', $user->address) }}" class="auth-input !pl-4">
                    </div>
                </div>

                <div class="mt-6 flex justify-end border-t border-primary-100 pt-4">
                    <button id="save-profile-btn" type="submit" class="btn-primary !px-8">Guardar Información del Perfil</button>
                </div>
            </section>
        </form>

        {{-- ================= APARTADO 4: SEGURIDAD Y CONTRASEÑA ================= --}}
        <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
            <div class="border-b border-primary-100 pb-3">
                <h2 class="font-display text-base font-bold text-ink">4. Seguridad y Contraseña</h2>
            </div>

            @if (session('password_status'))
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-800" role="status">
                    {{ session('password_status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('account.password') }}" class="mt-5 grid gap-4 sm:grid-cols-3">
                @csrf
                @method('PUT')

                <div>
                    <label for="cur-pw" class="mb-1 block text-xs font-semibold text-ink-700">Contraseña Actual *</label>
                    <input id="cur-pw" type="password" name="current_password" required class="auth-input !pl-4">
                    @error('current_password')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="new-pw" class="mb-1 block text-xs font-semibold text-ink-700">Nueva Contraseña *</label>
                    <input id="new-pw" type="password" name="password" required class="auth-input !pl-4">
                    @error('password')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="conf-pw" class="mb-1 block text-xs font-semibold text-ink-700">Confirmar Nueva Contraseña *</label>
                    <input id="conf-pw" type="password" name="password_confirmation" required class="auth-input !pl-4">
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button id="save-password-btn" type="submit" class="btn-secondary !px-6">Actualizar Contraseña</button>
                </div>
            </form>
        </section>

    </div>
</main>
</x-auth-layout>
