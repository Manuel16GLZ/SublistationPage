@php
    use App\Models\Product;

    $techDot = ['sublimacion' => 'bg-primary-600', 'dtf' => 'bg-tertiary', 'vinil' => 'bg-secondary'];
    $techText = ['sublimacion' => 'text-primary-700', 'dtf' => 'text-tertiary-600', 'vinil' => 'text-secondary-700'];
    $badgeCls = [
        'primary' => 'bg-primary-700 text-white',
        'secondary' => 'bg-secondary text-ink',
        'tertiary' => 'bg-tertiary text-white',
    ];
    $unitShort = ['pieza' => 'pzas', 'paquete' => 'paq.', 'hoja' => 'hojas', 'rollo' => 'rollos'];

    // Resalta el enlace del menú que coincide con la categoría activa
    $catKey = implode(',', $filters['category']);
    $navActive = match ($catKey) {
        'tazas,termos' => 'tazas',
        'camisetas,sudaderas' => 'textil',
        'stickers' => 'stickers',
        default => 'catalogo',
    };

    $colorSwatchRing = fn ($hex) => $hex === '#FFFFFF' ? 'border border-ink-200' : '';
@endphp
<x-auth-layout title="Catálogo POS">
<x-cart-drawer />

<x-catalog-header :active="$navActive" />

<main class="mx-auto max-w-[88rem] px-4 py-5 sm:px-6"
      x-data="{
          min: {{ $filters['price_min'] }},
          max: {{ $filters['price_max'] }},
          lo: {{ $priceMin }}, hi: {{ $priceMax }},
          quick: null,
          get minPct() { return (this.min - this.lo) / (this.hi - this.lo) * 100 },
          get maxPct() { return (this.max - this.lo) / (this.hi - this.lo) * 100 },
          clampMin() { if (this.min > this.max - 10) this.min = this.max - 10 },
          clampMax() { if (this.max < this.min + 10) this.max = this.min + 10 },
          get priceLabel() { return '$' + this.min + ' - $' + this.max + (this.max >= this.hi ? '+' : '') + ' MXN' }
      }"
      @keydown.window.ctrl.k.prevent="$refs.q.focus()"
      @keydown.window.meta.k.prevent="$refs.q.focus()"
      @keydown.escape.window="quick = null">

<form id="filters" method="GET" action="{{ route('catalog') }}">
    @if ($filters['category'])
        <input type="hidden" name="category" value="{{ $catKey }}">
    @endif

    {{-- ===== Buscador + orden ===== --}}
    <div class="flex flex-col gap-3 md:flex-row md:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-primary-500">
                <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            </span>
            <label for="catalog-q" class="sr-only">Buscar artículos</label>
            <input id="catalog-q" x-ref="q" type="search" name="q" value="{{ $filters['q'] }}" autocomplete="off"
                   placeholder="Buscar por artículo, técnica o SKU (ej. TAZ-M03-MAG, PLY-SUB...)"
                   class="block w-full rounded-xl border-0 bg-white py-3.5 pl-11 pr-20 text-sm text-ink shadow-soft ring-1 ring-inset ring-primary-100 placeholder:text-ink-300 focus:ring-2 focus:ring-primary-500">
            <kbd class="pointer-events-none absolute right-3 top-1/2 hidden -translate-y-1/2 rounded-md border border-primary-100 bg-primary-50 px-2 py-0.5 font-sans text-[10px] font-bold text-ink-500 sm:block">Ctrl&nbsp;K</kbd>
        </div>

        <div class="relative flex items-center gap-2 rounded-xl bg-white px-3 py-1.5 shadow-soft ring-1 ring-inset ring-primary-100">
            <label for="catalog-sort" class="text-[10px] font-extrabold uppercase tracking-widest text-ink-400">Ordenar:</label>
            <select id="catalog-sort" name="sort" @change="$el.form.requestSubmit()"
                    class="cursor-pointer appearance-none border-0 bg-transparent bg-none py-1.5 pl-1 pr-6 text-xs font-bold text-ink-700 focus:ring-0">
                @foreach (Product::SORTS as $value => $label)
                    <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <span class="pointer-events-none absolute right-3 text-ink-400"><x-icon name="chevron-down" class="h-3.5 w-3.5" /></span>
        </div>
    </div>

    {{-- ===== Chips de categoría ===== --}}
    <nav class="no-scrollbar -mx-4 mt-4 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" aria-label="Categorías">
        <ul class="flex min-w-max items-center gap-2">
            <li>
                <a id="cat-todos" href="{{ request()->fullUrlWithQuery(['category' => null, 'limit' => null]) }}"
                   class="{{ empty($filters['category']) ? 'chip chip-active' : 'chip' }} inline-flex items-center gap-1.5 whitespace-nowrap shadow-soft">
                    <span class="h-1.5 w-1.5 rounded-full {{ empty($filters['category']) ? 'bg-secondary' : 'bg-primary-400' }}"></span>
                    Todos ({{ $allCount }})
                </a>
            </li>
            @foreach ($categories as $category)
                @php
                    $isActive = $filters['category'] === [$category->slug];
                @endphp
                <li>
                    <a id="cat-{{ $category->slug }}" href="{{ request()->fullUrlWithQuery(['category' => $category->slug, 'limit' => null]) }}"
                       class="{{ $isActive ? 'chip chip-active' : 'chip' }} inline-flex items-center gap-1.5 whitespace-nowrap shadow-soft">
                        {{ $category->name }} ({{ $category->products_count }})
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mt-5 grid gap-6 lg:grid-cols-[17rem_1fr]">

        {{-- ================= FILTROS ================= --}}
        <aside class="space-y-4 lg:sticky lg:top-[7.5rem] lg:self-start" aria-label="Filtros">
            <div class="rounded-2xl border border-primary-100 bg-white p-5 shadow-soft">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 font-display text-[15px] font-bold text-ink">
                        <svg class="h-4 w-4 text-primary-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 5h18M6 12h12M10 19h4"/></svg>
                        Filtros POS
                        @if ($activeFilters)
                            <span class="rounded-full bg-tertiary px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $activeFilters }}</span>
                        @endif
                    </h2>
                    <a id="filters-clear" href="{{ route('catalog') }}" class="text-[11px] font-bold {{ $activeFilters ? 'text-tertiary hover:underline' : 'pointer-events-none text-ink-300' }}">Limpiar todo</a>
                </div>

                {{-- Rango de precios --}}
                <fieldset class="mt-5">
                    <div class="flex items-center justify-between">
                        <legend class="text-[10px] font-extrabold uppercase tracking-widest text-ink-500">Rango de Precios</legend>
                        <span class="rounded-md bg-primary-50 px-2 py-0.5 text-[10px] font-bold text-primary-700" x-text="priceLabel"></span>
                    </div>
                    <div class="dual-range mt-3">
                        <div class="absolute inset-x-0 top-1/2 h-1.5 -translate-y-1/2 rounded-full bg-primary-100"></div>
                        <div class="absolute top-1/2 h-1.5 -translate-y-1/2 rounded-full gradient-brand" :style="`left:${minPct}%; right:${100 - maxPct}%`"></div>
                        <input type="range" name="price_min" :min="lo" :max="hi" step="10" x-model.number="min" @input="clampMin()" @change="$el.form.requestSubmit()" aria-label="Precio mínimo">
                        <input type="range" name="price_max" :min="lo" :max="hi" step="10" x-model.number="max" @input="clampMax()" @change="$el.form.requestSubmit()" aria-label="Precio máximo">
                    </div>
                    <div class="mt-1 flex justify-between text-[10px] font-semibold text-ink-400"><span>${{ $priceMin }}- MXN</span><span>${{ $priceMax }}+ MXN</span></div>
                </fieldset>

                {{-- Color base --}}
                <fieldset class="mt-5">
                    <legend class="text-[10px] font-extrabold uppercase tracking-widest text-ink-500">Color Base del Artículo</legend>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        @foreach (Product::COLORS as $slug => [$label, $hex])
                            <label class="cursor-pointer">
                                <input type="checkbox" name="colors[]" value="{{ $slug }}" class="peer sr-only" @checked(in_array($slug, $filters['colors'])) @change="$el.form.requestSubmit()">
                                <span class="flex items-center gap-1.5 rounded-lg border border-primary-100 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-ink-600 transition hover:border-primary-300 peer-checked:border-primary-700 peer-checked:bg-primary-50 peer-checked:text-primary-700 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300">
                                    <span class="h-3 w-3 rounded-full {{ $colorSwatchRing($hex) }}" style="background: {{ $hex }}"></span>
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- Técnica --}}
                <fieldset class="mt-5">
                    <legend class="text-[10px] font-extrabold uppercase tracking-widest text-ink-500">Técnica de Transferencia</legend>
                    <div class="mt-2.5 space-y-1.5">
                        <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1 text-xs text-ink-600 hover:bg-primary-50/60">
                            <input type="radio" name="technique" value="" class="peer sr-only" @checked(! $filters['technique']) @change="$el.form.requestSubmit()">
                            <span class="h-3.5 w-3.5 shrink-0 rounded-full border-2 border-ink-300 bg-white peer-checked:border-[5px] peer-checked:border-primary-700 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300"></span>
                            <span class="flex-1 font-medium">Todas las técnicas</span>
                        </label>
                        @foreach (Product::TECHNIQUES as $slug => $label)
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1 text-xs text-ink-600 hover:bg-primary-50/60">
                                <input type="radio" name="technique" value="{{ $slug }}" class="peer sr-only" @checked($filters['technique'] === $slug) @change="$el.form.requestSubmit()">
                                <span class="h-3.5 w-3.5 shrink-0 rounded-full border-2 border-ink-300 bg-white peer-checked:border-[5px] peer-checked:border-primary-700 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300"></span>
                                <span class="flex flex-1 items-center gap-1.5 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $techDot[$slug] }}"></span> {{ $label }}
                                </span>
                                <span class="text-[11px] font-bold text-ink-400">{{ $techniqueCounts[$slug] ?? 0 }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- Modalidad --}}
                <fieldset class="mt-5">
                    <legend class="text-[10px] font-extrabold uppercase tracking-widest text-ink-500">Modalidad de Producción</legend>
                    <div class="mt-2.5 space-y-2">
                        @foreach ([
                            'inmediata' => ['Entrega Inmediata (Stock Físico)', 'Disponible en nuestra mini-bodega'],
                            'lote' => ['Producción de Lote / Maquila', 'Mínimo 12 piezas · 48 h'],
                        ] as $value => [$label, $desc])
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-primary-100 p-2.5 transition hover:border-primary-300">
                                <input type="checkbox" name="modality[]" value="{{ $value }}" class="auth-check mt-0.5" @checked(in_array($value, $filters['modality'])) @change="$el.form.requestSubmit()">
                                <span>
                                    <span class="block text-[11px] font-bold leading-tight text-ink">{{ $label }}</span>
                                    <span class="mt-0.5 block text-[10px] leading-snug text-ink-400">{{ $desc }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <noscript><button type="submit" class="btn-primary mt-4 w-full">Aplicar filtros</button></noscript>

                {{-- Paleta gráfica --}}
                <div class="mt-5 flex items-center justify-between rounded-xl bg-primary-50 px-3 py-2.5">
                    <span class="flex items-center gap-2 text-[11px] font-bold text-ink-700">
                        <span class="flex -space-x-1">
                            <span class="h-3.5 w-3.5 rounded-full border border-white bg-primary-700"></span>
                            <span class="h-3.5 w-3.5 rounded-full border border-white bg-tertiary"></span>
                            <span class="h-3.5 w-3.5 rounded-full border border-white bg-secondary"></span>
                        </span>
                        Paleta Gráfica
                    </span>
                    <button type="button" id="palette-compare" @click="$store.cart.notify('Comparador de paleta CMYK vs. pantalla: próximamente')"
                            class="rounded-md bg-white px-2 py-1 text-[10px] font-extrabold uppercase tracking-wider text-primary-700 shadow-soft hover:bg-primary-700 hover:text-white">Comparar</button>
                </div>
            </div>

            {{-- Soporte técnico --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-800 via-primary-700 to-primary-600 p-5 text-white shadow-lift">
                <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-tertiary/40 blur-2xl"></div>
                <p class="relative text-[10px] font-extrabold uppercase tracking-widest text-secondary">Soporte técnico</p>
                <h3 class="relative mt-1.5 font-display text-base font-bold leading-snug text-white">¿Cargas un archivo vectorial complejo?</h3>
                <p class="relative mt-2 text-[11px] leading-relaxed text-primary-100">Nuestro equipo revisa tu archivo (AI, PSD o PDF) y convierte de RGB a perfil CMYK sin costo, antes de producir.</p>
                <a id="support-icc" href="{{ route('home') }}#contacto" class="relative mt-4 inline-flex w-full items-center justify-center rounded-lg bg-secondary px-3 py-2.5 text-xs font-bold text-ink transition hover:bg-secondary-400">Evaluar Portafolio ICC</a>
            </div>
        </aside>

        {{-- ================= RESULTADOS ================= --}}
        <section id="resultados" class="min-w-0 scroll-mt-32" aria-live="polite">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div class="flex items-center gap-3">
                    <h1 class="font-display text-xl font-bold text-ink sm:text-2xl">Artículos Disponibles</h1>
                    <span id="results-count" class="rounded-md bg-primary-50 px-2.5 py-1 text-[11px] font-bold text-primary-700">{{ $products->count() }} de {{ $total }} ítems</span>
                </div>
                <p class="text-[11px] text-ink-400">Precios en Pesos Mexicanos (MXN) con IVA desglosado</p>
            </div>

            @if ($products->isEmpty())
                <div class="mt-5 flex flex-col items-center rounded-3xl border border-dashed border-primary-200 bg-white px-6 py-16 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-primary-50 text-primary-600">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-bold text-ink">No encontramos artículos con esos filtros</h2>
                    <p class="mt-1 max-w-sm text-sm text-ink-500">Prueba con otro SKU, amplía el rango de precios o quita algunos filtros.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary mt-5">Limpiar filtros</a>
                </div>
            @else
                <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        @php
                            $payload = [
                                'sku' => $product->sku, 'name' => $product->name, 'price' => (float) $product->price,
                                'unit' => $product->price_unit, 'subtitle' => $product->subtitle, 'description' => $product->description,
                                'stock' => $product->stock, 'rating' => (float) $product->rating, 'reviews' => $product->reviews_count,
                                'technique' => $product->technique_label, 'label' => $product->price_label,
                                'modality' => trim(($product->is_immediate ? 'Entrega inmediata' : '').($product->is_immediate && $product->is_batch ? ' · ' : '').($product->is_batch ? 'Lote / Maquila' : '')),
                            ];
                        @endphp
                        <article id="product-{{ $product->sku }}" class="group flex flex-col overflow-hidden rounded-2xl border border-primary-100 bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                            <div class="relative aspect-[5/4] overflow-hidden bg-gradient-to-br from-primary-50 via-white to-tertiary-50/60">
                                <a href="{{ route('catalog.show', $product) }}" class="block h-full w-full" aria-label="Ver detalle de {{ $product->name }}">
                                    <div data-art class="h-full w-full p-4 transition-transform duration-500 group-hover:scale-105">
                                        <x-product-visual :product="$product" />
                                    </div>
                                </a>

                                <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
                                    @if ($product->badge)
                                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-extrabold shadow-soft {{ $badgeCls[$product->badge_style] ?? $badgeCls['primary'] }}">
                                            @if (str_contains($product->badge, 'hrs'))<x-icon name="bolt" class="h-3 w-3" />@endif
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                    <span class="rounded-md bg-white/95 px-2 py-0.5 text-[9px] font-bold tracking-wide text-ink-600 shadow-soft">SKU: {{ $product->sku }}</span>
                                </div>

                                <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-md bg-white/95 px-2 py-0.5 text-[10px] font-bold text-ink-700 shadow-soft">
                                    <svg class="h-3 w-3 {{ $product->rating > 0 ? 'text-secondary' : 'text-ink-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="m10 1.5 2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                                    {{ number_format($product->rating, 1) }} <span class="font-medium text-ink-400">({{ $product->reviews_count }})</span>
                                </span>

                                <button type="button" @click="quick = Object.assign(@js($payload), { art: $el.closest('article').querySelector('[data-art]').innerHTML })"
                                        class="absolute bottom-3 right-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white text-ink-600 opacity-0 shadow-soft transition hover:bg-primary-700 hover:text-white group-hover:opacity-100 focus:opacity-100"
                                        aria-label="Vista rápida de {{ $product->name }}">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide {{ $techText[$product->technique] ?? 'text-primary-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $techDot[$product->technique] ?? 'bg-primary-600' }}"></span>
                                    {{ $product->subtitle }}
                                </p>
                                <h3 class="mt-1.5 line-clamp-2 min-h-[2.5rem] font-display text-[15px] font-bold leading-snug text-ink">
                                    <a href="{{ route('catalog.show', $product) }}" class="transition-colors hover:text-primary-700">{{ $product->name }}</a>
                                </h3>
                                <p class="mt-1.5 line-clamp-2 min-h-[2rem] text-[11px] leading-relaxed text-ink-500">{{ $product->description }}</p>

                                <div class="mt-3 flex items-end justify-between gap-2 border-t border-primary-100 pt-3">
                                    <div>
                                        <p class="text-[10px] font-semibold text-ink-400">Precio por {{ $product->price_unit }}</p>
                                        <p class="font-display text-2xl font-extrabold leading-none text-primary-700">{{ $product->price_label }}</p>
                                    </div>
                                    <span class="rounded-md px-2 py-1 text-[10px] font-bold {{ $product->stock < 50 ? 'bg-tertiary-50 text-tertiary-600' : 'bg-ink-50 text-ink-600' }}">
                                        Stock: {{ number_format($product->stock) }} {{ $unitShort[$product->price_unit] ?? 'pzas' }}
                                    </span>
                                </div>

                                <a id="detail-{{ $product->sku }}" href="{{ route('catalog.show', $product) }}"
                                   class="btn-outlined mt-3.5 w-full !rounded-lg !py-2 !text-xs">Ver Detalle del Producto</a>

                                <div class="mt-2 flex gap-2">
                                    <button type="button" id="add-{{ $product->sku }}" @click="$store.cart.add(@js($payload))"
                                            class="btn-primary flex-1 !rounded-lg !px-3 !py-2.5 !text-xs">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                        Carrito POS
                                    </button>
                                    <button type="button" @click="$store.cart.notify('Plantillas PSD/AI para {{ $product->sku }}: próximamente')"
                                            class="btn-secondary !rounded-lg !px-3 !py-2.5 !text-xs">Plantilla</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-col items-center gap-3">
                    <p class="text-xs text-ink-400">Mostrando {{ $products->count() }} de {{ $total }} artículos</p>
                    <div class="h-1.5 w-56 overflow-hidden rounded-full bg-primary-100">
                        <div class="h-full rounded-full gradient-brand" style="width: {{ $total ? round($products->count() / $total * 100) : 0 }}%"></div>
                    </div>
                    @if ($hasMore)
                        <a id="load-more" href="{{ request()->fullUrlWithQuery(['limit' => $nextLimit]) }}#resultados" class="btn-outlined !px-8">
                            Mostrar más artículos ({{ $total - $products->count() }} restantes)
                        </a>
                    @endif
                </div>
            @endif
        </section>
    </div>
</form>

{{-- ===== Vista rápida ===== --}}
<div x-show="quick" x-cloak x-transition.opacity class="fixed inset-0 z-[55] flex items-center justify-center bg-ink/60 p-4 backdrop-blur-sm" @click.self="quick = null" role="dialog" aria-modal="true" aria-label="Vista rápida">
    <div class="grid max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white shadow-2xl md:grid-cols-2" x-show="quick" x-transition>
        <div class="bg-gradient-to-br from-primary-50 via-white to-tertiary-50 p-8" x-html="quick && quick.art"></div>
        <div class="relative flex flex-col p-7">
            <button type="button" @click="quick = null" class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full text-ink-500 hover:bg-primary-50" aria-label="Cerrar">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <template x-if="quick">
                <div class="flex flex-1 flex-col">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-tertiary" x-text="quick.subtitle"></p>
                    <h2 class="mt-2 pr-8 font-display text-2xl font-bold leading-tight text-ink" x-text="quick.name"></h2>
                    <p class="mt-1 text-[11px] font-semibold text-ink-400" x-text="'SKU: ' + quick.sku + '  ·  ★ ' + quick.rating.toFixed(1) + ' (' + quick.reviews + ' reseñas)'"></p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-600" x-text="quick.description"></p>
                    <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-primary-50 p-3"><dt class="font-semibold text-ink-400">Técnica</dt><dd class="mt-0.5 font-bold text-ink" x-text="quick.technique"></dd></div>
                        <div class="rounded-xl bg-primary-50 p-3"><dt class="font-semibold text-ink-400">Modalidad</dt><dd class="mt-0.5 font-bold text-ink" x-text="quick.modality"></dd></div>
                    </dl>
                    <div class="mt-auto flex items-end justify-between pt-6">
                        <div>
                            <p class="text-[10px] font-semibold text-ink-400">Precio por <span x-text="quick.unit"></span></p>
                            <p class="font-display text-3xl font-extrabold text-primary-700" x-text="quick.label"></p>
                        </div>
                        <p class="text-xs font-bold text-ink-500">Stock: <span x-text="quick.stock"></span></p>
                    </div>
                    <button type="button" @click="$store.cart.add(quick); quick = null" class="btn-primary mt-4 w-full !py-3.5">+ Agregar al Carrito POS</button>
                </div>
            </template>
        </div>
    </div>
</div>

</main>

<footer class="mt-10 border-t border-primary-100 bg-white">
    <div class="mx-auto flex max-w-[88rem] flex-col items-center justify-between gap-2 px-4 py-5 text-[11px] text-ink-400 sm:flex-row sm:px-6">
        <p>© {{ date('Y') }} Sublistation · Estudio Creativo MX. Precios en MXN con IVA desglosado.</p>
        <p class="flex gap-4"><a href="{{ route('home') }}" class="hover:text-primary-700">Inicio</a><a href="{{ route('home') }}#contacto" class="hover:text-primary-700">Contacto</a><a href="#" class="hover:text-primary-700">Términos de Mayoreo</a></p>
    </div>
</footer>
<script>
    (() => {
        let ver = null;
        const check = async () => {
            try {
                const r = await fetch('{{ route('catalog.version') }}', { cache: 'no-store' });
                if (!r.ok) return;
                const d = await r.json();
                if (ver === null) ver = d.version;
                else if (d.version !== ver) location.reload();
            } catch (_) {}
        };
        check();
        setInterval(check, 8000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) check(); });
    })();
</script>
</x-auth-layout>
