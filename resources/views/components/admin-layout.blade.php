@props(['title' => 'Panel Admin', 'active' => 'productos'])
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Admin Sublistation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-50 font-sans text-ink-700 antialiased">

<header class="sticky top-0 z-40 border-b border-primary-100 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="Sublistation" class="h-10 w-10 rounded-lg object-cover">
                <span class="leading-tight">
                    <span class="block font-display text-sm font-extrabold uppercase text-ink">Sublistation</span>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-tertiary">Panel Administrador</span>
                </span>
            </a>

            <nav class="ml-4 flex items-center gap-1 text-xs font-bold" aria-label="Navegación admin">
                <a id="admin-nav-products" href="{{ route('admin.products.index') }}"
                   class="rounded-lg px-3.5 py-2 transition {{ $active === 'productos' ? 'bg-primary-700 text-white' : 'text-ink-600 hover:bg-primary-50' }}">
                    Productos
                </a>
                <a id="admin-nav-orders" href="{{ route('admin.orders.index') }}"
                   class="rounded-lg px-3.5 py-2 transition {{ $active === 'pedidos' ? 'bg-primary-700 text-white' : 'text-ink-600 hover:bg-primary-50' }}">
                    Pedidos
                </a>
                <a id="admin-nav-reviews" href="{{ route('admin.reviews.index') }}"
                   class="rounded-lg px-3.5 py-2 transition {{ $active === 'resenas' ? 'bg-primary-700 text-white' : 'text-ink-600 hover:bg-primary-50' }}">
                    Reseñas
                </a>
                <a id="admin-nav-users" href="{{ route('admin.users.index') }}"
                   class="rounded-lg px-3.5 py-2 transition {{ $active === 'usuarios' ? 'bg-primary-700 text-white' : 'text-ink-600 hover:bg-primary-50' }}">
                    Usuarios
                </a>
                <a href="{{ route('catalog') }}" class="rounded-lg px-3.5 py-2 text-ink-600 hover:bg-primary-50">
                    Ver Catálogo
                </a>
                <a href="{{ route('home') }}" class="hidden rounded-lg px-3.5 py-2 text-ink-600 hover:bg-primary-50 sm:inline-block">
                    Ver Inicio
                </a>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <span class="rounded-full bg-primary-50 px-3 py-1 text-xs font-bold text-primary-700">
                Admin: {{ auth()->user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button id="admin-logout" type="submit" class="btn-outlined !rounded-lg !px-3.5 !py-1.5 !text-xs">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
    @if (session('admin_status'))
        <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800" role="status">
            <span>{{ session('admin_status') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">✕</button>
        </div>
    @endif

    {{ $slot }}
</main>

</body>
</html>
