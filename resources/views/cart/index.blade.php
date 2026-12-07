<x-auth-layout title="Carrito y Checkout">
<x-cart-drawer />
<x-catalog-header active="carrito" />

<main class="mx-auto max-w-[88rem] px-4 py-6 sm:px-6"
      x-data="{
          catalog: @js($catalogProducts),
          shipping: 'recoleccion',
          requiresInvoice: {{ ($user?->rfc) ? 'true' : 'false' }},
          payment: 'tarjeta',
          couponInput: '',
          appliedCoupon: '',
          couponMsg: '',
          showNotes: false,
          notes: '',
          recipientName: @js($user?->name ?? ''),
          recipientPhone: @js($user?->phone ?? ''),
          shippingAddress: @js($user?->address ?? ''),
          rfc: @js($user?->rfc ?? ''),
          razonSocial: @js($user?->razon_social ?? ''),
          regimenFiscal: @js($user?->regimen_fiscal ?? '626 - Régimen Simplificado de Confianza (RESICO)'),
          usoCfdi: @js($user?->uso_cfdi ?? 'G03 - Gastos en general'),
          submitting: false,
          errorMsg: '',
          successOrder: null,
          step2Done: false,
          step3Done: false,

          get step1Done() {
              return $store.cart.items.length > 0 || !!this.successOrder;
          },
          get stepStates() {
              const s1 = this.step1Done;
              const s2 = !!this.successOrder || (s1 && (this.step2Done || this.step3Done));
              const s3 = !!this.successOrder || (s1 && this.step3Done);
              const s4 = !!this.successOrder;
              return [s1, s2, s3, s4];
          },
          get progressPercent() {
              return this.stepStates.filter(Boolean).length * 25;
          },

          unitFor(item) {
              const prod = this.catalog[item.sku];
              const base = prod ? Number(prod.price) : Number(item.price);
              if (item.qty >= 100) return Math.round(base * 0.75 * 100) / 100;
              if (item.qty >= 50) return Math.round(base * 0.80 * 100) / 100;
              if (item.qty >= 12) return Math.round(base * 0.86 * 100) / 100;
              return base;
          },
          baseFor(item) {
              const prod = this.catalog[item.sku];
              return prod ? Number(prod.price) : Number(item.price);
          },
          get totalPieces() {
              return $store.cart.items.reduce((s, i) => s + Number(i.qty), 0);
          },
          get subtotal() {
              return $store.cart.items.reduce((s, i) => s + this.unitFor(i) * Number(i.qty), 0);
          },
          get discount() {
              let d = 0;
              if (this.appliedCoupon === 'MAYO2026' || this.appliedCoupon === 'SUBLI10') {
                  d = Math.round(this.subtotal * 0.10 * 100) / 100;
              } else if (this.totalPieces >= 12) {
                  d = Math.round(this.subtotal * 0.05 * 100) / 100;
              }
              const after = Math.max(0, this.subtotal - d);
              if (this.payment === 'spei') {
                  d += Math.round(after * 0.03 * 100) / 100;
              }
              return d;
          },
          get afterDiscount() {
              return Math.max(0, this.subtotal - this.discount);
          },
          get shippingCost() {
              if (this.shipping === 'recoleccion') return 0;
              return this.afterDiscount >= 1800 ? 0 : 180;
          },
          get grandTotal() {
              return Math.round((this.afterDiscount + this.shippingCost) * 100) / 100;
          },
          get taxAmount() {
              return Math.round((this.grandTotal * 0.16 / 1.16) * 100) / 100;
          },
          applyCoupon() {
              const code = this.couponInput.trim().toUpperCase();
              if (!code) { this.appliedCoupon = ''; this.couponMsg = ''; return; }
              if (code === 'MAYO2026' || code === 'SUBLI10') {
                  this.appliedCoupon = code;
                  this.couponMsg = 'Cupón ' + code + ' aplicado (10% OFF)';
              } else {
                  this.appliedCoupon = '';
                  this.couponMsg = 'Cupón no válido. Prueba MAYO2026.';
              }
          },
          money(v) {
              return new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v);
          },
          async submitOrder() {
              if ($store.cart.items.length === 0) return;
              this.errorMsg = '';
              this.submitting = true;
              try {
                  const res = await fetch(@js(route('cart.checkout')), {
                      method: 'POST',
                      headers: {
                          'Content-Type': 'application/json',
                          'Accept': 'application/json',
                          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                      },
                      body: JSON.stringify({
                          items: $store.cart.items.map(i => ({ sku: i.sku, qty: Number(i.qty) })),
                          shipping_method: this.shipping,
                          recipient_name: this.recipientName,
                          recipient_phone: this.recipientPhone,
                          shipping_address: this.shippingAddress,
                          requires_invoice: this.requiresInvoice,
                          rfc: this.rfc,
                          razon_social: this.razonSocial,
                          regimen_fiscal: this.regimenFiscal,
                          uso_cfdi: this.usoCfdi,
                          payment_method: this.payment,
                          coupon_code: this.appliedCoupon,
                          notes: this.notes
                      })
                  });
                  const json = await res.json();
                  if (!res.ok) {
                      this.errorMsg = json.message || 'Revisa los datos del pedido.';
                      return;
                  }
                  // Pago real con Stripe: la respuesta trae la URL
                  // de Stripe en json.redirect y hay que ir ahi
                  // en lugar de mostrar el pedido como confirmado.
                  // Solo para Stripe: los demas pedidos usan la
                  // pantalla de exito de abajo con su folio.
                  if (json.redirect && json.redirect.includes('stripe.com')) {
                      $store.cart.clear();
                      window.location.href = json.redirect;
                      return;
                  }
                  $store.cart.clear();
                  this.successOrder = json;
              } catch (e) {
                  this.errorMsg = 'No se pudo procesar el pedido. Inténtalo de nuevo.';
              } finally {
                  this.submitting = false;
              }
          }
      }">

    {{-- ===== Barra de progreso 4 pasos ===== --}}
    <div class="relative mb-5 rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
        <div class="pointer-events-none absolute left-10 right-10 top-[31px] hidden h-1.5 overflow-hidden rounded-full bg-primary-100 md:block">
            <div class="h-full rounded-full gradient-brand transition-all duration-500" :style="'width: ' + progressPercent + '%'"></div>
        </div>
        <div class="mb-3 h-1.5 w-full overflow-hidden rounded-full bg-primary-100 md:hidden">
            <div class="h-full rounded-full gradient-brand transition-all duration-500" :style="'width: ' + progressPercent + '%'"></div>
        </div>
        <div class="relative z-10 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ([
                [0, '01', 'Carrito Validado'],
                [1, '02', 'Envío & CFDI 4.0'],
                [2, '03', 'Pago Seguro'],
                [3, '04', 'A Prensa Térmica'],
            ] as [$stepIdx, $stepNum, $stepTitle])
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-extrabold ring-4 ring-white transition-colors duration-300"
                          :class="stepStates[{{ $stepIdx }}] ? 'bg-primary-700 text-white' : 'bg-primary-50 text-ink-500'"
                          x-text="stepStates[{{ $stepIdx }}] ? '✓' : '{{ $stepNum }}'">
                        {{ $stepIdx === 0 ? '✓' : $stepNum }}
                    </span>
                    <div class="rounded-lg bg-white/95 pr-2">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-ink-400">Paso {{ $stepNum }}</p>
                        <p class="font-display text-xs font-bold text-ink">{{ $stepTitle }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Banner Línea Activa ===== --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-primary-100 bg-white px-5 py-3.5 shadow-soft">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-9 w-9 rounded-lg object-cover">
            <div>
                <p class="flex items-center gap-2 text-xs font-extrabold text-ink">
                    Línea de Sublimación Activa
                    <span class="rounded bg-tertiary-50 px-2 py-0.5 text-[10px] font-bold uppercase text-tertiary">Taller TRC</span>
                </p>
                <p class="text-[11px] text-ink-500">Archivos analizados y calibrados en perfil ICC con tintas UltraChrome DS.</p>
            </div>
        </div>
        <span class="rounded-full bg-secondary-100 px-3 py-1 text-[11px] font-bold text-secondary-800">⚡ Producción Exprés: Mismo Día Hábil</span>
    </div>

    {{-- ===== Estado pedido confirmado ===== --}}
    <template x-if="successOrder">
        <div class="rounded-3xl border border-primary-200 bg-white p-8 text-center shadow-lift">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                <x-icon name="check" class="h-8 w-8" />
            </span>
            <h1 class="mt-4 font-display text-3xl font-extrabold text-ink">¡Pedido Enviado a Prensa Térmica!</h1>
            <p class="mt-2 text-sm text-ink-600">Tu folio de seguimiento es <strong class="text-primary-700" x-text="'#' + successOrder.folio"></strong> por un total de <strong x-text="'$' + money(successOrder.total) + ' MXN'"></strong>.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('account') }}" class="btn-primary">Ver Seguimiento en Mi Cuenta</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Iniciar Sesión para Seguimiento</a>
                @endauth
                <a href="{{ route('catalog') }}" class="btn-outlined">Seguir Comprando</a>
            </div>
        </div>
    </template>

    {{-- ===== Carrito vacío ===== --}}
    <template x-if="!successOrder && $store.cart.items.length === 0">
        <div class="rounded-3xl border border-dashed border-primary-200 bg-white px-6 py-16 text-center shadow-soft">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary-50 text-primary-700">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
            </span>
            <h1 class="mt-4 font-display text-2xl font-bold text-ink">Tu Carrito está vacío</h1>
            <p class="mt-1 text-sm text-ink-500">Agrega tazas, playeras, termos o stickers desde el catálogo para cotizar y enviar a taller.</p>
            <a href="{{ route('catalog') }}" class="btn-primary mt-6">Explorar Catálogo</a>
        </div>
    </template>

    {{-- ===== Contenido principal del Checkout ===== --}}
    <div x-show="!successOrder && $store.cart.items.length > 0" x-cloak class="grid gap-6 lg:grid-cols-[1.35fr_0.85fr]">

        {{-- ================= COLUMNA IZQUIERDA ================= --}}
        <div class="space-y-6">

            {{-- Artículos en Orden de Impresión --}}
            <section class="rounded-3xl border border-primary-100 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-primary-100 pb-4">
                    <div class="flex items-center gap-2.5">
                        <h1 class="font-display text-lg font-bold text-ink">Artículos en Orden de Impresión</h1>
                        <span class="rounded-md bg-primary-50 px-2.5 py-0.5 text-[11px] font-bold text-primary-700"
                              x-text="$store.cart.items.length + ' ítems / ' + totalPieces + ' piezas'"></span>
                    </div>
                    <a href="{{ route('catalog') }}" class="text-xs font-bold text-primary-700 hover:underline">+ Agregar más artículos</a>
                </div>

                <ul class="divide-y divide-primary-100">
                    <template x-for="item in $store.cart.items" :key="item.sku">
                        <li class="flex flex-col gap-4 py-4 sm:flex-row sm:items-center">
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-primary-100 bg-gradient-to-br from-primary-50 to-tertiary-50 p-2">
                                <span class="font-display text-xs font-extrabold text-primary-700" x-text="item.sku.split('-')[0]"></span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-display text-sm font-bold text-ink" x-text="item.name"></p>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px]">
                                    <span class="font-semibold text-ink-400" x-text="'SKU: ' + item.sku"></span>
                                    <span class="rounded bg-primary-50 px-2 py-0.5 font-bold text-primary-700">CMYK 300 DPI Aprobado</span>
                                </div>
                                <p class="mt-1 text-[11px] text-ink-500" x-text="'Tarifa aplicada: $' + money(unitFor(item)) + ' MXN / ' + item.unit"></p>
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                <div class="inline-flex items-center rounded-xl border border-primary-100 bg-white">
                                    <button type="button" @click="$store.cart.setQty(item.sku, item.qty - 1)" class="h-9 w-9 text-ink-600 hover:bg-primary-50" aria-label="Menos">−</button>
                                    <input type="number" min="1" :value="item.qty" @change="$store.cart.setQty(item.sku, $event.target.value)"
                                           class="h-9 w-12 border-0 p-0 text-center text-xs font-bold focus:ring-0" aria-label="Cantidad">
                                    <button type="button" @click="$store.cart.setQty(item.sku, item.qty + 1)" class="h-9 w-9 text-ink-600 hover:bg-primary-50" aria-label="Más">+</button>
                                </div>

                                <div class="w-28 text-right">
                                    <p x-show="unitFor(item) < baseFor(item)" class="text-[11px] text-ink-400 line-through"
                                       x-text="'$' + money(baseFor(item) * item.qty)"></p>
                                    <p class="font-display text-base font-extrabold text-primary-700" x-text="'$' + money(unitFor(item) * item.qty) + ' MXN'"></p>
                                    <button type="button" @click="$store.cart.remove(item.sku)" class="mt-0.5 text-[11px] font-semibold text-tertiary hover:underline">Quitar</button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>

                <div class="mt-2 rounded-xl border border-dashed border-primary-200 bg-primary-50/40 p-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-ink-600">¿Deseas enviar instrucciones especiales de planchado o empaque individual?</span>
                        <button type="button" @click="showNotes = !showNotes" class="font-bold text-primary-700 hover:underline">+ Instrucción de Taller</button>
                    </div>
                    <textarea x-show="showNotes" x-cloak x-model="notes" rows="2" placeholder="Ej. Empacar cada taza en caja individual kraft..."
                              class="mt-2 w-full rounded-xl border-primary-100 text-xs"></textarea>
                </div>
            </section>

            {{-- Método de Envío o Recolección --}}
            <section @click="step2Done = true" @input="step2Done = true" class="rounded-3xl border border-primary-100 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-ink">Método de Envío o Recolección</h2>
                    <span class="rounded-md bg-secondary-100 px-2.5 py-0.5 text-[10px] font-bold text-secondary-800">Cobertura Total MX</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <button type="button" @click="shipping = 'recoleccion'"
                            :class="shipping === 'recoleccion' ? 'border-primary-700 bg-primary-50/70 ring-1 ring-primary-300' : 'border-primary-100 bg-white'"
                            class="rounded-2xl border p-4 text-left transition">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-ink">Recolección Taller Torreón</span>
                            <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">GRATIS</span>
                        </div>
                        <p class="mt-1 text-[11px] text-ink-500">Torreón, Coahuila · Sin costo de envío</p>
                        <p class="mt-2 rounded-lg bg-white px-2.5 py-1.5 text-[10px] font-semibold text-ink-600">Blvd. Independencia #1240, Col. Centro, Torreón, Coah. · Mañana 11:30 AM</p>
                    </button>

                    <button type="button" @click="shipping = 'envio'"
                            :class="shipping === 'envio' ? 'border-primary-700 bg-primary-50/70 ring-1 ring-primary-300' : 'border-primary-100 bg-white'"
                            class="rounded-2xl border p-4 text-left transition">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-ink">Envío Exprés DHL / Estafeta</span>
                            <span class="rounded bg-primary-50 px-2 py-0.5 text-[10px] font-extrabold text-primary-700"
                                  x-text="afterDiscount >= 1800 ? 'GRATIS' : '$180 MXN'"></span>
                        </div>
                        <p class="mt-1 text-[11px] text-ink-500">Guía asegurada y empaque burbuja reforzado</p>
                        <p class="mt-2 rounded-lg bg-white px-2.5 py-1.5 text-[10px] font-semibold text-primary-700">Gratis en compras mayores a $1,800 MXN</p>
                    </button>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="checkout-name" class="mb-1 block text-xs font-semibold text-ink-700">Nombre Completo de Quien Recibe *</label>
                        <input id="checkout-name" type="text" x-model="recipientName" required class="auth-input !pl-4" placeholder="Ej. npc">
                    </div>
                    <div>
                        <label for="checkout-phone" class="mb-1 block text-xs font-semibold text-ink-700">Teléfono Móvil (Avisos WhatsApp) *</label>
                        <input id="checkout-phone" type="tel" x-model="recipientPhone" required class="auth-input !pl-4" placeholder="55 1234 5678">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="checkout-address" class="mb-1 block text-xs font-semibold text-ink-700">Calle, Número Exterior e Interior y Colonia</label>
                        <input id="checkout-address" type="text" x-model="shippingAddress" class="auth-input !pl-4" placeholder="Blvd. Independencia #1240, Col. Centro, Torreón, Coah.">
                    </div>
                </div>
            </section>

            {{-- Facturación SAT CFDI 4.0 --}}
            <section class="rounded-3xl border border-primary-100 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">Facturación Electrónica SAT (CFDI 4.0)</h2>
                        <p class="text-[11px] text-ink-500">Timbrado automático inmediato al confirmar el pago</p>
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-primary-700">
                        <input type="checkbox" x-model="requiresInvoice" class="auth-check"> Requiero Factura
                    </label>
                </div>

                <div x-show="requiresInvoice" x-transition class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">RFC Registrado ante SAT</label>
                        <input type="text" x-model="rfc" class="auth-input !pl-4 uppercase" placeholder="XAXX010101000">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Razón Social o Nombre Legal</label>
                        <input type="text" x-model="razonSocial" class="auth-input !pl-4 uppercase" placeholder="ESTUDIO CREATIVO">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Régimen Fiscal</label>
                        <select x-model="regimenFiscal" class="auth-input !pl-4">
                            <option>626 - Régimen Simplificado de Confianza (RESICO)</option>
                            <option>612 - Personas Físicas con Actividades Empresariales</option>
                            <option>601 - General de Ley Personas Morales</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Uso de CFDI</label>
                        <select x-model="usoCfdi" class="auth-input !pl-4">
                            <option>G03 - Gastos en general</option>
                            <option>G01 - Adquisición de mercancías</option>
                            <option>S01 - Sin efectos fiscales</option>
                        </select>
                    </div>
                </div>
            </section>

            {{-- Método de Pago --}}
            <section @click="step3Done = true" @input="step3Done = true" class="rounded-3xl border border-primary-100 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-ink">Método de Pago Seguro (Cifrado 256-bit)</h2>
                    <span class="text-[11px] font-bold text-tertiary">● Terminal POS activa</span>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ([
                        'tarjeta' => ['Tarjeta', 'Visa / MC / AMEX', null],
                        'mercadopago' => ['Mercado Pago', 'Saldo o Tarjetas', null],
                        'spei' => ['SPEI / CLABE', 'Transferencia directa', '3% DESC.'],
                        'oxxo' => ['Efectivo OXXO', 'Código de barras', null],
                    ] as $pKey => [$pTitle, $pSub, $pTag])
                        <button type="button" @click="payment = '{{ $pKey }}'"
                                :class="payment === '{{ $pKey }}' ? 'border-primary-700 bg-primary-50/70 ring-1 ring-primary-300' : 'border-primary-100 bg-white'"
                                class="relative rounded-2xl border p-3 text-center transition">
                            @if ($pTag)
                                <span class="absolute -top-2 right-2 rounded bg-secondary px-1.5 py-0.5 text-[9px] font-extrabold text-ink">{{ $pTag }}</span>
                            @endif
                            <p class="text-xs font-bold text-ink">{{ $pTitle }}</p>
                            <p class="mt-0.5 text-[10px] text-ink-400">{{ $pSub }}</p>
                        </button>
                    @endforeach
                </div>

                <div x-show="payment === 'tarjeta'" class="mt-4 grid gap-3 sm:grid-cols-3">
                    <div class="sm:col-span-3">
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Número de Tarjeta</label>
                        <input type="text" value="4552 •••• •••• 8821" class="auth-input !pl-4">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Titular</label>
                        <input type="text" x-model="recipientName" class="auth-input !pl-4 uppercase">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">Vencimiento</label>
                        <input type="text" value="08/28" class="auth-input !pl-4">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-ink-700">CVV</label>
                        <input type="password" value="123" class="auth-input !pl-4">
                    </div>
                </div>
            </section>
        </div>

        {{-- ================= COLUMNA DERECHA: RESUMEN ================= --}}
        <aside class="space-y-4 lg:sticky lg:top-[7.5rem] lg:self-start">
            <div class="rounded-3xl border border-primary-100 bg-white p-6 shadow-lift">
                <h2 class="font-display text-lg font-bold text-ink">Resumen de Compra</h2>

                <div class="mt-4 flex gap-2">
                    <input type="text" x-model="couponInput" placeholder="MAYO2026"
                           class="w-full rounded-xl border-primary-100 bg-primary-50 px-3 py-2 text-xs font-bold uppercase focus:bg-white">
                    <button type="button" @click="applyCoupon()" class="btn-primary !rounded-xl !px-4 !py-2 !text-xs">Aplicar</button>
                </div>
                <p x-show="couponMsg" x-text="couponMsg" class="mt-1.5 text-[11px] font-bold text-primary-700"></p>

                <dl class="mt-5 space-y-2.5 border-t border-primary-100 pt-4 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-ink-500">Subtotal (<span x-text="totalPieces"></span> piezas)</dt>
                        <dd class="font-bold text-ink" x-text="'$' + money(subtotal) + ' MXN'"></dd>
                    </div>
                    <div class="flex justify-between text-tertiary" x-show="discount > 0">
                        <dt>Descuentos aplicados</dt>
                        <dd class="font-bold" x-text="'-$' + money(discount) + ' MXN'"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-500">Costo de Envío Nacional</dt>
                        <dd class="font-bold" :class="shippingCost === 0 ? 'text-emerald-600' : 'text-ink'"
                            x-text="shippingCost === 0 ? 'ENVÍO GRATIS' : '$' + money(shippingCost) + ' MXN'"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-500">IVA Desglosado (16%)</dt>
                        <dd class="font-semibold text-ink-600" x-text="'$' + money(taxAmount) + ' MXN'"></dd>
                    </div>
                </dl>

                <div class="mt-4 flex items-baseline justify-between border-t border-primary-100 pt-4">
                    <span class="font-display text-sm font-bold text-ink">Total a Pagar</span>
                    <span id="checkout-total" class="font-display text-3xl font-extrabold text-primary-700" x-text="'$' + money(grandTotal)"></span>
                </div>
                <p class="mt-1 text-[10px] text-ink-400">Incluye impuestos, calibración de color y empaque reforzado.</p>

                <p x-show="errorMsg" x-text="errorMsg" class="mt-3 rounded-xl bg-tertiary-50 px-3 py-2 text-xs font-bold text-tertiary-600" role="alert"></p>

                <button id="checkout-submit" type="button" @click="submitOrder()" :disabled="submitting"
                        class="btn-primary mt-5 w-full !py-4 disabled:opacity-60">
                    <span x-text="submitting ? 'Enviando a Taller...' : 'Pagar y Enviar a Prensa Térmica'"></span>
                </button>
                <p class="mt-2.5 text-center text-[10px] text-ink-400">Al confirmar, tu orden pasa directamente al RIP de impresión Epson F6370.</p>
            </div>

            <div class="space-y-3 rounded-3xl border border-primary-100 bg-white p-5 text-xs shadow-soft">
                <div><p class="font-bold text-ink">100% Garantía Cero Roturas</p><p class="text-[11px] text-ink-500">Reimpresión exprés sin costo si el producto sufre daño en paquetería.</p></div>
                <div><p class="font-bold text-ink">Tintas Que No Se Desvanecen</p><p class="text-[11px] text-ink-500">Polimerización a 200°C garantizada para microondas y lavavajillas.</p></div>
                <div><p class="font-bold text-ink">Mesa de Control Directa</p><p class="text-[11px] text-ink-500">Asistencia personalizada por WhatsApp con el impresor en turno.</p></div>
            </div>
        </aside>
    </div>
</main>
</x-auth-layout>
