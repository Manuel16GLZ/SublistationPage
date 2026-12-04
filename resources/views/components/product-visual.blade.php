@props(['product', 'base' => null, 'angle' => 'front'])

@if ($product->image_path && $angle === 'front')
    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
         {{ $attributes->merge(['class' => 'h-full w-full rounded-xl object-cover']) }}>
@else
    <x-catalog-art :type="$product->art" :tone="$product->tone" :base="$base ?? $product->base_color" :angle="$angle" {{ $attributes }} />
@endif
