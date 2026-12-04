<x-admin-layout title="Usuarios Registrados" active="usuarios">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Usuarios Registrados</h1>
            <p class="text-xs text-ink-500">Consulta las cuentas registradas, sus pedidos realizados y gestiona sus permisos.</p>
        </div>
    </div>

    {{-- Filtros y buscador --}}
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-primary-100 bg-white p-4 shadow-soft">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <a href="{{ route('admin.users.index', ['role' => 'all', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $role === 'all' ? 'bg-primary-700 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Todos ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'cliente', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $role === 'cliente' ? 'bg-primary-700 text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Clientes ({{ $counts['cliente'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'operador', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $role === 'operador' ? 'bg-secondary text-ink' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Operadores ({{ $counts['operador'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin', 'q' => $q]) }}"
               class="rounded-lg px-3 py-1.5 {{ $role === 'admin' ? 'bg-tertiary text-white' : 'bg-primary-50 text-ink-600 hover:bg-primary-100' }}">
                Admins ({{ $counts['admin'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
            <input type="hidden" name="role" value="{{ $role }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por nombre, correo, RFC..."
                   class="w-64 rounded-xl border-primary-100 bg-primary-50 px-3 py-1.5 text-xs focus:bg-white">
            <button type="submit" class="btn-secondary !rounded-xl !px-3.5 !py-1.5 !text-xs">Buscar</button>
        </form>
    </div>

    {{-- Tabla simple de usuarios --}}
    <div class="mt-5 overflow-hidden rounded-2xl border border-primary-100 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-primary-100 bg-primary-50/70 text-[10px] font-extrabold uppercase tracking-wider text-ink-500">
                    <tr>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3">Contacto / Estado</th>
                        <th class="px-4 py-3">Pedidos</th>
                        <th class="px-4 py-3">Registro</th>
                        <th class="px-4 py-3">Rol</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-100">
                    @forelse ($users as $u)
                        <tr id="admin-user-{{ $u->id }}">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 shrink-0 overflow-hidden rounded-xl bg-primary-700 text-white">
                                        @if ($u->avatar_path)
                                            <img src="{{ asset($u->avatar_path) }}" alt="{{ $u->name }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center font-display text-xs font-extrabold uppercase">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-display font-bold text-ink">{{ $u->name }}</p>
                                        <p class="text-[11px] text-ink-400">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-ink-700">{{ $u->phone ?: 'Sin teléfono' }}</p>
                                <p class="text-[11px] text-ink-400">{{ $u->state ?: '—' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-md bg-primary-50 px-2 py-0.5 font-bold text-primary-700">{{ $u->orders_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-[11px] text-ink-500">
                                {{ $u->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($u->id === auth()->id())
                                    <span class="rounded-full bg-tertiary-50 px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-tertiary">admin (tú)</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()"
                                                class="rounded-xl border-primary-100 bg-primary-50 py-1 pl-2.5 pr-7 text-[11px] font-bold text-ink-700">
                                            <option value="cliente" @selected($u->role === 'cliente')>Cliente</option>
                                            <option value="operador" @selected($u->role === 'operador')>Operador POS</option>
                                            <option value="admin" @selected($u->role === 'admin')>Administrador</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('¿Eliminar al usuario {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button id="delete-user-{{ $u->id }}" type="submit"
                                                class="rounded-lg bg-tertiary-50 px-3 py-1.5 text-[11px] font-bold text-tertiary-700 hover:bg-tertiary hover:text-white">
                                            Eliminar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-ink-300">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-ink-400">No se encontraron usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
