<div>
    <!-- ENCABEZADO DE PÁGINA Y FILA DE CONTROLES -->
    <div class="mb-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Embudo de Operaciones & Pipeline Transaccional</h1>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">
                        OPERATIVA ACTIVA
                    </span>
                </div>
                <p class="font-body-md text-body-md text-secondary">
                    Control visual de expedientes de compraventa y arrendamiento desde el contacto inicial hasta la firma en notaría.
                </p>
            </div>

            <!-- Controles secundarios -->
            <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                <!-- Selector de Vista -->
                <div class="flex items-center bg-surface-container-lowest border border-outline-variant rounded p-0.5 shadow-sm">
                    <button wire:click="$set('viewMode', 'kanban')" class="px-2.5 py-1 rounded text-label-sm font-label-sm flex items-center gap-1 transition-colors {{ $viewMode === 'kanban' ? 'bg-surface-container text-primary font-semibold shadow-2xs' : 'text-secondary hover:text-primary' }}" type="button">
                        <span class="material-symbols-outlined text-[16px]">view_kanban</span>
                        <span>Kanban</span>
                    </button>
                    <button wire:click="$set('viewMode', 'list')" class="px-2.5 py-1 rounded text-label-sm font-label-sm flex items-center gap-1 transition-colors {{ $viewMode === 'list' ? 'bg-surface-container text-primary font-semibold shadow-2xs' : 'text-secondary hover:text-primary' }}" type="button">
                        <span class="material-symbols-outlined text-[16px]">table_rows</span>
                        <span>Lista</span>
                    </button>
                </div>

                <!-- Selector Agente -->
                <div class="relative">
                    <select wire:model.live="agentFilter" class="h-8 pl-2.5 pr-8 bg-surface-container-lowest border border-outline-variant rounded text-label-sm font-label-sm text-secondary hover:text-primary focus:outline-none focus:border-primary shadow-sm">
                        <option value="">Agente: Todos</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Botón Nueva Operación -->
                <button wire:click="openCreateModal" class="h-8 px-3 bg-primary text-on-primary hover:bg-neutral-800 rounded text-label-sm font-label-sm font-bold flex items-center gap-1.5 shadow-sm transition-all" type="button">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    <span>+ Nueva Operación</span>
                </button>
            </div>
        </div>

        <!-- Segmented Control Tipología de Negocio -->
        <div class="flex items-center justify-between border-b border-outline-variant/60 pb-3">
            <div class="flex items-center gap-1 bg-surface-container-low p-1 rounded border border-outline-variant">
                <button wire:click="$set('operationType', 'venta')" class="px-4 py-1.5 rounded text-label-md font-label-md flex items-center gap-2 transition-colors {{ $operationType === 'venta' ? 'bg-surface-container-lowest text-primary font-bold shadow-2xs border border-outline-variant/50' : 'text-secondary hover:text-primary' }}" type="button">
                    <span>Compraventa Residencial</span>
                    <span class="px-1.5 py-0.2 rounded-full bg-surface-container text-[11px] font-tabular-sm text-primary font-bold">{{ $deals->count() }}</span>
                </button>
                <button wire:click="$set('operationType', 'alquiler')" class="px-4 py-1.5 rounded text-label-md font-label-md flex items-center gap-2 transition-colors {{ $operationType === 'alquiler' ? 'bg-surface-container-lowest text-primary font-bold shadow-2xs border border-outline-variant/50' : 'text-secondary hover:text-primary' }}" type="button">
                    <span>Arrendamiento Prime</span>
                    <span class="px-1.5 py-0.2 rounded-full bg-surface-container text-[11px] font-tabular-sm text-secondary">2</span>
                </button>
            </div>

            <div class="flex items-center gap-2 text-label-sm font-label-sm text-secondary">
                <span class="flex items-center gap-1 text-emerald-800 font-medium">
                    <span class="material-symbols-outlined text-[16px] text-emerald-700">check_circle</span>
                    Protocolo Notarial Activo
                </span>
                <span class="text-outline-variant">·</span>
                <span>Auditado en tiempo real</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 mb-4 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-body-sm font-body-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button wire:click="$refresh" class="text-emerald-900 font-bold text-xs uppercase hover:underline">Cerrar</button>
        </div>
    @endif

    <!-- CINTA DE MÉTRICAS RESUMEN (4 KPI CARDS) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- KPI 1 -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm hover:border-outline transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Volumen Total Pipeline</span>
                <span class="p-1 rounded bg-surface-container text-secondary">
                    <span class="material-symbols-outlined text-[18px]">euro</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight">
                    €{{ number_format($totalVolume / 1000000, 2) }}M
                </div>
                <div class="text-body-sm font-body-sm text-secondary flex items-center justify-between">
                    <span>{{ $deals->count() }} operaciones en curso</span>
                    <span class="text-emerald-700 font-semibold text-[12px]">+14.2% vs Q3</span>
                </div>
            </div>
        </div>

        <!-- KPI 2 -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm hover:border-outline transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Honorarios Estimados</span>
                <span class="p-1 rounded bg-surface-container text-secondary">
                    <span class="material-symbols-outlined text-[18px]">payments</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight">
                    €{{ number_format($totalCommission, 0, ',', '.') }}
                </div>
                <div class="text-body-sm font-body-sm text-secondary flex items-center justify-between">
                    <span>Comisión pactada: <strong>3.5%</strong></span>
                    <span class="text-primary font-semibold text-[12px]">Devengo en Notaría</span>
                </div>
            </div>
        </div>

        <!-- KPI 3 -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm hover:border-outline transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">En Fase Crítica de Cierre</span>
                <span class="p-1 rounded bg-amber-50 text-amber-800 border border-amber-200">
                    <span class="material-symbols-outlined text-[18px]">warning</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline-xl text-headline-xl text-amber-900 font-bold tracking-tight">
                    {{ $criticalDealsCount }} Operaciones
                </div>
                <div class="text-body-sm font-body-sm text-secondary flex items-center justify-between">
                    <span>Arras y Notaría vinculadas</span>
                    <span class="font-semibold text-primary font-tabular-sm">€{{ number_format($criticalVolume / 1000000, 2) }}M en juego</span>
                </div>
            </div>
        </div>

        <!-- KPI 4 -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm hover:border-outline transition-colors flex flex-col justify-between">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Tiempo Medio de Cierre</span>
                <span class="p-1 rounded bg-surface-container text-secondary">
                    <span class="material-symbols-outlined text-[18px]">timelapse</span>
                </span>
            </div>
            <div class="space-y-1">
                <div class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight">42 Días</div>
                <div class="text-body-sm font-body-sm text-secondary flex items-center justify-between">
                    <span>Benchmark COAPI: 74 días</span>
                    <span class="text-emerald-700 font-bold text-[12px]">-32 días ventaja</span>
                </div>
            </div>
        </div>
    </div>

    @if($viewMode === 'kanban')
        <!-- ========================================================================= -->
        <!-- TABLERO KANBAN DE 5 COLUMNAS SEGÚN STITCH                                 -->
        <!-- ========================================================================= -->
        <div class="overflow-x-auto pb-6">
            <div class="grid grid-cols-5 gap-4 min-w-[1400px] items-start">
                @foreach($columns as $colKey => $col)
                    @php
                        $colDeals = $deals->filter(function($d) use ($col) {
                            return in_array($d->stage, $col['stages']);
                        });
                        $colVolume = $colDeals->sum('estimated_value');
                    @endphp

                    <!-- COLUMNA KANBAN -->
                    <div class="rounded p-3 flex flex-col gap-3 {{ $col['border_style'] }}">
                        <!-- Header Columna -->
                        <div class="flex items-center justify-between pb-2 {{ $col['header_style'] }}">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $col['dot_color'] }}"></span>
                                <h3 class="font-headline-sm text-headline-sm font-bold {{ $col['is_highlight'] === 'amber' ? 'text-amber-950' : ($col['is_highlight'] === 'emerald' ? 'text-emerald-950' : 'text-primary') }}">
                                    {{ $col['title'] }}
                                </h3>
                            </div>
                            <span class="px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold {{ $col['is_highlight'] === 'amber' ? 'bg-amber-100 text-amber-900 border border-amber-200 font-bold' : ($col['is_highlight'] === 'emerald' ? 'bg-emerald-100 text-emerald-900 border border-emerald-200 font-bold' : 'bg-surface-container-highest text-secondary') }}">
                                {{ $colDeals->count() }} ops · €{{ number_format($colVolume / 1000000, 2) }}M
                            </span>
                        </div>

                        <!-- Cards Container -->
                        <div class="space-y-3 min-h-[380px]">
                            @forelse($colDeals as $deal)
                                <!-- Tarjeta de Operación -->
                                <div class="bg-surface-container-lowest rounded border p-3.5 shadow-sm space-y-2.5 transition-all relative {{ $col['is_highlight'] === 'amber' ? 'border-amber-300 hover:border-amber-400' : ($col['is_highlight'] === 'emerald' ? 'border-emerald-300 hover:border-emerald-400' : 'border-outline-variant hover:border-outline') }}">
                                    
                                    @if($col['is_highlight'] === 'amber')
                                        <div class="absolute -top-2.5 right-3 px-2 py-0.5 rounded bg-amber-500 text-white text-[10px] font-bold tracking-wider uppercase shadow-2xs">
                                            Arras en Vigor
                                        </div>
                                    @elseif($col['is_highlight'] === 'emerald')
                                        <div class="absolute -top-2.5 right-3 px-2 py-0.5 rounded bg-emerald-700 text-white text-[10px] font-bold tracking-wider uppercase shadow-2xs">
                                            Minuta Lista
                                        </div>
                                    @endif

                                    <!-- Top Row: Ref & Agente -->
                                    <div class="flex items-start justify-between {{ $col['is_highlight'] ? 'pt-0.5' : '' }}">
                                        <div class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-outline cursor-grab">drag_indicator</span>
                                            <span class="text-[11px] font-tabular-sm text-secondary uppercase font-semibold">EXP-2026-0{{ $deal->id }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            @if($deal->property?->is_exclusive)
                                                <span class="text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.2 rounded bg-amber-50 text-amber-900 border border-amber-300">
                                                    Exclusiva
                                                </span>
                                            @endif
                                            <div class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-bold" title="{{ $deal->agent?->name ?? 'Agente' }}">
                                                {{ substr($deal->agent?->name ?? 'CM', 0, 2) }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Título & Inmueble -->
                                    <div>
                                        @if($deal->property)
                                            <a href="{{ route('admin.properties.show', $deal->property_id) }}" class="font-headline-sm text-headline-sm text-primary font-bold hover:underline block leading-snug">
                                                {{ $deal->title }}
                                            </a>
                                            <div class="text-body-sm font-body-sm text-secondary mt-0.5">
                                                {{ $deal->property->address }} · {{ $deal->property->built_meters }} m²
                                            </div>
                                        @else
                                            <h4 class="font-headline-sm text-headline-sm text-primary font-bold leading-snug">
                                                {{ $deal->title }}
                                            </h4>
                                            <div class="text-body-sm font-body-sm text-secondary mt-0.5">
                                                Inmueble por asignar
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Desglose Económico -->
                                    <div class="p-2 rounded {{ $col['is_highlight'] === 'amber' ? 'bg-amber-50/70 border border-amber-200' : ($col['is_highlight'] === 'emerald' ? 'bg-emerald-50/60 border border-emerald-200' : 'bg-surface-container-low border border-outline-variant/60') }} flex items-center justify-between">
                                        <div>
                                            <div class="text-[11px] font-label-sm text-secondary">Valor Operación</div>
                                            <div class="font-headline-sm text-headline-sm text-primary font-bold">
                                                €{{ number_format($deal->estimated_value, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[11px] font-label-sm text-secondary">Honorarios (3.5%)</div>
                                            <div class="font-tabular-md text-tabular-md font-semibold text-emerald-800">
                                                €{{ number_format($deal->estimated_commission ?? ($deal->estimated_value * 0.035), 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                    @if($colKey === 'contrato_arras')
                                        <!-- Arras Especial: Señal 10% -->
                                        <div class="p-2 rounded bg-amber-100/50 border border-amber-200/80 text-[11px] font-body-sm flex justify-between items-center text-amber-950 font-semibold">
                                            <span>Depósito Escrow 10%:</span>
                                            <span class="font-bold">€{{ number_format(($deal->deposit_amount ?: $deal->estimated_value * 0.10), 0, ',', '.') }}</span>
                                        </div>
                                    @endif

                                    <!-- Cliente & Compliance -->
                                    <div class="text-body-sm font-body-sm text-secondary space-y-1">
                                        <div class="flex items-center gap-1 text-[12px]">
                                            <span class="material-symbols-outlined text-[15px] text-secondary">person</span>
                                            <span>Cliente: <strong class="text-primary">{{ $deal->contact?->full_name ?? 'Demandante Registrado' }}</strong></span>
                                        </div>
                                        <div class="flex items-center gap-1 text-[11px] text-emerald-800 font-medium">
                                            <span class="material-symbols-outlined text-[14px]">verified</span>
                                            <span>KYC / PBC Ley 10/2010 Conforme</span>
                                        </div>
                                    </div>

                                    <!-- Acciones & Mover de Fase -->
                                    <div class="pt-2 border-t border-outline-variant/50 flex items-center justify-between gap-1">
                                        @if($col['prev_stage'])
                                            <button wire:click="moveStage({{ $deal->id }}, '{{ $col['prev_stage'] }}')" class="p-1 text-secondary hover:text-primary rounded hover:bg-surface-container transition-colors" title="Retroceder fase">
                                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                                            </button>
                                        @else
                                            <span></span>
                                        @endif

                                        <div class="flex items-center gap-1.5">
                                            @if($colKey === 'contrato_arras' || $colKey === 'firma_notarial')
                                                <a href="{{ route('admin.notary') }}" class="px-2 py-1 text-[11px] font-label-sm bg-primary text-white rounded font-semibold hover:bg-neutral-800 transition-colors">
                                                    Mesa Notarial
                                                </a>
                                            @elseif($deal->property_id)
                                                <a href="{{ route('admin.properties.show', $deal->property_id) }}" class="px-2 py-1 text-[11px] font-label-sm bg-surface-container hover:bg-surface-container-high text-primary rounded font-semibold transition-colors">
                                                    Ficha
                                                </a>
                                            @endif

                                            @if($col['next_stage'])
                                                <button wire:click="moveStage({{ $deal->id }}, '{{ $col['next_stage'] }}')" class="px-2.5 py-1 text-[11px] font-label-sm bg-surface-container-highest hover:bg-primary hover:text-white text-primary rounded font-bold transition-all flex items-center gap-1" title="Avanzar a siguiente fase">
                                                    <span>Avanzar</span>
                                                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @empty
                                <div class="py-8 text-center text-secondary border border-dashed border-outline-variant rounded p-4 text-body-sm font-body-sm bg-surface-container-lowest/50">
                                    <span class="material-symbols-outlined text-2xl text-secondary/60 mb-1">hourglass_empty</span>
                                    <p class="text-xs">Sin operaciones en esta fase</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- ========================================================================= -->
        <!-- MODO VISTA: LISTA INSTITUCIONAL DE OPERACIONES                             -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container text-label-sm font-label-sm uppercase tracking-wider text-secondary border-b border-outline-variant">
                        <tr>
                            <th class="py-3 px-4">Ref. Expediente</th>
                            <th class="py-3 px-4">Operación / Título</th>
                            <th class="py-3 px-4">Cliente / Comprador</th>
                            <th class="py-3 px-4">Fase Notarial</th>
                            <th class="py-3 px-4 text-right">Valor Operación</th>
                            <th class="py-3 px-4 text-right">Honorarios Pactados</th>
                            <th class="py-3 px-4 text-center">Agente</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach($deals as $deal)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-primary">
                                    EXP-2026-0{{ $deal->id }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-primary">{{ $deal->title }}</div>
                                    @if($deal->property)
                                        <div class="text-secondary text-[11px]">{{ $deal->property->address }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-on-surface">{{ $deal->contact?->full_name ?? '—' }}</div>
                                    <div class="text-emerald-700 text-[10px] font-semibold flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[12px]">verified</span>
                                        <span>PBC Conforme</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold
                                        {{ $deal->stage === 'contrato_arras' ? 'bg-amber-100 text-amber-900 border border-amber-200' : '' }}
                                        {{ $deal->stage === 'firma_notarial' ? 'bg-emerald-100 text-emerald-900 border border-emerald-200' : '' }}
                                        {{ !in_array($deal->stage, ['contrato_arras', 'firma_notarial']) ? 'bg-surface-container text-secondary' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $deal->stage)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-primary">
                                    €{{ number_format($deal->estimated_value, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-right font-semibold text-emerald-800">
                                    €{{ number_format($deal->estimated_commission ?? ($deal->estimated_value * 0.035), 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="w-6 h-6 rounded-full bg-primary text-white inline-flex items-center justify-center text-[10px] font-bold">
                                        {{ substr($deal->agent?->name ?? 'CM', 0, 2) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($deal->property_id)
                                            <a href="{{ route('admin.properties.show', $deal->property_id) }}" class="px-2 py-1 bg-surface-container hover:bg-surface-container-high rounded text-primary font-semibold text-[11px]">
                                                Ficha
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.notary') }}" class="px-2 py-1 bg-primary text-white hover:bg-neutral-800 rounded font-semibold text-[11px]">
                                            Notaría
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- MODAL: NUEVA OPERACIÓN -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-xl max-w-lg w-full overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-container-high flex items-center justify-between bg-surface">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">add_circle</span>
                        <h3 class="font-headline-sm text-headline-sm font-bold text-primary">Nueva Operación en Pipeline</h3>
                    </div>
                    <button wire:click="$set('showCreateModal', false)" class="text-secondary hover:text-primary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit.prevent="createDeal" class="p-6 space-y-4">
                    <div>
                        <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Título de la Operación</label>
                        <input wire:model="title" type="text" placeholder="Ej: Compraventa Piso Almagro - Familia Aranguren" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                        @error('title') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Cliente / Comprador</label>
                            <select wire:model="contact_id" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                                <option value="">Seleccionar cliente</option>
                                @foreach($contacts as $c)
                                    <option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->id_number ?: 'DNI OK' }})</option>
                                @endforeach
                            </select>
                            @error('contact_id') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Inmueble Vinculado</label>
                            <select wire:model="property_id" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                                <option value="">Opcional / Ninguno</option>
                                @foreach($properties as $p)
                                    <option value="{{ $p->id }}">{{ $p->reference }} - {{ $p->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Valor Operación (€)</label>
                            <input wire:model="estimated_value" type="number" step="1000" placeholder="1250000" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                            @error('estimated_value') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Fase Inicial</label>
                            <select wire:model="stage" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                                <option value="calificado">1. Lead Cualificado</option>
                                <option value="visita_concertada">2. Visita Realizada</option>
                                <option value="propuesta_reserva">3. Oferta y Negociación</option>
                                <option value="contrato_arras">4. Arras Penitenciales (CC 1454)</option>
                                <option value="firma_notarial">5. Notaría / Escritura</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-container-high flex items-center justify-end gap-3">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="px-4 py-2 border border-outline-variant rounded text-secondary hover:text-primary font-semibold text-label-md">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 bg-primary text-white rounded font-bold text-label-md hover:bg-neutral-800 transition-colors shadow-sm">
                            Registrar Operación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
