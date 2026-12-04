{{-- Panel lateral del carrito + aviso (toast). Usa el store Alpine "cart". --}}
<div x-data>
    {{-- Toast --}}
    <div x-show="$store.cart.toast" x-cloak x-transition.opacity
         class="fixed bottom-5 left-1/2 z-[70] -translate-x-1/2 rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white shadow-lift" role="status">
        <span x-text="$store.cart.toast"></span>
    </div>

    {{-- Overlay --}}
    <div x-show="$store.cart.open" x-cloak x-transition.opacity @click="$store.cart.open = false"
         class="fixed inset-0 z-[60] bg-ink/50 backdrop-blur-sm"></div>

    <aside x-show="$store.cart.open" x-cloak
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
           @keydown.escape.window="$store.cart.open = false"
           class="fixed inset-y-0 right-0 z-[65] flex w-full max-w-md flex-col bg-white shadow-2xl" aria-label="Carrito POS">
        <div class="flex items-center justify-between border-b border-primary-100 px-6 py-4">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">Carrito POS</h2>
                <p class="text-xs text-ink-400"><span x-text="$store.cart.count"></span> artículo(s)</p>
            </div>
            <button type="button" @click="$store.cart.open = false" class="flex h-9 w-9 items-center justify-center rounded-full text-ink-500 hover:bg-primary-50" aria-label="Cerrar carrito">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-4">
            <template x-if="$store.cart.items.length === 0">
                <div class="flex h-full flex-col items-center justify-center text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-primary-50 text-primary-600">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.76L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/></svg>
                    </span>
                    <p class="mt-4 font-display font-bold text-ink">Tu carrito está vacío</p>
                    <p class="mt-1 text-sm text-ink-500">Agrega artículos del catálogo para cotizarlos.</p>
                </div>
            </template>

            <ul class="divide-y divide-primary-100">
                <template x-for="item in $store.cart.items" :key="item.sku">
                    <li class="flex gap-3 py-4">
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-ink-400" x-text="'SKU: ' + item.sku"></p>
                            <p class="mt-0.5 text-sm font-bold leading-snug text-ink" x-text="item.name"></p>
                            <p class="mt-1 text-xs text-ink-500"><span x-text="$store.cart.money(item.price)"></span> por <span x-text="item.unit"></span></p>
                            <div class="mt-2 inline-flex items-center rounded-lg border border-primary-100">
                                <button type="button" @click="$store.cart.setQty(item.sku, item.qty - 1)" class="h-8 w-8 text-ink-600 hover:bg-primary-50" aria-label="Menos">−</button>
                                <input type="number" min="1" :value="item.qty" @change="$store.cart.setQty(item.sku, $event.target.value)"
                                       class="h-8 w-12 border-0 p-0 text-center text-sm font-semibold focus:ring-0" aria-label="Cantidad">
                                <button type="button" @click="$store.cart.setQty(item.sku, item.qty + 1)" class="h-8 w-8 text-ink-600 hover:bg-primary-50" aria-label="Más">+</button>
                            </div>
                        </div>
                        <div class="flex flex-col items-end justify-between">
                            <p class="font-display text-sm font-extrabold text-primary-700" x-text="$store.cart.money(item.price * item.qty)"></p>
                            <button type="button" @click="$store.cart.remove(item.sku)" class="text-xs font-semibold text-tertiary hover:underline">Quitar</button>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <div class="border-t border-primary-100 bg-ink-50 px-6 py-5" x-show="$store.cart.items.length > 0">
            <div class="flex items-center justify-between text-sm">
                <span class="font-semibold text-ink-600">Subtotal (IVA incluido)</span>
                <span class="font-display text-xl font-extrabold text-ink" x-text="$store.cart.money($store.cart.total)"></span>
            </div>
            <p class="mt-1 text-[11px] text-ink-400">Envío y descuentos por mayoreo se calculan en la cotización.</p>
            <a href="{{ route('cart') }}" class="btn-primary mt-4 w-full !py-3.5">Ir al Carrito y Checkout</a>
            <button type="button" @click="$store.cart.clear()" class="mt-2 w-full text-center text-xs font-semibold text-ink-500 hover:text-tertiary">Vaciar carrito</button>
        </div>
    </aside>
</div>
