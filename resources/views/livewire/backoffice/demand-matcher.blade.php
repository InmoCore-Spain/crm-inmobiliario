<div>
    <!-- BREADCRUMBS & SELECTOR DE COMPRADOR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3 border-b border-outline-variant mb-6">
        <nav class="flex items-center gap-2 text-secondary font-label-sm text-label-sm">
            <span class="text-secondary">Compradores & Demandas</span>
            <span>/</span>
            <span class="text-secondary">Clientes VIP</span>
            <span>/</span>
            <span class="text-primary font-bold">CLI-2026-{{ str_pad($selectedDemand?->id ?? 1, 3, '0', STR_PAD_LEFT) }}</span>
        </nav>

        <!-- Selector rápido de demandante activo -->
        <div class="flex items-center gap-2">
            <span class="text-label-sm font-label-sm text-secondary font-semibold">Cambiar Demandante:</span>
            <select wire:change="selectDemand($event.target.value)" class="py-1 px-3 bg-surface-container-lowest border border-outline-variant rounded font-label-md text-label-md text-primary focus:outline-none focus:border-primary shadow-2xs">
                @foreach($demands as $d)
                    <option value="{{ $d->id }}" {{ $selectedDemandId == $d->id ? 'selected' : '' }}>
                        {{ $d->contact?->full_name }} ({{ number_format($d->max_price / 1000000, 2) }}M€)
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if($selectedDemand)
        <!-- ========================================================================= -->
        <!-- CLIENT IDENTITY HEADER BANNER                                             -->
        <!-- ========================================================================= -->
        <section class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <!-- Identity left cluster -->
                <div class="flex items-start sm:items-center gap-4">
                    <!-- Monogram Badge -->
                    <div class="w-16 h-16 rounded bg-primary-container text-on-primary flex items-center justify-center font-headline-lg text-headline-lg font-bold tracking-tight shadow">
                        {{ substr($selectedDemand->contact?->first_name ?? 'M', 0, 1) }}{{ substr($selectedDemand->contact?->last_name ?? 'H', 0, 1) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-headline">
                                D. {{ $selectedDemand->contact?->full_name }}
                            </h1>
                            <span class="px-2 py-0.5 bg-surface-container text-secondary text-label-sm font-label-sm rounded font-medium">
                                Demandante Comprador Activo
                            </span>
                        </div>
                        <!-- Compliance and Status Badges -->
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-semibold tracking-wide bg-blue-50 text-blue-800 border border-blue-200">
                                <span class="material-symbols-outlined text-[13px]">verified</span>
                                DNI: ***4821-B Verificado
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-semibold tracking-wide bg-amber-50 text-amber-900 border border-amber-300">
                                <span class="material-symbols-outlined text-[13px]">star</span>
                                INVERSOR SOLVENTE VIP
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-semibold tracking-wide bg-emerald-50 text-emerald-800 border border-emerald-300">
                                <span class="material-symbols-outlined text-[13px]">shield</span>
                                KYC PBC Ley 10/2010: Válido
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-surface-container-low text-secondary border border-outline-variant">
                                <span class="material-symbols-outlined text-[13px]">draw</span>
                                RGPD Firmado
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Budget Callout Box -->
                <div class="bg-surface-container-low border border-outline-variant rounded p-3 lg:text-right shrink-0">
                    <p class="font-label-sm text-label-sm text-secondary uppercase font-semibold">Presupuesto Acreditado</p>
                    <p class="font-headline-md text-headline-md text-primary font-bold tracking-tight font-headline">
                        €{{ number_format($selectedDemand->min_price, 0, ',', '.') }} - €{{ number_format($selectedDemand->max_price, 0, ',', '.') }}
                    </p>
                    <p class="font-label-sm text-label-sm text-emerald-700 font-semibold flex items-center lg:justify-end gap-1">
                        <span class="material-symbols-outlined text-[14px]">savings</span>
                        Fondos Propios sin Hipoteca
                    </p>
                </div>
            </div>

            <!-- Action Buttons Bar -->
            <div class="mt-6 pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="https://wa.me/34{{ preg_replace('/[^0-9]/', '', $selectedDemand->contact?->phone ?? '600000000') }}" target="_blank" class="px-3.5 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors shadow-2xs">
                        <span class="material-symbols-outlined text-[17px] text-emerald-600">chat</span>
                        <span>WhatsApp Directo</span>
                    </a>
                    <a href="tel:{{ $selectedDemand->contact?->phone }}" class="px-3.5 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors shadow-2xs">
                        <span class="material-symbols-outlined text-[17px] text-secondary">call</span>
                        <span>Llamar</span>
                    </a>
                    <a href="{{ route('admin.visits') }}" class="px-3.5 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors shadow-2xs">
                        <span class="material-symbols-outlined text-[17px] text-secondary">assignment_turned_in</span>
                        <span>Hoja de Visita Digital</span>
                    </a>
                </div>
                <div>
                    <a href="{{ route('admin.pipeline') }}" class="px-4 py-2 bg-primary hover:bg-neutral-800 text-on-primary rounded font-label-md text-label-md flex items-center gap-2 shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">edit_document</span>
                        <span>Preparar Arras CC 1454</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- 2-COLUMN WORKSPACE (40% Left Demanda / 60% Right Matching IA & Historial) -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- LEFT COLUMN: 40% (lg:col-span-5) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- CARD 1: Criterios de Búsqueda Activa -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">filter_alt</span>
                            <h2 class="font-headline-sm text-headline-sm text-primary font-bold font-headline">Criterios de Búsqueda Activa</h2>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-900 border border-blue-200 text-label-sm font-label-sm rounded font-bold">ALTA PRIORIDAD</span>
                    </div>

                    <div class="space-y-3.5">
                        <!-- Row: Operación & Tipología -->
                        <div class="grid grid-cols-2 gap-3 text-body-sm font-body-sm">
                            <div>
                                <p class="text-secondary font-label-sm text-label-sm font-medium">Operación</p>
                                <p class="font-semibold text-on-surface">Compraventa Residencial</p>
                            </div>
                            <div>
                                <p class="text-secondary font-label-sm text-label-sm font-medium">Tipología</p>
                                <p class="font-semibold text-on-surface">{{ ucfirst($selectedDemand->property_types[0] ?? 'Ático o Piso Señorial') }}</p>
                            </div>
                        </div>

                        <!-- Row: Zonas -->
                        <div>
                            <p class="text-secondary font-label-sm text-label-sm mb-1 font-medium">Zonas preferentes</p>
                            <div class="flex flex-wrap gap-1.5">
                                @if($selectedDemand->preferred_locations)
                                    @foreach($selectedDemand->preferred_locations as $loc)
                                        <span class="px-2 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-label-sm font-medium">
                                            {{ $loc }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="px-2 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-label-sm font-medium">Chamberí - Almagro</span>
                                    <span class="px-2 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-label-sm font-medium">Salamanca - Recoletos</span>
                                    <span class="px-2 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-label-sm font-medium">Salamanca - Castellana</span>
                                @endif
                            </div>
                        </div>

                        <!-- Specs Grid -->
                        <div class="grid grid-cols-3 gap-2 p-2.5 bg-surface-container-low rounded border border-outline-variant text-center">
                            <div>
                                <span class="text-secondary text-[11px] block font-medium">Sup. Mínima</span>
                                <span class="font-tabular-md text-tabular-md font-bold text-primary">&gt; {{ $selectedDemand->min_meters ?? 140 }} m² útiles</span>
                            </div>
                            <div>
                                <span class="text-secondary text-[11px] block font-medium">Habitaciones</span>
                                <span class="font-tabular-md text-tabular-md font-bold text-primary">{{ $selectedDemand->min_bedrooms ?? 3 }}+ dorm.</span>
                            </div>
                            <div>
                                <span class="text-secondary text-[11px] block font-medium">Baños</span>
                                <span class="font-tabular-md text-tabular-md font-bold text-primary">{{ $selectedDemand->min_bathrooms ?? 2 }}+ baños</span>
                            </div>
                        </div>

                        <!-- Requisitos Imprescindibles -->
                        <div>
                            <p class="text-secondary font-label-sm text-label-sm mb-1.5 font-medium">Requisitos imprescindibles</p>
                            <ul class="space-y-1 font-body-sm text-body-sm text-on-surface">
                                <li class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                                    <span>Terraza privada &gt; 20 m² privativa</span>
                                </li>
                                <li class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                                    <span>Finca con ascensor y portal representativo</span>
                                </li>
                                <li class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                                    <span>Plaza de garaje en la misma finca o colindante</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Plazo y Financiación -->
                        <div class="pt-3 border-t border-outline-variant grid grid-cols-2 gap-3 text-body-sm">
                            <div>
                                <p class="text-secondary font-label-sm text-label-sm font-medium">Plazo de compra</p>
                                <p class="font-semibold text-on-surface">Inmediato (&lt; 60 días)</p>
                            </div>
                            <div>
                                <p class="text-secondary font-label-sm text-label-sm font-medium">Financiación</p>
                                <p class="font-semibold text-emerald-700">100% fondos propios</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: Solvencia Económica & Prevención de Blanqueo (Ley 10/2010) -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-700 text-[20px]">security</span>
                            <h2 class="font-headline-sm text-headline-sm text-primary font-bold font-headline">Solvencia & Compliance PBC</h2>
                        </div>
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-300 text-label-sm font-label-sm rounded font-bold">LEY 10/2010 OK</span>
                    </div>

                    <div class="space-y-3 font-body-sm text-body-sm">
                        <!-- Origen Fondos -->
                        <div class="p-3 bg-surface-container-low rounded border border-outline-variant">
                            <div class="flex items-center gap-1.5 font-label-md text-label-md text-primary mb-1 font-semibold">
                                <span class="material-symbols-outlined text-[17px] text-emerald-600">account_balance</span>
                                <span>Origen y Justificación de Fondos</span>
                            </div>
                            <p class="text-secondary text-body-sm">
                                Fondos propios bancarios en entidad española de primer orden. Acreditación de saldo aportada y validada por <strong class="text-on-surface">Banco Santander</strong> (Certificado de Posición Global).
                            </p>
                        </div>

                        <!-- KYC Table -->
                        <div class="border border-outline-variant rounded overflow-hidden">
                            <div class="grid grid-cols-2 p-2 bg-surface-container border-b border-outline-variant font-label-sm text-label-sm text-secondary font-semibold">
                                <span>Parámetro Legal</span>
                                <span>Resultado Auditoría</span>
                            </div>
                            <div class="p-2.5 space-y-2">
                                <div class="flex justify-between items-center text-body-sm">
                                    <span class="text-secondary">Matriz de Riesgo KYC:</span>
                                    <span class="font-semibold text-emerald-700 flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        Nivel Bajo (PEP Limpio)
                                    </span>
                                </div>
                                <div class="flex justify-between items-center text-body-sm">
                                    <span class="text-secondary">Listas Sanciones:</span>
                                    <span class="font-semibold text-on-surface">Favorable / Sin incidencias</span>
                                </div>
                                <div class="flex justify-between items-center text-body-sm">
                                    <span class="text-secondary">Diligencia Debida:</span>
                                    <span class="font-tabular-sm text-tabular-sm text-on-surface">Cumplida 22/10/2026</span>
                                </div>
                                <div class="flex justify-between items-center text-body-sm">
                                    <span class="text-secondary">Consentimiento RGPD:</span>
                                    <span class="font-tabular-sm text-tabular-sm text-on-surface">Logalty ID #LGT-9418</span>
                                </div>
                            </div>
                        </div>

                        <!-- Compliance Footnote -->
                        <div class="flex items-center gap-2 text-label-sm font-label-sm text-secondary pt-1">
                            <span class="material-symbols-outlined text-[16px] text-primary">verified_user</span>
                            <span>Expediente de prevención archivado bajo custodia digital colegiada.</span>
                        </div>
                    </div>
                </div>

                <!-- CARD 3: Datos del Asesor Inmobiliario -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-outline-variant">
                        <span class="material-symbols-outlined text-primary text-[20px]">badge</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-bold font-headline">Asesor Asignado y Canal</h2>
                    </div>
                    <div class="space-y-3 font-body-sm text-body-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-secondary">Agente Responsable:</span>
                            <span class="font-semibold text-primary">{{ $selectedDemand->agent?->name ?? 'Carlos Mendoza (COAPI #2841)' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-secondary">Canal de Entrada:</span>
                            <span class="inline-flex items-center gap-1 font-medium text-on-surface">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Portal Idealista (Lead VIP cualificado)
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-secondary">Fecha de Alta:</span>
                            <span class="font-tabular-sm text-tabular-sm text-on-surface">{{ $selectedDemand->created_at?->translatedFormat('d F Y') ?? '14 Octubre 2026' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: 60% (lg:col-span-7) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- SECTION: Matching IA Header -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-primary text-[24px]">auto_awesome</span>
                            <h2 class="font-headline-md text-headline-md text-primary tracking-tight font-headline">
                                Propiedades Compatibles en Cartera (Cruce Algorítmico IA)
                            </h2>
                        </div>
                        <span class="px-2.5 py-1 bg-surface-container border border-outline-variant rounded font-label-sm text-label-sm font-bold text-primary">
                            {{ $matchedProperties->count() }} Inmuebles Afines
                        </span>
                    </div>
                    <p class="text-secondary font-body-sm text-body-sm mb-4">
                        Algoritmo predictivo entrenado sobre más de 24 parámetros urbanísticos, registrales y preferencias de inversión.
                    </p>

                    <!-- INMUEBLES AFINES -->
                    @foreach($matchedProperties as $index => $mp)
                        @if($index === 0)
                            <!-- MATCH 1: TOP MATCH 96% (HIGHLIGHTED) -->
                            <div class="bg-surface-container-lowest border-2 border-primary rounded p-5 shadow-sm mb-4 relative overflow-hidden">
                                <!-- Top Operational Stage Banner -->
                                <div class="bg-amber-100 border-b border-amber-300 -mt-5 -mx-5 px-5 py-2 flex items-center justify-between mb-4">
                                    <span class="font-label-md text-label-md text-amber-950 font-bold flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px] text-amber-700">handshake</span>
                                        ¡Oferta de €1,420,000 Aceptada! Contrato de Arras Penitenciales en redacción
                                    </span>
                                    <span class="px-2 py-0.5 bg-black text-white text-[11px] font-bold rounded">TOP MATCH 96%</span>
                                </div>

                                <!-- Property Details -->
                                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-headline-sm text-headline-sm font-bold text-primary font-headline">{{ $mp->title }}</h3>
                                            <span class="font-label-sm text-label-sm text-secondary">{{ $mp->reference }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="font-headline-md text-headline-md font-extrabold text-primary font-headline">{{ $mp->formatted_price }}</span>
                                            <span class="text-label-sm text-secondary font-medium">(Oferta en curso: €1.42M)</span>
                                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-300 text-[10px] font-bold rounded">EN EXCLUSIVA</span>
                                        </div>
                                    </div>
                                    <!-- Energy Badge CEE -->
                                    <div class="flex items-center gap-1 px-2.5 py-1 bg-surface-container border border-outline-variant rounded self-start">
                                        <span class="text-secondary font-label-sm text-label-sm">CEE:</span>
                                        <span class="w-5 h-5 bg-emerald-600 text-white rounded text-[11px] font-bold flex items-center justify-center">{{ $mp->energy_certificate_rating }}</span>
                                        <span class="font-tabular-sm text-tabular-sm text-secondary">48 kWh/m²a</span>
                                    </div>
                                </div>

                                <!-- Specs Grid -->
                                <div class="grid grid-cols-4 gap-2 my-3 p-2 bg-surface-container-low rounded border border-outline-variant text-center">
                                    <div>
                                        <span class="text-secondary text-[11px] block">Superficie</span>
                                        <span class="font-tabular-md text-tabular-md font-bold text-primary">{{ $mp->built_meters }} m²</span>
                                    </div>
                                    <div>
                                        <span class="text-secondary text-[11px] block">Distribución</span>
                                        <span class="font-tabular-md text-tabular-md font-bold text-primary">{{ $mp->bedrooms }} hab · {{ $mp->bathrooms }} baños</span>
                                    </div>
                                    <div>
                                        <span class="text-secondary text-[11px] block">Terraza</span>
                                        <span class="font-tabular-md text-tabular-md font-bold text-emerald-800">35 m² privativa</span>
                                    </div>
                                    <div>
                                        <span class="text-secondary text-[11px] block">Plaza Parking</span>
                                        <span class="font-tabular-md text-tabular-md font-bold text-primary">Incluida (Finca)</span>
                                    </div>
                                </div>

                                <!-- Affinity highlights -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-900 border border-emerald-200 text-label-sm font-label-sm rounded flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                        Zona exacta ({{ $mp->neighborhood ?? 'Almagro' }})
                                    </span>
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-900 border border-emerald-200 text-label-sm font-label-sm rounded flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                        Terraza 35m² (&gt;20m² requerido)
                                    </span>
                                    <span class="px-2 py-1 bg-emerald-50 text-emerald-900 border border-emerald-200 text-label-sm font-label-sm rounded flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                        Presupuesto óptimo
                                    </span>
                                </div>

                                <!-- Action buttons -->
                                <div class="pt-3 border-t border-outline-variant flex items-center justify-end gap-2.5">
                                    <a href="{{ route('portal.property', $mp->slug) }}" target="_blank" class="px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                        <span>Ver Ficha Inmueble</span>
                                    </a>
                                    <a href="{{ route('admin.pipeline') }}" class="px-3.5 py-1.5 bg-primary hover:bg-neutral-800 text-on-primary rounded font-label-md text-label-md flex items-center gap-1.5 transition-colors shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">gavel</span>
                                        <span>Ver Expediente de Arras</span>
                                    </a>
                                </div>
                            </div>
                        @elseif($index === 1)
                            <!-- MATCH 2: 88% -->
                            <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm mb-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-headline-sm text-headline-sm font-semibold text-primary font-headline">{{ $mp->title }}</h3>
                                            <span class="text-secondary text-label-sm">{{ $mp->reference }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 mt-0.5">
                                            <span class="font-headline-sm text-headline-sm font-bold text-primary font-headline">{{ $mp->formatted_price }}</span>
                                            <span class="text-secondary text-body-sm font-body-sm">{{ $mp->built_meters }} m² · {{ $mp->bedrooms }} hab · {{ $mp->bathrooms }} baños</span>
                                            <span class="px-1.5 py-0.5 bg-surface-container text-secondary text-[11px] font-bold rounded">CEE: {{ $mp->energy_certificate_rating }}</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 bg-surface-container text-primary font-bold text-label-sm rounded self-start">88% AFINIDAD</span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary bg-surface-container-low p-2 rounded border border-outline-variant mb-3">
                                    <strong class="text-on-surface">Observación IA:</strong> Cumple zona y presupuesto con margen holgado, pero no cuenta con terraza amplia privativa (solo balcón exterior).
                                </p>
                                <div class="flex items-center justify-end">
                                    <a href="https://wa.me/?text=Hola%20le%20comparto%20la%20propiedad%20{{ urlencode($mp->title) }}" target="_blank" class="px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors">
                                        <span class="material-symbols-outlined text-[16px] text-emerald-600">share</span>
                                        <span>Compartir por WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- MATCH 3: 81% -->
                            <div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-sm mb-6">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-headline-sm text-headline-sm font-semibold text-primary font-headline">{{ $mp->title }}</h3>
                                            <span class="text-secondary text-label-sm">{{ $mp->reference }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 mt-0.5">
                                            <span class="font-headline-sm text-headline-sm font-bold text-primary font-headline">{{ $mp->formatted_price }}</span>
                                            <span class="text-secondary text-body-sm font-body-sm">{{ $mp->built_meters }} m² · {{ $mp->bedrooms }} hab · {{ $mp->bathrooms }} baños</span>
                                            <span class="px-1.5 py-0.5 bg-surface-container text-secondary text-[11px] font-bold rounded">CEE: {{ $mp->energy_certificate_rating }}</span>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 bg-surface-container text-primary font-bold text-label-sm rounded self-start">81% AFINIDAD</span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mb-3">
                                    Excelente ubicación representativa junto al Parque del Retiro. Ligera desviación presupuestaria (+3% sobre techo orientativo).
                                </p>
                                <div class="flex items-center justify-end">
                                    <a href="{{ route('admin.visits') }}" class="px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface flex items-center gap-1.5 transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                        <span>Agendar Visita</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- SECTION: Historial de Interacciones, Visitas y Ofertas (Timeline) -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                    <div class="flex items-center justify-between pb-3 mb-5 border-b border-outline-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">history</span>
                            <h2 class="font-headline-sm text-headline-sm text-primary font-bold font-headline">Historial de Interacciones, Visitas y Ofertas</h2>
                        </div>
                        <span class="text-label-sm font-label-sm text-secondary font-medium">Trazabilidad fehaciente</span>
                    </div>

                    <!-- Chronological Timeline Items -->
                    <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline-variant">
                        <!-- Event 1 (Hoy) -->
                        <div class="relative">
                            <span class="absolute -left-[29px] top-0.5 w-3.5 h-3.5 rounded-full bg-emerald-600 border-2 border-white"></span>
                            <div class="bg-emerald-50/50 border border-emerald-200 rounded p-3">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-label-md text-label-md font-bold text-emerald-950 flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-emerald-700">task_alt</span>
                                        Oferta Formal Aceptada
                                    </span>
                                    <span class="font-tabular-sm text-tabular-sm text-emerald-800 font-semibold">Hoy · 11:30h</span>
                                </div>
                                <p class="text-body-sm font-body-sm text-on-surface">
                                    Oferta formal de <strong class="font-bold">€1,420,000</strong> aceptada por la parte vendedora. Se inicia redacción de <strong class="text-primary">Contrato de Arras Penitenciales CC 1454</strong>.
                                </p>
                            </div>
                        </div>

                        <!-- Event 2 (29 Octubre) -->
                        <div class="relative">
                            <span class="absolute -left-[29px] top-0.5 w-3.5 h-3.5 rounded-full bg-primary border-2 border-white"></span>
                            <div class="bg-surface-container-low border border-outline-variant rounded p-3">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-label-md text-label-md font-semibold text-primary flex items-center gap-1.5 font-headline">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">home</span>
                                        Segunda Visita con Técnico
                                    </span>
                                    <span class="font-tabular-sm text-tabular-sm text-secondary">29 Octubre 2026</span>
                                </div>
                                <p class="text-body-sm font-body-sm text-on-surface">
                                    Visita realizada a <strong class="font-medium">Ático Almagro (REF-ALM-204)</strong> acompañada de su arquitecto de confianza. 
                                    <span class="inline-flex items-center gap-1 text-emerald-800 font-medium ml-1">
                                        <span class="material-symbols-outlined text-[14px]">draw</span>
                                        Hoja de Visita Digital firmada fehacientemente con DNI.
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Event 3 (28 Octubre) -->
                        <div class="relative">
                            <span class="absolute -left-[29px] top-0.5 w-3.5 h-3.5 rounded-full bg-secondary border-2 border-white"></span>
                            <div class="bg-surface-container-low border border-outline-variant rounded p-3">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-label-md text-label-md font-semibold text-primary flex items-center gap-1.5 font-headline">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">apartment</span>
                                        Primera Visita Comercial
                                    </span>
                                    <span class="font-tabular-sm text-tabular-sm text-secondary">28 Octubre 2026</span>
                                </div>
                                <p class="text-body-sm font-body-sm text-on-surface">
                                    Visita realizada a Piso en Claudio Coello 88. Hoja de visita suscrita en tablet. 
                                    <span class="italic text-secondary">Comentario del cliente: "La vivienda es señorial pero carece de la terraza privada indispensable".</span> Descartado.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
