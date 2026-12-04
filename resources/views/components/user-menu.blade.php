@php
    $u = auth()->user();
@endphp
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    <button id="user-menu-btn" type="button" @click="open = !open"
            :aria-expanded="open" aria-haspopup="menu"
            class="inline-flex items-center gap-2 rounded-full border border-primary-100 bg-white py-1 pl-1 pr-3 text-xs font-bold text-ink shadow-soft transition hover:border-primary-300 hover:bg-primary-50/60">
        <span class="h-8 w-8 shrink-0 overflow-hidden rounded-full bg-gradient-to-br from-primary-700 to-tertiary text-white">
            @if ($u->avatar_path)
                <img src="{{ asset($u->avatar_path) }}" alt="{{ $u->name }}" class="h-full w-full object-cover">
            @else
                <span class="flex h-full w-full items-center justify-center font-display text-[11px] font-extrabold uppercase">
                    {{ strtoupper(substr($u->name, 0, 2)) }}
                </span>
            @endif
        </span>
        <span class="hidden max-w-[100px] truncate sm:inline">{{ $u->name }}</span>
        <x-icon name="chevron-down" class="h-3.5 w-3.5 text-ink-400 transition-transform" ::class="open ? 'rotate-180' : ''" />
    </button>

    <div x-show="open" x-cloak x-transition.origin.top.right role="menu"
         class="absolute right-0 z-50 mt-2 w-48 overflow-hidden rounded-2xl border border-primary-100 bg-white p-1.5 shadow-lift">
        <div class="border-b border-primary-50 px-3 py-2">
            <p class="truncate text-xs font-bold text-ink">{{ $u->name }}</p>
            <p class="truncate text-[10px] text-ink-400">{{ $u->email }}</p>
        </div>

        <a id="user-menu-profile" href="{{ route('account') }}" role="menuitem"
           class="mt-1 flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-ink-700 transition hover:bg-primary-50 hover:text-primary-700">
            <x-icon name="user" class="h-4 w-4 text-primary-600" /> Mi Perfil
        </a>

        @if ($u->isAdmin())
            <a id="user-menu-admin" href="{{ route('admin.products.index') }}" role="menuitem"
               class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-ink-700 transition hover:bg-primary-50 hover:text-primary-700">
                <x-icon name="shield" class="h-4 w-4 text-tertiary" /> Panel Admin
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-primary-50 pt-1">
            @csrf
            <button id="user-menu-logout" type="submit" role="menuitem"
                    class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs font-bold text-tertiary-600 transition hover:bg-tertiary-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                Cerrar Sesión
            </button>
        </form>
    </div>
</div>
