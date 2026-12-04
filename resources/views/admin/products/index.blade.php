<x-admin-layout title="Productos" active="productos">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Productos de la Tienda</h1>
            <p class="text-xs text-ink-500">Agrega, edita o desactiva artículos. Los desactivados se ocultan al cliente pero siguen aquí para reactivarlos.</p>
        </div>
        <a id="admin-add-product" href="{{ route('admin.products.create') }}" class="btn-primary !rounded-xl">
            + Agregar Producto
        </a>
    </div>

    {{-- Filtros simples + Buscador --}}
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.products.index', ['status' => 'all', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'all' ? 'bg-primary-700 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Todos ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'active', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'active' ? 'bg-emerald-600 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Activos ({{ $counts['active'] }})
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'inactive', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'inactive' ? 'bg-ink text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Desactivados ({{ $counts['inactive'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por nombre o SKU..."
                   class="w-60 rounded-xl border-primary-100 bg-primary-50 px-3 py-1.5 text-xs focus:bg-white">
            <button type="submit" class="btn-secondary !rounded-xl !px-3.5 !py-1.5 !text-xs">Buscar</button>
        </form>
    </div>

    {{-- Tabla simple de productos --}}
    <div class="mt-5 overflow-hidden rounded-2xl border border-primary-100 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-primary-100 bg-primary-50/70 text-[10px] font-extrabold uppercase tracking-wider text-ink-500">
                    <tr>
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-100">
                    @forelse ($products as $product)
                        <tr id="admin-row-{{ $product->sku }}" class="{{ $product->is_active ? '' : 'bg-ink-50/70 opacity-75' }}">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-primary-50 p-1">
                                        <x-product-visual :product="$product" />
                                    </div>
                                    <div>
                                        <p class="font-display font-bold text-ink">{{ $product->name }}</p>
                                        <p class="text-[11px] text-ink-400">{{ $product->subtitle }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-[11px] font-bold text-ink-600">{{ $product->sku }}</td>
                            <td class="px-4 py-3 text-ink-600">{{ $product->category?->name }}</td>
                            <td class="px-4 py-3 font-display font-extrabold text-primary-700">{{ $product->price_label }} MXN</td>
                            <td class="px-4 py-3 font-semibold text-ink-600">{{ number_format($product->stock) }}</td>
                            <td class="px-4 py-3">
                                @if ($product->is_active)
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">Activo</span>
                                @else
                                    <span class="rounded-full bg-ink-200 px-2.5 py-0.5 text-[10px] font-bold text-ink-600">Desactivado</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a id="edit-{{ $product->sku }}" href="{{ route('admin.products.edit', $product) }}"
                                       class="rounded-lg border border-primary-200 px-3 py-1.5 text-[11px] font-bold text-primary-700 hover:bg-primary-50">
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button id="toggle-{{ $product->sku }}" type="submit"
                                                class="rounded-lg px-3 py-1.5 text-[11px] font-bold {{ $product->is_active ? 'bg-tertiary-50 text-tertiary-700 hover:bg-tertiary hover:text-white' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                            {{ $product->is_active ? 'Desactivar' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-ink-400">No hay productos que coincidan con la búsqueda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
