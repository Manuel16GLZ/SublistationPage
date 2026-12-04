<!DOCTYPE html>
<html lang="es-MX" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="user-authenticated" content="{{ auth()->check() ? '1' : '0' }}">
    <title>Sublistation | Personalización y Sublimación de Alta Definición en México</title>
    <meta name="description" content="Sublimación de alta definición con orgullo mexicano: tazas, textiles, accesorios y decoración personalizados. Producción exprés en 24-48 h y garantía de color.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">

{{-- ============ NAVBAR ============ --}}
<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-primary-100 bg-white/90 backdrop-blur-xl">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8" aria-label="Principal">
        <a href="#inicio" class="flex items-center gap-2.5" id="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sublistation" class="h-11 w-auto rounded-xl">
            <span class="hidden leading-tight sm:block">
                <span class="block font-display text-sm font-extrabold uppercase tracking-wide text-ink">Sublistation</span>
                <span class="block text-[9px] font-bold uppercase tracking-widest text-ink-400">Estudio Creativo MX</span>
            </span>
        </a>

        <ul class="hidden items-center gap-1 text-sm font-semibold text-ink-600 lg:flex">
            <li><a id="nav-inicio" href="#inicio" class="rounded-lg bg-primary-700 px-3.5 py-2 text-xs font-bold text-white">Inicio</a></li>
            <li><a id="nav-categorias" href="{{ route('catalog') }}" class="rounded-lg px-3.5 py-2 text-xs transition hover:bg-primary-50 hover:text-primary-700">Catálogo POS</a></li>
            <li><a id="nav-proceso" href="#proceso" class="rounded-lg px-3.5 py-2 text-xs transition hover:bg-primary-50 hover:text-primary-700">Proceso</a></li>
            <li><a id="nav-taller" href="#taller" class="rounded-lg px-3.5 py-2 text-xs transition hover:bg-primary-50 hover:text-primary-700">Taller</a></li>
            <li><a id="nav-contacto" href="#contacto" class="rounded-lg px-3.5 py-2 text-xs transition hover:bg-primary-50 hover:text-primary-700">Contacto</a></li>
        </ul>

        <div class="flex items-center gap-2">
            <a id="nav-cart" href="{{ route('cart') }}" aria-label="Carrito" class="relative hidden h-10 w-10 items-center justify-center rounded-full text-ink-600 transition hover:bg-primary-50 hover:text-primary-700 sm:flex">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
                <span x-show="$store.cart.count > 0" x-cloak x-text="$store.cart.count" class="absolute -right-0.5 -top-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-tertiary px-1 text-[10px] font-bold text-white"></span>
            </a>
            @auth
                <a id="nav-account" href="{{ auth()->user()->isAdmin() ? route('admin.products.index') : route('account') }}" class="btn-primary hidden !px-5 !py-2.5 !text-xs sm:inline-flex">
                    {{ auth()->user()->isAdmin() ? 'Panel Admin' : 'Mi cuenta ('.auth()->user()->name.')' }}
                </a>
            @else
                <a id="nav-login" href="{{ route('login') }}" class="hidden rounded-lg px-3.5 py-2 text-xs font-bold text-ink-600 transition hover:bg-primary-50 hover:text-primary-700 sm:inline-flex">Iniciar Sesión</a>
                <a id="nav-register" href="{{ route('register') }}" class="btn-primary hidden !px-5 !py-2.5 !text-xs sm:inline-flex">Registrarse</a>
            @endauth
            <button id="nav-toggle" type="button" @click="open = !open" class="flex h-10 w-10 items-center justify-center rounded-full text-ink-700 hover:bg-primary-50 lg:hidden" aria-label="Abrir menú">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </nav>

    <div x-show="open" x-cloak x-transition class="border-t border-primary-100 bg-white px-4 pb-4 lg:hidden">
        <ul class="flex flex-col gap-1 py-3 text-sm font-semibold text-ink-700">
            <li><a @click="open=false" href="#inicio" class="block rounded-xl px-4 py-3 hover:bg-primary-50">Inicio</a></li>
            <li><a @click="open=false" href="{{ route('catalog') }}" class="block rounded-xl px-4 py-3 hover:bg-primary-50">Catálogo POS</a></li>
            <li><a @click="open=false" href="#proceso" class="block rounded-xl px-4 py-3 hover:bg-primary-50">Proceso</a></li>
            <li><a @click="open=false" href="#taller" class="block rounded-xl px-4 py-3 hover:bg-primary-50">Taller</a></li>
            <li><a @click="open=false" href="#contacto" class="block rounded-xl px-4 py-3 hover:bg-primary-50">Contacto</a></li>
        </ul>
        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.products.index') : route('account') }}" class="btn-primary w-full">
                {{ auth()->user()->isAdmin() ? 'Panel Admin' : 'Mi cuenta' }}
            </a>
        @else
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('login') }}" class="btn-outlined w-full">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn-primary w-full">Registrarse</a>
            </div>
        @endauth
    </div>
</header>

<main>
{{-- ============ HERO ============ --}}
<section id="inicio" class="relative overflow-hidden bg-gradient-to-b from-surface via-primary-50/70 to-white">
    <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-tertiary/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 top-40 h-80 w-80 rounded-full bg-secondary/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1.08fr_0.92fr] lg:px-8 lg:py-20">
        <div class="animate-fade-up">
            <span class="inline-flex items-center gap-2 rounded-full border border-secondary-200 bg-secondary-50 px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-secondary-700">
                <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span> Taller Calificado 100% Hecho en México
            </span>
            <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-[3.4rem]">
                Personalización y <span class="text-primary-700">Sublimación de Alta Definición</span> con Orgullo Mexicano
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-ink-500 sm:text-lg">
                Fusionamos tecnología industrial de prensado térmico HD con insumos premium certificados para reproducir colores vibrantes que no se desvanecen. Impulsamos a marcas independientes, agencias creativas y pedidos mayoreo en toda la República Mexicana.
            </p>
            <div class="mt-7">
                <a id="hero-catalogo" href="{{ route('catalog') }}" class="btn-primary !rounded-xl !px-6 !py-3.5">
                    Explorar Catálogo POS
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>

            {{-- 3 tarjetas de garantía / capacidad debajo del CTA --}}
            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                @foreach ([
                    ['1440 DPI', 'Impresión fotográfica HD', 'bg-primary-50 text-primary-700'],
                    ['Cero Deslave', 'Garantía UV y lavado', 'bg-tertiary-50 text-tertiary'],
                    ['48 Horas', 'Despacho nacional', 'bg-secondary-50 text-secondary-700'],
                ] as [$val, $lbl, $icls])
                    <div class="flex items-center gap-3 rounded-2xl border border-primary-100 bg-white px-4 py-3 shadow-soft">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-extrabold {{ $icls }}">★</span>
                        <div>
                            <p class="font-display text-sm font-extrabold text-ink">{{ $val }}</p>
                            <p class="text-[11px] text-ink-400">{{ $lbl }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Visual del hero --}}
        <div class="relative mx-auto w-full max-w-lg">
            <div class="relative overflow-hidden rounded-[2rem] border-4 border-white bg-white shadow-lift">
                <div class="aspect-[4/3] bg-gradient-to-br from-primary-50 to-tertiary-50 p-6">
                    <x-product-art type="mug" class="animate-float" />
                </div>
                <div class="border-t border-primary-100 bg-white px-5 py-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded bg-secondary-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-secondary-800">Prensa Calibrada</span>
                        <span class="text-[11px] font-bold text-ink-400">3D-ICC Grado 1</span>
                    </div>
                    <p class="mt-1.5 font-display text-lg font-extrabold text-ink">200°C / Perfil CMYK</p>
                    <p class="mt-0.5 text-xs text-ink-500">Impresión ultra-definida con alta fidelidad cromática en cerámica y textiles.</p>
                    <div class="mt-3 flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-primary-700"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-tertiary"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-secondary"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-ink"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MÉTRICAS (FRANJA CLARA) ============ --}}
<section aria-label="Cifras de calidad" class="border-y border-primary-100 bg-primary-50/70">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-y-6 px-4 py-8 text-center sm:px-6 md:grid-cols-4 lg:px-8">
        @foreach ([
            ['24-48h', 'Tiempo de Producción', 'text-primary-700'],
            ['1440 DPI', 'Resolución de Tinta', 'text-tertiary'],
            ['120+', 'Modos Combinados POS', 'text-ink'],
            ['100%', 'Satisfacción Garantizada', 'text-ink'],
        ] as [$n, $l, $cls])
            <div class="reveal">
                <p class="font-display text-2xl font-extrabold md:text-3xl {{ $cls }}">{{ $n }}</p>
                <p class="mt-1 text-xs font-medium text-ink-500">{{ $l }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ CATEGORÍAS ============ --}}
<section id="categorias" x-data="{ filtro: 'todos' }" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="reveal max-w-2xl">
                <span class="section-tag mb-3">Línea Premium para Personalización</span>
                <h2 class="section-title">Categorías Estrella de Sublimación</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-500">Bases vírgenes de polímero grado A+ preparadas para retener tintas reactivas con acabado espejo y resistencia industrial al lavavajillas y sol.</p>
            </div>
            <div class="reveal flex flex-wrap gap-2" role="tablist" aria-label="Filtrar productos">
                @foreach (['todos' => 'Todos', 'tazas' => 'Tazas & Termos', 'textil' => 'Textiles'] as $key => $name)
                    <button type="button" id="filtro-{{ $key }}" role="tab" @click="filtro='{{ $key }}'"
                            :class="filtro==='{{ $key }}' ? 'chip chip-active' : 'chip'">{{ $name }}</button>
                @endforeach
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featuredProducts as $i => $p)
                @php
                    $slug = $p->category?->slug;
                    $group = match ($slug) {
                        'tazas', 'termos' => 'tazas',
                        'camisetas', 'sudaderas' => 'textil',
                        default => 'otros',
                    };
                @endphp
                <article x-show="filtro==='todos' || filtro==='{{ $group }}'" x-transition.opacity.duration.300ms
                         class="card-hover reveal group flex flex-col overflow-hidden" style="transition-delay: {{ $i * 80 }}ms">
                    <a href="{{ route('catalog.show', $p) }}" class="relative block aspect-[4/3] overflow-hidden bg-gradient-to-br from-primary-50 to-tertiary-50/70 p-5">
                        @if ($p->badge)
                            <span class="absolute left-3 top-3 z-10 rounded-md bg-tertiary px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-white shadow-soft">{{ $p->badge }}</span>
                        @endif
                        <span class="absolute left-3 top-10 z-10 rounded-md bg-white/95 px-2 py-0.5 text-[9px] font-bold text-ink-600 shadow-soft">SKU: {{ $p->sku }}</span>
                        <span class="absolute bottom-3 right-3 z-10 rounded-lg bg-white/95 px-2.5 py-1 text-xs font-extrabold text-primary-700 shadow-soft">Desde {{ $p->price_label }} MXN</span>
                        <x-product-visual :product="$p" class="transition-transform duration-500 group-hover:scale-110 group-hover:-rotate-2" />
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-secondary-600">{{ $p->category?->name }}</p>
                        <h3 class="mt-1 font-display text-base font-bold leading-snug text-ink">
                            <a href="{{ route('catalog.show', $p) }}" class="hover:text-primary-700">{{ $p->name }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-ink-500">{{ $p->description }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4 text-xs">
                            <span class="text-[11px] font-semibold text-ink-400">Stock: {{ number_format($p->stock) }}</span>
                            <a href="{{ route('catalog.show', $p) }}" class="font-bold text-primary-700 hover:underline">Personalizar →</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PROCESO ============ --}}
<section id="proceso" class="bg-surface/50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal mx-auto max-w-2xl text-center">
            <span class="section-tag mb-4">Ingeniería Térmica & Artesanía</span>
            <h2 class="section-title">El Proceso de Precisión Sublistation</h2>
            <p class="mt-3 text-sm text-ink-500">Transformamos archivos vectoriales e ilustraciones en productos físicos de alta gama mediante un flujo técnico meticuloso de 4 etapas.</p>
        </div>

        <ol class="relative mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="absolute left-[12%] right-[12%] top-8 hidden h-0.5 bg-gradient-to-r from-primary-300 via-tertiary-200 to-secondary-300 lg:block"></div>
            @foreach ([
                ['01', '1. Sube o Selecciona', 'Carga tus archivos AI, PSD o PNG a 300 DPI, o elige nuestra librería de plantillas de marcas listas para personalizar para tu marca o evento.', 'Formatos PDF, PNG, PSD, AI', 'M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M12 4v12m0-12-4 4m4-4 4 4', 'bg-primary-50 text-primary-700'],
                ['02', '2. Calibración CMYK HD', 'Impresión con tinta UV reactiva en lote para mantener la curva de color exacta y garantizar blancos puros y tonos intensos.', 'Perfiles ICC Subli-MX Pro 4K', 'M12 3a9 9 0 1 0 0 18c1.1 0 1.5-.8 1.2-1.6-.3-.9.1-1.9 1.3-1.9H17a4 4 0 0 0 4-4c0-5-4-10.5-9-10.5Z', 'bg-tertiary-50 text-tertiary'],
                ['03', '3. Prensado Térmico 200°C', 'Planchas neumáticas mantienen presión constante y calor homogéneo para transferir el pigmento a nivel molecular sin bordes ni relieves.', 'Presión: 4 Bar | 180-200°C', 'M13 10V3L4 14h7v7l9-11h-7z', 'bg-secondary-50 text-secondary-700'],
                ['04', '4. Empaque Ecológico', 'Inspección óptica individualizada de bordes y contrastes, sellado con papel protector y empaque kraft reforzado para envío protegido.', 'Cartón 100% biodegradable', 'M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'bg-primary-50 text-primary-700'],
            ] as $i => [$n, $t, $d, $pill, $icon, $cls])
                <li class="card-hover reveal relative flex flex-col p-6" style="transition-delay: {{ $i * 90 }}ms">
                    <div class="flex items-center justify-between">
                        <span class="relative z-10 flex h-12 w-12 items-center justify-center rounded-2xl {{ $cls }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        </span>
                        <span class="font-display text-4xl font-extrabold text-primary-100">{{ $n }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-base font-bold text-ink">{{ $t }}</h3>
                    <p class="mt-2 flex-1 text-xs leading-relaxed text-ink-500">{{ $d }}</p>
                    <p class="mt-4 rounded-lg bg-ink-50 px-3 py-1.5 text-[10px] font-bold text-ink-500">{{ $pill }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ POR QUÉ ELEGIRNOS ============ --}}
<section id="taller" class="bg-white py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
        {{-- Visual del taller + 2 tarjetas inferiores --}}
        <div class="reveal space-y-4">
            <div class="relative overflow-hidden rounded-[2rem] border border-primary-100 bg-gradient-to-br from-ink-800 via-primary-800 to-primary-700 p-6 shadow-lift">
                <div class="relative h-64 overflow-hidden rounded-2xl">
                    <x-workshop-art />
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-white">
                    <span class="rounded-full bg-white/15 px-3 py-1 font-bold">Taller Central · CDMX & Monterrey</span>
                    <span class="font-semibold text-secondary">Capacidad +3,500 pzas/día</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl border border-primary-100 bg-primary-50/40 p-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-tertiary">Tintas Originales</p>
                    <p class="mt-1 font-display text-sm font-bold text-ink">Coreanas & Japonesas</p>
                    <p class="mt-1 text-[11px] text-ink-500">Cero sedimentos en cabezal y negros más profundos.</p>
                </div>
                <div class="rounded-2xl border border-primary-100 bg-primary-50/40 p-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-primary-700">Facturación CFDI</p>
                    <p class="mt-1 font-display text-sm font-bold text-ink">Versión 4.0</p>
                    <p class="mt-1 text-[11px] text-ink-500">Descarga inmediata desde tu portal de cliente.</p>
                </div>
            </div>
        </div>

        <div>
            <div class="reveal">
                <span class="section-tag mb-3">La Diferencia Sublistation</span>
                <h2 class="section-title">¿Por qué los mejores estudios y marcas eligen nuestro taller?</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-500">No somos un intermediario virtual. Contamos con líneas de producción propias en México y capacidad instalada de más de 3,500 piezas diarias.</p>
            </div>

            <div class="mt-7 grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['Taller Propio y Stock Real', 'Sin intermediarios ni demoras. Mantenemos stock de 50,000+ piezas para garantizar el envío exprés.', 'bg-primary-50 text-primary-700', 'M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6'],
                    ['Gama Cromática Ampliada', 'Nuestras máquinas operan con tintas CMYK + flúor para acabados vívidos, tonos piel reales y contraste nítido.', 'bg-tertiary-50 text-tertiary', 'M12 3c4 4.5 6 7.5 6 10.5a6 6 0 0 1-12 0C6 10.5 8 7.5 12 3Z'],
                    ['Precios Escalados POS', 'Tabulador dinámico de mayoreo desde 12, 50, 100 y 500 unidades. Ideal para marcas y agencias.', 'bg-secondary-50 text-secondary-700', 'M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ['Asesoría Técnica de Preprensa', 'Revisamos cada archivo antes de transferir para ajustar resolución, sangrado y color sin costo.', 'bg-primary-50 text-primary-700', 'M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z'],
                ] as $i => [$t, $d, $cls, $icon])
                    <div class="card-hover reveal p-5" style="transition-delay: {{ $i * 70 }}ms">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $cls }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        </span>
                        <h3 class="mt-3 font-display text-sm font-bold text-ink">{{ $t }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-500">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section id="contacto" class="px-4 py-16 sm:px-6 lg:px-8">
    <div class="reveal relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-gradient-to-r from-primary-800 via-primary-700 to-tertiary-600 px-6 py-14 shadow-lift sm:px-14">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-secondary/25 blur-3xl"></div>

        <div class="relative max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white backdrop-blur">
                ★ Promoción Especial de Lanzamiento
            </span>
            <h2 class="mt-5 font-display text-3xl font-extrabold leading-tight text-white sm:text-5xl">¿Listo para sublimar tus ideas al más alto nivel?</h2>
            <p class="mt-4 text-sm leading-relaxed text-primary-100 sm:text-base">
                Regístrate hoy en la plataforma y obtén un <strong class="text-white">15% de descuento directo</strong> en tu primer pedido de mostrador o en línea con código <span class="rounded bg-white/20 px-2 py-0.5 font-mono text-xs font-bold text-white">SUBLI15</span>.
            </p>

            <form x-data="{ sent: false }" @submit.prevent="sent = true" class="mt-7 flex flex-col gap-3 sm:flex-row">
                <label for="cta-email" class="sr-only">Correo electrónico</label>
                <input id="cta-email" type="email" required placeholder="Ingresa tu correo para recibir tu cupón..."
                       class="w-full rounded-xl border-0 bg-white px-5 py-3.5 text-sm text-ink placeholder:text-ink-300 focus:ring-4 focus:ring-secondary/60">
                <button id="cta-submit" type="submit" class="btn-accent !rounded-xl !px-6 !py-3.5 whitespace-nowrap" x-text="sent ? '¡Cupón enviado!' : 'Reclamar Descuento →'">Reclamar Descuento →</button>
            </form>

            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-[11px] font-semibold text-primary-100">
                <span>✓ Sin pedido mínimo</span>
                <span>✓ Factura inmediata SAT</span>
                <span>✓ Soporte WhatsApp directo</span>
            </div>
        </div>
    </div>
</section>
</main>

{{-- ============ FOOTER ============ --}}
<footer class="border-t border-primary-100 bg-ink-50">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="Sublistation" class="h-20 w-auto rounded-2xl shadow-soft">
            <p class="mt-4 max-w-xs text-xs leading-relaxed text-ink-500">Taller creativo de sublimación, serigrafía y artículos promocionales personalizados de alta resolución con orgullo mexicano.</p>
        </div>

        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Garantía y Entrega</h3>
            <ul class="mt-4 space-y-2.5 text-xs text-ink-500">
                <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>Envíos seguros a todo México</li>
                <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>Fidelidad de color CMYK certificada</li>
                <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>Producción estándar en 24-48 horas</li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Estudio y Contacto</h3>
            <ul class="mt-4 space-y-2.5 text-xs text-ink-500">
                <li><a href="mailto:hola@sublistation.mx" class="transition hover:text-primary-700">hola@sublistation.mx</a></li>
                <li><a href="tel:+520000000000" class="transition hover:text-primary-700">+52 (000) 000 0000</a></li>
                <li>Lun – Sáb · 9:00 a 19:00 h</li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-xs font-bold uppercase tracking-widest text-ink">Insignias del Taller</h3>
            <div class="mt-4 space-y-2.5 text-xs">
                <p class="rounded-xl bg-white px-3.5 py-2.5 font-bold text-tertiary-700 shadow-soft">100% Hecho en México · Tintas ecológicas</p>
                <p class="rounded-xl bg-white px-3.5 py-2.5 font-bold text-primary-700 shadow-soft">Precios de Mayoreo POS · CFDI 4.0</p>
            </div>
        </div>
    </div>

    <div class="border-t border-primary-100">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-[11px] text-ink-400 sm:flex-row sm:px-6 lg:px-8">
            <p>© {{ date('Y') }} Sublistation México. Todos los derechos reservados.</p>
            <div class="flex gap-5">
                <a href="#" class="transition hover:text-primary-700">Términos de Servicio</a>
                <a href="#" class="transition hover:text-primary-700">Aviso de Privacidad</a>
                <a href="#" class="transition hover:text-primary-700">Políticas de Reimpresión</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Animación de aparición al hacer scroll
    (() => {
        const items = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { items.forEach(el => el.classList.add('is-visible')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } });
        }, { threshold: 0.12 });
        items.forEach(el => io.observe(el));
    })();

    // Sincronización en tiempo real si el admin agrega, edita o desactiva productos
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
<style>[x-cloak]{display:none!important}</style>
</body>
</html>
