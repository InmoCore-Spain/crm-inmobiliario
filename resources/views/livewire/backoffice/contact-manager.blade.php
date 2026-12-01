<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold font-heading text-slate-900">Contactos & Clientes</h2>
            <p class="text-xs text-slate-500">Gestión de propietarios, compradores, inversores y Family Offices.</p>
        </div>

        <button wire:click="openCreateModal" class="px-4 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs uppercase tracking-wider transition shadow-sm flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Contacto</span>
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filtros -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mb-6 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
        <div class="sm:col-span-2">
            <label class="block font-bold uppercase text-[10px] text-slate-400 mb-1">Buscar por nombre, email o teléfono</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Gonzalo, Elena, 688221..." class="w-full bg-slate-50 border border-slate-300 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-amber-500">
        </div>

        <div>
            <label class="block font-bold uppercase text-[10px] text-slate-400 mb-1">Tipo de Cliente</label>
            <select wire:model.live="typeFilter" class="w-full bg-slate-50 border border-slate-300 rounded px-3 py-2 text-xs focus:outline-hidden">
                <option value="">Todos los tipos</option>
                <option value="inversor">Inversor / Family Office</option>
                <option value="comprador">Comprador</option>
                <option value="propietario">Propietario</option>
                <option value="particular">Particular</option>
            </select>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Nombre Completo</th>
                        <th class="py-3 px-4">Tipo</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Teléfono</th>
                        <th class="py-3 px-4">Presupuesto Máx.</th>
                        <th class="py-3 px-4">Demandas / Operaciones</th>
                        <th class="py-3 px-4">Agente Asignado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($contacts as $c)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                {{ $c->full_name }}
                                @if($c->dni_nie_cif)
                                    <span class="block text-[10px] text-slate-400 font-mono">DNI/CIF: {{ $c->dni_nie_cif }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold
                                    {{ $c->type === 'inversor' ? 'bg-amber-100 text-amber-900 font-bold' : '' }}
                                    {{ $c->type === 'comprador' ? 'bg-blue-100 text-blue-900' : '' }}
                                    {{ $c->type === 'propietario' ? 'bg-emerald-100 text-emerald-900' : '' }}
                                    {{ !in_array($c->type, ['inversor', 'comprador', 'propietario']) ? 'bg-slate-100 text-slate-700' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $c->type)) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">{{ $c->email }}</td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono text-[11px]">{{ $c->phone ?? '—' }}</td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-slate-900">
                                {{ $c->budget_max ? number_format($c->budget_max, 0, ',', '.') . ' €' : '—' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-700 font-semibold">
                                    {{ $c->demands->count() }} demandas &bull; {{ $c->deals->count() }} operaciones
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $c->agent?->name ?? 'Sin asignar' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">
                                No se encontraron contactos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $contacts->links() }}
        </div>
    </div>

    <!-- MODAL NUEVO CONTACTO -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-xl shadow-2xl border border-slate-200 max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold font-heading text-slate-900">Alta de Nuevo Contacto</h3>
                    <button wire:click="$set('showCreateModal', false)" class="text-slate-400 hover:text-slate-600">&times;</button>
                </div>

                <form wire:submit.prevent="createContact" class="space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Nombre *</label>
                            <input type="text" wire:model="first_name" required class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Apellidos</label>
                            <input type="text" wire:model="last_name" class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1">Email *</label>
                        <input type="email" wire:model="email" required class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Teléfono</label>
                            <input type="tel" wire:model="phone" class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Tipo de Cliente</label>
                            <select wire:model="type" class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5">
                                <option value="comprador">Comprador</option>
                                <option value="inversor">Inversor</option>
                                <option value="propietario">Propietario</option>
                                <option value="particular">Particular</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1">Presupuesto Máximo (€)</label>
                        <input type="number" wire:model="budget_max" placeholder="Ej: 2000000" class="w-full bg-slate-50 border border-slate-300 rounded px-2.5 py-1.5 font-mono">
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="px-3.5 py-2 rounded border border-slate-300 text-slate-700">Cancelar</button>
                        <button type="submit" class="px-4 py-2 rounded bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold uppercase tracking-wider">Guardar Contacto</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

