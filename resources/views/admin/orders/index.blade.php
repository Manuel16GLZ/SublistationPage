<x-admin-layout title="Pedidos" active="pedidos">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Pedidos Realizados</h1>
            <p class="text-xs text-ink-500">Consulta quién compró, qué artículos y cantidades pidió, y actualiza el estado de producción.</p>
        </div>
    </div>

    {{-- Resumen simple --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
            <p class="text-[10px] font-extrabold uppercase tracking-widest text-ink-400">Pedidos Totales</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-ink">{{ $totalOrders }}</p>
        </div>
        <div class="rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
            <p class="text-[10px] font-extrabold uppercase tracking-widest text-ink-400">Piezas Compradas</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-primary-700">{{ number_format($totalPieces) }}</p>
        </div>
        <div class="rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
            <p class="text-[10px] font-extrabold uppercase tracking-widest text-ink-400">Monto Acumulado</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-tertiary">${{ number_format($totalSales, 2) }} MXN</p>
        </div>
    </div>

    {{-- Filtro por estado --}}
    <div class="mt-5 flex flex-wrap gap-2 text-xs font-bold">
        <a href="{{ route('admin.orders.index') }}"
           class="rounded-lg px-3 py-1.5 {{ $status === 'all' ? 'bg-primary-700 text-white' : 'bg-white border border-primary-100 text-ink-600' }}">
            Todos
        </a>
        @foreach ($statuses as $k => [$lbl])
            <a href="{{ route('admin.orders.index', ['status' => $k]) }}"
               class="rounded-lg px-3 py-1.5 {{ $status === $k ? 'bg-primary-700 text-white' : 'bg-white border border-primary-100 text-ink-600' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    {{-- Lista de pedidos --}}
    <div class="mt-5 space-y-4">
        @forelse ($orders as $order)
            <article class="rounded-2xl border border-primary-100 bg-white p-5 shadow-soft">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-primary-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-display text-base font-extrabold text-ink">#{{ $order->folio }}</h2>
                            <span class="rounded bg-primary-50 px-2 py-0.5 text-[10px] font-bold text-primary-700">
                                {{ $order->items->sum('quantity') }} piezas en {{ $order->items->count() }} concepto(s)
                            </span>
                            <span class="rounded bg-ink-50 px-2 py-0.5 text-[10px] font-semibold uppercase text-ink-600">
                                {{ $order->payment_method }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-ink-600">
                            <strong>Comprador:</strong> {{ $order->recipient_name }}
                            @if ($order->user)
                                ({{ $order->user->email }})
                            @else
                                (Invitado)
                            @endif
                            · <strong>Tel:</strong> {{ $order->recipient_phone }}
                        </p>
                        <p class="mt-0.5 text-[11px] text-ink-400">
                            {{ $order->created_at->format('d M Y · H:i') }} · Entrega: {{ $order->shipping_method === 'recoleccion' ? 'Recolección en taller' : $order->shipping_address }}
                            @if ($order->requires_invoice && $order->rfc)
                                · <strong>Factura:</strong> {{ $order->rfc }}
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <p class="font-display text-xl font-extrabold text-primary-700">${{ number_format($order->total, 2) }} <span class="text-xs font-bold text-ink-400">MXN</span></p>
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="rounded-xl border-primary-100 bg-primary-50 py-1.5 pl-3 pr-8 text-xs font-bold text-ink-700">
                                @foreach ($statuses as $k => [$lbl])
                                    <option value="{{ $k }}" @selected($order->status === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>

                {{-- Qué compró --}}
                <ul class="mt-3 divide-y divide-primary-50 text-xs">
                    @foreach ($order->items as $item)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                            <div>
                                <span class="font-bold text-ink">{{ $item->quantity }} × {{ $item->name }}</span>
                                <span class="ml-2 font-mono text-[10px] text-ink-400">({{ $item->sku }})</span>
                            </div>
                            <span class="font-bold text-ink-700">${{ number_format($item->line_total, 2) }} MXN</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-primary-200 bg-white p-10 text-center text-sm text-ink-400">
                Aún no hay pedidos registrados.
            </div>
        @endforelse
    </div>
</x-admin-layout>
