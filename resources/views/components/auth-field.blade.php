@props(['label', 'name', 'icon' => null, 'for' => null])

{{-- Campo de formulario con etiqueta, ícono opcional y error de validación --}}
<div {{ $attributes->only('class') }}>
    <div class="mb-1.5 flex items-center justify-between gap-2">
        <label for="{{ $for ?? $name }}" class="text-xs font-semibold text-ink-700">{{ $label }}</label>
        {{ $hint ?? '' }}
    </div>
    <div class="relative">
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-3.5 z-10 flex items-center text-ink-400">
                <x-icon :name="$icon" class="h-[18px] w-[18px]" />
            </span>
        @endif
        {{ $slot }}
    </div>
    @error($name)
        <p class="mt-1.5 flex items-center gap-1 text-xs font-medium text-tertiary-600" role="alert">{{ $message }}</p>
    @enderror
</div>
