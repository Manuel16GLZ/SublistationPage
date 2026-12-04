<x-admin-layout title="Comentarios y Reseñas" active="resenas">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Comentarios y Reseñas</h1>
            <p class="text-xs text-ink-500">Modera las reseñas de los productos: apruébalas, ocúltalas o elimínalas. El promedio del producto se recalcula automático.</p>
        </div>
    </div>

    {{-- Filtros y buscador --}}
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.reviews.index', ['status' => 'all', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'all' ? 'bg-primary-700 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Todas ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.reviews.index', ['status' => 'approved', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Visibles ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.reviews.index', ['status' => 'hidden', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === 'hidden' ? 'bg-ink text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Ocultas ({{ $counts['hidden'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por producto, autor o texto..."
                   class="w-64 rounded-xl border-primary-100 bg-primary-50 px-3 py-1.5 text-xs focus:bg-white">
            <button type="submit" class="btn-secondary !rounded-xl !px-3.5 !py-1.5 !text-xs">Buscar</button>
        </form>
    </div>

    {{-- Lista de reseñas --}}
    <div class="mt-5 space-y-3">
        @forelse ($reviews as $review)
            <article id="admin-review-{{ $review->id }}" class="flex flex-col justify-between gap-4 rounded-2xl border border-primary-100 bg-white p-5 shadow-soft sm:flex-row sm:items-center {{ $review->is_approved ? '' : 'opacity-70' }}">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-bold text-ink">{{ $review->author_name }}</span>
                        @if ($review->user)
                            <span class="text-ink-400">({{ $review->user->email }})</span>
                        @endif
                        <span class="text-ink-300">•</span>
                        @if ($review->product)
                            <a href="{{ route('catalog.show', $review->product) }}" class="font-bold text-primary-700 hover:underline">
                                {{ $review->product->name }} ({{ $review->product->sku }})
                            </a>
                        @endif
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $review->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-ink-200 text-ink-600' }}">
                            {{ $review->is_approved ? 'Visible' : 'Oculta' }}
                        </span>
                    </div>

                    <div class="mt-1.5 flex items-center gap-2">
                        <div class="flex text-secondary">
                            @for ($s = 1; $s <= 5; $s++)
                                <svg class="h-3.5 w-3.5 {{ $s <= $review->rating ? 'text-secondary' : 'text-ink-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="m10 1.5 2.6 5.5 6 .8-4.4 4.2 1.1 6-5.3-2.9-5.3 2.9 1.1-6L1.4 7.8l6-.8z"/></svg>
                            @endfor
                        </div>
                        <span class="text-[11px] text-ink-400">{{ $review->created_at->format('d M Y · H:i') }}</span>
                    </div>

                    <p class="mt-2 text-xs leading-relaxed text-ink-700">“{{ $review->comment }}”</p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                        @csrf
                        @method('PATCH')
                        <button id="toggle-review-{{ $review->id }}" type="submit"
                                class="rounded-lg px-3 py-1.5 text-[11px] font-bold {{ $review->is_approved ? 'bg-primary-50 text-primary-700 hover:bg-primary-100' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                            {{ $review->is_approved ? 'Ocultar' : 'Aprobar' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('¿Eliminar esta reseña permanentemente?')">
                        @csrf
                        @method('DELETE')
                        <button id="delete-review-{{ $review->id }}" type="submit"
                                class="rounded-lg bg-tertiary-50 px-3 py-1.5 text-[11px] font-bold text-tertiary-700 hover:bg-tertiary hover:text-white">
                            Eliminar
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-primary-200 bg-white p-12 text-center text-sm text-ink-400">
                Aún no hay comentarios ni reseñas registradas.
            </div>
        @endforelse
    </div>
</x-admin-layout>
