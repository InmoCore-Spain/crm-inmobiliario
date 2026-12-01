<div>
    <!-- TITLE & CONTEXT ROW -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2 border-b border-outline-variant">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-0.5 bg-surface-container text-secondary text-label-sm font-label-sm tracking-wider uppercase rounded font-semibold border border-outline-variant">
                    PANEL PROFESIONAL · {{ $agency?->commercial_name ?: $agency?->name ?: 'Agencia Inmobiliaria' }}@if($agency?->city) · {{ $agency->city }}@endif
                </span>
            </div>
            <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight">
                Dashboard General de Operaciones
            </h1>
            <p class="text-body-md font-body-md text-secondary mt-0.5">
                Auditoría en tiempo real de operaciones, expedientes notariales, cumplimiento normativo y matching comercial.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" wire:click="$refresh" class="inline-flex items-center gap-2 px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded shadow-sm text-label-md font-label-md text-secondary transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[16px] text-emerald-600" wire:loading.class="animate-spin" wire:target="$refresh">refresh</span>
                <span>Actualizado: Hoy, {{ now()->translatedFormat('H:i') }}</span>
            </button>
        </div>
    </div>

    @if($flashMessage)
        <div class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between text-emerald-900 text-label-md font-label-md">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-emerald-700">check_circle</span>
                <span>{{ $flashMessage }}</span>
            </div>
            <button type="button" wire:click="$set('flashMessage', null)" class="text-emerald-700 hover:text-emerald-950">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 4. TOP 4 KPI METRIC CARDS                                                 -->
    <!-- ========================================================================= -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 my-6">
        <!-- Card 1: Cartera Activa -->
        <a href="{{ route('admin.properties') }}" class="block bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm hover:border-slate-400 transition-all">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-md font-label-md">Cartera Activa</span>
                <span class="material-symbols-outlined text-[20px] text-secondary">real_estate_agent</span>
            </div>
            <div class="flex items-baseline gap-2 mb-1">
                <span class="text-headline-lg font-headline-lg text-primary tracking-tight tabular-nums">
                    @if($portfolioValue >= 1000000)
                        €{{ number_format($portfolioValue / 1000000, 1, ',', '.') }}M
                    @else
                        €{{ number_format($portfolioValue, 0, ',', '.') }}
                    @endif
                </span>
                <span class="text-label-sm font-label-sm text-emerald-700 font-semibold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                    {{ $activeProperties }} activos
                </span>
            </div>
            <p class="text-body-sm font-body-sm text-secondary">{{ $activeProperties }} inmuebles en comercialización</p>
        </a>

        <!-- Card 2: Compradores Cualificados -->
        <a href="{{ route('admin.matching') }}" class="block bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm hover:border-slate-400 transition-all">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-md font-label-md">Compradores Cualificados</span>
                <span class="material-symbols-outlined text-[20px] text-secondary">groups</span>
            </div>
            <div class="flex items-baseline gap-2 mb-1">
                <span class="text-headline-lg font-headline-lg text-primary tracking-tight tabular-nums">{{ $qualifiedBuyersCount }}</span>
                <span class="text-label-sm font-label-sm text-blue-800 font-semibold bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200">
                    {{ $activeDemandsCount }} demandas activas
                </span>
            </div>
            <p class="text-body-sm font-body-sm text-secondary">KYC Completo: {{ $kycCompletePercentage }}% · {{ $vipInvestorsCount }} Inversores VIP</p>
        </a>

        <!-- Card 3: Operaciones en Curso -->
        <a href="{{ route('admin.pipeline') }}" class="block bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm hover:border-slate-400 transition-all">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-md font-label-md">Operaciones en Curso</span>
                <span class="material-symbols-outlined text-[20px] text-secondary">work_outline</span>
            </div>
            <div class="flex items-baseline gap-2 mb-1">
                <span class="text-headline-lg font-headline-lg text-primary tracking-tight tabular-nums">
                    {{ $activeDeals }}
                </span>
                <span class="text-label-sm font-label-sm text-amber-800 font-semibold bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                    €{{ number_format($expectedCommissions, 0, ',', '.') }} honorarios
                </span>
            </div>
            <p class="text-body-sm font-body-sm text-secondary">{{ $notaryDealsCount }} en Notaría · {{ $dealsWithDepositCount }} con señal/arras</p>
        </a>

        <!-- Card 4: Conversión & Plazos -->
        <a href="{{ route('admin.finances') }}" class="block bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm hover:border-slate-400 transition-all">
            <div class="flex items-center justify-between text-secondary mb-2">
                <span class="text-label-md font-label-md">Conversión & Plazos</span>
                <span class="material-symbols-outlined text-[20px] text-secondary">trending_up</span>
            </div>
            <div class="flex items-baseline gap-2 mb-1">
                <span class="text-headline-lg font-headline-lg text-primary tracking-tight tabular-nums">{{ number_format($conversionRate, 1) }}%</span>
                <span class="text-label-sm font-label-sm text-emerald-700 font-semibold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                    {{ $wonThisMonthCount }} cerradas este mes
                </span>
            </div>
            <p class="text-body-sm font-body-sm text-secondary">
                Tiempo medio de cierre: {{ $avgCloseDays !== null ? $avgCloseDays . ' días' : 'Sin cierres aún' }}
            </p>
        </a>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. EMBUDO COMERCIAL DE COMPRAVENTA Y ARRAS                                -->
    <!-- ========================================================================= -->
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-sm mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-outline-variant">
            <div>
                <h2 class="text-headline-md font-headline-md text-primary tracking-tight flex items-center gap-2">
                    <span>Embudo Comercial de Compraventa y Arras</span>
                </h2>
                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                    Seguimiento legal y contractual desde primer contacto hasta firma de escritura pública.
                </p>
            </div>
            <a href="{{ route('admin.pipeline') }}" class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container hover:bg-surface-container-high rounded border border-outline-variant text-label-md font-label-md text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                <span class="font-semibold tabular-nums">Volumen Pipeline: €{{ number_format($pipelineVolume, 0, ',', '.') }} · {{ $activeDeals }} operaciones</span>
                <span class="material-symbols-outlined text-[15px] text-secondary">arrow_forward</span>
            </a>
        </div>

        <!-- 5 Connected Stages -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            @foreach($funnelStages as $stage)
                @php
                    $isAmber = $stage['theme'] === 'amber';
                    $isEmerald = $stage['theme'] === 'emerald';
                    $cardClasses = $isAmber
                        ? 'bg-amber-50/50 border-2 border-amber-300 shadow-sm relative'
                        : ($isEmerald
                            ? 'bg-emerald-50/50 border-2 border-emerald-300 shadow-sm relative'
                            : 'bg-surface-container-low border border-outline-variant');
                    $headerText = $isAmber ? 'text-amber-900 font-bold' : ($isEmerald ? 'text-emerald-900 font-bold' : 'text-secondary font-semibold');
                    $volumeText = $isAmber ? 'text-amber-950 font-bold' : ($isEmerald ? 'text-emerald-950 font-bold' : 'text-primary');
                    $footerBorder = $isAmber ? 'border-amber-200 text-amber-900 font-medium' : ($isEmerald ? 'border-emerald-200 text-emerald-900 font-medium' : 'border-outline-variant text-secondary');
                    $topDeal = $stage['topDeal'];
                @endphp

                <div class="{{ $cardClasses }} rounded-lg p-3.5 flex flex-col justify-between">
                    @if(!empty($stage['badge']))
                        <div class="absolute -top-2.5 right-3 px-2 py-0.5 {{ $isAmber ? 'bg-amber-600' : 'bg-emerald-700' }} text-white text-[10px] font-bold rounded tracking-wider uppercase">
                            {{ $stage['badge'] }}
                        </div>
                    @endif

                    <div>
                        <div class="flex items-center justify-between {{ $headerText }} mb-1">
                            <span class="text-label-sm font-label-sm uppercase tracking-wide">{{ $stage['title'] }}</span>
                            <span class="text-label-sm font-label-sm tabular-nums">{{ $stage['count'] }} ops</span>
                        </div>
                        <div class="text-headline-sm font-headline-sm {{ $volumeText }} mb-2 tabular-nums">
                            @if($stage['volume'] >= 1000000)
                                €{{ number_format($stage['volume'] / 1000000, 2, ',', '.') }}M
                            @else
                                €{{ number_format($stage['volume'], 0, ',', '.') }}
                            @endif
                        </div>

                        @if($topDeal)
                            <div class="p-2.5 {{ ($isAmber || $isEmerald) ? 'bg-white shadow-sm' : 'bg-surface-container-lowest' }} border {{ $isAmber ? 'border-amber-200' : ($isEmerald ? 'border-emerald-200' : 'border-outline-variant') }} rounded space-y-1">
                                <div class="text-label-md font-label-md text-on-surface font-semibold leading-tight truncate" title="{{ $topDeal->property?->title ?? $topDeal->title }}">
                                    {{ $topDeal->property?->title ?? $topDeal->title }}
                                </div>
                                <div class="text-label-sm font-label-sm text-secondary tabular-nums">
                                    €{{ number_format((float) $topDeal->estimated_value, 0, ',', '.') }}
                                    @if($topDeal->notary_office)
                                        · {{ $topDeal->notary_office }}
                                    @endif
                                </div>
                                <div class="flex items-center justify-between gap-1 pt-0.5">
                                    <span class="inline-block px-1.5 py-0.5 {{ $isAmber ? 'bg-amber-100 text-amber-900 border-amber-300' : ($isEmerald ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : 'bg-slate-100 text-slate-700 border-slate-200') }} rounded text-[10px] font-semibold border truncate">
                                        {{ $topDeal->stage_label }}
                                    </span>
                                    @if($topDeal->expected_close_date)
                                        <span class="text-[10px] text-secondary tabular-nums">{{ $topDeal->expected_close_date->format('d/m') }}</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="p-2.5 bg-surface-container-lowest/60 border border-dashed border-outline-variant rounded text-center text-body-sm text-secondary">
                                Sin operaciones en esta fase
                            </div>
                        @endif
                    </div>

                    <div class="mt-3 pt-2 border-t {{ $footerBorder }} text-[11px] flex items-center justify-between">
                        @if($stage['passRate'] !== null)
                            <span>Ratio pase: {{ $stage['passRate'] }}%</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        @else
                            <span>{{ $stage['count'] > 0 ? 'Listas para protocolo' : 'Sin firmas pendientes' }}</span>
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. MIDDLE 50/50 SPLIT SECTION                                             -->
    <!-- ========================================================================= -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Left Column: Agenda de Visitas -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-primary">calendar_today</span>
                    <h3 class="text-headline-sm font-headline-sm text-primary">Agenda de Visitas</h3>
                </div>
                <a href="{{ route('admin.visits') }}" class="px-2 py-0.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded text-label-sm font-label-sm font-semibold border border-outline-variant transition-colors">
                    Hoy: {{ $todayVisitsCount }} {{ $todayVisitsCount === 1 ? 'Cita' : 'Citas' }}
                </a>
            </div>
            <div class="space-y-3.5">
                @forelse($agendaVisits as $visit)
                    <div class="p-3 bg-surface-container-low border border-outline-variant rounded flex items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-14 text-center py-1 bg-surface-container-lowest border border-outline-variant rounded shrink-0">
                                <span class="text-label-md font-label-md font-bold text-primary block">{{ $visit->scheduled_at->format('H:i') }}</span>
                                <span class="text-[10px] text-secondary uppercase font-semibold">
                                    {{ $visit->scheduled_at->isToday() ? 'Hoy' : $visit->scheduled_at->format('d/m') }}
                                </span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="text-label-md font-label-md text-on-surface font-semibold truncate">
                                        {{ $visit->property?->title ?? 'Inmueble sin asignar' }}
                                    </h4>
                                    @if($visit->contact?->dni_nie_cif)
                                        <span class="px-1.5 py-0.2 bg-emerald-50 text-emerald-800 text-[10px] font-semibold border border-emerald-200 rounded">DNI Verificado</span>
                                    @endif
                                    @if($visit->status === 'realizada')
                                        <span class="px-1.5 py-0.2 bg-blue-50 text-blue-800 text-[10px] font-semibold border border-blue-200 rounded">Realizada</span>
                                    @endif
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary truncate">
                                    Cliente: {{ $visit->contact?->full_name ?? 'Sin contacto' }}
                                    @if($visit->contact?->budget_max)
                                        (Pto: €{{ number_format((float) $visit->contact->budget_max, 0, ',', '.') }})
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" wire:click="toggleVisitSheet({{ $visit->id }})" class="px-2.5 py-1.5 {{ $visit->visit_sheet_signed ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-surface-container-lowest hover:bg-surface-container border-outline-variant text-on-surface' }} border rounded text-label-sm font-label-sm flex items-center gap-1 transition-colors shadow-sm cursor-pointer" title="Cambiar estado de firma de hoja de visita">
                                <span class="material-symbols-outlined text-[15px]">{{ $visit->visit_sheet_signed ? 'task_alt' : 'edit_document' }}</span>
                                <span>{{ $visit->visit_sheet_signed ? 'Firmada' : 'Hoja Digital' }}</span>
                            </button>
                            @if($visit->status === 'programada')
                                <button type="button" wire:click="markVisitCompleted({{ $visit->id }})" class="px-2.5 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded text-label-sm font-label-sm text-on-surface flex items-center gap-1 transition-colors shadow-sm cursor-pointer" title="Marcar visita como realizada">
                                    <span class="material-symbols-outlined text-[15px]">check</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center bg-surface-container-low border border-dashed border-outline-variant rounded-lg">
                        <span class="material-symbols-outlined text-[28px] text-secondary mb-1">event_available</span>
                        <p class="text-body-md font-body-md text-secondary mb-3">No hay visitas programadas próximamente.</p>
                        <a href="{{ route('admin.visits') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary text-on-primary rounded text-label-sm font-label-sm font-semibold hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined text-[15px]">add</span>
                            <span>Gestionar Visitas</span>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Alertas Legales y Cumplimiento Normativo -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline-variant">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] {{ count($legalAlerts) > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ count($legalAlerts) > 0 ? 'warning' : 'verified_user' }}
                    </span>
                    <h3 class="text-headline-sm font-headline-sm text-primary">Alertas Legales y Cumplimiento Normativo</h3>
                </div>
                <span class="px-2 py-0.5 {{ count($legalAlerts) > 0 ? 'bg-red-50 text-red-800 border-red-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }} rounded text-label-sm font-label-sm font-semibold border">
                    {{ count($legalAlerts) }} {{ count($legalAlerts) === 1 ? 'Pendiente' : 'Pendientes' }}
                </span>
            </div>
            <div class="space-y-3.5">
                @forelse($legalAlerts as $alert)
                    @php
                        $isRed = $alert['severity'] === 'red';
                    @endphp
                    <div class="p-3 {{ $isRed ? 'bg-red-50/40 border-red-200' : 'bg-amber-50/40 border-amber-200' }} border rounded flex items-center justify-between gap-3">
                        <div class="space-y-0.5 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-label-md font-label-md font-bold {{ $isRed ? 'text-red-950' : 'text-amber-950' }}">{{ $alert['title'] }}</span>
                                <span class="px-1.5 py-0.2 {{ $isRed ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' }} text-[10px] font-semibold rounded">{{ $alert['badge'] }}</span>
                            </div>
                            <p class="text-body-sm font-body-sm text-secondary truncate">{{ $alert['description'] }}</p>
                        </div>
                        <a href="{{ $alert['route'] }}" class="px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border {{ $isRed ? 'border-red-300 text-red-900' : 'border-amber-300 text-amber-900' }} rounded text-label-sm font-label-sm font-semibold flex items-center gap-1 shrink-0 transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[15px]">{{ $alert['action_icon'] }}</span>
                            <span>{{ $alert['action_label'] }}</span>
                        </a>
                    </div>
                @empty
                    <div class="p-6 text-center bg-emerald-50/40 border border-emerald-200 rounded-lg">
                        <span class="material-symbols-outlined text-[28px] text-emerald-700 mb-1">verified</span>
                        <p class="text-label-md font-label-md font-semibold text-emerald-950">Cumplimiento normativo al día</p>
                        <p class="text-body-sm font-body-sm text-emerald-800 mt-0.5">No se detectan certificados pendientes ni faltas documentales en las operaciones activas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. BOTTOM SECTION: ÚLTIMAS CAPTACIONES CON MATCHING IA                   -->
    <!-- ========================================================================= -->
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-sm mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-outline-variant">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-headline-md font-headline-md text-primary tracking-tight">
                        Últimas Captaciones con Matching Automático de Compradores
                    </h2>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-900 font-bold rounded text-[11px] border border-blue-200 tracking-wide">
                        CRUCE ACTIVO · {{ $activeDemandsCount }} DEMANDAS
                    </span>
                </div>
                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                    Propiedades incorporadas recientemente cruzadas con demandas activas en cartera.
                </p>
            </div>
            <a href="{{ route('admin.properties') }}" class="text-label-md font-label-md text-primary hover:underline flex items-center gap-1 font-semibold">
                <span>Ver todas las captaciones ({{ $activeProperties }})</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        @if($latestProperties->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($latestProperties as $item)
                    @php
                        /** @var \App\Models\Property $property */
                        $property = $item['property'];
                        $matchCount = $item['matching_count'];
                        $vipMatchCount = $item['vip_matching_count'];
                    @endphp
                    <div class="border border-outline-variant rounded-xl overflow-hidden bg-surface-container-lowest hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <a href="{{ route('admin.properties.show', $property) }}" class="block relative h-48 w-full overflow-hidden bg-slate-100">
                                @if($property->mainImage?->url)
                                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" src="{{ $property->mainImage->url }}" alt="{{ $property->title }}"/>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-secondary bg-surface-container">
                                        <span class="material-symbols-outlined text-[40px]">home_work</span>
                                        <span class="text-label-sm font-label-sm mt-1">Sin fotografía</span>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    @if($property->is_exclusive)
                                        <span class="px-2 py-0.5 bg-primary/90 text-on-primary text-[10px] font-bold rounded backdrop-blur tracking-wide">EXCLUSIVA</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-primary/90 text-on-primary text-[10px] font-bold rounded backdrop-blur tracking-wide uppercase">{{ $property->operation_type }}</span>
                                    @endif
                                    <span class="px-1.5 py-0.5 {{ in_array($property->energy_certificate_rating, ['A', 'B', 'C']) ? 'bg-emerald-700' : 'bg-amber-600' }} text-white text-[10px] font-bold rounded uppercase">
                                        CEE: {{ $property->energy_certificate_rating ?: 'En trámite' }}
                                    </span>
                                </div>
                                <div class="absolute bottom-3 left-3">
                                    <span class="px-2 py-0.5 bg-surface-container-lowest/90 text-on-surface text-[11px] font-semibold rounded backdrop-blur border border-outline-variant">
                                        {{ $property->registry_number ? 'Registro OK' : ($property->cadastral_reference ? 'Catastro OK' : 'Ref. ' . $property->reference) }}
                                    </span>
                                </div>
                            </a>
                            <div class="p-4 space-y-2">
                                <div class="flex items-baseline justify-between">
                                    <span class="text-headline-md font-headline-md text-primary font-bold tabular-nums">{{ $property->formatted_price }}</span>
                                    <span class="text-tabular-sm font-tabular-sm text-secondary">{{ $property->price_per_meter }}</span>
                                </div>
                                <a href="{{ route('admin.properties.show', $property) }}" class="block text-headline-sm font-headline-sm text-on-surface font-semibold leading-snug hover:text-primary transition-colors">
                                    {{ $property->title }}
                                </a>
                                <p class="text-body-sm font-body-sm text-secondary">
                                    {{ $property->built_meters }} m² · {{ $property->bedrooms }} Hab · {{ $property->bathrooms }} Baños
                                    @if($property->neighborhood)
                                        · {{ $property->neighborhood }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="{{ route('admin.matching') }}" class="w-full py-2 px-3 bg-secondary-container text-on-secondary-fixed rounded text-label-md font-label-md font-semibold hover:bg-blue-200 transition-colors flex items-center justify-center gap-1.5 border border-blue-300 shadow-sm">
                                <span>
                                    ⚡ Matching: {{ $matchCount }} {{ $matchCount === 1 ? 'comprador afín' : 'compradores afines' }}
                                    @if($vipMatchCount > 0)
                                        ({{ $vipMatchCount }} VIP)
                                    @endif
                                </span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center bg-surface-container-low border border-dashed border-outline-variant rounded-xl">
                <span class="material-symbols-outlined text-[36px] text-secondary mb-2">real_estate_agent</span>
                <p class="text-body-md font-body-md text-secondary mb-3">Aún no hay inmuebles activos en comercialización.</p>
                <a href="{{ route('admin.properties.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded text-label-md font-label-md font-semibold hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Dar de alta primer inmueble</span>
                </a>
            </div>
        @endif
    </section>

    <!-- ========================================================================= -->
    <!-- 8. INSTITUTIONAL FOOTER                                                   -->
    <!-- ========================================================================= -->
    <footer class="pt-6 border-t border-outline-variant text-center sm:flex sm:items-center sm:justify-between text-body-sm font-body-sm text-secondary">
        <div class="flex items-center justify-center sm:justify-start gap-2 mb-2 sm:mb-0">
            <span class="material-symbols-outlined text-[16px] text-emerald-700">lock</span>
            <span>Conexión cifrada con Colegio de Agentes de la Propiedad Inmobiliaria (COAPI) y Sede Notarial Electrónica</span>
        </div>
        <div>
            <span>CRM Inmobiliario España © {{ date('Y') }} · Cumplimiento RGPD & LOPD-GDD</span>
        </div>
    </footer>
</div>
