@php
    use App\Models\Product;
@endphp
<x-admin-layout :title="$isEdit ? 'Editar Producto' : 'Agregar Producto'" active="productos">
    <div class="mx-auto max-w-3xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-2xl font-bold text-ink">{{ $isEdit ? 'Editar Producto' : 'Agregar Nuevo Producto' }}</h1>
                <p class="text-xs text-ink-500">Completa el formato del producto. Se reflejará en el catálogo e inicio al guardar.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn-outlined !rounded-xl !py-2 !text-xs">← Volver al listado</a>
        </div>

        <form method="POST"
              enctype="multipart/form-data"
              action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
              class="mt-5 space-y-5 rounded-2xl border border-primary-100 bg-white p-6 shadow-soft">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="prod-name" class="mb-1 block text-xs font-bold text-ink-700">Nombre del Producto *</label>
                    <input id="prod-name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                           placeholder="Ej. Taza Mágica Edición Especial" class="auth-input !pl-4">
                    @error('name')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prod-sku" class="mb-1 block text-xs font-bold text-ink-700">SKU *</label>
                    <input id="prod-sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
                           placeholder="Ej. TAZ-ESP-2026" class="auth-input !pl-4 uppercase">
                    @error('sku')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prod-cat" class="mb-1 block text-xs font-bold text-ink-700">Categoría *</label>
                    <select id="prod-cat" name="category_id" required class="auth-input !pl-4">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="prod-sub" class="mb-1 block text-xs font-bold text-ink-700">Subtítulo / Especificación Corta *</label>
                    <input id="prod-sub" type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" required
                           placeholder="Ej. Sublimación Directa • 11oz" class="auth-input !pl-4">
                    @error('subtitle')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="prod-desc" class="mb-1 block text-xs font-bold text-ink-700">Descripción *</label>
                    <textarea id="prod-desc" name="description" rows="3" required
                              placeholder="Describe el material, acabado y uso recomendado..."
                              class="w-full rounded-xl border-0 bg-primary-50 px-4 py-3 text-sm text-ink ring-1 ring-inset ring-primary-100 focus:bg-white focus:ring-2 focus:ring-primary-500">{{ old('description', $product->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prod-price" class="mb-1 block text-xs font-bold text-ink-700">Precio (MXN) *</label>
                    <input id="prod-price" type="number" step="0.01" min="1" name="price" value="{{ old('price', $product->price) }}" required
                           placeholder="150" class="auth-input !pl-4">
                    @error('price')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prod-unit" class="mb-1 block text-xs font-bold text-ink-700">Unidad *</label>
                    <select id="prod-unit" name="price_unit" required class="auth-input !pl-4">
                        @foreach (['pieza', 'paquete', 'hoja', 'rollo'] as $u)
                            <option value="{{ $u }}" @selected(old('price_unit', $product->price_unit) === $u)>{{ ucfirst($u) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prod-stock" class="mb-1 block text-xs font-bold text-ink-700">Stock Disponible *</label>
                    <input id="prod-stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 50) }}" required
                           class="auth-input !pl-4">
                    @error('stock')<p class="mt-1 text-xs text-tertiary-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prod-tech" class="mb-1 block text-xs font-bold text-ink-700">Técnica *</label>
                    <select id="prod-tech" name="technique" required class="auth-input !pl-4">
                        @foreach (Product::TECHNIQUES as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('technique', $product->technique) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prod-color" class="mb-1 block text-xs font-bold text-ink-700">Color Base *</label>
                    <select id="prod-color" name="base_color" required class="auth-input !pl-4">
                        @foreach (Product::COLORS as $k => [$lbl])
                            <option value="{{ $k }}" @selected(old('base_color', $product->base_color) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prod-art" class="mb-1 block text-xs font-bold text-ink-700">Tipo de Ilustración *</label>
                    <select id="prod-art" name="art" required class="auth-input !pl-4">
                        @foreach ($arts as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('art', $product->art) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prod-tone" class="mb-1 block text-xs font-bold text-ink-700">Tono de Estampado *</label>
                    <select id="prod-tone" name="tone" required class="auth-input !pl-4">
                        @foreach ($tones as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('tone', $product->tone) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="prod-badge" class="mb-1 block text-xs font-bold text-ink-700">Etiqueta / Distintivo (opcional)</label>
                    <input id="prod-badge" type="text" name="badge" value="{{ old('badge', $product->badge) }}"
                           placeholder="Ej. Nuevo, Exclusivo, Llega en 3 hrs" class="auth-input !pl-4">
                </div>

                <input type="hidden" name="badge_style" value="{{ old('badge_style', $product->badge_style ?: 'primary') }}">

                <div class="sm:col-span-2 rounded-2xl border border-dashed border-primary-200 bg-primary-50/40 p-4"
                     x-data="{ preview: '{{ $product->image_path ? asset($product->image_path) : '' }}' }">
                    <label for="prod-image" class="mb-2 block text-xs font-bold text-ink-700">Imagen del Producto (.png o .jpg)</label>
                    <div class="flex flex-wrap items-center gap-4">
                        <template x-if="preview">
                            <img :src="preview" alt="Vista previa" class="h-20 w-20 rounded-xl border border-primary-100 bg-white object-cover shadow-soft">
                        </template>
                        <div class="flex-1">
                            <input id="prod-image" type="file" name="image" accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                                   class="block w-full text-xs text-ink-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-primary-700 file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-primary-600">
                            <p class="mt-1 text-[11px] text-ink-400">Opcional · Máximo 4 MB. Si no subes imagen, se usará la ilustración vectorial.</p>
                            @if ($isEdit && $product->image_path)
                                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-tertiary-700">
                                    <input type="checkbox" name="remove_image" value="1" class="auth-check"> Quitar imagen actual
                                </label>
                            @endif
                        </div>
                    </div>
                    @error('image')<p class="mt-1.5 text-xs font-medium text-tertiary-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-6 border-t border-primary-100 pt-4 text-xs font-semibold text-ink-700">
                <label class="inline-flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="is_immediate" value="1" class="auth-check" @checked(old('is_immediate', $product->is_immediate))>
                    Entrega inmediata (stock físico)
                </label>
                <label class="inline-flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="is_batch" value="1" class="auth-check" @checked(old('is_batch', $product->is_batch))>
                    Disponible por lote / maquila
                </label>
                <label class="inline-flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" class="auth-check" @checked(old('is_active', $product->is_active))>
                    Visible para clientes (Activo)
                </label>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}" class="btn-outlined !rounded-xl">Cancelar</a>
                <button id="prod-save" type="submit" class="btn-primary !rounded-xl !px-8">
                    {{ $isEdit ? 'Guardar Cambios' : 'Agregar Producto' }}
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
