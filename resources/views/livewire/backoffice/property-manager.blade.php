<div>
    <!-- ========================================================================= -->
    <!-- HEADER SECTION DE CARTERA                                                -->
    <!-- ========================================================================= -->
    <div class="mb-6 flex flex-col md:flex-row md:items-end md:justify-between gap-4 pb-2 border-b border-outline-variant">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2 py-0.5 rounded bg-surface-container text-secondary text-label-sm font-label-sm uppercase tracking-wider">
                    Gestión de Activos
                </span>
                <span class="text-secondary text-xs">•</span>
                <span class="font-tabular-sm text-tabular-sm text-secondary font-medium">{{ $totalPortfolioCount }} Propiedades en Gestión</span>
            </div>
            <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight font-headline">
                Cartera de Inmuebles y Captaciones
            </h1>
            <p class="text-body-md font-body-md text-secondary mt-1 max-w-3xl">
                Inventario residencial y terciario en comercialización con control documental de CEE RD 390/2021, Catastro y cruce con demandas activas.
            </p>
        </div>

        <!-- Controls: Toggle View, Counter & CTA -->
        <div class="flex items-center gap-3 shrink-0">
            <!-- Selector Cuadrícula / Listado -->
            <div class="inline-flex rounded border border-outline-variant bg-surface-container-lowest p-0.5 shadow-xs">
                <button wire:click="setViewMode('grid')" class="px-2.5 py-1 rounded font-label-md text-label-md flex items-center gap-1 transition-colors {{ $viewMode === 'grid' ? 'bg-primary text-on-primary' : 'text-secondary hover:text-primary' }}">
                    <span class="material-symbols-outlined text-xs">grid_view</span>
                    <span>Cuadrícula</span>
                </button>
                <button wire:click="setViewMode('list')" class="px-2.5 py-1 rounded font-label-md text-label-md flex items-center gap-1 transition-colors {{ $viewMode === 'list' ? 'bg-primary text-on-primary' : 'text-secondary hover:text-primary' }}">
                    <span class="material-symbols-outlined text-xs">view_list</span>
                    <span>Listado</span>
                </button>
            </div>

            <div class="px-3 py-1.5 bg-surface-container border border-outline-variant rounded font-tabular-sm text-tabular-sm text-primary">
                <span class="font-bold">{{ $properties->total() }}</span> Inmuebles encontrados
            </div>

            <a href="{{ route('admin.properties.create') }}" class="px-3.5 py-1.5 bg-primary text-on-primary hover:bg-[#1E293B] font-label-md text-label-md rounded flex items-center gap-1.5 transition-colors shadow-xs">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>+ Alta de Inmueble</span>
            </a>
        </div>
    </div>

    <!-- Mensaje Flash de Notificación -->
    @if(session('success'))
        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-900 text-body-sm font-body-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- PORTFOLIO SUMMARY METRICS (4 compact institutional cards)                 -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Activos -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm">
            <div class="flex items-center justify-between text-secondary mb-1">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Total Activos</span>
                <span class="material-symbols-outlined text-secondary">payments</span>
            </div>
            <div class="text-headline-md font-headline-md text-primary font-bold font-headline">
                @if($totalPortfolioValue >= 1000000)
                    €{{ number_format($totalPortfolioValue / 1000000, 1, ',', '.') }}M
                @else
                    €{{ number_format($totalPortfolioValue, 0, ',', '.') }}
                @endif
            </div>
            <div class="text-tabular-sm font-tabular-sm text-secondary mt-1">
                {{ $totalPortfolioCount }} inmuebles · {{ $saleCount }} venta / {{ $rentCount }} alquiler
            </div>
        </div>

        <!-- Card 2: Exclusivas Vigentes -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm">
            <div class="flex items-center justify-between text-secondary mb-1">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Exclusivas Vigentes</span>
                <span class="material-symbols-outlined text-secondary">verified</span>
            </div>
            <div class="text-headline-md font-headline-md text-primary font-bold font-headline">
                {{ $exclusiveCount }} en Exclusiva
            </div>
            <div class="text-tabular-sm font-tabular-sm text-secondary mt-1">
                {{ $totalPortfolioCount > 0 ? round(($exclusiveCount / $totalPortfolioCount) * 100, 1) : 0 }}% del catálogo · {{ max(0, $totalPortfolioCount - $exclusiveCount) }} en cartera abierta
            </div>
        </div>

        <!-- Card 3: Auditoría CEE & Legal -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm">
            <div class="flex items-center justify-between text-secondary mb-1">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Auditoría CEE & Legal</span>
                <span class="material-symbols-outlined text-secondary">fact_check</span>
            </div>
            <div class="text-headline-md font-headline-md text-primary font-bold font-headline">
                {{ $validatedLegalCount }} Validados
            </div>
            <div class="text-tabular-sm font-tabular-sm text-secondary mt-1">
                {{ $ceePendingCount }} con CEE pendiente · {{ $totalPortfolioCount - $validatedLegalCount }} por completar
            </div>
        </div>

        <!-- Card 4: Matching Compradores -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm">
            <div class="flex items-center justify-between text-secondary mb-1">
                <span class="text-label-sm font-label-sm uppercase tracking-wider font-semibold">Matching Compradores</span>
                <span class="material-symbols-outlined text-secondary">person_search</span>
            </div>
            <div class="text-headline-md font-headline-md text-primary font-bold font-headline">
                {{ $activeDemandsCount }} Demandas Activas
            </div>
            <div class="text-tabular-sm font-tabular-sm text-[#065F46] font-semibold mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">bolt</span>
                <span>Cruces automáticos listos</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- ADVANCED FILTER BAR                                                       -->
    <!-- ========================================================================= -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded p-3 mb-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Buscador en tiempo real -->
            <div class="relative flex-1 min-w-[260px]">
                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-secondary">
                    <span class="material-symbols-outlined text-sm">filter_alt</span>
                </span>
                <input wire:model.live.debounce.300ms="search" class="w-full pl-8 pr-3 py-1.5 text-body-md font-body-md bg-background border border-outline-variant rounded focus:outline-none focus:border-primary text-on-surface placeholder:text-secondary shadow-2xs" placeholder="Buscar por calle, referencia interna o catastral..." type="text"/>
            </div>

            <!-- Tipología -->
            <select wire:model.live="typeFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Tipo: Todos</option>
                <option value="piso">Piso</option>
                <option value="atico">Ático</option>
                <option value="duplex">Dúplex</option>
                <option value="chalet">Chalet</option>
                <option value="villa">Villa</option>
                <option value="finca">Finca</option>
                <option value="oficina">Oficina</option>
                <option value="local">Local comercial</option>
                <option value="edificio">Edificio</option>
            </select>

            <!-- Operación -->
            <select wire:model.live="operationFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Operación: Todas</option>
                <option value="venta">Solo Venta</option>
                <option value="alquiler">Solo Alquiler</option>
                <option value="traspaso">Traspaso</option>
            </select>

            <!-- Zona / Barrio Prime -->
            <select wire:model.live="neighborhoodFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Zona: Todas</option>
                @foreach($availableNeighborhoods as $nb)
                    <option value="{{ $nb }}">{{ $nb }}</option>
                @endforeach
            </select>

            <!-- Rango de Precios -->
            <select wire:model.live="priceRangeFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Precio: Cualquier precio</option>
                <option value="under_500k">&lt; €500.000</option>
                <option value="500k_1m">€500.000 - €1.000.000</option>
                <option value="1m_2.5m">€1.000.000 - €2.500.000</option>
                <option value="above_2.5m">&gt; €2.500.000</option>
            </select>

            <!-- Habitaciones -->
            <select wire:model.live="bedroomsFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Habitaciones: Todas</option>
                <option value="1">1+ hab</option>
                <option value="2">2+ hab</option>
                <option value="3">3+ hab</option>
                <option value="4">4+ hab</option>
            </select>

            <!-- Etiqueta CEE -->
            <select wire:model.live="energyRatingFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Etiqueta CEE: Todas</option>
                <option value="A">A (Muy Eficiente)</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
                <option value="E">E / F / G</option>
                <option value="en_tramite">En trámite</option>
            </select>

            <!-- Estado Notarial / Comercial -->
            <select wire:model.live="statusFilter" class="py-1.5 px-2.5 text-label-md font-label-md bg-background border border-outline-variant rounded text-on-surface focus:outline-none focus:border-primary">
                <option value="">Estado: Todos</option>
                <option value="disponible">Disponible</option>
                <option value="reservado">Reservado</option>
                <option value="arras">Arras en Vigor (CC 1454)</option>
                <option value="vendido">Vendido</option>
                <option value="alquilado">Alquilado</option>
                <option value="baja">Baja</option>
            </select>

            <!-- Toggle Pill: Matching IA -->
            <button type="button" wire:click="toggleMatchingFilter" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded font-label-md text-label-md border transition-colors cursor-pointer {{ $onlyMatchingFilter ? 'bg-secondary-fixed text-on-secondary-fixed border-primary' : 'bg-secondary-container text-on-secondary-fixed border-outline-variant hover:bg-secondary-fixed' }}">
                <span class="material-symbols-outlined text-sm text-[#059669]">bolt</span>
                <span>Solo con Matching IA</span>
            </button>

            @if($hasActiveFilters)
                <button type="button" wire:click="resetFilters" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded font-label-sm text-label-sm border border-outline-variant bg-surface-container-lowest hover:bg-surface-container text-secondary hover:text-primary transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[15px]">close</span>
                    <span>Limpiar</span>
                </button>
            @endif
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODO VISTA: CUADRÍCULA DE ALTA DENSIDAD NOTARIAL (ESTILO STITCH)          -->
    <!-- ========================================================================= -->
    @if($viewMode === 'grid')
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            @forelse($properties as $prop)
                <article class="bg-surface-container-lowest border border-outline-variant rounded shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between overflow-hidden">
                    <div>
                        <!-- Imagen de Cabecera y Badges -->
                        <div class="relative h-60 w-full overflow-hidden bg-surface-container">
                            @if($prop->mainImage?->url)
                                <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                     src="{{ $prop->mainImage->url }}"
                                     alt="{{ $prop->title }}"/>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-secondary bg-surface-container">
                                    <span class="material-symbols-outlined text-5xl">home_work</span>
                                    <span class="text-label-sm font-label-sm mt-1">Sin fotografía principal</span>
                                </div>
                            @endif

                            <!-- Badges Superpuestos -->
                            <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                                <span class="px-2 py-0.5 rounded bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm font-bold tracking-wide uppercase">
                                    {{ $prop->operation_type === 'alquiler' ? 'ALQUILER RESIDENCIAL' : ($prop->is_exclusive ? 'VENTA · EXCLUSIVA' : strtoupper($prop->operation_type)) }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-surface-container-lowest text-primary border border-outline-variant text-label-sm font-label-sm flex items-center gap-1 font-semibold uppercase">
                                    <span class="w-2 h-2 rounded-full {{ in_array($prop->energy_certificate_rating, ['A','B']) ? 'bg-[#10B981]' : (in_array($prop->energy_certificate_rating, ['C','D']) ? 'bg-[#EAB308]' : 'bg-[#EF4444]') }}"></span>
                                    CEE: {{ $prop->energy_certificate_rating ?: 'En trámite' }}@if($prop->energy_consumption) ({{ number_format($prop->energy_consumption, 0) }} kWh)@endif
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-3">
                                <span class="px-2 py-1 rounded bg-[#0F172A]/80 backdrop-blur-sm text-white text-label-sm font-label-sm font-medium capitalize">
                                    {{ $prop->property_type }} · {{ str_replace('_', ' ', $prop->conservation_status ?? 'buen_estado') }}
                                </span>
                            </div>
                        </div>

                        <!-- Cuerpo de la Tarjeta -->
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="text-headline-sm font-headline-sm text-primary font-bold font-headline">
                                        {{ $prop->title }}
                                    </h2>
                                    <div class="text-tabular-sm font-tabular-sm text-secondary mt-0.5">
                                        {{ $prop->reference }} · Ref. Catastral: 
                                        @if($prop->cadastral_reference)
                                            <a href="{{ $prop->catastro_url }}" target="_blank" class="font-mono text-on-surface hover:text-primary hover:underline font-semibold" title="Abrir en Sede Electrónica del Catastro">
                                                {{ $prop->cadastral_reference }}
                                            </a>
                                        @else
                                            <span class="text-amber-800 font-mono text-[11px] bg-amber-50 px-1 rounded">Pendiente de cotejo</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-headline-md font-headline-md font-bold text-primary font-headline">
                                        {{ $prop->formatted_price }}
                                        @if($prop->operation_type === 'alquiler')
                                            <span class="text-body-md font-normal text-secondary">/ mes</span>
                                        @endif
                                    </div>
                                    @if($prop->built_meters > 0 && $prop->operation_type !== 'alquiler')
                                        <div class="text-tabular-sm font-tabular-sm text-secondary">
                                            {{ number_format($prop->price / $prop->built_meters, 0, ',', '.') }} €/m²
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Dotación y Superficie -->
                            <div class="mt-4 pt-3 border-t border-outline-variant flex flex-wrap items-center gap-y-2 gap-x-4 text-tabular-md font-tabular-md text-on-surface">
                                <div class="flex items-center gap-1 text-secondary">
                                    <span class="material-symbols-outlined text-base">straighten</span>
                                    <span>{{ $prop->built_meters }} m² constr.</span>
                                </div>
                                <div class="flex items-center gap-1 text-secondary">
                                    <span class="material-symbols-outlined text-base">bed</span>
                                    <span>{{ $prop->bedrooms }} hab</span>
                                </div>
                                <div class="flex items-center gap-1 text-secondary">
                                    <span class="material-symbols-outlined text-base">bathtub</span>
                                    <span>{{ $prop->bathrooms }} baños</span>
                                </div>
                                <div class="flex items-center gap-1 text-secondary">
                                    <span class="material-symbols-outlined text-base">apartment</span>
                                    <span>{{ $prop->neighborhood ?? $prop->district }}, {{ $prop->city }}</span>
                                </div>
                            </div>

                            <!-- Cargas y Gastos Notariales Españoles -->
                            <div class="mt-3 p-2.5 rounded bg-surface-container-low text-body-sm font-body-sm text-secondary flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <span>Gastos: Comunidad {{ $prop->community_fee_monthly ? number_format($prop->community_fee_monthly, 0, ',', '.') . ' €/mes' : 'No ind.' }} · IBI {{ $prop->ibi_annual ? number_format($prop->ibi_annual, 0, ',', '.') . ' €/año' : 'No ind.' }}</span>
                                <span class="px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold
                                    {{ $prop->status === 'arras' ? 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' : '' }}
                                    {{ $prop->status === 'disponible' ? 'bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]' : '' }}
                                    {{ in_array($prop->status, ['reservado', 'vendido', 'alquilado']) ? 'bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE]' : '' }}
                                    {{ $prop->status === 'baja' ? 'bg-slate-100 text-slate-600 border border-slate-200' : '' }}">
                                    {{ $prop->status === 'arras' ? 'Arras Penitenciales (CC 1454)' : ($prop->status === 'disponible' ? ($prop->cadastral_reference ? 'Catastro OK · Disponible' : 'Disponible') : ucfirst($prop->status)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Pie de la Tarjeta con Matching IA y Acciones CRUD -->
                    <div class="px-5 py-3 bg-surface-container border-t border-outline-variant flex items-center justify-between gap-2 flex-wrap">
                        @php $propMatchCount = $matchingCounts[$prop->id] ?? 0; @endphp
                        <a href="{{ route('admin.matching') }}" class="flex items-center gap-1.5 text-label-md font-label-md {{ $propMatchCount > 0 ? 'text-[#065F46]' : 'text-secondary' }} hover:underline font-semibold">
                            <span class="material-symbols-outlined text-sm">groups</span>
                            <span>Matching: {{ $propMatchCount }} {{ $propMatchCount === 1 ? 'comprador' : 'compradores' }}</span>
                        </a>
                        
                        <div class="flex items-center gap-1.5">
                            <!-- Destacar en Portada (Estrella) -->
                            <button type="button" wire:click="toggleFeatured({{ $prop->id }})" 
                                    class="p-1.5 rounded border transition-colors flex items-center justify-center {{ $prop->is_featured ? 'bg-amber-100 border-amber-300 text-amber-700' : 'bg-surface-container-lowest border-outline-variant text-secondary hover:text-amber-600 hover:border-amber-400' }}"
                                    title="{{ $prop->is_featured ? 'Destacado en portada (clic para desmarcar)' : 'Clic para destacar en portada' }}">
                                <span class="material-symbols-outlined text-[17px] {{ $prop->is_featured ? 'fill-1' : '' }}">star</span>
                            </button>

                            <!-- Ver Ficha -->
                            <a href="{{ route('admin.properties.show', $prop->id) }}" class="px-2.5 py-1.5 bg-surface-container-lowest border border-outline-variant hover:border-primary text-primary font-label-md text-label-md rounded transition-colors shadow-xs" title="Ver Expediente Completo">
                                Ficha
                            </a>

                            <!-- Modificar / Editar (CRUD) -->
                            <button type="button" wire:click="openEditModal({{ $prop->id }})" class="p-1.5 bg-surface-container-lowest border border-outline-variant hover:border-primary hover:text-primary text-secondary rounded transition-colors shadow-xs flex items-center justify-center" title="Editar datos e imágenes">
                                <span class="material-symbols-outlined text-[17px]">edit</span>
                            </button>

                            <!-- Borrar / Eliminar (CRUD) -->
                            <button type="button" wire:click="confirmDelete({{ $prop->id }})" class="p-1.5 bg-surface-container-lowest border border-outline-variant hover:border-red-500 hover:text-red-600 text-secondary rounded transition-colors shadow-xs flex items-center justify-center" title="Eliminar inmueble">
                                <span class="material-symbols-outlined text-[17px]">delete</span>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="xl:col-span-2 text-center py-12 bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-secondary">
                    <span class="material-symbols-outlined text-4xl mb-2 text-secondary">search_off</span>
                    <h3 class="text-headline-sm font-headline-sm text-primary">No se encontraron inmuebles con los filtros seleccionados</h3>
                    <p class="text-body-sm font-body-sm mt-1">Prueba a limpiar la búsqueda o cambiar los parámetros de precio y zona.</p>
                </div>
            @endforelse
        </div>
    @else
        <!-- ========================================================================= -->
        <!-- MODO VISTA: LISTADO INSTITUCIONAL                                         -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-container text-label-sm font-label-sm uppercase tracking-wider text-secondary border-b border-outline-variant">
                        <tr>
                            <th class="py-3 px-4">Referencia</th>
                            <th class="py-3 px-4">Inmueble / Título</th>
                            <th class="py-3 px-4">Ref. Catastral</th>
                            <th class="py-3 px-4">Precio / m²</th>
                            <th class="py-3 px-4">Dorms / Baños</th>
                            <th class="py-3 px-4">CEE</th>
                            <th class="py-3 px-4">Estado Notarial</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach($properties as $prop)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-primary">
                                    {{ $prop->reference }}
                                    @if($prop->is_exclusive)
                                        <span class="block text-[10px] text-emerald-800 font-bold uppercase">Exclusiva</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <strong class="text-primary block text-label-md font-label-md font-semibold">{{ $prop->title }}</strong>
                                    <span class="text-secondary text-[11px]">{{ $prop->neighborhood ?? $prop->district }}, {{ $prop->city }}</span>
                                </td>
                                <td class="py-3 px-4 font-mono text-[11px]">
                                    @if($prop->cadastral_reference)
                                        <a href="{{ $prop->catastro_url }}" target="_blank" class="text-primary hover:underline font-semibold" title="Sede del Catastro">
                                            {{ $prop->cadastral_reference }}
                                        </a>
                                    @else
                                        <span class="text-amber-800 bg-amber-50 px-1 py-0.5 rounded text-[10px]">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <strong class="text-primary block text-label-md font-label-md font-bold">{{ $prop->formatted_price }}</strong>
                                    @if($prop->built_meters > 0)
                                        <span class="text-secondary text-[11px]">{{ number_format($prop->price / $prop->built_meters, 0, ',', '.') }} €/m²</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-secondary text-tabular-sm font-tabular-sm">
                                    {{ $prop->built_meters }} m² · {{ $prop->bedrooms }} hab · {{ $prop->bathrooms }} bñ
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ in_array($prop->energy_certificate_rating, ['A','B']) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        CEE: {{ $prop->energy_certificate_rating }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $prop->status === 'disponible' ? 'bg-[#ECFDF5] text-[#065F46]' : 'bg-[#FEF3C7] text-[#92400E]' }}">
                                        {{ ucfirst($prop->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Destacar Estrella -->
                                        <button type="button" wire:click="toggleFeatured({{ $prop->id }})" 
                                                class="p-1 rounded border transition-colors {{ $prop->is_featured ? 'bg-amber-100 border-amber-300 text-amber-700' : 'border-outline-variant text-secondary hover:text-amber-600' }}"
                                                title="{{ $prop->is_featured ? 'Destacado en portada' : 'Destacar en portada' }}">
                                            <span class="material-symbols-outlined text-[15px] {{ $prop->is_featured ? 'fill-1' : '' }}">star</span>
                                        </button>

                                        <!-- Ver Ficha -->
                                        <a href="{{ route('admin.properties.show', $prop->id) }}" class="px-2 py-1 bg-surface-container-lowest border border-outline-variant hover:border-primary rounded text-label-sm font-label-sm text-primary transition-colors" title="Ver Expediente">
                                            Ficha
                                        </a>

                                        <!-- Editar -->
                                        <button type="button" wire:click="openEditModal({{ $prop->id }})" class="p-1 bg-surface-container-lowest border border-outline-variant hover:border-primary hover:text-primary rounded text-secondary transition-colors" title="Editar">
                                            <span class="material-symbols-outlined text-[15px]">edit</span>
                                        </button>

                                        <!-- Borrar -->
                                        <button type="button" wire:click="confirmDelete({{ $prop->id }})" class="p-1 bg-surface-container-lowest border border-outline-variant hover:border-red-500 hover:text-red-600 rounded text-secondary transition-colors" title="Eliminar">
                                            <span class="material-symbols-outlined text-[15px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- PAGINACIÓN NOTARIAL (ESTILO STITCH)                                       -->
    <!-- ========================================================================= -->
    <div class="mt-8 pt-4 border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-tabular-md font-tabular-md text-secondary">
            Mostrando <span class="font-semibold text-primary">{{ $properties->firstItem() ?? 0 }} - {{ $properties->lastItem() ?? 0 }}</span> de <span class="font-semibold text-primary">{{ $properties->total() }}</span> inmuebles
        </div>
        <div>
            {{ $properties->links() }}
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL DE ALTA RÁPIDA DE INMUEBLE                                          -->
    <!-- ========================================================================= -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-xl max-w-2xl w-full border border-outline-variant p-6 space-y-4 shadow-xl">
                <div class="flex items-center justify-between border-b border-outline-variant pb-3">
                    <h3 class="text-headline-sm font-headline-sm text-primary font-bold font-headline">Alta Rápida de Inmueble (Mercado Español)</h3>
                    <button wire:click="$set('showCreateModal', false)" class="text-secondary hover:text-primary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit.prevent="saveProperty" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Referencia Interna *</label>
                            <input type="text" wire:model="reference" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Ref. Catastral (20 dígitos) *</label>
                            <input type="text" wire:model="cadastral_reference" placeholder="8492014VK4789B0001TR" maxlength="20" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md font-mono focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Título del Inmueble *</label>
                        <input type="text" wire:model="title" placeholder="Ej: Ático Dúplex en Almagro con Terraza" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Precio (€) *</label>
                            <input type="number" wire:model="price" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md font-mono focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Metros Constr. (m²) *</label>
                            <input type="number" wire:model="built_meters" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md font-mono focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Operación</label>
                            <select wire:model="operation_type" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                                <option value="venta">Venta</option>
                                <option value="alquiler">Alquiler</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Dormitorios</label>
                            <input type="number" wire:model="bedrooms" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Baños</label>
                            <input type="number" wire:model="bathrooms" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Certificado CEE</label>
                            <select wire:model="energy_certificate_rating" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">IBI Anual (€)</label>
                            <input type="number" wire:model="ibi_annual" placeholder="1180" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Comunidad Mensual (€)</label>
                            <input type="number" wire:model="community_fee_monthly" placeholder="210" class="w-full bg-background border border-outline-variant rounded p-2 text-body-md font-body-md focus:border-primary">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="px-4 py-2 border border-outline-variant rounded text-label-md font-label-md text-secondary hover:text-primary">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-on-primary hover:bg-[#1E293B] rounded text-label-md font-label-md font-semibold transition-colors shadow-xs">
                            Guardar Inmueble
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- MODAL DE EDICIÓN / MODIFICACIÓN DE INMUEBLE (CRUD UPDATE)                 -->
    <!-- ========================================================================= -->
    @if($showEditModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-xl max-w-2xl w-full border border-outline-variant p-6 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between border-b border-outline-variant pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center font-bold">
                            <span class="material-symbols-outlined text-base">edit</span>
                        </span>
                        <div>
                            <h3 class="text-headline-sm font-headline-sm text-primary font-bold font-headline">Modificar Inmueble ({{ $edit_reference }})</h3>
                            <span class="text-xs text-secondary">Actualiza datos comerciales, precios y reportaje fotográfico</span>
                        </div>
                    </div>
                    <button wire:click="$set('showEditModal', false)" class="text-secondary hover:text-primary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit.prevent="updateProperty" class="space-y-4 text-xs">
                    
                    <!-- FOTO PRINCIPAL / REPORTAJE -->
                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant space-y-2">
                        <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase">URL de Fotografía Principal</label>
                        <div class="flex items-center gap-3">
                            @if($edit_main_image_url)
                                <img src="{{ $edit_main_image_url }}" alt="Vista previa" class="w-14 h-14 object-cover rounded border border-outline-variant shrink-0">
                            @else
                                <div class="w-14 h-14 rounded border border-dashed border-outline-variant flex items-center justify-center text-secondary shrink-0">
                                    <span class="material-symbols-outlined text-xl">image</span>
                                </div>
                            @endif
                            <input type="text" wire:model="edit_main_image_url" placeholder="https://images.unsplash.com/... o URL de imagen" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                        <span class="text-[11px] text-secondary">Esta fotografía será la portada del inmueble en el catálogo y en la vitrina del portal web.</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Referencia *</label>
                            <input type="text" wire:model="edit_reference" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Ref. Catastral</label>
                            <input type="text" wire:model="edit_cadastral_reference" placeholder="8492014VK4789B0001TR" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm font-mono focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Título Comercial del Inmueble *</label>
                        <input type="text" wire:model="edit_title" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Precio (€) *</label>
                            <input type="number" wire:model="edit_price" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm font-mono focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Metros Constr. (m²) *</label>
                            <input type="number" wire:model="edit_built_meters" required class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm font-mono focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Operación</label>
                            <select wire:model="edit_operation_type" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                                <option value="venta">Venta</option>
                                <option value="alquiler">Alquiler</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-3">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Tipología</label>
                            <select wire:model="edit_property_type" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                                <option value="piso">Piso</option>
                                <option value="atico">Ático</option>
                                <option value="duplex">Dúplex</option>
                                <option value="chalet">Chalet</option>
                                <option value="villa">Villa</option>
                                <option value="finca">Finca</option>
                                <option value="oficina">Oficina</option>
                                <option value="local">Local</option>
                                <option value="edificio">Edificio</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Estado</label>
                            <select wire:model="edit_status" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                                <option value="disponible">Disponible</option>
                                <option value="reservado">Reservado</option>
                                <option value="arras">Arras</option>
                                <option value="vendido">Vendido</option>
                                <option value="alquilado">Alquilado</option>
                                <option value="baja">Baja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Dorms</label>
                            <input type="number" wire:model="edit_bedrooms" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Baños</label>
                            <input type="number" wire:model="edit_bathrooms" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Barrio o Distrito</label>
                            <input type="text" wire:model="edit_neighborhood" placeholder="Salamanca, Chamberí, etc." class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Ciudad</label>
                            <input type="text" wire:model="edit_city" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-label-sm font-label-sm font-bold text-secondary uppercase mb-1">Descripción Comercial</label>
                        <textarea wire:model="edit_description" rows="3" class="w-full bg-background border border-outline-variant rounded p-2 text-body-sm font-body-sm focus:border-primary"></textarea>
                    </div>

                    <!-- Casillas de verificación -->
                    <div class="flex items-center gap-6 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="edit_is_exclusive" class="rounded text-primary focus:ring-primary">
                            <span class="text-label-md font-label-md text-primary font-semibold">Captación en Exclusiva</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="edit_is_featured" class="rounded text-amber-500 focus:ring-amber-500">
                            <span class="text-label-md font-label-md text-amber-700 font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] fill-1">star</span>
                                <span>Destacar en Portada Web</span>
                            </span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
                        <button type="button" wire:click="$set('showEditModal', false)" class="px-4 py-2 border border-outline-variant rounded text-label-md font-label-md text-secondary hover:text-primary">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-on-primary hover:bg-[#1E293B] rounded text-label-md font-label-md font-semibold transition-colors shadow-xs">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- MODAL DE CONFIRMACIÓN DE BORRADO (CRUD DELETE)                            -->
    <!-- ========================================================================= -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 flex items-center justify-center p-4">
            <div class="bg-surface-container-lowest rounded-xl max-w-md w-full border border-red-200 p-6 space-y-4 shadow-2xl">
                <div class="flex items-center gap-3 text-red-600">
                    <div class="w-10 h-10 rounded-full bg-red-50 border border-red-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl">delete_forever</span>
                    </div>
                    <div>
                        <h3 class="text-headline-sm font-headline-sm text-primary font-bold">¿Eliminar este Inmueble?</h3>
                        <span class="text-xs text-secondary">{{ $deletingPropertyRef }} · {{ $deletingPropertyTitle }}</span>
                    </div>
                </div>

                <p class="text-body-sm font-body-sm text-secondary bg-surface-container-low p-3 rounded border border-outline-variant">
                    Esta acción dará de baja la ficha comercial, retirará la propiedad del portal público y del cruce de demandas activas.
                </p>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="px-4 py-2 border border-outline-variant rounded text-label-md font-label-md text-secondary hover:text-primary">
                        Cancelar
                    </button>
                    <button type="button" wire:click="deleteProperty" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded text-label-md font-label-md transition-colors shadow-xs">
                        Sí, Eliminar Inmueble
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>