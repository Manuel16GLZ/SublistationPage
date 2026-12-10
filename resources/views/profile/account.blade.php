<x-auth-layout title="Mi Cuenta / Seguimiento de Pedidos">
<x-cart-drawer />
<x-catalog-header active="cuenta" />

<main class="mx-auto max-w-[88rem] px-4 py-6 sm:px-6"
      x-data="{
          tab: '{{ $errors->any() ? 'datos' : 'activos' }}',
          yearFilter: 'all',
          vaultPreview: null,
          reorderItems(items) {
              items.forEach(i => $store.cart.add({ sku: i.sku, name: i.name, price: Number(i.unit_price), unit: 'pieza' }, Number(i.quantity)));
              $store.cart.open = true;
          }
      }">

    @if (session('account_status'))
        <div class="mb-5 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-xs font-bold text-emerald-800" role="status">
            <span>{{ session('account_status') }}</span>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
        </div>
    @endif

    {{-- ================= CABECERA DEL PERFIL ================= --}}
    <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
            <div class="flex items-center gap-4">
                <form method="POST" action="{{ route('account.avatar') }}" enctype="multipart/form-data" class="shrink-0 text-center">
                    @csrf
                    <label for="avatar-upload" class="group relative block h-16 w-16 cursor-pointer overflow-hidden rounded-2xl bg-gradient-to-br from-primary-700 to-tertiary shadow-soft" title="Cambiar foto de perfil (.png / .jpg)">
                        @if ($user->avatar_path)
                            <img src="{{ asset($user->avatar_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="flex h-full w-full items-center justify-center font-display text-2xl font-extrabold uppercase text-white">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                        @endif
                        <span class="absolute inset-0 flex items-center justify-center bg-ink/60 text-[10px] font-bold text-white opacity-0 transition group-hover:opacity-100">
                            Cambiar
                        </span>
                    </label>
                    <input id="avatar-upload" type="file" name="avatar" accept=".png,.jpg,.jpeg,image/png,image/jpeg" class="sr-only" onchange="this.form.submit()">
                    <label for="avatar-upload" class="mt-1 block cursor-pointer text-[10px] font-bold text-primary-700 hover:underline">Subir foto</label>
                    @error('avatar')<p class="mt-1 text-[10px] font-bold text-tertiary-600">{{ $message }}</p>@enderror
                </form>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-display text-2xl font-extrabold text-ink">{{ $user->name }}</h1>
                        <span class="rounded-md bg-primary-700 px-2.5 py-0.5 text-[10px] font-extrabold text-white">Taller Pro Nivel 2</span>
                        <span class="rounded-md bg-secondary-100 px-2.5 py-0.5 text-[10px] font-extrabold text-secondary-800">
                            {{ $user->isNegocio() ? 'Mayoreo Preferencial' : 'Creador Independiente' }}
                        </span>
                    </div>
                    <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-ink-500">
                        <span>{{ $user->company_name ?: $user->email }}</span>
                        @if ($user->rfc)
                            <span class="text-ink-300">•</span>
                            <span>RFC: <strong class="text-ink">{{ $user->rfc }}</strong></span>
                            <span class="font-bold text-tertiary">● SAT Validado</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="rounded-2xl border border-primary-100 bg-primary-50/60 px-4 py-2.5">
                    <p class="text-[9px] font-extrabold uppercase tracking-widest text-ink-400">Monedero Sublistation</p>
                    <p class="font-display text-lg font-extrabold text-ink">${{ number_format($user->wallet_balance, 2) }} <span class="text-[10px] font-bold text-ink-400">MXN</span></p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-primary-50/60 px-4 py-2.5">
                    <p class="text-[9px] font-extrabold uppercase tracking-widest text-ink-400">Descuento Prensa Activo</p>
                    <p class="font-display text-lg font-extrabold text-primary-700">{{ $user->discount_rate }}% <span class="text-[10px] font-bold text-ink-400">OFF</span></p>
                </div>
                <a id="account-edit-btn" href="{{ route('account.edit') }}" class="btn-outlined !px-4 !py-3 !text-xs">Editar Perfil</a>
                <a href="{{ route('account.security') }}" class="btn-outlined !px-4 !py-3 !text-xs">Seguridad</a>
                <a href="{{ route('catalog') }}" class="btn-primary !px-5 !py-3">+ Nuevo Pedido</a>
            </div>
        </div>
    </section>

    {{-- ================= PESTAÑAS DE NAVEGACIÓN ================= --}}
    <div class="mt-5 flex flex-wrap gap-2" role="tablist">
        <button id="acctab-activos" type="button" @click="tab = 'activos'"
                :class="tab === 'activos' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white text-ink-600 border border-primary-100 hover:border-primary-300'"
                class="rounded-xl px-4 py-2.5 text-xs font-bold transition">
            Mis Pedidos Activos ({{ $activeOrders->count() }})
        </button>
        <button id="acctab-historial" type="button" @click="tab = 'historial'"
                :class="tab === 'historial' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white text-ink-600 border border-primary-100 hover:border-primary-300'"
                class="rounded-xl px-4 py-2.5 text-xs font-bold transition">
            Historial y Facturas SAT ({{ $historyOrders->count() }})
        </button>
        <button id="acctab-boveda" type="button" @click="tab = 'boveda'"
                :class="tab === 'boveda' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white text-ink-600 border border-primary-100 hover:border-primary-300'"
                class="rounded-xl px-4 py-2.5 text-xs font-bold transition">
            Bóveda de Diseños ({{ $vaultItems->count() }})
        </button>
        <button id="acctab-datos" type="button" @click="tab = 'datos'"
                :class="tab === 'datos' ? 'bg-primary-700 text-white shadow-soft' : 'bg-white text-ink-600 border border-primary-100 hover:border-primary-300'"
                class="rounded-xl px-4 py-2.5 text-xs font-bold transition">
            Datos Fiscales y Domicilio Taller
        </button>
    </div>

    {{-- ================= TAB 1: PEDIDOS ACTIVOS ================= --}}
    <section x-show="tab === 'activos'" class="mt-5 space-y-6">
        @forelse ($activeOrders as $order)
            <article class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-primary-100 pb-5">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 rounded-xl object-cover">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-lg font-extrabold text-ink">Folio #{{ $order->folio }}</h2>
                                <span class="rounded-full bg-tertiary-50 px-2.5 py-0.5 text-[10px] font-extrabold text-tertiary">● En Prensa Térmica Activa</span>
                            </div>
                            <p class="mt-0.5 text-xs text-ink-500">
                                Ingresado: {{ $order->created_at->format('d M Y · h:i A') }} · Entrega estimada: <strong class="text-ink">{{ $order->estimated_delivery }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-ink-400">Monto Total POS</p>
                            <p class="font-display text-2xl font-extrabold text-ink">${{ number_format($order->total, 2) }} <span class="text-xs font-bold text-ink-400">MXN</span></p>
                        </div>
                        <a href="{{ route('home') }}#contacto" class="btn !bg-tertiary !px-4 !py-2.5 !text-xs text-white hover:!bg-tertiary-600">WhatsApp Operador</a>
                    </div>
                </div>

                {{-- Timeline 5 pasos --}}
                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ([
                        [1, 'Orden & Pago Acreditado', 'Validación bancaria inmediata completada.'],
                        [2, 'Revisión Técnica CMYK', 'Perfil ICC aprobado sin desajustes de color.'],
                        [3, 'Prensado Térmico (200°C)', 'Transferencia de tinta directa en prensa industrial a 3.6 bares.'],
                        [4, 'Control de Calidad', 'Inspección de brillo cerámico y empaque anti-roturas.'],
                        [5, 'Ruta Exprés Torreón', 'Guía asignada: '.($order->tracking_code ?? 'Por asignar')],
                    ] as [$sNum, $sTitle, $sDesc])
                        @php
                            $state = $order->step > $sNum ? 'done' : ($order->step === $sNum ? 'now' : 'next');
                        @endphp
                        <div class="rounded-2xl border p-4 {{ $state === 'now' ? 'border-tertiary-300 bg-tertiary-50/40' : 'border-primary-100 bg-primary-50/30' }}">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-extrabold {{ $state === 'done' ? 'bg-primary-700 text-white' : ($state === 'now' ? 'bg-tertiary text-white' : 'bg-white text-ink-400 border border-primary-100') }}">
                                    {{ $state === 'done' ? '✓' : $sNum }}
                                </span>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $state === 'now' ? 'text-tertiary' : 'text-ink-400' }}">
                                    {{ $state === 'done' ? 'Paso '.$sNum.' · Completado' : ($state === 'now' ? 'En Proceso Ahora' : 'Paso '.$sNum.' · Siguiente') }}
                                </span>
                            </div>
                            <h3 class="mt-2.5 font-display text-sm font-bold text-ink">{{ $sTitle }}</h3>
                            <p class="mt-1 text-[11px] leading-snug text-ink-500">{{ $sDesc }}</p>
                            @if ($state === 'now')
                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-tertiary-100">
                                    <div class="h-full w-[78%] rounded-full bg-tertiary"></div>
                                </div>
                                <p class="mt-1 text-[10px] font-bold text-tertiary">Horno 188°C / 200°C · 78%</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Detalle del lote de producción (ancho completo) --}}
                <div class="mt-6 flex flex-col rounded-2xl border border-primary-100 bg-white p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="font-display text-sm font-bold text-ink">Detalle del Lote de Producción</h3>
                            <span class="text-xs font-bold text-tertiary">{{ $order->items->count() }} Conceptos · {{ $order->items->sum('quantity') }} Unidades</span>
                        </div>

                        <ul class="divide-y divide-primary-100">
                            @foreach ($order->items as $item)
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 rounded-xl bg-primary-50 p-1.5">
                                            <x-catalog-art :type="$item->art" tone="blue" :base="$item->base_color" />
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-ink">{{ $item->name }}</p>
                                            <p class="text-[11px] text-ink-500">{{ $item->technique_label }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-extrabold text-ink">{{ $item->quantity }} pzas · ${{ number_format($item->line_total, 2) }}</p>
                                        <span class="inline-block rounded bg-secondary-100 px-2 py-0.5 text-[10px] font-bold text-secondary-800">{{ $item->stage_label }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto flex flex-wrap justify-end gap-2 border-t border-primary-100 pt-4">
                            <button type="button" @click="$store.cart.notify('Factura CFDI 4.0 de #{{ $order->folio }} lista (PDF y XML)')"
                                    class="btn-secondary !py-2 !text-xs">Factura SAT (PDF & XML)</button>
                            <button type="button" @click="reorderItems(@js($order->items))"
                                    class="btn-outlined !py-2 !text-xs">Duplicar Orden</button>
                            <a href="{{ route('catalog') }}" class="btn-primary !py-2 !text-xs">Subir Arte para Repetición</a>
                        </div>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-primary-200 bg-white p-12 text-center">
                <p class="font-display text-lg font-bold text-ink">No tienes pedidos activos en prensa ahora mismo</p>
                <p class="mt-1 text-xs text-ink-500">Explora el catálogo y envía tu próximo lote a producción.</p>
                <a href="{{ route('catalog') }}" class="btn-primary mt-5">Ir al Catálogo</a>
            </div>
        @endforelse
    </section>

    {{-- ================= TAB 2: HISTORIAL ================= --}}
    <section x-show="tab === 'historial' || tab === 'activos'" class="mt-6 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">Historial de Pedidos Anteriores</h2>
                <p class="text-xs text-ink-500">Descarga comprobantes fiscales y repite tirajes con un solo clic.</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="font-semibold text-ink-400">Filtrar:</span>
                <select x-model="yearFilter" class="rounded-xl border-primary-100 bg-primary-50 py-1.5 pl-3 pr-8 text-xs font-bold text-ink-700">
                    <option value="all">Todos los pedidos ({{ $historyOrders->count() }})</option>
                    <option value="2026">Año 2026</option>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-primary-100 text-[10px] font-extrabold uppercase tracking-wider text-ink-400">
                        <th class="py-3 pr-4">Folio / Fecha</th>
                        <th class="py-3 pr-4">Artículos & Técnicas</th>
                        <th class="py-3 pr-4">Total MXN</th>
                        <th class="py-3 pr-4">Estatus SAT & Entrega</th>
                        <th class="py-3 text-right">Acción Rápida</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-100">
                    @foreach ($historyOrders as $hist)
                        <tr>
                            <td class="py-3.5 pr-4">
                                <p class="font-display font-bold text-ink">#{{ $hist->folio }}</p>
                                <p class="text-[11px] text-ink-400">{{ $hist->created_at->format('d M Y · H:i') }}</p>
                            </td>
                            <td class="py-3.5 pr-4">
                                <p class="font-bold text-ink">{{ $hist->items->first()?->name ?? 'Pedido personalizado' }}</p>
                                <p class="text-[11px] text-ink-500">{{ $hist->items->first()?->technique_label }}</p>
                            </td>
                            <td class="py-3.5 pr-4">
                                <p class="font-display font-extrabold text-ink">${{ number_format($hist->total, 2) }}</p>
                                <p class="text-[10px] uppercase text-ink-400">{{ $hist->payment_method }}</p>
                            </td>
                            <td class="py-3.5 pr-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">✓ Entregado</span>
                                    <span class="rounded bg-primary-50 px-2 py-0.5 text-[10px] font-bold text-primary-700">Facturado CFDI 4.0</span>
                                </div>
                            </td>
                            <td class="py-3.5 text-right">
                                <button type="button" @click="reorderItems(@js($hist->items))"
                                        class="btn-accent !rounded-lg !px-3.5 !py-2 !text-[11px]">⚡ Reordenar 1 Clic</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ================= TAB 3: BÓVEDA DE DISEÑOS ================= --}}
    <section x-show="tab === 'boveda' || tab === 'activos'" class="mt-6 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="flex items-center gap-2 font-display text-lg font-bold text-ink">
                    Bóveda de Diseños
                    <span class="rounded bg-tertiary-50 px-2 py-0.5 text-[10px] font-extrabold text-tertiary">{{ $vaultItems->count() }} guardados</span>
                </h2>
                <p class="text-xs text-ink-500">Imágenes que has subido para personalizar tus productos. Revisa el detalle del producto o elimina los que ya no necesites.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($vaultItems as $v)
                @php
                    $prodName = $v->product_name ?? $v->product?->name ?? 'Diseño personalizado';
                    $prodSku = $v->product_sku ?? $v->product?->sku ?? $v->dimension_tag;
                    $prodSlug = $v->product_slug ?? $v->product?->slug;
                    $imgUrl = $v->image_path ? asset($v->image_path) : null;
                @endphp
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-primary-100 bg-white shadow-soft">
                    <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-primary-50 via-white to-tertiary-50/50 p-3">
                        @if ($imgUrl)
                            <button type="button"
                                    @click="vaultPreview = { url: @js($imgUrl), filename: @js($v->filename), product: @js($prodName), sku: @js($prodSku), color: @js($v->color_label) }"
                                    class="block h-full w-full cursor-zoom-in overflow-hidden rounded-xl bg-white p-2 shadow-sm">
                                <img src="{{ $imgUrl }}" alt="{{ $v->filename }}" class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-105">
                            </button>
                        @else
                            <x-catalog-art :type="$v->art" :tone="$v->tone" base="blanco" />
                        @endif
                        @if ($prodSku)
                            <span class="pointer-events-none absolute left-3 top-3 rounded bg-ink/85 px-2 py-0.5 text-[10px] font-bold text-white">{{ $prodSku }}</span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-primary-700">Producto personalizado</p>
                        <h3 class="mt-0.5 line-clamp-2 font-display text-sm font-bold leading-snug text-ink">{{ $prodName }}</h3>
                        <p class="mt-1 truncate text-[11px] font-semibold text-ink-600" title="{{ $v->filename }}">Archivo: {{ $v->filename }}</p>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] text-ink-400">
                            @if ($v->color_label)
                                <span>Color: <strong class="text-ink-600">{{ $v->color_label }}</strong></span>
                            @endif
                            <span>{{ $v->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-primary-100 pt-3">
                            @if ($prodSlug)
                                <a href="{{ route('catalog.show', $prodSlug) }}" class="btn-outlined !rounded-lg !px-3 !py-1.5 !text-[11px]">Ver Producto</a>
                            @else
                                <a href="{{ route('catalog') }}" class="btn-outlined !rounded-lg !px-3 !py-1.5 !text-[11px]">Ir al Catálogo</a>
                            @endif
                            <form method="POST" action="{{ route('account.vault.destroy', $v) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-[11px] font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-primary-200 bg-primary-50/30 p-10 text-center">
                    <p class="font-display text-base font-bold text-ink">Aún no tienes diseños en tu Bóveda</p>
                    <p class="mt-1 text-xs text-ink-500">Cada imagen que subas al personalizar un producto en el catálogo se guardará aquí automáticamente.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary mt-4 !text-xs">Explorar Catálogo</a>
                </div>
            @endforelse
        </div>

        {{-- Modal de vista ampliada de diseño --}}
        <div x-show="vaultPreview" x-cloak x-transition.opacity @click.self="vaultPreview = null" @keydown.escape.window="vaultPreview = null"
             class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/80 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Detalle del diseño">
            <div class="relative w-full max-w-2xl overflow-hidden rounded-3xl bg-white p-6 shadow-2xl">
                <button type="button" @click="vaultPreview = null"
                        class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-primary-50 text-ink-700 hover:bg-primary-700 hover:text-white"
                        aria-label="Cerrar">✕</button>
                <template x-if="vaultPreview">
                    <div>
                        <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-primary-50/50 p-4">
                            <img :src="vaultPreview.url" :alt="vaultPreview.filename" class="h-full w-full object-contain">
                        </div>
                        <div class="mt-4">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-primary-700" x-text="vaultPreview.sku || 'Diseño personalizado'"></p>
                            <h3 class="mt-0.5 font-display text-lg font-bold text-ink" x-text="vaultPreview.product"></h3>
                            <p class="mt-1 text-xs text-ink-500">
                                Archivo: <strong class="text-ink" x-text="vaultPreview.filename"></strong>
                                <span x-show="vaultPreview.color" x-text="' · Color: ' + vaultPreview.color"></span>
                            </p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- ================= TAB 4: DATOS FISCALES ================= --}}
    <section x-show="tab === 'datos'" x-cloak class="mt-5 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft sm:p-8">
        <h2 class="font-display text-xl font-bold text-ink">Datos Fiscales y Domicilio de Taller</h2>
        <p class="mt-1 text-xs text-ink-500">Esta información se precarga automáticamente en el carrito y en tu facturación CFDI 4.0.</p>

        <form method="POST" action="{{ route('account.fiscal') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
            @csrf
            @method('PATCH')

            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Nombre de Contacto *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="auth-input !pl-4">
                @error('name')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Teléfono / WhatsApp *</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="auth-input !pl-4">
                @error('phone')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Estado de la República *</label>
                <select name="state" required class="auth-input !pl-4">
                    @foreach ($states as $st)
                        <option value="{{ $st }}" @selected(old('state', $user->state) === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Nombre Comercial / Estudio</label>
                <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" class="auth-input !pl-4">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">RFC</label>
                <input type="text" name="rfc" value="{{ old('rfc', $user->rfc) }}" class="auth-input !pl-4 uppercase">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Razón Social</label>
                <input type="text" name="razon_social" value="{{ old('razon_social', $user->razon_social) }}" class="auth-input !pl-4 uppercase">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Régimen Fiscal</label>
                <input type="text" name="regimen_fiscal" value="{{ old('regimen_fiscal', $user->regimen_fiscal) }}" class="auth-input !pl-4">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-ink-700">Uso de CFDI</label>
                <input type="text" name="uso_cfdi" value="{{ old('uso_cfdi', $user->uso_cfdi) }}" class="auth-input !pl-4">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-semibold text-ink-700">Dirección de Entrega / Taller</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}" class="auth-input !pl-4">
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button id="save-fiscal" type="submit" class="btn-primary !px-8">Guardar Cambios</button>
            </div>
        </form>
    </section>
</main>
</x-auth-layout>
