@php
    use App\Models\Product;

    $catSlug = $product->category->slug;
    $navActive = match ($catSlug) {
        'tazas', 'termos' => 'tazas',
        'camisetas', 'sudaderas' => 'textil',
        'stickers' => 'stickers',
        default => 'catalogo',
    };

    $badgeCls = [
        'primary' => 'bg-primary-700 text-white',
        'secondary' => 'bg-secondary text-ink',
        'tertiary' => 'bg-tertiary text-white',
    ];

    $colorNames = collect(Product::COLORS)->map(fn ($c) => $c[0])->all();
    $colorHexes = collect(Product::COLORS)->map(fn ($c) => $c[1])->all();

    $thumbs = [
        ['label' => 'Vista Frontal', 'angle' => 'front', 'bg' => 'from-primary-50 via-white to-tertiary-50/70'],
        ['label' => 'Vista Lateral', 'angle' => 'side', 'bg' => 'from-tertiary-50 via-white to-secondary-50'],
        ['label' => 'Vista Trasera', 'angle' => 'back', 'bg' => 'from-secondary-50 via-white to-primary-50'],
        ['label' => 'Empaque Individual', 'angle' => 'front', 'bg' => 'from-ink-50 via-white to-primary-50'],
    ];
@endphp
<x-auth-layout :title="$product->name">
<x-cart-drawer />
<x-catalog-header :active="$navActive" />

<main class="mx-auto max-w-[88rem] px-4 py-6 sm:px-6"
      x-data="{
          qty: 1,
          tiers: @js($tiers),
          color: @js($product->base_color),
          colorNames: @js($colorNames),
          mode: 'archivo',
          thumb: 0,
          lightbox: false,
          tab: 'ficha',
          fileName: '',
          artPreviewUrl: '',
          vaultSaving: false,
          vaultSaved: false,
          vaultError: '',
          reviewOpen: false,
          get activeTierIndex() {
              if (this.qty >= 100) return 3;
              if (this.qty >= 50) return 2;
              if (this.qty >= 12) return 1;
              return 0;
          },
          async onArtFile(e) {
              const f = e.target.files[0];
              if (!f) {
                  this.fileName = '';
                  this.artPreviewUrl = '';
                  this.vaultSaved = false;
                  this.vaultError = '';
                  return;
              }
              this.fileName = f.name;
              this.vaultSaved = false;
              this.vaultError = '';
              if (f.type.startsWith('image/')) {
                  this.artPreviewUrl = URL.createObjectURL(f);
                  @auth
                  this.vaultSaving = true;
                  try {
                      const fd = new FormData();
                      fd.append('image', f);
                      fd.append('product_id', @js($product->id));
                      fd.append('color_label', this.colorNames[this.color] || this.color);
                      const res = await fetch(@js(route('account.vault.upload')), {
                          method: 'POST',
                          headers: {
                              'Accept': 'application/json',
                              'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                          },
                          body: fd
                      });
                      if (res.ok) {
                          this.vaultSaved = true;
                      } else {
                          const err = await res.json().catch(() => ({}));
                          this.vaultError = err.message || 'No se pudo guardar en tu Bóveda de Diseños.';
                      }
                  } catch (err) {
                      this.vaultError = 'No se pudo guardar en tu Bóveda de Diseños.';
                  } finally {
                      this.vaultSaving = false;
                  }
                  @endauth
              } else {
                  this.artPreviewUrl = '';
              }
          },
          get unitPrice() {
              return this.tiers[this.activeTierIndex].price;
          },
          get subtotal() {
              return this.unitPrice * this.qty;
          },
          money(v) {
              return new Intl.NumberFormat('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v);
          },
          addToCart(openDrawer = false) {
              $store.cart.add({
                  sku: @js($product->sku),
                  name: @js($product->name) + ' (' + (this.colorNames[this.color] || this.color) + ')',
                  price: this.unitPrice,
                  unit: @js($product->price_unit)
              }, this.qty);
              if (openDrawer) $store.cart.open = true;
          },
          submitReview() {
              if (!this.newReview.author.trim() || !this.newReview.text.trim()) return;
              this.reviews.unshift({
                  author: this.newReview.author.trim(),
                  company: 'Cliente Verificado',
                  date: 'Justo ahora',
                  rating: 5,
                  text: this.newReview.text.trim(),
                  meta: (this.colorNames[this.color] || 'Estándar') + ' · Compra reciente'
              });
              this.newReview = { author: '', text: '' };
              this.reviewOpen = false;
              this.reviewSent = true;
          }
      }">

    {{-- ===== Breadcrumb ===== --}}
    <nav class="mb-5 flex flex-wrap items-center gap-2 text-xs text-ink-500" aria-label="Ruta de navegación">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-primary-700">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
            Inicio
        </a>
        <span class="text-ink-300">›</span>
        <a href="{{ route('catalog') }}" class="hover:text-primary-700">Catálogo</a>
        <span class="text-ink-300">›</span>
        <a href="{{ route('catalog', ['category' => $catSlug]) }}" class="hover:text-primary-700">{{ $product->category->name }}</a>
        <span class="text-ink-300">›</span>
        <span class="font-semibold text-ink">{{ $product->name }}</span>
    </nav>

    {{-- ================= SECCIÓN PRINCIPAL ================= --}}
    <div class="grid gap-8 lg:grid-cols-[1.02fr_1fr]">

        {{-- ===== IZQUIERDA: GALERÍA ===== --}}
        <section aria-label="Galería del producto">
            <div class="rounded-3xl border border-primary-100 bg-white p-4 shadow-soft sm:p-6">
                <div class="relative aspect-[5/4] overflow-hidden rounded-2xl bg-gradient-to-br transition-colors duration-300"
                     :class="[
                         thumb === 0 ? 'from-primary-50 via-white to-tertiary-50/70' : '',
                         thumb === 1 ? 'from-tertiary-50 via-white to-secondary-50' : '',
                         thumb === 2 ? 'from-secondary-50 via-white to-primary-50' : '',
                         thumb === 3 ? 'from-ink-50 via-white to-primary-50' : ''
                     ]">

                    {{-- Insignias superiores --}}
                    <div class="absolute left-3.5 top-3.5 z-10 flex flex-wrap gap-1.5">
                        @if ($product->badge)
                            <span class="rounded-md px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide shadow-soft {{ $badgeCls[$product->badge_style] ?? $badgeCls['primary'] }}">
                                {{ $product->badge }}
                            </span>
                        @endif
                        <span class="rounded-md bg-ink px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-white shadow-soft">
                            Alta Definición HD
                        </span>
                    </div>

                    <span class="absolute right-3.5 top-3.5 z-10 inline-flex items-center gap-1 rounded-md bg-white/95 px-2.5 py-1 text-[10px] font-bold text-ink-700 shadow-soft">
                        <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                        {{ $specs['temp'] }} · {{ $product->technique_label }}
                    </span>

                    {{-- Ilustración / foto subida según vista del carrusel (clic para ampliar) --}}
                    <button id="detail-zoom-btn" type="button" @click="lightbox = true"
                            class="group/zoom relative block h-full w-full cursor-zoom-in p-6 text-left focus:outline-none"
                            aria-label="Ampliar imagen del producto">
                        <div class="h-full w-full transition-transform duration-500 group-hover/zoom:scale-105"
                             :class="{ 'scale-95': thumb === 3 }">
                            @if ($product->image_path)
                                <img x-show="thumb === 0 || thumb === 3" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full rounded-2xl object-cover">
                                <div x-show="thumb === 1" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$product->base_color" angle="side" /></div>
                                <div x-show="thumb === 2" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$product->base_color" angle="back" /></div>
                            @else
                                @foreach (array_keys(Product::COLORS) as $cSlug)
                                    <div x-show="color === '{{ $cSlug }}'" class="h-full w-full" @if ($cSlug !== $product->base_color) x-cloak @endif>
                                        <div x-show="thumb === 0 || thumb === 3" class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="front" /></div>
                                        <div x-show="thumb === 1" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="side" /></div>
                                        <div x-show="thumb === 2" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="back" /></div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        {{-- Superposición de la imagen personalizada si el usuario subió una --}}
                        <template x-if="artPreviewUrl && thumb === 0">
                            <img :src="artPreviewUrl" alt="Vista previa personalizada"
                                 class="pointer-events-none absolute left-1/2 top-1/2 h-24 w-24 -translate-x-1/2 -translate-y-1/2 rounded-lg object-contain opacity-95 shadow-soft ring-2 ring-white/80">
                        </template>

                        <span class="absolute bottom-3 right-3 rounded-lg bg-white/95 px-2.5 py-1 text-[10px] font-bold text-ink-600 shadow-soft">
                            🔍 Clic para ampliar
                        </span>
                    </button>
                </div>

                <div class="mt-3 flex items-center justify-between text-[11px] text-ink-400">
                    <span>Haz clic en la imagen para ampliarla</span>
                    <span class="font-bold text-ink-600">SKU: {{ $product->sku }}</span>
                </div>

                {{-- Miniaturas --}}
                <div class="mt-4 grid grid-cols-4 gap-3">
                    @foreach ($thumbs as $idx => $t)
                        <button type="button" id="thumb-{{ $idx }}" @click="thumb = {{ $idx }}"
                                :class="thumb === {{ $idx }} ? 'border-primary-700 ring-2 ring-primary-200' : 'border-primary-100 hover:border-primary-300'"
                                class="overflow-hidden rounded-xl border bg-white text-left transition">
                            <div class="aspect-[4/3] bg-gradient-to-br {{ $t['bg'] }} p-2">
                                <x-product-visual :product="$product" :angle="$t['angle']" />
                            </div>
                            <p class="truncate border-t border-primary-50 px-2 py-1.5 text-center text-[10px] font-bold text-ink-600">{{ $t['label'] }}</p>
                        </button>
                    @endforeach
                </div>

                {{-- 3 tarjetas de características rápidas --}}
                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-primary-100 bg-primary-50/40 p-3 text-center">
                        <p class="text-[11px] font-bold text-primary-700">Capa SubliHD</p>
                        <p class="mt-0.5 text-[10px] text-ink-500">+1,200 ciclos</p>
                    </div>
                    <div class="rounded-xl border border-primary-100 bg-primary-50/40 p-3 text-center">
                        <p class="text-[11px] font-bold text-ink">{{ $product->technique_label }}</p>
                        <p class="mt-0.5 text-[10px] text-ink-500">1440 DPI reales</p>
                    </div>
                    <div class="rounded-xl border border-primary-100 bg-primary-50/40 p-3 text-center">
                        <p class="text-[11px] font-bold text-tertiary">Cero Relieve</p>
                        <p class="mt-0.5 text-[10px] text-ink-500">Garantía 100%</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== DERECHA: COMPRA Y CONFIGURACIÓN ===== --}}
        <section class="rounded-3xl border border-primary-100 bg-white p-6 shadow-soft sm:p-8" aria-label="Configuración y compra">
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-secondary-100 px-3 py-1 text-[10px] font-extrabold text-secondary-800">100% Hecho e Impreso en México</span>
                <span class="rounded-full bg-tertiary-50 px-3 py-1 text-[10px] font-extrabold text-tertiary-600">{{ $specs['material'] }}</span>
                <span class="rounded-full bg-primary-50 px-3 py-1 text-[10px] font-extrabold text-primary-700">{{ $product->category->name }}</span>
            </div>

            <h1 class="mt-4 font-display text-2xl font-extrabold leading-tight text-ink sm:text-3xl">{{ $product->name }}</h1>

            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex flex-wrap items-center gap-2 text-ink-500">
                    <span>SKU: <strong class="text-ink">{{ $product->sku }}</strong></span>
                    <span class="text-ink-300">•</span>
                    <span class="font-semibold text-primary-700">{{ number_format($product->stock) }} disponibles en existencia</span>
                </div>
                @if ($product->is_immediate)
                    <span class="inline-flex items-center gap-1 rounded-md bg-secondary-100 px-2.5 py-1 text-[11px] font-bold text-secondary-800">
                        <x-icon name="bolt" class="h-3.5 w-3.5" /> Compra Inmediata
                    </span>
                @endif
            </div>

            {{-- Calificación --}}
            <div class="mt-3 flex items-center justify-between border-b border-primary-100 pb-4">
                <div class="flex items-center gap-2">
                    <div class="flex {{ $product->rating > 0 ? 'text-secondary' : 'text-ink-200' }}">
                        @for ($s = 0; $s < 5; $s++)
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="m10 1.5 2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                        @endfor
                    </div>
                    <span class="text-sm font-extrabold text-ink">{{ number_format($product->rating, 1) }}</span>
                    <span class="text-xs text-ink-400">({{ $product->reviews_count }} opiniones verificadas)</span>
                </div>
                <a href="#opiniones" class="text-xs font-bold text-primary-700 hover:underline">Ver todas ›</a>
            </div>

            {{-- Precio principal --}}
            <div class="mt-4 flex flex-wrap items-baseline justify-between gap-2">
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-4xl font-extrabold text-primary-700" x-text="'$' + money(unitPrice)"></span>
                    <span class="text-sm font-bold text-ink-500">MXN / {{ $product->price_unit }}</span>
                </div>
                <span class="text-[11px] font-medium text-ink-400">IVA incluido para CFDI 4.0</span>
            </div>

            {{-- Tabla de Mayoreo (4 niveles, sin texto inferior de cotización) --}}
            <div class="mt-4 rounded-2xl border border-primary-100 bg-primary-50/50 p-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-ink">Precio de Mayoreo para Talleres y Empresas:</span>
                    <span class="rounded-full bg-tertiary px-2.5 py-0.5 text-[10px] font-extrabold text-white">Ahorra hasta 25%</span>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                    @foreach ($tiers as $idx => $tier)
                        <button type="button" id="tier-{{ $idx }}" @click="qty = {{ $tier['min'] }}"
                                :class="activeTierIndex === {{ $idx }} ? 'border-primary-700 bg-white ring-2 ring-primary-200 shadow-soft' : 'border-primary-100 bg-white/70 hover:border-primary-300'"
                                class="rounded-xl border p-2.5 text-center transition">
                            <span class="block text-[10px] font-semibold text-ink-500">{{ $tier['range'] }}</span>
                            <span class="mt-0.5 block font-display text-base font-extrabold text-ink">${{ number_format($tier['price'], 0) }} <span class="text-[10px] font-bold">MXN</span></span>
                            <span class="mt-0.5 block text-[10px] font-bold {{ $idx >= 2 ? 'text-tertiary' : ($idx === 1 ? 'text-primary-700' : 'text-ink-400') }}">{{ $tier['tag'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Selector de color base --}}
            <div class="mt-5">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-ink-700">Color Base del Artículo:</span>
                    <span class="font-bold text-primary-700" x-text="colorNames[color] || color"></span>
                </div>
                <div class="mt-2.5 flex items-center gap-2.5">
                    @foreach (Product::COLORS as $cSlug => [$cLabel, $cHex])
                        <button type="button" id="color-{{ $cSlug }}" @click="color = '{{ $cSlug }}'" title="{{ $cLabel }}" aria-label="{{ $cLabel }}"
                                :class="color === '{{ $cSlug }}' ? 'ring-2 ring-primary-700 ring-offset-2 scale-105' : 'ring-1 ring-ink-200 hover:scale-105'"
                                class="h-8 w-8 rounded-full transition" style="background: {{ $cHex }}"></button>
                    @endforeach
                </div>
            </div>

            {{-- Modalidad de pedido --}}
            <div class="mt-5">
                <p class="text-xs font-bold text-ink-700">Modalidad de Pedido:</p>
                <div class="mt-2.5 grid gap-2.5 sm:grid-cols-3">
                    @foreach ([
                        'archivo' => ['Subir mi diseño', 'PDF, PNG, PSD a 300 DPI · Listo para print'],
                        'plantilla' => ['Plantilla Online', 'Personaliza con tus textos y fotos'],
                        'blanco' => ['En Blanco (Taller)', 'Sin imprimir, sustrato virgen para sublimar'],
                    ] as $mKey => [$mTitle, $mDesc])
                        <button type="button" id="mode-{{ $mKey }}" @click="mode = '{{ $mKey }}'"
                                :class="mode === '{{ $mKey }}' ? 'border-primary-700 bg-primary-50/70 ring-1 ring-primary-300' : 'border-primary-100 bg-white hover:border-primary-300'"
                                class="rounded-xl border p-3 text-left transition">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-ink">
                                <span class="h-3 w-3 rounded-full border-2 transition"
                                      :class="mode === '{{ $mKey }}' ? 'border-primary-700 bg-primary-700' : 'border-ink-300'"></span>
                                {{ $mTitle }}
                            </span>
                            <span class="mt-1 block text-[10px] leading-snug text-ink-500">{{ $mDesc }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Carga de archivo de arte con vista previa en vivo en el producto --}}
            <div x-show="mode !== 'blanco'" x-transition class="mt-4 rounded-2xl border border-dashed border-primary-200 bg-primary-50/40 p-4">
                <div class="text-center">
                    <p class="text-xs font-bold text-ink" x-text="fileName ? 'Archivo listo: ' + fileName : 'Arrastra o selecciona la imagen para personalizar'"></p>
                    <p class="mt-0.5 text-[11px] text-ink-500">Plantilla recomendada: {{ $specs['template_size'] }}</p>
                    <div class="mt-3 flex flex-wrap items-center justify-center gap-3 text-xs">
                        <label for="art-file" class="cursor-pointer rounded-lg bg-white px-3 py-1.5 font-bold text-primary-700 shadow-soft ring-1 ring-primary-100 hover:bg-primary-700 hover:text-white">
                            Subir Imagen
                            <input id="art-file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg,.pdf,.psd,.ai" class="sr-only" @change="onArtFile($event)">
                        </label>
                        <button type="button" x-show="fileName" x-cloak @click="fileName = ''; artPreviewUrl = ''; vaultSaved = false; vaultError = ''" class="text-xs font-bold text-tertiary hover:underline">Quitar</button>
                    </div>
                    <p x-show="vaultSaving" x-cloak class="mt-2 text-[11px] font-bold text-primary-700">Guardando en tu Bóveda de Diseños...</p>
                    <p x-show="vaultSaved" x-cloak class="mt-2 text-[11px] font-bold text-emerald-700">✓ Guardado automáticamente en tu Bóveda de Diseños</p>
                    <p x-show="vaultError" x-cloak x-text="vaultError" class="mt-2 text-[11px] font-bold text-tertiary-600"></p>
                    @guest
                        <p x-show="artPreviewUrl" x-cloak class="mt-2 text-[11px] text-ink-500">
                            <a href="{{ route('login') }}" class="font-bold text-primary-700 hover:underline">Inicia sesión</a> para guardar esta imagen en tu Bóveda de Diseños.
                        </p>
                    @endguest
                </div>

                {{-- Vista previa de la imagen subida + cómo queda en el producto --}}
                <div x-show="artPreviewUrl" x-cloak class="mt-4 grid gap-3 border-t border-primary-100 pt-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-primary-100 bg-white p-3 text-center">
                        <p class="mb-2 text-[10px] font-extrabold uppercase tracking-wider text-ink-400">Tu Imagen Subida</p>
                        <img :src="artPreviewUrl" alt="Imagen subida" class="mx-auto h-24 w-24 rounded-lg object-contain">
                    </div>
                    <div class="rounded-xl border border-primary-100 bg-white p-3 text-center">
                        <p class="mb-2 text-[10px] font-extrabold uppercase tracking-wider text-primary-700">Vista Previa en Producto</p>
                        <div class="relative mx-auto h-24 w-28">
                            <x-product-visual :product="$product" />
                            <img :src="artPreviewUrl" alt="Mockup en producto"
                                 class="pointer-events-none absolute left-1/2 top-1/2 h-11 w-11 -translate-x-1/2 -translate-y-1/2 rounded object-contain opacity-95 shadow-sm ring-1 ring-white/80">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cantidad y Subtotal --}}
            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-primary-100 pt-5">
                <div>
                    <label for="detail-qty" class="block text-xs font-bold text-ink-700">Cantidad de {{ $product->price_unit }}s:</label>
                    <div class="mt-1.5 inline-flex items-center rounded-xl border border-primary-200 bg-white">
                        <button type="button" id="qty-minus" @click="qty = Math.max(1, qty - 1)" class="h-10 w-10 text-base font-bold text-ink-600 hover:bg-primary-50" aria-label="Disminuir cantidad">−</button>
                        <input id="detail-qty" type="number" min="1" max="9999" x-model.number="qty" @change="qty = Math.max(1, Math.min(Number(qty) || 1, 9999))"
                               class="h-10 w-16 border-0 p-0 text-center text-sm font-extrabold text-ink focus:ring-0">
                        <button type="button" id="qty-plus" @click="qty = Math.min(9999, qty + 1)" class="h-10 w-10 text-base font-bold text-ink-600 hover:bg-primary-50" aria-label="Aumentar cantidad">+</button>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-[11px] font-semibold text-ink-400">Subtotal estimado:</p>
                    <p id="detail-subtotal" class="font-display text-3xl font-extrabold text-ink" x-text="'$' + money(subtotal) + ' MXN'"></p>
                    <p class="text-[11px] font-bold text-primary-700" x-text="'Aplicando tarifa: $' + money(unitPrice) + ' / {{ $product->price_unit }}'"></p>
                </div>
            </div>

            {{-- Botones de acción --}}
            <div class="mt-5 flex flex-wrap gap-2.5 sm:flex-nowrap">
                <button type="button" id="detail-buy-now" @click="addToCart(true)" class="btn-primary flex-1 !py-3.5">
                    Comprar Ahora
                </button>
                <button type="button" id="detail-add-cart" @click="addToCart(false)" class="btn-outlined flex-1 !border-tertiary-200 !py-3.5 !text-tertiary-600 hover:!border-tertiary hover:!bg-tertiary-50">
                    + Agregar al carrito
                </button>
            </div>

            {{-- Envío --}}
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-ink-50 px-4 py-3 text-xs">
                <div>
                    <p class="font-bold text-ink">Envío a domicilio o recolección en taller</p>
                    <p class="text-[11px] text-ink-500">Torreón, Coahuila hoy mismo con mensajería exprés · Envíos 24-48h</p>
                </div>
                <button type="button" @click="$store.cart.notify('Envío gratis en pedidos mayores a $1,999 MXN')" class="font-bold text-primary-700 hover:underline">Calcula en el checkout</button>
            </div>
        </section>
    </div>

    {{-- ================= PESTAÑAS TÉCNICAS ================= --}}
    <section class="mt-10 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft sm:p-8" aria-label="Información técnica">
        <div class="flex flex-wrap gap-2 border-b border-primary-100 pb-4" role="tablist">
            @foreach ([
                'ficha' => 'Ficha Técnica y Materiales',
                'cuidado' => 'Instrucciones de Cuidado',
                'garantia' => 'Garantía y Envíos Seguros',
            ] as $tKey => $tLabel)
                <button type="button" id="tab-{{ $tKey }}" role="tab" @click="tab = '{{ $tKey }}'"
                        :aria-selected="tab === '{{ $tKey }}'"
                        :class="tab === '{{ $tKey }}' ? 'bg-primary-700 text-white shadow-soft' : 'bg-primary-50 text-ink-600 hover:text-primary-700'"
                        class="rounded-xl px-4 py-2.5 text-xs font-bold transition">
                    {{ $tLabel }}
                </button>
            @endforeach
        </div>

        {{-- Tab 1: Ficha técnica --}}
        <div x-show="tab === 'ficha'" class="mt-6">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-primary-100 bg-primary-50/40 p-5">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-primary-700">Composición y Grado</p>
                    <h3 class="mt-1.5 font-display text-base font-bold text-ink">{{ $specs['material'] }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Sustrato seleccionado para impresión de alta densidad. Cero porosidad y superficie uniforme para colores intensos.</p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-primary-50/40 p-5">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-tertiary">Polímero / Técnica</p>
                    <h3 class="mt-1.5 font-display text-base font-bold text-ink">{{ $specs['coating'] }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">Tratamiento certificado para {{ strtolower($product->technique_label) }}. Fijación permanente sin desprendimiento ni cuarteo.</p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-primary-50/40 p-5">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-secondary-700">Área de Impresión</p>
                    <h3 class="mt-1.5 font-display text-base font-bold text-ink">{{ $specs['template_size'] }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-500">{{ $product->subtitle }}. Verificado en taller antes de cada lote.</p>
                </div>
            </div>

            <div class="mt-5 rounded-2xl border border-primary-100 bg-ink-50 p-5">
                <p class="text-xs font-bold text-primary-700">Parámetros de Planchado Recomendados (Para Talleres)</p>
                <div class="mt-3 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div><p class="text-[11px] text-ink-400">Temperatura inicial</p><p class="mt-0.5 font-display text-sm font-bold text-ink">{{ $specs['temp'] }}</p></div>
                    <div><p class="text-[11px] text-ink-400">Tiempo en prensa</p><p class="mt-0.5 font-display text-sm font-bold text-ink">{{ $specs['time'] }}</p></div>
                    <div><p class="text-[11px] text-ink-400">Presión de resistencia</p><p class="mt-0.5 font-display text-sm font-bold text-ink">{{ $specs['pressure'] }}</p></div>
                    <div><p class="text-[11px] text-ink-400">Enfriamiento</p><p class="mt-0.5 font-display text-sm font-bold text-ink">{{ $specs['cooling'] }}</p></div>
                </div>
            </div>
        </div>

        {{-- Tab 2: Cuidado --}}
        <div x-show="tab === 'cuidado'" x-cloak class="mt-6 grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl border border-primary-100 p-5">
                <h3 class="font-display text-base font-bold text-ink">Limpieza y Lavado</h3>
                <ul class="mt-3 space-y-2 text-xs text-ink-600">
                    <li>• Lavar con esponja suave y detergente neutro; evitar fibras abrasivas.</li>
                    <li>• En textiles, lavar al revés con agua fría y no planchar directo sobre el estampado.</li>
                    <li>• Evitar exposición prolongada a solventes o cloro directo.</li>
                </ul>
            </div>
            <div class="rounded-2xl border border-primary-100 p-5">
                <h3 class="font-display text-base font-bold text-ink">Almacenamiento en Taller</h3>
                <ul class="mt-3 space-y-2 text-xs text-ink-600">
                    <li>• Mantener en lugar seco, alejado de humedad excesiva antes del prensado.</li>
                    <li>• Conservar los sustratos en su empaque individual hasta el momento de producción.</li>
                </ul>
            </div>
        </div>

        {{-- Tab 3: Garantía --}}
        <div x-show="tab === 'garantia'" x-cloak class="mt-6 grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-primary-100 p-5">
                <h3 class="font-display text-base font-bold text-ink">Garantía de Color 100%</h3>
                <p class="mt-2 text-xs leading-relaxed text-ink-500">Si tu impresión presenta defectos de transferencia o variación fuera de perfil CMYK, reponemos el lote sin costo.</p>
            </div>
            <div class="rounded-2xl border border-primary-100 p-5">
                <h3 class="font-display text-base font-bold text-ink">Empaque Anti-Impacto</h3>
                <p class="mt-2 text-xs leading-relaxed text-ink-500">Cajas individuales con separadores para piezas frágiles. Reposición inmediata ante daños de paquetería.</p>
            </div>
            <div class="rounded-2xl border border-primary-100 p-5">
                <h3 class="font-display text-base font-bold text-ink">Facturación CFDI 4.0</h3>
                <p class="mt-2 text-xs leading-relaxed text-ink-500">Todos nuestros precios incluyen IVA desglosado y factura automática para tu negocio o estudio.</p>
            </div>
        </div>
    </section>

    {{-- ================= OPINIONES ================= --}}
    <section id="opiniones" class="mt-10 scroll-mt-28 rounded-3xl border border-primary-100 bg-white p-6 shadow-soft sm:p-8">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.3fr]">
            <div>
                <h2 class="font-display text-2xl font-bold text-ink">Opiniones del Taller y Clientes</h2>
                <p class="mt-1 text-xs text-ink-500">{{ $product->reviews_count }} compradores y negocios han calificado este producto</p>

                <div class="mt-5 rounded-2xl border border-primary-100 bg-primary-50/50 p-5">
                    <div class="flex items-center gap-4">
                        <div>
                            <p class="font-display text-4xl font-extrabold text-ink">{{ number_format($product->rating, 1) }}</p>
                            <p class="text-[11px] font-semibold text-ink-400">de 5.0</p>
                        </div>
                        <div>
                            <div class="flex {{ $product->rating > 0 ? 'text-secondary' : 'text-ink-200' }}">
                                @for ($s = 0; $s < 5; $s++)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="m10 1.5 2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                                @endfor
                            </div>
                            <p class="mt-1 text-xs font-semibold text-ink-600">
                                {{ $product->reviews_count > 0 ? 'Compradores recomiendan este artículo' : 'Sin calificaciones todavía' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 text-[11px] text-ink-500">
                        @foreach ($starPercents as $stars => $pct)
                            <div class="flex items-center gap-2">
                                <span class="w-16 shrink-0">{{ $stars }} estrellas</span>
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-primary-100">
                                    <div class="h-full rounded-full bg-primary-700" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="w-8 text-right font-bold">{{ $pct }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @auth
                    <button type="button" @click="reviewOpen = !reviewOpen" class="btn-outlined mt-4 w-full">
                        Escribir una Reseña de Compra
                    </button>

                    <form x-show="reviewOpen" x-cloak method="POST" action="{{ route('catalog.reviews.store', $product) }}" class="mt-4 space-y-3 rounded-2xl border border-primary-100 bg-ink-50 p-4">
                        @csrf
                        <div>
                            <label for="rev-rating" class="mb-1 block text-xs font-bold text-ink-700">Calificación</label>
                            <select id="rev-rating" name="rating" class="w-full rounded-xl border-primary-100 text-xs font-bold">
                                <option value="5">5 estrellas — Excelente</option>
                                <option value="4">4 estrellas — Muy bueno</option>
                                <option value="3">3 estrellas — Bueno</option>
                                <option value="2">2 estrellas — Regular</option>
                                <option value="1">1 estrella — Malo</option>
                            </select>
                        </div>
                        <textarea name="comment" required rows="3" placeholder="Cuéntanos cómo fue tu experiencia..." class="w-full rounded-xl border-primary-100 text-xs"></textarea>
                        @error('comment')<p class="text-xs font-bold text-tertiary-600">{{ $message }}</p>@enderror
                        <button id="rev-submit" type="submit" class="btn-primary w-full !py-2.5 !text-xs">Publicar opinión</button>
                    </form>
                @else
                    <a id="rev-login-gate" href="{{ route('login') }}" class="btn-outlined mt-4 w-full">Escribir una Reseña de Compra</a>
                @endauth

                @if (session('review_status'))
                    <p class="mt-2 text-xs font-bold text-primary-700">{{ session('review_status') }}</p>
                @endif
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-ink-700">Reseñas verificadas del producto ({{ $reviews->count() }})</span>
                    <span class="font-semibold text-ink-400">Ordenadas por: Más recientes</span>
                </div>

                @forelse ($reviews as $rev)
                    <article class="flex gap-4 rounded-2xl border border-primary-100 bg-primary-50/30 p-5">
                        <div class="hidden h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-white p-1.5 shadow-soft sm:block">
                            <x-product-visual :product="$product" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-bold text-ink">{{ $rev->author_name }}</p>
                                <span class="text-[11px] text-ink-400">{{ $rev->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="mt-1 flex text-secondary">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg class="h-3.5 w-3.5 {{ $s <= $rev->rating ? 'text-secondary' : 'text-ink-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="m10 1.5 2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                                @endfor
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-ink-600">“{{ $rev->comment }}”</p>
                        </div>
                    </article>
                @empty
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-primary-200 bg-primary-50/20 px-6 py-12 text-center">
                        <p class="font-display text-sm font-bold text-ink">Aún no hay comentarios ni reseñas</p>
                        <p class="mt-1 text-xs text-ink-400">Sé el primero en compartir tu opinión sobre este artículo.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= ARTÍCULOS SIMILARES ================= --}}
    <section class="mt-12" aria-label="Artículos similares">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-widest text-primary-700">Línea de {{ $product->category->name }}</p>
                <h2 class="mt-1 font-display text-2xl font-bold text-ink">Artículos Similares</h2>
            </div>
            <a href="{{ route('catalog', ['category' => $catSlug]) }}" class="text-xs font-bold text-primary-700 hover:underline">Ver toda la categoría →</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($related as $rel)
                @php
                    $relPayload = [
                        'sku' => $rel->sku,
                        'name' => $rel->name,
                        'price' => (float) $rel->price,
                        'unit' => $rel->price_unit,
                    ];
                @endphp
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-primary-100 bg-white shadow-soft transition hover:-translate-y-1 hover:shadow-lift">
                    <a href="{{ route('catalog.show', $rel) }}" class="relative aspect-[5/4] overflow-hidden bg-gradient-to-br from-primary-50 via-white to-tertiary-50/50 p-4">
                        @if ($rel->badge)
                            <span class="absolute left-3 top-3 rounded-md px-2 py-0.5 text-[10px] font-extrabold shadow-soft {{ $badgeCls[$rel->badge_style] ?? $badgeCls['primary'] }}">{{ $rel->badge }}</span>
                        @endif
                        <x-product-visual :product="$rel" class="transition-transform duration-500 group-hover:scale-105" />
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <p class="text-[10px] font-bold text-ink-400">SKU: {{ $rel->sku }}</p>
                        <h3 class="mt-1 line-clamp-2 font-display text-sm font-bold text-ink">
                            <a href="{{ route('catalog.show', $rel) }}" class="hover:text-primary-700">{{ $rel->name }}</a>
                        </h3>
                        <p class="mt-1 line-clamp-2 text-[11px] text-ink-500">{{ $rel->description }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4">
                            <p class="font-display text-lg font-extrabold text-primary-700">{{ $rel->price_label }} <span class="text-[10px] font-semibold text-ink-400">MXN</span></p>
                            <button type="button" @click="$store.cart.add(@js($relPayload))"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary-50 text-primary-700 transition hover:bg-primary-700 hover:text-white"
                                    aria-label="Agregar {{ $rel->name }} al carrito">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ================= LIGHTBOX DE IMAGEN AMPLIADA ================= --}}
    <div x-show="lightbox" x-cloak x-transition.opacity @click.self="lightbox = false" @keydown.escape.window="lightbox = false"
         class="fixed inset-0 z-[70] flex items-center justify-center bg-ink/80 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Imagen ampliada">
        <div class="relative w-full max-w-3xl overflow-hidden rounded-3xl bg-white p-6 shadow-2xl">
            <button type="button" @click="lightbox = false"
                    class="absolute right-4 top-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-primary-50 text-ink-700 hover:bg-primary-700 hover:text-white"
                    aria-label="Cerrar vista ampliada">✕</button>
            <div class="relative aspect-[5/4] overflow-hidden rounded-2xl bg-gradient-to-br from-primary-50 via-white to-tertiary-50 p-8">
                @if ($product->image_path)
                    <img x-show="thumb === 0 || thumb === 3" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full rounded-2xl object-contain">
                    <div x-show="thumb === 1" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$product->base_color" angle="side" /></div>
                    <div x-show="thumb === 2" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$product->base_color" angle="back" /></div>
                @else
                    @foreach (array_keys(Product::COLORS) as $cSlug)
                        <div x-show="color === '{{ $cSlug }}'" class="h-full w-full" @if ($cSlug !== $product->base_color) x-cloak @endif>
                            <div x-show="thumb === 0 || thumb === 3" class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="front" /></div>
                            <div x-show="thumb === 1" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="side" /></div>
                            <div x-show="thumb === 2" x-cloak class="h-full w-full"><x-catalog-art :type="$product->art" :tone="$product->tone" :base="$cSlug" angle="back" /></div>
                        </div>
                    @endforeach
                @endif
                <template x-if="artPreviewUrl && thumb === 0">
                    <img :src="artPreviewUrl" alt="Vista previa ampliada"
                         class="pointer-events-none absolute left-1/2 top-1/2 h-40 w-40 -translate-x-1/2 -translate-y-1/2 rounded-xl object-contain opacity-95 shadow-lift ring-2 ring-white">
                </template>
            </div>
            <p class="mt-3 text-center text-xs font-bold text-ink-600">{{ $product->name }} · SKU: {{ $product->sku }}</p>
        </div>
    </div>
</main>

<footer class="mt-14 border-t border-primary-100 bg-white">
    <div class="mx-auto grid max-w-[88rem] gap-8 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="Sublistation" class="h-16 w-auto rounded-xl">
            <p class="mt-3 max-w-xs text-xs leading-relaxed text-ink-500">Taller creativo de sublimación, serigrafía y artículos promocionales personalizados de alta resolución con orgullo mexicano.</p>
        </div>
        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Garantía y Entrega</h3>
            <ul class="mt-3 space-y-2 text-xs text-ink-500">
                <li>• Envíos seguros a todo México</li>
                <li>• Fidelidad de color CMYK certificada</li>
                <li>• Producción estándar en 24 a 48 horas</li>
            </ul>
        </div>
        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Estudio y Contacto</h3>
            <ul class="mt-3 space-y-2 text-xs text-ink-500">
                <li>Torreón, Coahuila, México</li>
                <li><a href="mailto:sublistation@gmail.com" class="hover:text-primary-700">sublistation@gmail.com</a></li>
                <li><a href="tel:+528715020087" class="hover:text-primary-700">+52 871 50 200 87</a></li>
                <li>Lun – Sáb · 9:00 a 19:00 h</li>
            </ul>
        </div>
        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Insignias del Taller</h3>
            <div class="mt-3 space-y-2 text-xs">
                <p class="rounded-xl bg-tertiary-50 px-3 py-2 font-bold text-tertiary-700">100% Hecho en México · Tintas ecológicas</p>
                <p class="rounded-xl bg-primary-50 px-3 py-2 font-bold text-primary-700">Precios de Mayoreo · Facturación CFDI 4.0</p>
            </div>
        </div>
    </div>
    <div class="border-t border-primary-100">
        <div class="mx-auto flex max-w-[88rem] flex-col items-center justify-between gap-2 px-4 py-4 text-[11px] text-ink-400 sm:flex-row sm:px-6">
            <p>© {{ date('Y') }} Sublistation México. Todos los derechos reservados.</p>
            <div class="flex gap-4">
                <a href="{{ route('legal.terms') }}" class="hover:text-primary-700">Términos de Servicio</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-primary-700">Aviso de Privacidad</a>
                <a href="{{ route('legal.reprint') }}" class="hover:text-primary-700">Políticas de Reimpresión</a>
            </div>
        </div>
    </div>
</footer>
</x-auth-layout>
