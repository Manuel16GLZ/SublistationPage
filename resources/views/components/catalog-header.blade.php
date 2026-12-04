@props(['active' => 'catalogo'])
@php
    $links = [
        'inicio' => ['Inicio', route('home'), 'M2.25 12 11.2 3.05a1.13 1.13 0 0 1 1.6 0L21.75 12M4.5 9.75v10.13c0 .62.5 1.12 1.13 1.12H9.75v-4.88c0-.62.5-1.12 1.13-1.12h2.25c.62 0 1.13.5 1.13 1.13V21h4.13c.62 0 1.12-.5 1.12-1.13V9.75M8.25 21h8.25'],
        'catalogo' => ['Catálogo POS', route('catalog'), null],
        'carrito' => ['Carrito y Checkout', route('cart'), null],
        'cuenta' => ['Mi Cuenta / Pedidos', auth()->check() ? route('account') : route('login'), null],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-primary-100 bg-white/90 backdrop-blur-xl" x-data="{ menu: false }">
    <div class="mx-auto flex max-w-[88rem] items-center justify-between gap-4 px-4 py-2.5 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Sublistation, ir al inicio">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 rounded-lg object-cover">
            <span class="leading-tight">
                <span class="block font-display text-sm font-extrabold uppercase tracking-wide text-ink">Sublistation</span>
                <span class="block text-[9px] font-bold uppercase tracking-widest text-ink-400">Estudio Creativo MX</span>
            </span>
        </a>

        <nav class="hidden items-center gap-0.5 text-[13px] font-semibold text-ink-600 lg:flex" aria-label="Catálogo">
            @foreach ($links as $key => [$label, $url, $icon])
                <a id="catnav-{{ $key }}" href="{{ $url }}"
                   class="flex items-center gap-1.5 rounded-lg px-3 py-2 transition {{ $active === $key ? 'bg-primary-50 text-primary-700' : 'hover:bg-primary-50/70 hover:text-primary-700' }}">
                    @if ($icon)
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    @endif
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <span class="hidden items-center gap-1 rounded-lg border border-primary-100 bg-white px-2.5 py-1.5 text-[11px] font-bold text-ink-600 md:inline-flex">
                MXN <x-icon name="chevron-down" class="h-3 w-3" />
            </span>

            @auth
                <button id="catnav-cart" type="button" @click="$store.cart.open = true" aria-label="Abrir carrito"
                        class="relative flex h-10 w-10 items-center justify-center rounded-full text-ink-600 transition hover:bg-primary-50 hover:text-primary-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
                    <span x-show="$store.cart.count > 0" x-cloak x-text="$store.cart.count"
                          class="absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-tertiary px-1 text-[10px] font-bold text-white"></span>
                </button>
            @else
                <a id="catnav-cart" href="{{ route('login') }}" aria-label="Iniciar sesión para usar el carrito"
                   class="relative flex h-10 w-10 items-center justify-center rounded-full text-ink-600 transition hover:bg-primary-50 hover:text-primary-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
                </a>
            @endauth

            @auth
                @if (auth()->user()->isAdmin())
                    <a id="catnav-admin" href="{{ route('admin.products.index') }}" class="btn-primary hidden !rounded-lg !px-4 !py-2 !text-xs sm:inline-flex">Panel Admin</a>
                @else
                    <a id="catnav-account" href="{{ route('account') }}" class="btn-primary hidden !rounded-lg !px-4 !py-2 !text-xs sm:inline-flex">Mi cuenta ({{ auth()->user()->name }})</a>
                @endif
            @else
                <a id="catnav-login" href="{{ route('login') }}" class="hidden px-2 text-xs font-bold text-ink-600 transition hover:text-primary-700 sm:inline-block">Iniciar Sesión</a>
                <a id="catnav-register" href="{{ route('register') }}" class="btn-primary hidden !rounded-lg !px-4 !py-2 !text-xs sm:inline-flex">Registrarse</a>
            @endauth

            <button type="button" @click="menu = !menu" class="flex h-10 w-10 items-center justify-center rounded-full text-ink-700 hover:bg-primary-50 lg:hidden" aria-label="Abrir menú">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div x-show="menu" x-cloak x-transition class="border-t border-primary-100 bg-white px-4 py-3 lg:hidden">
        <div class="flex flex-col gap-1 text-sm font-semibold text-ink-700">
            @foreach ($links as [$label, $url])
                <a href="{{ $url }}" class="rounded-xl px-4 py-2.5 hover:bg-primary-50">{{ $label }}</a>
            @endforeach
            @guest
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="btn-outlined !py-2.5">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn-primary !py-2.5">Registrarse</a>
                </div>
            @endguest
        </div>
    </div>

    {{-- Franja de estado del taller --}}
    <div class="border-t border-primary-100 bg-primary-50/80">
        <div class="mx-auto flex max-w-[88rem] flex-wrap items-center justify-between gap-x-4 gap-y-1.5 px-4 py-1.5 text-[11px] sm:px-6">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span class="inline-flex items-center gap-1.5 rounded-md bg-primary-100 px-2 py-0.5 font-extrabold uppercase tracking-wider text-primary-700">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-primary-600"></span> Estado Taller Activo
                </span>
                <span class="text-ink-500">Prensas térmicas al 100% · Despacho en 24-48h</span>
                <span class="hidden font-semibold text-ink-600 md:inline">Caja POS: <span class="text-ink">TERMINAL-MTY-02</span></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-md bg-secondary-100 px-2 py-0.5 font-bold text-secondary-800">🔥 Mayoreo Exprés: 35% OFF en +24 piezas</span>
                <span class="hidden rounded-md bg-tertiary-50 px-2 py-0.5 font-bold text-tertiary-600 sm:inline">Perfil CMYK Calibrado</span>
            </div>
        </div>
    </div>
</header>
