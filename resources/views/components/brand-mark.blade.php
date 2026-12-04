@props(['subtitle' => 'Taller & POS', 'dot' => false, 'dark' => false])

{{-- Marca compacta: cuadro azul con impresora + nombre --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }} aria-label="Sublistation, ir al inicio">
    <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $dark ? 'bg-white text-primary-700' : 'bg-primary-700 text-white shadow-soft' }}">
        <x-icon name="printer" class="h-6 w-6" />
    </span>
    <span class="leading-tight">
        <span class="block font-display text-base font-bold {{ $dark ? 'text-white' : 'text-ink' }}">Sublistation</span>
        <span class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider {{ $dark ? 'text-primary-100' : 'text-ink-500' }}">
            @if ($dot)<span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>@endif
            {{ $subtitle }}
        </span>
    </span>
</a>
